<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderReturn;
use App\Models\ShippingLabel;
use App\Models\UspsLabelAttempt;
use App\Models\UspsShipmentProfile;
use App\Traits\OrderHelper;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class UspsReturnLabelService
{
    use OrderHelper;

    protected USPSService $uspsService;
    protected string $defaultMailClass = 'USPS_GROUND_ADVANTAGE';
    protected string $originTimezone = 'America/Los_Angeles';

    protected static array $usStateCodes = [
        'ALABAMA' => 'AL', 'ALASKA' => 'AK', 'ARIZONA' => 'AZ', 'ARKANSAS' => 'AR',
        'CALIFORNIA' => 'CA', 'COLORADO' => 'CO', 'CONNECTICUT' => 'CT', 'DELAWARE' => 'DE',
        'DISTRICT OF COLUMBIA' => 'DC', 'FLORIDA' => 'FL', 'GEORGIA' => 'GA', 'HAWAII' => 'HI',
        'IDAHO' => 'ID', 'ILLINOIS' => 'IL', 'INDIANA' => 'IN', 'IOWA' => 'IA',
        'KANSAS' => 'KS', 'KENTUCKY' => 'KY', 'LOUISIANA' => 'LA', 'MAINE' => 'ME',
        'MARYLAND' => 'MD', 'MASSACHUSETTS' => 'MA', 'MICHIGAN' => 'MI', 'MINNESOTA' => 'MN',
        'MISSISSIPPI' => 'MS', 'MISSOURI' => 'MO', 'MONTANA' => 'MT', 'NEBRASKA' => 'NE',
        'NEVADA' => 'NV', 'NEW HAMPSHIRE' => 'NH', 'NEW JERSEY' => 'NJ', 'NEW MEXICO' => 'NM',
        'NEW YORK' => 'NY', 'NORTH CAROLINA' => 'NC', 'NORTH DAKOTA' => 'ND', 'OHIO' => 'OH',
        'OKLAHOMA' => 'OK', 'OREGON' => 'OR', 'PENNSYLVANIA' => 'PA', 'RHODE ISLAND' => 'RI',
        'SOUTH CAROLINA' => 'SC', 'SOUTH DAKOTA' => 'SD', 'TENNESSEE' => 'TN', 'TEXAS' => 'TX',
        'UTAH' => 'UT', 'VERMONT' => 'VT', 'VIRGINIA' => 'VA', 'WASHINGTON' => 'WA',
        'WEST VIRGINIA' => 'WV', 'WISCONSIN' => 'WI', 'WYOMING' => 'WY', 'PUERTO RICO' => 'PR',
    ];

    public function __construct(USPSService $uspsService)
    {
        $this->uspsService = $uspsService;
    }

    /**
     * Encore Custom warehouse address — destination (toAddress) on return shipping labels.
     */
    public function warehouseDestinationAddress(): array
    {
        return [
            'firstName' => 'Encore',
            'lastName' => 'Custom Returns',
            'streetAddress' => '891 4th St.',
            'city' => 'San Rafael',
            'state' => 'CA',
            'ZIPCode' => substr(preg_replace('/\D/', '', (string) config('services.usps.origin_zip', '94901')), 0, 5) ?: '94901',
            'country' => 'US',
            'phone' => '18885014999',
            'email' => 'info@encorecustom.com',
        ];
    }

    /**
     * Extract customer return-from address from an order (sender on return labels).
     */
    public function extractCustomerReturnAddress(Order $order, array $overrides = []): array
    {
        $order->loadMissing(['orderBillingDetail', 'customerDetails', 'userDetails']);
        $billing = $order->orderBillingDetail;
        $customer = $order->customerDetails;
        $user = $order->userDetails;
        $useAltShipping = $billing && (int) $billing->is_shipping_address_available === 1;

        $firstName = $useAltShipping
            ? ($billing->shipping_first_name ?: $billing->first_name)
            : ($billing->first_name ?? $customer->first_name ?? '');
        $lastName = $useAltShipping
            ? ($billing->shipping_last_name ?: $billing->last_name)
            : ($billing->last_name ?? $customer->last_name ?? '');

        if (trim((string) $firstName) === '' && $user && !empty($user->name)) {
            $nameParts = preg_split('/\s+/', trim((string) $user->name), 2);
            $firstName = $nameParts[0] ?? '';
            $lastName = $lastName ?: ($nameParts[1] ?? '');
        }

        $street1 = $useAltShipping
            ? ($billing->shipping_address ?: $billing->shipping_street)
            : ($order->shipping_address ?: ($billing->address ?? $customer->address ?? ''));
        $street2 = $useAltShipping
            ? ($billing->shipping_street ?: null)
            : ($order->shipping_street ?: ($billing->street ?? $customer->street ?? null));

        if ($street1 && $street2 && strcasecmp(trim((string) $street1), trim((string) $street2)) === 0) {
            $street2 = null;
        } elseif (!$street1 && $street2) {
            $street1 = $street2;
            $street2 = null;
        }

        $city = $useAltShipping
            ? ($billing->shipping_city ?: $billing->city)
            : ($order->shipping_city ?: ($billing->city ?? $customer->city ?? ''));
        $state = $useAltShipping
            ? ($billing->shipping_state ?: $billing->state)
            : ($order->shipping_state ?: ($billing->state ?? $customer->state ?? ''));
        $zip = $useAltShipping
            ? ($billing->shipping_postal_code ?: $billing->postal_code)
            : ($order->shipping_postal_code ?: ($billing->postal_code ?? $customer->postal_code ?? ''));
        $phone = $useAltShipping
            ? ($billing->shipping_phone_number ?: $billing->shipping_phone ?? $billing->phone_number ?? $billing->phone ?? '')
            : ($order->shipping_phone ?: ($billing->phone_number ?? $billing->phone ?? $customer->phone_number ?? ''));
        $email = $useAltShipping
            ? ($billing->shipping_email ?? $billing->email ?? $user->email ?? '')
            : ($billing->email ?? $user->email ?? '');

        return [
            'first_name' => $this->plainText($overrides['from_first_name'] ?? $firstName ?: 'Customer'),
            'last_name' => $this->plainText($overrides['from_last_name'] ?? $lastName),
            'street' => $this->plainText($overrides['from_street'] ?? $street1),
            'street2' => $this->plainText($overrides['from_street2'] ?? ($street2 ?? '')) ?: null,
            'city' => $this->plainText($overrides['from_city'] ?? $city),
            'state' => $this->normalizeUsState($overrides['from_state'] ?? $state),
            'zip' => trim((string) ($overrides['from_zip'] ?? $zip)),
            'phone' => trim((string) ($overrides['from_phone'] ?? $phone)),
            'email' => trim((string) ($overrides['from_email'] ?? $email)),
        ];
    }

    /**
     * Estimate weight in pounds for the returned items on an OrderReturn.
     */
    public function calculateReturnWeightLb(OrderReturn $orderReturn): float
    {
        $orderReturn->loadMissing(['items.orderItem.subProductDetail', 'items.orderItem.productDetail']);
        $weightOz = 0.0;

        foreach ($orderReturn->items as $item) {
            $qty = max(1, (int) $item->quantity);
            $subWeight = $item->orderItem?->subProductDetail?->weight ?? null;
            $prodWeight = $item->orderItem?->productDetail?->shipping_weight ?? null;
            $itemWeightOz = (float) ($subWeight ?: ($prodWeight ?: 5));
            $weightOz += $itemWeightOz * $qty;
        }

        $weightOz = max(1.0, round($weightOz, 2));

        return max(0.0625, round($weightOz / 16, 4));
    }

    /**
     * Build USPS domestic rate payload for a return shipment (Customer ZIP -> Encore Warehouse ZIP).
     */
    public function buildReturnRatePayload(OrderReturn $orderReturn, array $overrides = []): array
    {
        $orderReturn->loadMissing(['order.orderBillingDetail', 'order.customerDetails', 'order.userDetails']);
        $from = $this->extractCustomerReturnAddress($orderReturn->order, $overrides);
        $warehouse = $this->warehouseDestinationAddress();

        $originZip = substr(preg_replace('/\D/', '', (string) $from['zip']), 0, 5);
        $destinationZip = substr(preg_replace('/\D/', '', (string) $warehouse['ZIPCode']), 0, 5);

        if (strlen($originZip) !== 5) {
            throw new \DomainException('A valid 5-digit customer origin ZIP code is required to quote a return label.');
        }

        $weightLb = isset($overrides['weight_lb']) && is_numeric($overrides['weight_lb']) && (float) $overrides['weight_lb'] > 0
            ? round((float) $overrides['weight_lb'], 4)
            : $this->calculateReturnWeightLb($orderReturn);

        $mailClass = strtoupper(trim((string) ($overrides['mail_class'] ?? $this->defaultMailClass)));
        $mailingDate = !empty($overrides['mailing_date'])
            ? Carbon::parse($overrides['mailing_date'])->format('Y-m-d')
            : now($this->originTimezone)->format('Y-m-d');

        $payload = [
            'originZIPCode' => $originZip,
            'destinationZIPCode' => $destinationZip,
            'weight' => $weightLb,
            'length' => (float) ($overrides['length_in'] ?? 14),
            'width' => (float) ($overrides['width_in'] ?? 12),
            'height' => (float) ($overrides['height_in'] ?? 4),
            'mailClass' => $mailClass,
            'processingCategory' => 'MACHINABLE',
            'destinationEntryFacilityType' => 'NONE',
            'rateIndicator' => 'SP',
            'priceType' => 'COMMERCIAL',
            'mailingDate' => $mailingDate,
        ];

        if (config('services.usps.account_number')) {
            $payload['accountType'] = config('services.usps.account_type', 'EPS');
            $payload['accountNumber'] = config('services.usps.account_number');
        }

        return $payload;
    }

    /**
     * Quote USPS return shipping postage (Customer -> Warehouse).
     */
    public function quoteReturnLabel(OrderReturn $orderReturn, array $overrides = []): array
    {
        $payload = $this->buildReturnRatePayload($orderReturn, $overrides);
        $requestedMailClass = $payload['mailClass'];
        $result = $this->uspsService->getDomesticRates($payload);

        $rates = collect($result['rates'] ?? $result['rateOptions'] ?? $result ?? [])
            ->filter(fn ($rate) => is_array($rate) && (isset($rate['price']) || isset($rate['totalBasePrice']) || isset($rate['amount'])))
            ->map(function ($rate) use ($requestedMailClass) {
                $mc = $rate['mailClass'] ?? $requestedMailClass;
                return [
                    'amount' => round((float) ($rate['price'] ?? $rate['totalBasePrice'] ?? $rate['amount']), 2),
                    'currency' => 'USD',
                    'provider' => 'USPS',
                    'service' => $rate['productName'] ?? $rate['description'] ?? $mc,
                    'mailClass' => $mc,
                    'estimated_days' => $this->estimatedDays($mc),
                ];
            })
            ->sortBy('amount')
            ->values();

        if ($rates->isEmpty()) {
            throw new \DomainException('No USPS return postage rate is available for these package details.');
        }

        $matched = $rates->first(fn ($item) => strtoupper((string) $item['mailClass']) === $requestedMailClass) ?: $rates->first();

        return [
            'success' => true,
            'estimated_postage' => $matched['amount'],
            'currency' => 'USD',
            'service' => $matched['service'],
            'mail_class' => $matched['mailClass'],
            'estimated_days' => $matched['estimated_days'],
            'rates' => $rates->all(),
            'payload' => $payload,
        ];
    }

    /**
     * Build USPS v3 Domestic Label JSON payload for a Return Label.
     * Swaps addresses: fromAddress = Customer, toAddress = Encore Custom Warehouse.
     */
    public function buildReturnLabelPayload(OrderReturn $orderReturn, array $overrides = []): array
    {
        $orderReturn->loadMissing(['order.orderBillingDetail', 'order.customerDetails', 'order.userDetails']);
        $from = $this->extractCustomerReturnAddress($orderReturn->order, $overrides);

        if (empty($from['street']) || empty($from['city']) || empty($from['state']) || empty($from['zip'])) {
            throw new \DomainException('A complete customer origin address (street, city, state, ZIP) is required to generate a return shipping label.');
        }

        $zipParts = explode('-', $from['zip'], 2);
        $zip5 = substr(preg_replace('/\D/', '', (string) ($zipParts[0] ?? '')), 0, 5);
        if (strlen($zip5) !== 5) {
            throw new \DomainException('Customer origin ZIP code must be a valid 5-digit US ZIP code.');
        }

        $fromAddress = array_filter([
            'firstName' => $from['first_name'],
            'lastName' => $from['last_name'] ?: null,
            'streetAddress' => $from['street'],
            'secondaryAddress' => $from['street2'],
            'city' => $from['city'],
            'state' => $from['state'],
            'ZIPCode' => $zip5,
            'ZIPPlus4' => isset($zipParts[1]) ? substr(preg_replace('/\D/', '', $zipParts[1]), 0, 4) : null,
            'country' => 'US',
            'phone' => $from['phone'] ?: null,
            'email' => $from['email'] ?: null,
        ], fn ($v) => $v !== null && $v !== '');

        $weightLb = isset($overrides['weight_lb']) && is_numeric($overrides['weight_lb']) && (float) $overrides['weight_lb'] > 0
            ? round((float) $overrides['weight_lb'], 4)
            : $this->calculateReturnWeightLb($orderReturn);

        $mailClass = strtoupper(trim((string) ($overrides['mail_class'] ?? $this->defaultMailClass)));
        $mailingDate = !empty($overrides['mailing_date'])
            ? Carbon::parse($overrides['mailing_date'])->format('Y-m-d')
            : now($this->originTimezone)->format('Y-m-d');

        $orderNo = $this->order_number($orderReturn->order_id);

        return [
            'imageInfo' => [
                'imageType' => 'PDF',
                'labelType' => '4X6LABEL',
                'suppressPostage' => true,
            ],
            'fromAddress' => $fromAddress,
            'toAddress' => $this->warehouseDestinationAddress(),
            'packageDescription' => [
                'mailClass' => $mailClass,
                'rateIndicator' => 'SP',
                'processingCategory' => 'MACHINABLE',
                'weightUOM' => 'lb',
                'weight' => $weightLb,
                'dimensionsUOM' => 'in',
                'length' => (float) ($overrides['length_in'] ?? 14),
                'width' => (float) ($overrides['width_in'] ?? 12),
                'height' => (float) ($overrides['height_in'] ?? 4),
                'destinationEntryFacilityType' => 'NONE',
                'customerReference' => [
                    [
                        'referenceNumber' => (string) $orderReturn->return_no,
                        'printReferenceNumber' => true,
                    ],
                    [
                        'referenceNumber' => (string) $orderNo,
                        'printReferenceNumber' => true,
                    ],
                ],
                'mailingDate' => $mailingDate,
                'extraServices' => [],
            ],
        ];
    }

    /**
     * Purchase & persist a USPS Return Shipping Label for an approved Online RMA.
     */
    public function createReturnLabel(OrderReturn $orderReturn, array $overrides = []): array
    {
        $orderReturn->loadMissing(['order.orderBillingDetail', 'order.customerDetails', 'order.userDetails', 'items']);

        if (!in_array($orderReturn->status, ['approved', 'requested'], true)) {
            throw new \DomainException("Cannot create a return shipping label when RMA status is '{$orderReturn->status}'.");
        }

        if ($orderReturn->return_shipping_label_id && !empty($orderReturn->tracking_number)) {
            throw new \DomainException('A return shipping label has already been created for this RMA.');
        }

        $payload = $this->buildReturnLabelPayload($orderReturn, $overrides);
        $from = $this->extractCustomerReturnAddress($orderReturn->order, $overrides);
        $pkg = $payload['packageDescription'];
        $uuid = (string) Str::uuid();
        $orderNo = $this->order_number($orderReturn->order_id);

        /** @var ShippingLabel $shipment */
        /** @var UspsShipmentProfile $profile */
        [$shipment, $profile] = DB::transaction(function () use ($orderReturn, $from, $pkg, $uuid, $orderNo) {
            $shipment = ShippingLabel::create([
                'order_id' => $orderReturn->order_id,
                'order_no' => $orderNo,
                'direction' => 'return',
                'order_return_id' => $orderReturn->id,
                'shipment_id' => 'USPS-RET-' . $orderReturn->return_no . '-' . time(),
                'shipping_name' => trim($from['first_name'] . ' ' . $from['last_name']) ?: 'Customer Return',
                'carrier' => 'USPS',
                'selected_rate' => $pkg['mailClass'],
                'rate' => 0.00,
                'service' => $pkg['mailClass'],
                'estimated_days' => $this->estimatedDays($pkg['mailClass']),
                'is_shipped' => 0,
                'is_shipping_removed' => 0,
            ]);

            $profile = UspsShipmentProfile::create([
                'shipping_label_id' => $shipment->id,
                'status' => 'creating',
                'recipient_first_name' => 'Encore',
                'recipient_last_name' => 'Custom Returns',
                'recipient_street' => '891 4th St.',
                'recipient_city' => 'San Rafael',
                'recipient_state' => 'CA',
                'recipient_zip' => (string) config('services.usps.origin_zip', '94901'),
                'recipient_phone' => '+18885014999',
                'recipient_email' => 'info@encorecustom.com',
                'weight_lb' => (float) $pkg['weight'],
                'length_in' => (float) $pkg['length'],
                'width_in' => (float) $pkg['width'],
                'height_in' => (float) $pkg['height'],
                'processing_category' => 'MACHINABLE',
                'rate_indicator' => 'SP',
                'destination_entry_facility_type' => 'NONE',
                'mailing_date' => $pkg['mailingDate'],
                'suppress_postage' => 1,
                'usps_label_request_uuid' => $uuid,
                'label_metadata' => [
                    '_direction' => 'return',
                    '_order_return_id' => $orderReturn->id,
                    '_return_no' => $orderReturn->return_no,
                    '_customer_from' => $from,
                ],
            ]);

            UspsLabelAttempt::create([
                'shipping_label_id' => $shipment->id,
                'request_uuid' => $uuid,
                'label_type' => 'return',
                'state' => 'submitting',
            ]);

            return [$shipment, $profile];
        });

        try {
            $created = $this->uspsService->createDomesticLabel($payload, $uuid);

            if (empty($created['success'])) {
                $attempt = UspsLabelAttempt::where('request_uuid', $uuid)->first();
                if ($attempt) {
                    $attempt->update([
                        'state' => 'failed',
                        'error_code' => isset($created['httpStatus']) ? (string) $created['httpStatus'] : null,
                        'error_message' => mb_substr($created['message'] ?? 'USPS rejected return label creation.', 0, 400),
                    ]);
                }

                $profile->update([
                    'status' => 'draft',
                    'usps_label_request_uuid' => null,
                ]);

                return [
                    'success' => false,
                    'message' => $created['message'] ?? 'USPS rejected return label creation.',
                ];
            }

            if (empty($created['trackingNumber']) || empty($created['labelPath'])) {
                throw new \RuntimeException('USPS returned an incomplete return label response (missing tracking number or PDF path).');
            }

            $postage = isset($created['postage']) && is_numeric($created['postage'])
                ? round((float) $created['postage'], 2)
                : 0.00;

            DB::transaction(function () use ($shipment, $profile, $orderReturn, $created, $uuid, $postage) {
                $freshShipment = ShippingLabel::whereKey($shipment->id)->lockForUpdate()->firstOrFail();
                $freshProfile = UspsShipmentProfile::whereKey($profile->id)->lockForUpdate()->firstOrFail();
                $freshReturn = OrderReturn::whereKey($orderReturn->id)->lockForUpdate()->firstOrFail();

                $labelUrl = route('admin.returns.label.view', ['id' => $freshReturn->id]);

                $freshShipment->update([
                    'tracking_object_id' => $created['trackingNumber'],
                    'tracking_number' => $created['trackingNumber'],
                    'tracking_url' => 'https://tools.usps.com/go/TrackConfirmAction?tLabels=' . urlencode($created['trackingNumber']),
                    'label_url' => $labelUrl,
                    'rate' => $postage,
                ]);

                $metadata = is_array($freshProfile->label_metadata) ? $freshProfile->label_metadata : [];
                if (isset($created['labelMetadata']) && is_array($created['labelMetadata'])) {
                    $metadata = array_merge($metadata, $created['labelMetadata']);
                }

                $freshProfile->update([
                    'status' => 'created',
                    'label_path' => $created['labelPath'],
                    'actual_postage' => $postage > 0 ? $postage : null,
                    'label_metadata' => $metadata,
                    'label_created_at' => now(),
                ]);

                $attempt = UspsLabelAttempt::where('request_uuid', $uuid)->lockForUpdate()->first();
                if ($attempt) {
                    $attempt->update([
                        'state' => 'succeeded',
                        'tracking_number' => $created['trackingNumber'],
                    ]);
                }

                $freshReturn->update([
                    'return_shipping_label_id' => $freshShipment->id,
                    'return_shipping_fee' => $postage,
                    'tracking_number' => $created['trackingNumber'],
                    'carrier' => 'USPS',
                    'status' => 'label_created',
                    'approved_at' => $freshReturn->approved_at ?: now(),
                ]);
            });

            return [
                'success' => true,
                'message' => 'USPS return shipping label created successfully.',
                'shipping_label' => $shipment->fresh(['uspsProfile']),
                'order_return' => $orderReturn->fresh(['returnShippingLabel.uspsProfile']),
                'tracking_number' => $created['trackingNumber'],
                'postage' => $postage,
                'label_path' => $created['labelPath'],
            ];
        } catch (\Throwable $e) {
            $profile->update(['status' => 'review_required']);

            $attempt = UspsLabelAttempt::where('request_uuid', $uuid)->first();
            if ($attempt) {
                $attempt->update([
                    'state' => 'review_required',
                    'error_message' => mb_substr($e->getMessage(), 0, 400),
                ]);
            }

            Log::error('USPS return label purchase uncertain', [
                'order_return_id' => $orderReturn->id,
                'shipping_label_id' => $shipment->id,
                'request_uuid' => $uuid,
                'message' => $e->getMessage(),
            ]);

            return [
                'success' => false,
                'uncertain' => true,
                'message' => 'Return label creation result uncertain. Verify USPS account before retrying. ' . $e->getMessage(),
            ];
        }
    }

    protected function estimatedDays(string $mailClass): string
    {
        return match ($mailClass) {
            'PRIORITY_MAIL_EXPRESS' => '1-2 Days',
            'PRIORITY_MAIL' => '1-3 Days',
            'USPS_GROUND_ADVANTAGE' => '2-5 Days',
            default => '2-5 Days',
        };
    }

    protected function normalizeUsState(?string $state): string
    {
        $clean = strtoupper(trim((string) $state));
        if ($clean === '') {
            return '';
        }
        if (preg_match('/^[A-Z]{2}$/', $clean)) {
            return $clean;
        }

        return self::$usStateCodes[$clean] ?? $clean;
    }

    protected function plainText($value): string
    {
        $value = (string) $value;
        for ($i = 0; $i < 4; $i++) {
            $decoded = html_entity_decode($value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
            if ($decoded === $value) {
                break;
            }
            $value = $decoded;
        }

        return trim((string) preg_replace('/\s+/u', ' ', $value));
    }
}

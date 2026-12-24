<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\ShippingLabel;
use App\Models\UspsLabelAttempt;
use App\Models\UspsShipmentProfile;
use App\Services\USPSService;
use App\Traits\OrderHelper;
use Carbon\Carbon;
use domain\Facades\OrderFacade\OrderFacade;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;

class USPSController extends Controller
{
    use OrderHelper;

    protected USPSService $uspsService;
    protected string $mailClass = 'USPS_GROUND_ADVANTAGE';
    protected string $uspsOriginTimezone = 'America/Los_Angeles';

    protected array $uspsSender = [
        'firstName' => 'Encore',
        'lastName' => 'Custom',
        'firm' => 'Encore Custom',
        'streetAddress' => '891 4th St.',
        'city' => 'San Rafael',
        'state' => 'CA',
        'country' => 'US',
        'phone' => '+18885014999',
        'email' => 'info@encorecustom.com',
    ];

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

    // ==================== SHIPMENT CREATION (FROM ORDERS PAGE) ====================

    public function createShipment(Request $request, $orderId)
    {
        $this->authorizeShipmentCreation($request);

        try {
            $this->createUspsShipmentRecord((int) $orderId);

            return redirect()->back()->with('success', 'USPS shipment record created successfully.');
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Bulk shipment creation used by the Orders page.
     * Creates draft shipment records (no postage purchase occurs here).
     */
    public function createShipmentsBulk(Request $request)
    {
        $this->authorizeShipmentCreation($request);

        $request->validate([
            'order_ids' => 'required|array|min:1|max:200',
            'order_ids.*' => 'required|integer|distinct',
        ]);

        $orderIds = array_values(array_unique(array_map('intval', $request->input('order_ids', []))));
        $successCount = 0;
        $errors = [];

        foreach ($orderIds as $orderId) {
            try {
                $shipment = $this->createUspsShipmentRecord($orderId);
                $successCount++;

                try {
                    app_Notify()->sendNotification('key_shipping_label_created', [
                        '{order_no}' => $this->order_number($orderId),
                        '{created_by}' => auth()->user()->name ?? 'Staff',
                    ], [
                        'order_id' => $orderId,
                        'shipping_label_id' => $shipment->id,
                        'actor_user_id' => auth()->id(),
                        'category' => 'shipping',
                        'action_url' => route('shipping_labels.index'),
                    ]);
                } catch (\Throwable $e) {
                    Log::error('Failed to send shipping label notification: ' . $e->getMessage());
                }

                try {
                    $orderForEmail = Order::select('id', 'inventory_type_id')->find($orderId);
                    $inventoryEmails = ($orderForEmail && $orderForEmail->inventory_type_id)
                        ? email_Notify()->getInventoryStaffEmails([(int) $orderForEmail->inventory_type_id])
                        : [];

                    email_Notify()->sendEmailFromTemplate('key_email_shipping_label_created', [
                        'orderId'                   => $orderId,
                        'skip_order_customer_email' => true,
                        'orderNo'                   => $this->order_number($orderId),
                        'createdBy'                 => auth()->user()->name ?? 'Staff',
                        'carrier'                   => $shipment->carrier ?? 'USPS',
                        'service'                   => $shipment->service ?? 'USPS Ground Advantage',
                        'shippingRate'              => isset($shipment->rate) && $shipment->rate !== null
                            ? '$' . number_format((float) $shipment->rate, 2)
                            : 'N/A',
                        'createdAt'                 => now()->format('m/d/Y, h:i a'),
                        'actionUrl'                 => route('shipping_labels.index'),
                        'additional_to'             => $inventoryEmails,
                    ]);
                } catch (\Throwable $emailEx) {
                    Log::error('Failed to send shipping label email notification: ' . $emailEx->getMessage());
                }
            } catch (\Throwable $e) {
                $errors[] = 'Order #' . $this->order_number($orderId) . ': ' . $e->getMessage();
            }
        }

        $message = $successCount . ' shipment' . ($successCount === 1 ? '' : 's') . ' created successfully.';

        if (!empty($errors)) {
            $message .= ' ' . count($errors) . ' order' . (count($errors) === 1 ? '' : 's') . ' could not be processed.';
        }

        if ($request->ajax() || $request->wantsJson()) {
            $status = ($successCount === 0 && !empty($errors)) ? 422 : 200;

            return response()->json([
                'success' => $successCount > 0,
                'created_count' => $successCount,
                'failed_count' => count($errors),
                'message' => $message,
                'errors' => $errors,
            ], $status);
        }

        if (!empty($errors)) {
            return redirect()->back()
                ->with($successCount > 0 ? 'warning' : 'error', $message . ' ' . implode(' | ', $errors));
        }

        return redirect()->back()->with('success', $message);
    }

    /**
     * Shared shipment-record creation used by single and bulk endpoints.
     * No label/postage purchase occurs here.
     */
    private function createUspsShipmentRecord(int $orderId): ShippingLabel
    {
        $order = Order::with([
            'orderItems.subProductDetail',
            'orderItems.productDetail',
            'customerDetails',
            'orderBillingDetail',
            'userDetails',
            'shippingLabel',
        ])->find($orderId);

        if (!$order) {
            throw new \RuntimeException('Order not found.');
        }

        if ($order->isShopifyPosOrder()) {
            throw new \RuntimeException('Shopify POS orders do not require a shipment.');
        }

        if (ShippingLabel::where('order_id', $order->id)->where('direction', 'outbound')->exists()) {
            throw new \RuntimeException('Shipment already exists for this order.');
        }

        if ($order->orderItems->isEmpty()) {
            throw new \RuntimeException('Order has no items.');
        }

        $totalWeightOz = $this->calculateOrderWeightOz($order);
        $totalWeightLb = max(0.01, round($totalWeightOz / 16, 4));

        $recipient = $this->extractRecipientFromOrder($order);
        $shippingName = trim($recipient['first_name'] . ' ' . $recipient['last_name']);

        if ((int) $order->shipping_method_id === 1 && empty($recipient['zip'])) {
            $shippingName = $shippingName ?: 'Encore Custom';
            $destinationZip = (string) config('services.usps.origin_zip', '94901');
        } else {
            $shippingName = $shippingName ?: ($order->userDetails->name ?? 'Customer');
            $destinationZip = (string) $recipient['zip'];
        }

        $destinationZip = substr(preg_replace('/\D/', '', $destinationZip), 0, 5);
        if (strlen($destinationZip) !== 5) {
            throw new \RuntimeException('A valid 5-digit destination ZIP code is required.');
        }

        $payload = [
            'originZIPCode' => substr(preg_replace('/\D/', '', (string) config('services.usps.origin_zip', '94901')), 0, 5),
            'destinationZIPCode' => $destinationZip,
            'weight' => $totalWeightLb,
            'length' => 14,
            'width' => 12,
            'height' => 4,
            'mailClass' => $this->mailClass,
            'processingCategory' => 'MACHINABLE',
            'destinationEntryFacilityType' => 'NONE',
            'rateIndicator' => 'SP',
            'priceType' => 'COMMERCIAL',
            'mailingDate' => now($this->uspsOriginTimezone)->format('Y-m-d'),
        ];

        if (config('services.usps.account_number')) {
            $payload['accountType'] = config('services.usps.account_type', 'EPS');
            $payload['accountNumber'] = config('services.usps.account_number');
        }

        $result = $this->uspsService->getDomesticRates($payload);
        $rates = $this->formatUspsRates($result, $this->mailClass);

        if ($rates->isEmpty()) {
            throw new \RuntimeException('No USPS shipping rates available.');
        }

        $selectedRate = $rates->first();
        $orderNo = $this->order_number($order->id);

        $shipment = new ShippingLabel();
        $shipment->order_id = $order->id;
        $shipment->order_no = $orderNo;
        $shipment->direction = 'outbound';
        $shipment->shipping_name = $shippingName;
        $shipment->carrier = 'USPS';
        $shipment->shipment_id = 'USPS-' . $orderNo . '-' . time();
        $shipment->selected_rate = $selectedRate['mailClass'];
        $shipment->rate = $selectedRate['amount'];
        $shipment->service = $selectedRate['service'];
        $shipment->estimated_days = $selectedRate['estimated_days'];
        $shipment->is_shipping_removed = 0;
        $shipment->is_shipped = 0;
        $shipment->save();

        if (Schema::hasTable('usps_shipment_profiles')) {
            $this->ensureUspsLabelProfile($shipment);
        }

        return $shipment;
    }

    // ==================== AUTHORIZATION & HELPERS ====================

    private function authorizeShipmentCreation(Request $request): void
    {
        $user = $request->user();
        if (
            !$user ||
            (!$user->can('manage orders') && !$user->can('create shipping labels') && !$user->can('manage shipping labels'))
        ) {
            abort(403, 'You do not have permission to create USPS shipments.');
        }
    }

    private function authorizeUspsLabelManagement(Request $request): void
    {
        $user = $request->user();
        if (
            !$user ||
            (!$user->can('manage shipping labels') && !$user->can('create shipping labels') && !$user->can('edit shipping labels'))
        ) {
            abort(403, 'You do not have permission to manage USPS labels.');
        }
    }

    private function ensureUspsLabelTables(): void
    {
        if (!Schema::hasTable('usps_shipment_profiles') || !Schema::hasTable('usps_label_attempts')) {
            throw new \RuntimeException('USPS label management tables are missing. Run php artisan migrate first.');
        }
    }

    private function calculateOrderWeightOz(Order $order): float
    {
        $weightOz = 0.0;

        foreach ($order->orderItems as $item) {
            $qty = max(1, (int) ($item->quantity ?? $item->qty ?? 1));
            $subWeight = $item->subProductDetail->weight ?? null;
            $prodWeight = $item->productDetail->shipping_weight ?? null;
            $itemWeightOz = (float) ($subWeight ?: ($prodWeight ?: 5));
            $weightOz += $itemWeightOz * $qty;
        }

        return max(1.0, round($weightOz, 2));
    }

    private function normalizeUsState(?string $state): string
    {
        $clean = strtoupper(trim((string) $state));
        if ($clean === '') {
            return '';
        }

        if (preg_match('/^[A-Z]{2}$/', $clean)) {
            return $clean;
        }

        if (isset(self::$usStateCodes[$clean])) {
            return self::$usStateCodes[$clean];
        }

        return $clean;
    }

    private function extractRecipientFromOrder(Order $order): array
    {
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

        $address1 = $useAltShipping
            ? ($billing->shipping_address ?: $billing->shipping_street)
            : ($order->shipping_address ?: ($billing->address ?? $customer->address ?? ''));
        $address2 = $useAltShipping
            ? ($billing->shipping_street ?: null)
            : ($order->shipping_street ?: ($billing->street ?? $customer->street ?? null));

        if ($address1 && $address2 && strcasecmp(trim((string) $address1), trim((string) $address2)) === 0) {
            $address2 = null;
        } elseif (!$address1 && $address2) {
            $address1 = $address2;
            $address2 = null;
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
            ? ($billing->shipping_phone ?: $billing->phone)
            : ($order->shipping_phone ?: ($billing->phone ?? $customer->phone_number ?? ''));
        $email = $useAltShipping
            ? ($billing->shipping_email ?: $billing->email)
            : ($billing->email ?? $user->email ?? '');
        $country = $useAltShipping
            ? ($billing->shipping_country ?: $billing->country)
            : ($order->shipping_country ?: ($billing->country ?? $customer->country ?? 'US'));

        return [
            'first_name' => $this->plainUspsText($firstName),
            'last_name' => $this->plainUspsText($lastName),
            'street' => $this->plainUspsText($address1),
            'street2' => $address2 ? $this->plainUspsText($address2) : null,
            'city' => $this->plainUspsText($city),
            'state' => $this->normalizeUsState($state),
            'zip' => trim((string) $zip),
            'phone' => trim((string) $phone),
            'email' => trim((string) $email),
            'country' => strtoupper(trim((string) ($country ?: 'US'))),
        ];
    }

    private function formatUspsRates(array $result, string $defaultMailClass)
    {
        return collect($result['rates'] ?? $result['rateOptions'] ?? $result ?? [])
            ->filter(function ($rate) {
                return is_array($rate) && (isset($rate['price']) || isset($rate['totalBasePrice']) || isset($rate['amount']));
            })
            ->map(function ($rate) use ($defaultMailClass) {
                $mailClass = $rate['mailClass'] ?? $defaultMailClass;

                return [
                    'amount' => (float) ($rate['price'] ?? $rate['totalBasePrice'] ?? $rate['amount']),
                    'currency' => 'USD',
                    'provider' => 'USPS',
                    'service' => $rate['productName'] ?? $rate['description'] ?? $mailClass,
                    'mailClass' => $mailClass,
                    'estimated_days' => $this->getUspsEstimatedDays($mailClass),
                ];
            })
            ->sortBy('amount')
            ->values();
    }

    private function getUspsEstimatedDays(string $mailClass): string
    {
        return match ($mailClass) {
            'PRIORITY_MAIL_EXPRESS' => '1-2 Days',
            'PRIORITY_MAIL' => '1-3 Days',
            'USPS_GROUND_ADVANTAGE' => '2-5 Days',
            default => 'N/A',
        };
    }

    private function plainUspsText($value): string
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

    private function uspsSenderAddress(): array
    {
        $sender = $this->uspsSender;

        $fullName = trim(($sender['firstName'] ?? '') . ' ' . ($sender['lastName'] ?? ''));
        $firm = isset($sender['firm']) ? trim((string) $sender['firm']) : '';

        if ($fullName !== '' && $firm !== '' && strcasecmp($fullName, $firm) === 0) {
            unset($sender['firm']);
        }

        $sender['ZIPCode'] = (string) config('services.usps.origin_zip', '94901');

        return $sender;
    }

    private function uspsRecipientFromProfile(UspsShipmentProfile $profile): array
    {
        $zip = explode('-', (string) $profile->recipient_zip, 2);

        return array_filter([
            'firstName' => $this->plainUspsText($profile->recipient_first_name),
            'lastName' => $this->plainUspsText($profile->recipient_last_name),
            'streetAddress' => $profile->recipient_street,
            'secondaryAddress' => $profile->recipient_street2,
            'city' => $profile->recipient_city,
            'state' => strtoupper((string) $profile->recipient_state),
            'ZIPCode' => $zip[0] ?? null,
            'ZIPPlus4' => $zip[1] ?? null,
            'country' => 'US',
            'phone' => $profile->recipient_phone,
            'email' => $profile->recipient_email,
        ], function ($value) {
            return $value !== null && $value !== '';
        });
    }

    private function profileMetadata(UspsShipmentProfile $profile): array
    {
        if (empty($profile->label_metadata)) {
            return [];
        }

        if (is_array($profile->label_metadata)) {
            return $profile->label_metadata;
        }

        $decoded = json_decode((string) $profile->label_metadata, true);

        return is_array($decoded) ? $decoded : [];
    }

    private function reviewRequiredRequestUuid(UspsShipmentProfile $profile, int $shipmentId): ?string
    {
        $profileUuid = trim((string) ($profile->usps_label_request_uuid ?? ''));
        if ($profileUuid !== '') {
            return $profileUuid;
        }

        $attempt = UspsLabelAttempt::query()
            ->where('shipping_label_id', $shipmentId)
            ->whereIn('state', ['review_required', 'submitting'])
            ->whereNotNull('request_uuid')
            ->orderByDesc('id')
            ->first();

        if (!$attempt) {
            return null;
        }

        $uuid = trim((string) $attempt->request_uuid);

        return $uuid !== '' ? $uuid : null;
    }

    private function profileContainers(UspsShipmentProfile $profile): array
    {
        $metadata = $this->profileMetadata($profile);
        $containers = $metadata['_local']['containers'] ?? [];

        return is_array($containers) ? array_values($containers) : [];
    }

    private function mergeLocalContainersIntoMetadata(UspsShipmentProfile $profile, array $containers, ?array $apiMetadata = null): array
    {
        $current = $this->profileMetadata($profile);
        $metadata = $apiMetadata !== null ? $apiMetadata : $current;

        if (!isset($metadata['_local']) || !is_array($metadata['_local'])) {
            $metadata['_local'] = [];
        }
        if (isset($current['_local']) && is_array($current['_local'])) {
            $metadata['_local'] = array_merge($current['_local'], $metadata['_local']);
        }

        $metadata['_local']['containers'] = array_values($containers);

        return $metadata;
    }

    private function ensureUspsLabelProfile(ShippingLabel $shipment, bool $lockForUpdate = false): UspsShipmentProfile
    {
        $this->ensureUspsLabelTables();

        $query = UspsShipmentProfile::query()->where('shipping_label_id', $shipment->id);
        if ($lockForUpdate) {
            $query->lockForUpdate();
        }

        $existing = $query->first();
        if ($existing) {
            return $existing;
        }

        $order = Order::with([
            'orderItems.subProductDetail',
            'orderItems.productDetail',
            'customerDetails',
            'orderBillingDetail',
            'userDetails',
        ])->findOrFail($shipment->order_id);

        $weightOz = $this->calculateOrderWeightOz($order);
        $recipient = $this->extractRecipientFromOrder($order);

        $isTrackingOnlyLegacy = !empty($shipment->tracking_number) && !empty($shipment->label_url) &&
            ($shipment->label_url === $shipment->tracking_url || strpos((string) $shipment->label_url, 'tools.usps.com') !== false);
        $hasExistingLabel = !empty($shipment->tracking_number) || (!empty($shipment->label_url) && !$isTrackingOnlyLegacy);
        $status = $isTrackingOnlyLegacy ? 'legacy' : ($hasExistingLabel ? 'created' : 'draft');

        $profile = UspsShipmentProfile::firstOrCreate(
            ['shipping_label_id' => $shipment->id],
            [
                'status' => $status,
                'recipient_first_name' => $recipient['first_name'],
                'recipient_last_name' => $recipient['last_name'],
                'recipient_street' => $recipient['street'],
                'recipient_street2' => $recipient['street2'],
                'recipient_city' => $recipient['city'],
                'recipient_state' => $recipient['state'],
                'recipient_zip' => $recipient['zip'],
                'recipient_phone' => $recipient['phone'] ?: null,
                'recipient_email' => $recipient['email'] ?: null,
                'recipient_country' => substr($recipient['country'] ?: 'US', 0, 35),
                'weight_lb' => max(0.0625, round(max($weightOz, 1) / 16, 4)),
                'length_in' => 14,
                'width_in' => 12,
                'height_in' => 4,
                'rate_indicator' => 'SP',
                'processing_category' => 'MACHINABLE',
                'destination_entry_facility_type' => 'NONE',
                'mailing_date' => now($this->uspsOriginTimezone)->format('Y-m-d'),
                'suppress_postage' => $status === 'draft' ? 1 : 0,
                'label_metadata' => ['_local' => ['containers' => []]],
            ]
        );

        if ($lockForUpdate) {
            return UspsShipmentProfile::query()
                ->where('shipping_label_id', $shipment->id)
                ->lockForUpdate()
                ->firstOrFail();
        }

        return $profile;
    }

    private function draftLabelRules(): array
    {
        return [
            'recipient_first_name' => 'required|string|max:100',
            'recipient_last_name' => 'nullable|string|max:100',
            'recipient_street' => 'required|string|max:200',
            'recipient_street2' => 'nullable|string|max:160',
            'recipient_city' => 'required|string|max:100',
            'recipient_state' => ['required', 'regex:/^[A-Za-z]{2}$/'],
            'recipient_zip' => ['required', 'regex:/^\d{5}(-\d{4})?$/'],
            'recipient_phone' => [
                'nullable',
                'string',
                'max:16',
                'regex:/^(?:\+?[1-9][0-9]{7,14}|[0-9]{6,15})$/',
            ],
            'recipient_email' => 'nullable|email|max:190',
            'weight_lb' => 'required|numeric|min:0.01|max:70',
            'length_in' => 'required|numeric|min:0.1|max:130',
            'width_in' => 'required|numeric|min:0.1|max:130',
            'height_in' => 'required|numeric|min:0.1|max:130',
            'mail_class' => [
                'required',
                'string',
                'in:USPS_GROUND_ADVANTAGE,PRIORITY_MAIL,PRIORITY_MAIL_EXPRESS',
            ],
            'mailing_date' => [
                'required',
                'date_format:Y-m-d',
                'after_or_equal:' . now($this->uspsOriginTimezone)->format('Y-m-d'),
            ],
        ];
    }

    private function draftLabelMessages(): array
    {
        return [
            'recipient_first_name.required' => 'Recipient first name is required.',
            'recipient_first_name.max' => 'Recipient first name may not be longer than 100 characters.',
            'recipient_last_name.max' => 'Recipient last name may not be longer than 100 characters.',
            'recipient_street.required' => 'Recipient street address is required.',
            'recipient_street.max' => 'Recipient street address may not be longer than 200 characters.',
            'recipient_street2.max' => 'Recipient address line 2 may not be longer than 160 characters.',
            'recipient_city.required' => 'Recipient city is required.',
            'recipient_city.max' => 'Recipient city may not be longer than 100 characters.',
            'recipient_state.required' => 'Recipient state is required.',
            'recipient_state.regex' => 'Recipient state must be exactly 2 letters, for example CA.',
            'recipient_zip.required' => 'Recipient ZIP code is required.',
            'recipient_zip.regex' => 'Recipient ZIP code must be 5 digits or ZIP+4, for example 94901 or 94901-1234.',
            'recipient_phone.max' => 'Recipient phone may not be longer than 16 characters.',
            'recipient_phone.regex' => 'Recipient phone must contain digits only with an optional leading + (e.g. +18885014999 or 8885014999). Spaces, hyphens, and parentheses are not allowed.',
            'recipient_email.email' => 'Recipient email must be a valid email address.',
            'recipient_email.max' => 'Recipient email may not be longer than 190 characters.',
            'weight_lb.required' => 'Package weight is required.',
            'weight_lb.numeric' => 'Package weight must be a number.',
            'weight_lb.min' => 'Package weight must be at least 0.01 lb.',
            'weight_lb.max' => 'Package weight may not exceed 70 lb.',
            'length_in.required' => 'Package length is required.',
            'length_in.numeric' => 'Package length must be a number.',
            'length_in.min' => 'Package length must be at least 0.1 in.',
            'length_in.max' => 'Package length may not exceed 130 in.',
            'width_in.required' => 'Package width is required.',
            'width_in.numeric' => 'Package width must be a number.',
            'width_in.min' => 'Package width must be at least 0.1 in.',
            'width_in.max' => 'Package width may not exceed 130 in.',
            'height_in.required' => 'Package height is required.',
            'height_in.numeric' => 'Package height must be a number.',
            'height_in.min' => 'Package height must be at least 0.1 in.',
            'height_in.max' => 'Package height may not exceed 130 in.',
            'mail_class.required' => 'Please select a USPS mail class.',
            'mail_class.in' => 'Please select a supported USPS mail class.',
            'mailing_date.required' => 'Shipping date is required.',
            'mailing_date.date_format' => 'Shipping date must be a valid date.',
            'mailing_date.after_or_equal' => 'Shipping date cannot be before today.',
        ];
    }

    private function draftLabelAttributes(): array
    {
        return [
            'recipient_first_name' => 'recipient first name',
            'recipient_last_name' => 'recipient last name',
            'recipient_street' => 'recipient street address',
            'recipient_street2' => 'recipient address line 2',
            'recipient_city' => 'recipient city',
            'recipient_state' => 'recipient state',
            'recipient_zip' => 'recipient ZIP code',
            'recipient_phone' => 'recipient phone',
            'recipient_email' => 'recipient email',
            'weight_lb' => 'package weight',
            'length_in' => 'package length',
            'width_in' => 'package width',
            'height_in' => 'package height',
            'mail_class' => 'USPS mail class',
            'mailing_date' => 'shipping date',
        ];
    }

    private function validateDraftLabelRequest(Request $request): array
    {
        return $request->validate(
            $this->draftLabelRules(),
            $this->draftLabelMessages(),
            $this->draftLabelAttributes()
        );
    }

    private function saveDraftLabelData(ShippingLabel $shipment, array $data): void
    {
        $profile = $this->ensureUspsLabelProfile($shipment);
        if ($profile->status !== 'draft' || !empty($shipment->tracking_number) || !empty($shipment->label_url)) {
            throw new \RuntimeException('Recipient and full package details can only be changed before purchasing the label.');
        }

        $metadata = $profile->label_metadata;

        $profile->fill([
            'recipient_first_name' => $this->plainUspsText($data['recipient_first_name']),
            'recipient_last_name' => $this->plainUspsText($data['recipient_last_name'] ?? ''),
            'recipient_street' => $data['recipient_street'],
            'recipient_street2' => $data['recipient_street2'] ?? null,
            'recipient_city' => $data['recipient_city'],
            'recipient_state' => strtoupper($data['recipient_state']),
            'recipient_zip' => $data['recipient_zip'],
            'recipient_phone' => $data['recipient_phone'] ?? null,
            'recipient_email' => $data['recipient_email'] ?? null,
            'weight_lb' => (float) $data['weight_lb'],
            'length_in' => (float) $data['length_in'],
            'width_in' => (float) $data['width_in'],
            'height_in' => (float) $data['height_in'],
            'processing_category' => 'MACHINABLE',
            'rate_indicator' => 'SP',
            'mailing_date' => $data['mailing_date'],
            'suppress_postage' => 1,
            'label_metadata' => $metadata,
        ]);
        $profile->save();

        $shipment->selected_rate = strtoupper((string) $data['mail_class']);
        $shipment->shipping_name = trim($profile->recipient_first_name . ' ' . $profile->recipient_last_name);
        $shipment->save();
    }

    private function buildUspsLabelPayload(ShippingLabel $shipment, UspsShipmentProfile $profile): array
    {
        if (empty($profile->recipient_street) || empty($profile->recipient_city) || empty($profile->recipient_state) || empty($profile->recipient_zip)) {
            throw new \RuntimeException('A complete recipient address is required before purchasing the label.');
        }
        if (empty($shipment->selected_rate)) {
            throw new \RuntimeException('The USPS mail class is missing for this shipment.');
        }

        $mailingDate = !empty($profile->mailing_date)
            ? Carbon::parse($profile->mailing_date)->format('Y-m-d')
            : now($this->uspsOriginTimezone)->format('Y-m-d');

        $package = [
            'mailClass' => $shipment->selected_rate,
            'rateIndicator' => $profile->rate_indicator ?: 'SP',
            'processingCategory' => $profile->processing_category ?: 'MACHINABLE',
            'weightUOM' => 'lb',
            'weight' => (float) $profile->weight_lb,
            'dimensionsUOM' => 'in',
            'length' => (float) $profile->length_in,
            'width' => (float) $profile->width_in,
            'height' => (float) $profile->height_in,
            'destinationEntryFacilityType' => $profile->destination_entry_facility_type ?: 'NONE',
            'customerReference' => [
                [
                    'referenceNumber' => (string) ($shipment->order_no ?: $this->order_number($shipment->order_id)),
                    'printReferenceNumber' => true,
                ],
            ],
            'mailingDate' => $mailingDate,
            'extraServices' => [],
        ];

        return [
            'imageInfo' => [
                'imageType' => 'PDF',
                'labelType' => '4X6LABEL',
                'suppressPostage' => true,
            ],
            'fromAddress' => $this->uspsSenderAddress(),
            'toAddress' => $this->uspsRecipientFromProfile($profile),
            'packageDescription' => $package,
        ];
    }

    private function buildUspsLabelRatePayload(array $data): array
    {
        if (empty($data['mail_class'])) {
            throw new \RuntimeException('Please select a USPS mail class.');
        }

        $originZip = substr(preg_replace('/\D/', '', (string) config('services.usps.origin_zip', '94901')), 0, 5);
        $destinationZip = substr(preg_replace('/\D/', '', (string) $data['recipient_zip']), 0, 5);

        if (strlen($originZip) !== 5 || strlen($destinationZip) !== 5) {
            throw new \RuntimeException('A valid origin and destination ZIP code is required.');
        }

        $payload = [
            'originZIPCode' => $originZip,
            'destinationZIPCode' => $destinationZip,
            'weight' => round((float) $data['weight_lb'], 4),
            'length' => (float) $data['length_in'],
            'width' => (float) $data['width_in'],
            'height' => (float) $data['height_in'],
            'mailClass' => strtoupper((string) $data['mail_class']),
            'processingCategory' => 'MACHINABLE',
            'destinationEntryFacilityType' => 'NONE',
            'rateIndicator' => 'SP',
            'priceType' => 'COMMERCIAL',
            'mailingDate' => $data['mailing_date'],
        ];

        if (config('services.usps.account_number')) {
            $payload['accountType'] = config('services.usps.account_type', 'EPS');
            $payload['accountNumber'] = config('services.usps.account_number');
        }

        return $payload;
    }

    // ==================== LABEL MANAGER PAGES & ENDPOINTS ====================

    public function quoteLabelPostage(Request $request, $id)
    {
        $this->authorizeUspsLabelManagement($request);

        $shipment = ShippingLabel::findOrFail((int) $id);
        $profile = $this->ensureUspsLabelProfile($shipment);

        if ($profile->status !== 'draft' || !empty($shipment->tracking_number) || !empty($shipment->label_url)) {
            return response()->json([
                'success' => false,
                'message' => 'Postage can only be quoted before the USPS label is purchased.',
            ], 422);
        }

        try {
            $data = $this->validateDraftLabelRequest($request);
            $payload = $this->buildUspsLabelRatePayload($data);
            $result = $this->uspsService->getDomesticRates($payload);
            $requestedMailClass = strtoupper((string) $data['mail_class']);
            $rates = $this->formatUspsRates($result, $requestedMailClass);

            if ($rates->isEmpty()) {
                return response()->json([
                    'success' => false,
                    'message' => 'No USPS postage rate is available for these label details.',
                ], 422);
            }

            $rate = $rates->first(function ($item) use ($requestedMailClass) {
                return strtoupper((string) ($item['mailClass'] ?? '')) === $requestedMailClass;
            }) ?: $rates->first();

            return response()->json([
                'success' => true,
                'estimated_postage' => round((float) $rate['amount'], 2),
                'currency' => $rate['currency'] ?? 'USD',
                'service' => $rate['service'] ?? $requestedMailClass,
                'mail_class' => $rate['mailClass'] ?? $requestedMailClass,
                'estimated_days' => $rate['estimated_days'] ?? null,
            ]);
        } catch (ValidationException $e) {
            $errors = $e->errors();
            $field = null;
            $message = 'Please check the label details and try again.';

            foreach ($errors as $errorField => $fieldErrors) {
                $field = $errorField;
                if (!empty($fieldErrors[0])) {
                    $message = $fieldErrors[0];
                }
                break;
            }

            return response()->json([
                'success' => false,
                'message' => $message,
                'field' => $field,
                'errors' => $errors,
            ], 422);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    private function purchaseUspsLabelByShipmentId(int $id): array
    {
        $shipment = ShippingLabel::findOrFail($id);
        $initialProfile = $this->ensureUspsLabelProfile($shipment);

        $payload = $this->buildUspsLabelPayload($shipment, $initialProfile);
        $uuid = (string) Str::uuid();

        DB::transaction(function () use ($shipment, $uuid) {
            $profile = $this->ensureUspsLabelProfile($shipment, true);
            $freshShipment = ShippingLabel::query()
                ->whereKey($shipment->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($profile->status !== 'draft' || !empty($freshShipment->tracking_number) || !empty($freshShipment->label_url)) {
                throw new \RuntimeException('A label already exists or a previous label purchase requires review.');
            }

            UspsLabelAttempt::create([
                'shipping_label_id' => $shipment->id,
                'request_uuid' => $uuid,
                'label_type' => 'outbound',
                'state' => 'submitting',
            ]);

            $profile->fill([
                'status' => 'creating',
                'usps_label_request_uuid' => $uuid,
                'suppress_postage' => 1,
            ]);
            $profile->save();
        });

        $profile = UspsShipmentProfile::query()
            ->where('shipping_label_id', $shipment->id)
            ->firstOrFail();

        try {
            $created = $this->uspsService->createDomesticLabel($payload, $uuid);

            if (empty($created['success'])) {
                $attempt = UspsLabelAttempt::query()->where('request_uuid', $uuid)->first();
                if ($attempt) {
                    $attempt->fill([
                        'state' => 'failed',
                        'error_code' => isset($created['httpStatus']) ? (string) $created['httpStatus'] : null,
                        'error_message' => mb_substr($created['message'] ?? 'USPS rejected label creation.', 0, 400),
                    ]);
                    $attempt->save();
                }

                $profile->fill([
                    'status' => 'draft',
                    'usps_label_request_uuid' => null,
                ]);
                $profile->save();

                return [
                    'success' => false,
                    'message' => $created['message'] ?? 'USPS rejected label creation.',
                ];
            }

            if (empty($created['trackingNumber']) || empty($created['labelPath'])) {
                throw new \RuntimeException('USPS may have created postage but the local tracking/PDF result is incomplete. Do not retry until you verify the USPS account.');
            }

            DB::transaction(function () use ($shipment, $created, $uuid) {
                $fresh = ShippingLabel::query()->whereKey($shipment->id)->lockForUpdate()->firstOrFail();
                $lockedProfile = UspsShipmentProfile::query()->where('shipping_label_id', $shipment->id)->lockForUpdate()->firstOrFail();

                $fresh->tracking_object_id = $created['trackingNumber'];
                $fresh->tracking_number = $created['trackingNumber'];
                $fresh->tracking_url = 'https://tools.usps.com/go/TrackConfirmAction?tLabels=' . urlencode($created['trackingNumber']);
                $fresh->label_url = route('usps.label.view', ['id' => $shipment->id]);
                if (isset($created['postage']) && is_numeric($created['postage'])) {
                    $fresh->rate = round((float) $created['postage'], 2);
                }
                $fresh->save();

                $metadata = $this->mergeLocalContainersIntoMetadata(
                    $lockedProfile,
                    $this->profileContainers($lockedProfile),
                    isset($created['labelMetadata']) && is_array($created['labelMetadata']) ? $created['labelMetadata'] : []
                );

                $lockedProfile->fill([
                    'status' => 'created',
                    'label_path' => $created['labelPath'],
                    'actual_postage' => isset($created['postage']) && is_numeric($created['postage']) ? $created['postage'] : null,
                    'label_metadata' => $metadata,
                    'label_created_at' => now(),
                    'reprint_count' => 0,
                    'refund_dispute_id' => null,
                    'refund_status' => null,
                ]);
                $lockedProfile->save();

                $attempt = UspsLabelAttempt::query()->where('request_uuid', $uuid)->lockForUpdate()->first();
                if ($attempt) {
                    $attempt->fill([
                        'state' => 'succeeded',
                        'tracking_number' => $created['trackingNumber'],
                    ]);
                    $attempt->save();
                }
            });

            return ['success' => true, 'message' => 'USPS label created and PDF saved successfully.'];
        } catch (\Throwable $e) {
            $profile = UspsShipmentProfile::query()->where('shipping_label_id', $shipment->id)->first();
            if ($profile) {
                $profile->status = 'review_required';
                $profile->save();
            }

            $attempt = UspsLabelAttempt::query()->where('request_uuid', $uuid)->first();
            if ($attempt) {
                $attempt->fill([
                    'state' => 'review_required',
                    'error_message' => mb_substr($e->getMessage(), 0, 400),
                ]);
                $attempt->save();
            }

            Log::error('USPS label purchase result uncertain', [
                'shipping_label_id' => $shipment->id,
                'request_uuid' => $uuid,
                'message' => $e->getMessage(),
            ]);

            return [
                'success' => false,
                'uncertain' => true,
                'message' => 'The USPS label result could not be confirmed. Do NOT retry this shipment until you verify that USPS did not create postage. ' . $e->getMessage(),
            ];
        }
    }

    private function buildUspsLabelManagerPageRecord(ShippingLabel $shipment): array
    {
        $profile = $this->ensureUspsLabelProfile($shipment);
        $containers = $this->profileContainers($profile);

        $legacyLabelUrl = null;
        if (
            empty($profile->label_path) &&
            !empty($shipment->label_url) &&
            $shipment->label_url !== $shipment->tracking_url &&
            strpos((string) $shipment->label_url, 'tools.usps.com') === false
        ) {
            $legacyLabelUrl = $shipment->label_url;
        }

        $today = now($this->uspsOriginTimezone)->format('Y-m-d');
        $mailingDate = !empty($profile->mailing_date)
            ? Carbon::parse($profile->mailing_date)->format('Y-m-d')
            : $today;

        if ($profile->status === 'draft' && $mailingDate < $today) {
            $mailingDate = $today;
        }

        $trackingUrl = $shipment->tracking_url;
        if (empty($trackingUrl) && !empty($shipment->tracking_number)) {
            $trackingUrl = 'https://tools.usps.com/go/TrackConfirmAction?tLabels=' . urlencode($shipment->tracking_number);
        }

        $reviewUuid = $this->reviewRequiredRequestUuid($profile, $shipment->id);

        return [
            'shipment' => $shipment,
            'profile' => $profile,
            'containers' => $containers,
            'containers_text' => implode(', ', $containers),
            'mailing_date' => $mailingDate,
            'min_mailing_date' => $today,
            'legacy_label_url' => $legacyLabelUrl,
            'tracking_url' => $trackingUrl,
            'review_request_uuid' => $reviewUuid,
            'can_review_recover' => in_array($profile->status, ['review_required', 'creating'], true) && !empty($reviewUuid),
            'can_review_cancel_refund' => in_array($profile->status, ['review_required', 'creating'], true) && !empty($reviewUuid),
            'can_edit_recipient' => $profile->status === 'draft' && empty($shipment->tracking_number) && empty($shipment->label_url),
            'can_edit_package' => $profile->status === 'created' && !empty($shipment->tracking_number) && (int) $profile->suppress_postage === 1,
            'can_reprint' => $profile->status === 'created' && !empty($shipment->tracking_number) && (int) $profile->reprint_count < 3,
            'can_cancel_refund' => in_array($profile->status, ['created', 'edit_review'], true) && !empty($shipment->tracking_number),
            'can_replace' => in_array($profile->status, ['canceled', 'refund_requested'], true),
            'has_saved_pdf' => !empty($profile->label_path),
        ];
    }

    private function renderUspsLabelManagerPage(Request $request, array $shipmentIds, bool $bulkMode)
    {
        $this->authorizeUspsLabelManagement($request);

        $shipmentIds = array_values(array_unique(array_map('intval', $shipmentIds)));
        if (empty($shipmentIds)) {
            return redirect()->route('shipping_labels.index')->with('error', 'Select at least one shipment.');
        }

        $shipments = ShippingLabel::with('order.userDetails')
            ->whereIn('id', $shipmentIds)
            ->get()
            ->keyBy('id');

        $records = collect();
        foreach ($shipmentIds as $shipmentId) {
            if (!$shipments->has($shipmentId)) {
                continue;
            }
            $records->push($this->buildUspsLabelManagerPageRecord($shipments->get($shipmentId)));
        }

        if ($records->isEmpty()) {
            return redirect()->route('shipping_labels.index')->with('error', 'No USPS shipment records were found.');
        }

        return view('pages.shipping_labels.label_manager', [
            'records' => $records,
            'bulkMode' => $bulkMode,
            'shipmentIds' => $records->map(fn ($record) => (int) $record['shipment']->id)->values()->all(),
            'draftShipmentIds' => $records
                ->filter(fn ($record) => $record['profile']->status === 'draft')
                ->map(fn ($record) => (int) $record['shipment']->id)
                ->values()
                ->all(),
        ]);
    }

    public function labelManagerPage(Request $request, $id)
    {
        return $this->renderUspsLabelManagerPage($request, [(int) $id], false);
    }

    public function bulkLabelManagerPage(Request $request)
    {
        $this->authorizeUspsLabelManagement($request);

        $shipmentIds = collect(explode(',', (string) $request->query('ids', '')))
            ->map(fn ($id) => (int) trim($id))
            ->filter(fn ($id) => $id > 0)
            ->unique()
            ->take(25)
            ->values()
            ->all();

        if (empty($shipmentIds)) {
            return redirect()->route('shipping_labels.index')->with('error', 'Please select at least one shipment.');
        }

        $existingIds = ShippingLabel::query()
            ->whereIn('id', $shipmentIds)
            ->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->all();

        $shipmentIds = array_values(array_filter(
            $shipmentIds,
            fn ($id) => in_array((int) $id, $existingIds, true)
        ));

        if (empty($shipmentIds)) {
            return redirect()->route('shipping_labels.index')->with('error', 'No selected shipment records were found.');
        }

        return $this->renderUspsLabelManagerPage($request, $shipmentIds, true);
    }

    public function labelManagerData(Request $request, $id)
    {
        $this->authorizeUspsLabelManagement($request);

        $shipment = ShippingLabel::findOrFail((int) $id);
        $record = $this->buildUspsLabelManagerPageRecord($shipment);
        $profile = $record['profile'];

        return response()->json([
            'id' => $shipment->id,
            'order_id' => $shipment->order_id,
            'shipment_id' => $shipment->shipment_id,
            'order_no' => $shipment->order_no ?: $this->order_number($shipment->order_id),
            'shipping_name' => $shipment->shipping_name,
            'service' => $shipment->service,
            'selected_rate' => $shipment->selected_rate,
            'quoted_rate' => $shipment->rate,
            'status' => $profile->status,
            'recipient_first_name' => $this->plainUspsText($profile->recipient_first_name),
            'recipient_last_name' => $this->plainUspsText($profile->recipient_last_name),
            'recipient_street' => $profile->recipient_street,
            'recipient_street2' => $profile->recipient_street2,
            'recipient_city' => $profile->recipient_city,
            'recipient_state' => $profile->recipient_state,
            'recipient_zip' => $profile->recipient_zip,
            'recipient_phone' => $profile->recipient_phone,
            'recipient_email' => $profile->recipient_email,
            'weight_lb' => $profile->weight_lb,
            'length_in' => $profile->length_in,
            'width_in' => $profile->width_in,
            'height_in' => $profile->height_in,
            'processing_category' => $profile->processing_category,
            'rate_indicator' => $profile->rate_indicator,
            'mailing_date' => $record['mailing_date'],
            'min_mailing_date' => $record['min_mailing_date'],
            'containers' => $record['containers'],
            'actual_postage' => $profile->actual_postage,
            'label_created_at' => $profile->label_created_at,
            'reprint_count' => (int) $profile->reprint_count,
            'refund_status' => $profile->refund_status,
            'refund_dispute_id' => $profile->refund_dispute_id,
            'has_saved_pdf' => $record['has_saved_pdf'],
            'review_request_uuid' => $record['review_request_uuid'],
            'can_review_recover' => $record['can_review_recover'],
            'can_review_cancel_refund' => $record['can_review_cancel_refund'],
            'legacy_label_url' => $record['legacy_label_url'],
            'can_edit_recipient' => $record['can_edit_recipient'],
            'can_edit_package' => $record['can_edit_package'],
            'can_reprint' => $record['can_reprint'],
            'can_cancel_refund' => $record['can_cancel_refund'],
            'can_replace' => $record['can_replace'],
            'urls' => [
                'save_draft' => route('usps.label.save-draft', ['id' => $shipment->id]),
                'create' => route('usps.create_label'),
                'view' => route('usps.label.view', ['id' => $shipment->id]),
                'download' => route('usps.label.download', ['id' => $shipment->id]),
                'print' => route('usps.label.print', ['id' => $shipment->id]),
                'edit' => route('usps.label.edit', ['id' => $shipment->id]),
                'reprint' => route('usps.label.reprint', ['id' => $shipment->id]),
                'cancel_refund' => route('usps.label.cancel-refund', ['id' => $shipment->id]),
                'replace' => route('usps.label.replace', ['id' => $shipment->id]),
                'review_recover' => route('usps.label.review-recover', ['id' => $shipment->id]),
                'review_cancel_refund' => route('usps.label.review-cancel-refund', ['id' => $shipment->id]),
            ],
        ]);
    }

    public function saveDraftLabel(Request $request, $id)
    {
        $this->authorizeUspsLabelManagement($request);
        $shipment = ShippingLabel::findOrFail((int) $id);
        $data = $this->validateDraftLabelRequest($request);

        try {
            $this->saveDraftLabelData($shipment, $data);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'USPS label draft saved.',
                    'shipment_id' => (int) $shipment->id,
                ]);
            }

            return back()->with('success', 'USPS label recipient and package details saved.');
        } catch (\Throwable $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage(),
                ], 500);
            }

            return back()->with('error', $e->getMessage());
        }
    }

    public function createLabel(Request $request)
    {
        $this->authorizeUspsLabelManagement($request);

        $shipmentId = $request->input('shipment_id');
        if (empty($shipmentId)) {
            return back()->with('error', 'Shipment ID is missing.');
        }

        $shipment = ShippingLabel::where('shipment_id', $shipmentId)->first();
        if (!$shipment) {
            return back()->with('error', 'Shipment record not found.');
        }

        try {
            $this->ensureUspsLabelProfile($shipment);

            if ($request->has('recipient_first_name')) {
                $data = $this->validateDraftLabelRequest($request);
                $this->saveDraftLabelData($shipment, $data);
            }

            $result = $this->purchaseUspsLabelByShipmentId($shipment->id);
            if (!empty($result['success'])) {
                OrderFacade::fullfillOrder($shipment->order_id);
                    $shipment->update(['is_shipped' => 1]);

                    try {
                        app_Notify()->sendNotification('key_order_fulfilled', [
                            '{order_no}'     => str_pad((string) $shipment->order_id, 4, '0', STR_PAD_LEFT),
                            '{fulfilled_by}' => auth()->user()->name ?? 'Staff',
                        ], [
                            'order_id'          => (int) $shipment->order_id,
                            'shipping_label_id' => $shipment->id,
                            'actor_user_id'     => auth()->id(),
                            'category'          => 'shipping',
                            'action_url'        => route('shipping_labels.index'),
                        ]);
                    } catch (\Throwable $e) {
                        Log::error('Failed to send shipment fulfilled notification: ' . $e->getMessage());
                    }
                return back()->with('success', $result['message']);
            }

            return back()->with(!empty($result['uncertain']) ? 'warning' : 'error', $result['message']);
        } catch (ValidationException $e) {
            throw $e;
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function viewLabel(Request $request, $id)
    {
        $this->authorizeUspsLabelManagement($request);

        return $this->serveSavedLabel((int) $id, false);
    }

    public function downloadLabel(Request $request, $id)
    {
        $this->authorizeUspsLabelManagement($request);

        return $this->serveSavedLabel((int) $id, true);
    }

    public function printLabel(Request $request, $id)
    {
        $this->authorizeUspsLabelManagement($request);

        return $this->serveSavedLabel((int) $id, false);
    }

    private function serveSavedLabel(int $id, bool $download)
    {
        $shipment = ShippingLabel::findOrFail($id);
        $profile = $this->ensureUspsLabelProfile($shipment);
        $path = $profile->label_path;

        if (empty($path)) {
            if (
                !empty($shipment->label_url) &&
                $shipment->label_url !== $shipment->tracking_url &&
                strpos((string) $shipment->label_url, 'tools.usps.com') === false &&
                strpos((string) $shipment->label_url, '/usps/labels/' . $shipment->id . '/view') === false
            ) {
                return redirect()->away($shipment->label_url);
            }
            abort(404, 'No saved USPS label PDF was found.');
        }

        if (strpos((string) $path, 'usps-labels/') !== 0 || !Storage::disk('local')->exists($path)) {
            abort(404, 'The saved USPS label PDF is unavailable.');
        }

        $absolute = Storage::disk('local')->path($path);
        $orderRef = $shipment->order_no ?: $this->order_number($shipment->order_id);
        $filename = 'USPS-' . preg_replace('/[^A-Za-z0-9_-]/', '', (string) $orderRef) . '.pdf';

        if ($download) {
            return response()->download($absolute, $filename, ['Content-Type' => 'application/pdf']);
        }

        return response()->file($absolute, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . $filename . '"',
        ]);
    }

    public function editPurchasedLabel(Request $request, $id)
    {
        $this->authorizeUspsLabelManagement($request);
        $shipment = ShippingLabel::findOrFail((int) $id);
        $profile = $this->ensureUspsLabelProfile($shipment);

        if ($profile->status !== 'created' || empty($shipment->tracking_number) || (int) $profile->suppress_postage !== 1) {
            return back()->with('error', 'This label is not eligible for USPS package-attribute editing.');
        }

        $data = $request->validate([
            'weight_lb' => 'required|numeric|min:0.01|max:70',
            'length_in' => 'required|numeric|min:0.1|max:130',
            'width_in' => 'required|numeric|min:0.1|max:130',
            'height_in' => 'required|numeric|min:0.1|max:130',
        ]);

        $changes = [];
        $numberMap = [
            'weight_lb' => 'weight',
            'length_in' => 'length',
            'width_in' => 'width',
            'height_in' => 'height',
        ];
        foreach ($numberMap as $dbField => $apiField) {
            if (abs((float) $data[$dbField] - (float) $profile->{$dbField}) > 0.00001) {
                $changes[$apiField] = (float) $data[$dbField];
            }
        }

        if (empty($changes)) {
            return back()->with('warning', 'No USPS label package changes were submitted.');
        }

        try {
            $result = $this->uspsService->editDomesticLabel($shipment->tracking_number, $changes);

            $profile->fill([
                'weight_lb' => (float) $data['weight_lb'],
                'length_in' => (float) $data['length_in'],
                'width_in' => (float) $data['width_in'],
                'height_in' => (float) $data['height_in'],
                'actual_postage' => isset($result['postage']) && is_numeric($result['postage']) ? $result['postage'] : $profile->actual_postage,
                'status' => 'created',
            ]);
            $profile->save();

            if (isset($result['postage']) && is_numeric($result['postage'])) {
                $shipment->rate = round((float) $result['postage'], 2);
                $shipment->save();
            }

            return back()->with('success', 'USPS accepted the label package edits. The existing label image remains valid for eligible edits.');
        } catch (\Throwable $e) {
            $profile->status = 'edit_review';
            $profile->save();

            return back()->with('error', 'USPS label edit could not be confirmed: ' . $e->getMessage());
        }
    }

    public function recoverReviewRequiredLabel(Request $request, $id)
    {
        $this->authorizeUspsLabelManagement($request);

        $shipment = ShippingLabel::findOrFail((int) $id);
        $profile = $this->ensureUspsLabelProfile($shipment);

        if (!in_array($profile->status, ['review_required', 'creating'], true)) {
            return back()->with('warning', 'This shipment is not currently waiting for USPS transaction review.');
        }

        if (!empty($shipment->tracking_number) || !empty($profile->label_path)) {
            return back()->with('warning', 'A tracking number or saved label already exists for this shipment.');
        }

        $requestUuid = $this->reviewRequiredRequestUuid($profile, $shipment->id);
        if (empty($requestUuid)) {
            return back()->with('error', 'The original USPS request UUID is missing. The transaction cannot be recovered automatically.');
        }

        try {
            $result = $this->uspsService->reprintDomesticLabelByIdempotencyKey($requestUuid, true);

            if (empty($result['trackingNumber']) || empty($result['labelPath'])) {
                throw new \RuntimeException('USPS responded to the recovery request but did not return a complete tracking number and PDF.');
            }

            DB::transaction(function () use ($shipment, $requestUuid, $result) {
                $freshShipment = ShippingLabel::query()->whereKey($shipment->id)->lockForUpdate()->firstOrFail();
                $lockedProfile = UspsShipmentProfile::query()->where('shipping_label_id', $shipment->id)->lockForUpdate()->firstOrFail();

                if (!empty($freshShipment->tracking_number) || !empty($lockedProfile->label_path)) {
                    throw new \RuntimeException('This label was already recovered or created by another request.');
                }

                $freshShipment->tracking_object_id = $result['trackingNumber'];
                $freshShipment->tracking_number = $result['trackingNumber'];
                $freshShipment->tracking_url = 'https://tools.usps.com/go/TrackConfirmAction?tLabels=' . urlencode($result['trackingNumber']);
                $freshShipment->label_url = route('usps.label.view', ['id' => $shipment->id]);
                if (isset($result['postage']) && is_numeric($result['postage'])) {
                    $freshShipment->rate = round((float) $result['postage'], 2);
                }
                $freshShipment->save();

                $metadata = $this->mergeLocalContainersIntoMetadata(
                    $lockedProfile,
                    $this->profileContainers($lockedProfile),
                    isset($result['labelMetadata']) && is_array($result['labelMetadata']) ? $result['labelMetadata'] : []
                );

                $lockedProfile->fill([
                    'status' => 'created',
                    'usps_label_request_uuid' => $requestUuid,
                    'label_path' => $result['labelPath'],
                    'actual_postage' => isset($result['postage']) && is_numeric($result['postage']) ? $result['postage'] : $lockedProfile->actual_postage,
                    'label_metadata' => $metadata,
                    'label_created_at' => $lockedProfile->label_created_at ?: now(),
                    'reprint_count' => ((int) $lockedProfile->reprint_count) + 1,
                ]);
                $lockedProfile->save();

                $attempt = UspsLabelAttempt::query()
                    ->where('shipping_label_id', $shipment->id)
                    ->where('request_uuid', $requestUuid)
                    ->lockForUpdate()
                    ->orderByDesc('id')
                    ->first();

                if ($attempt) {
                    $attempt->fill([
                        'state' => 'succeeded',
                        'tracking_number' => $result['trackingNumber'],
                        'error_code' => null,
                        'error_message' => null,
                    ]);
                    $attempt->save();
                }
            });

            return back()->with('success', 'USPS transaction verified. The existing USPS label was recovered successfully; no second label was purchased.');
        } catch (\Throwable $e) {
            $profile = UspsShipmentProfile::query()->where('shipping_label_id', $shipment->id)->first();
            if ($profile) {
                $profile->status = 'review_required';
                $profile->save();
            }

            $attempt = UspsLabelAttempt::query()
                ->where('shipping_label_id', $shipment->id)
                ->where('request_uuid', $requestUuid)
                ->orderByDesc('id')
                ->first();
            if ($attempt) {
                $attempt->error_message = mb_substr($e->getMessage(), 0, 400);
                $attempt->save();
            }

            Log::warning('USPS review-required recovery failed', [
                'shipping_label_id' => $shipment->id,
                'request_uuid' => $requestUuid,
                'message' => $e->getMessage(),
            ]);

            return back()->with('error', 'USPS could not recover the original label. The shipment remains REVIEW REQUIRED and was not recreated. ' . $e->getMessage());
        }
    }

    public function cancelReviewRequiredLabel(Request $request, $id)
    {
        $this->authorizeUspsLabelManagement($request);

        $shipment = ShippingLabel::findOrFail((int) $id);
        $profile = $this->ensureUspsLabelProfile($shipment);

        if (!in_array($profile->status, ['review_required', 'creating'], true)) {
            return back()->with('warning', 'This shipment is not currently waiting for USPS transaction review.');
        }

        if (!empty($shipment->tracking_number)) {
            return back()->with('warning', 'A tracking number already exists. Use the normal Cancel / Refund action instead.');
        }

        $requestUuid = $this->reviewRequiredRequestUuid($profile, $shipment->id);
        if (empty($requestUuid)) {
            return back()->with('error', 'The original USPS request UUID is missing. USPS cancellation/refund cannot be submitted automatically.');
        }

        try {
            $reply = $this->uspsService->cancelOrRefundLabelByIdempotencyKey($requestUuid);
            $uspsStatus = strtoupper((string) ($reply['status'] ?? ''));
            $disputeId = isset($reply['disputeId']) ? (string) $reply['disputeId'] : null;
            $isCanceled = $uspsStatus === 'CANCELED';

            $profile->fill([
                'status' => $isCanceled ? 'canceled' : 'refund_requested',
                'refund_status' => $uspsStatus !== '' ? $uspsStatus : ($disputeId ? 'REFUND_REQUESTED' : 'USPS_ACKNOWLEDGED'),
                'refund_dispute_id' => $disputeId,
            ]);
            $profile->save();

            return back()->with(
                'success',
                $isCanceled
                    ? 'USPS confirmed the uncertain original label was canceled. You can now Prepare Replacement and create a new label safely.'
                    : 'USPS accepted the cancellation/refund request for the uncertain original label. Dispute ID: ' . ($disputeId ?: 'not returned') . '. You can use Prepare Replacement when appropriate.'
            );
        } catch (\Throwable $e) {
            $profile->status = 'review_required';
            $profile->save();

            return back()->with('error', 'USPS did not confirm cancellation/refund of the uncertain original request. The shipment remains REVIEW REQUIRED. ' . $e->getMessage());
        }
    }

    public function reprintLabel(Request $request, $id)
    {
        $this->authorizeUspsLabelManagement($request);
        $shipment = ShippingLabel::findOrFail((int) $id);
        $profile = $this->ensureUspsLabelProfile($shipment);

        if ($profile->status !== 'created' || empty($shipment->tracking_number)) {
            return back()->with('error', 'No active USPS label is available for API reprint.');
        }
        if ((int) $profile->reprint_count >= 3) {
            return back()->with('error', 'USPS allows a maximum of 3 API reprints. Use the saved PDF instead.');
        }
        if (!empty($profile->mailing_date) && now($this->uspsOriginTimezone)->startOfDay()->gt(Carbon::parse($profile->mailing_date)->startOfDay())) {
            return back()->with('error', 'USPS API reprint is no longer available after the mailing date. Use the saved PDF instead.');
        }

        try {
            $result = $this->uspsService->reprintDomesticLabel($shipment->tracking_number);
            $profile->label_path = $result['labelPath'];
            $profile->reprint_count = ((int) $profile->reprint_count) + 1;
            $profile->save();

            return back()->with('success', 'USPS label reprinted and the saved PDF was refreshed.');
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function cancelOrRefundLabel(Request $request, $id)
    {
        $this->authorizeUspsLabelManagement($request);
        $shipment = ShippingLabel::findOrFail((int) $id);
        $profile = $this->ensureUspsLabelProfile($shipment);

        if (!in_array($profile->status, ['created', 'edit_review'], true) || empty($shipment->tracking_number)) {
            return back()->with('error', 'No active USPS label is available to cancel or request a refund.');
        }

        try {
            $reply = $this->uspsService->cancelOrRefundLabel($shipment->tracking_number);
            $uspsStatus = strtoupper((string) ($reply['status'] ?? ''));
            $disputeId = isset($reply['disputeId']) ? (string) $reply['disputeId'] : null;

            $isCanceled = $uspsStatus === 'CANCELED';
            $status = $isCanceled ? 'canceled' : 'refund_requested';
            $refundStatus = $uspsStatus !== '' ? $uspsStatus : ($disputeId ? 'REFUND_REQUESTED' : 'USPS_ACKNOWLEDGED');

            $profile->fill([
                'status' => $status,
                'refund_status' => $refundStatus,
                'refund_dispute_id' => $disputeId,
            ]);
            $profile->save();

            return back()->with('success', $isCanceled
                ? 'USPS canceled the unused label.'
                : 'USPS accepted the refund request. Dispute ID: ' . ($disputeId ?: 'not returned'));
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function prepareReplacementLabel(Request $request, $id)
    {
        $this->authorizeUspsLabelManagement($request);
        $shipment = ShippingLabel::findOrFail((int) $id);
        $profile = $this->ensureUspsLabelProfile($shipment);

        if (!in_array($profile->status, ['canceled', 'refund_requested'], true)) {
            return back()->with('error', 'The existing label must be canceled or have a refund request submitted before creating a replacement.');
        }

        $metadata = $this->profileMetadata($profile);
        if (!isset($metadata['_local']) || !is_array($metadata['_local'])) {
            $metadata['_local'] = [];
        }
        if (!isset($metadata['_local']['previous_labels']) || !is_array($metadata['_local']['previous_labels'])) {
            $metadata['_local']['previous_labels'] = [];
        }
        $metadata['_local']['previous_labels'][] = [
            'tracking_number' => $shipment->tracking_number,
            'label_path' => $profile->label_path,
            'actual_postage' => $profile->actual_postage,
            'refund_status' => $profile->refund_status,
            'refund_dispute_id' => $profile->refund_dispute_id,
            'replaced_at' => now()->toDateTimeString(),
        ];

        DB::transaction(function () use ($shipment, $metadata) {
            $shipment->tracking_object_id = null;
            $shipment->tracking_number = null;
            $shipment->tracking_url = null;
            $shipment->label_url = null;
            $shipment->save();

            $lockedProfile = UspsShipmentProfile::query()
                ->where('shipping_label_id', $shipment->id)
                ->lockForUpdate()
                ->firstOrFail();

            $lockedProfile->fill([
                'status' => 'draft',
                'suppress_postage' => 1,
                'usps_label_request_uuid' => null,
                'label_path' => null,
                'actual_postage' => null,
                'label_metadata' => $metadata,
                'label_created_at' => null,
                'reprint_count' => 0,
                'refund_dispute_id' => null,
                'refund_status' => null,
                'mailing_date' => now($this->uspsOriginTimezone)->format('Y-m-d'),
            ]);
            $lockedProfile->save();
        });

        return back()->with('success', 'Replacement label draft prepared. Edit the recipient/package if needed, then create the new label.');
    }

    public function bulkCreateLabels(Request $request)
    {
        $this->authorizeUspsLabelManagement($request);

        $data = $request->validate([
            'shipment_ids' => 'required|array|min:1|max:25',
            'shipment_ids.*' => 'required|integer|distinct|exists:shipping_labels,id',
            'precheck_errors' => 'nullable|array|max:25',
            'precheck_errors.*' => 'nullable|string|max:1500',
        ]);

        $success = 0;
        $failed = [];

        if (!empty($data['precheck_errors'])) {
            foreach ($data['precheck_errors'] as $precheckError) {
                $precheckError = trim((string) $precheckError);
                if ($precheckError !== '') {
                    $failed[] = $precheckError;
                }
            }
        }

        foreach ($data['shipment_ids'] as $id) {
            $shipment = ShippingLabel::find((int) $id);
            $label = $shipment
                ? 'Order #' . ($shipment->order_no ?: $this->order_number($shipment->order_id))
                : 'Shipment #' . (int) $id;

            try {
                $result = $this->purchaseUspsLabelByShipmentId((int) $id);

                if (!empty($result['success'])) {
                    $success++;
                    continue;
                }

                $failed[] = $label . ': ' . (!empty($result['message']) ? $result['message'] : 'USPS label was not created.');
            } catch (\Throwable $e) {
                $failed[] = $label . ': ' . $e->getMessage();
            }
        }

        return back()->with('usps_bulk_result', [
            'created' => $success,
            'failed' => count($failed),
            'errors' => $failed,
        ]);
    }

    public function bulkDownloadLabels(Request $request)
    {
        $this->authorizeUspsLabelManagement($request);

        $data = $request->validate([
            'shipment_ids' => 'required|array|min:1|max:100',
            'shipment_ids.*' => 'required|integer|distinct|exists:shipping_labels,id',
        ]);

        if (!class_exists('ZipArchive')) {
            return back()->with('error', 'PHP ZipArchive extension is required for bulk label ZIP download.');
        }

        $profiles = UspsShipmentProfile::with('shippingLabel')
            ->whereIn('shipping_label_id', $data['shipment_ids'])
            ->whereNotNull('label_path')
            ->get()
            ->keyBy('shipping_label_id');

        if ($profiles->isEmpty()) {
            return back()->with('error', 'No saved label PDFs were found for the selected shipments.');
        }

        $tmpDir = storage_path('app/usps-label-bulk');
        if (!is_dir($tmpDir)) {
            @mkdir($tmpDir, 0775, true);
        }

        $zipPath = $tmpDir . '/usps-labels-' . date('Ymd-His') . '.zip';
        $zip = new \ZipArchive();

        if ($zip->open($zipPath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) !== true) {
            return back()->with('error', 'Unable to create the USPS label ZIP file.');
        }

        $added = 0;
        foreach ($data['shipment_ids'] as $shipmentId) {
            $profile = $profiles->get((int) $shipmentId);
            if (!$profile) {
                continue;
            }
            if (strpos((string) $profile->label_path, 'usps-labels/') !== 0 || !Storage::disk('local')->exists($profile->label_path)) {
                continue;
            }

            $shipment = $profile->shippingLabel;
            $orderRef = $shipment
                ? preg_replace('/[^A-Za-z0-9_-]/', '', (string) ($shipment->order_no ?: $this->order_number($shipment->order_id)))
                : (string) $profile->shipping_label_id;

            $name = 'USPS-' . $orderRef . '-' . (int) $profile->shipping_label_id . '.pdf';
            $zip->addFile(Storage::disk('local')->path($profile->label_path), $name);
            $added++;
        }

        $zip->close();

        if ($added === 0) {
            @unlink($zipPath);

            return back()->with('error', 'No valid saved label PDFs were available for ZIP download.');
        }

        return response()
            ->download($zipPath, 'usps-labels-' . date('Ymd-His') . '.zip')
            ->deleteFileAfterSend(true);
    }

    private function findExistingPdfMergeCommand(string $command): ?string
    {
        if (!function_exists('exec')) {
            return null;
        }

        $output = [];
        $status = 1;

        if (DIRECTORY_SEPARATOR === '\\') {
            @exec('where ' . escapeshellarg($command) . ' 2>NUL', $output, $status);
        } else {
            @exec('command -v ' . escapeshellarg($command) . ' 2>/dev/null', $output, $status);
        }

        if ($status !== 0 || empty($output[0])) {
            return null;
        }

        return trim((string) $output[0]);
    }

    private function runPdfMergeCommand(string $command): bool
    {
        if (!function_exists('exec')) {
            return false;
        }

        $output = [];
        $status = 1;
        @exec($command . ' 2>&1', $output, $status);

        return $status === 0;
    }

    private function mergeExistingPdfFiles(array $pdfPaths, string $outputPath): bool
    {
        $pdfPaths = array_values(array_filter($pdfPaths, fn ($path) => is_string($path) && is_file($path)));

        if (empty($pdfPaths)) {
            return false;
        }
        if (count($pdfPaths) === 1) {
            return @copy($pdfPaths[0], $outputPath);
        }

        $pdfunite = $this->findExistingPdfMergeCommand('pdfunite');
        if ($pdfunite !== null) {
            $parts = [escapeshellarg($pdfunite)];
            foreach ($pdfPaths as $path) {
                $parts[] = escapeshellarg($path);
            }
            $parts[] = escapeshellarg($outputPath);
            if ($this->runPdfMergeCommand(implode(' ', $parts)) && is_file($outputPath) && filesize($outputPath) > 0) {
                return true;
            }
        }

        $qpdf = $this->findExistingPdfMergeCommand('qpdf');
        if ($qpdf !== null) {
            $parts = [escapeshellarg($qpdf), '--empty', '--pages'];
            foreach ($pdfPaths as $path) {
                $parts[] = escapeshellarg($path);
                $parts[] = '1-z';
            }
            $parts[] = '--';
            $parts[] = escapeshellarg($outputPath);
            if ($this->runPdfMergeCommand(implode(' ', $parts)) && is_file($outputPath) && filesize($outputPath) > 0) {
                return true;
            }
        }

        $pdftk = $this->findExistingPdfMergeCommand('pdftk');
        if ($pdftk !== null) {
            $parts = [escapeshellarg($pdftk)];
            foreach ($pdfPaths as $path) {
                $parts[] = escapeshellarg($path);
            }
            $parts[] = 'cat';
            $parts[] = 'output';
            $parts[] = escapeshellarg($outputPath);
            if ($this->runPdfMergeCommand(implode(' ', $parts)) && is_file($outputPath) && filesize($outputPath) > 0) {
                return true;
            }
        }

        $mutool = $this->findExistingPdfMergeCommand('mutool');
        if ($mutool !== null) {
            $parts = [escapeshellarg($mutool), 'merge', '-o', escapeshellarg($outputPath)];
            foreach ($pdfPaths as $path) {
                $parts[] = escapeshellarg($path);
            }
            if ($this->runPdfMergeCommand(implode(' ', $parts)) && is_file($outputPath) && filesize($outputPath) > 0) {
                return true;
            }
        }

        foreach (['gswin64c', 'gswin32c', 'gs'] as $ghostscriptCommand) {
            $gs = $this->findExistingPdfMergeCommand($ghostscriptCommand);
            if ($gs === null) {
                continue;
            }

            $parts = [
                escapeshellarg($gs),
                '-dBATCH',
                '-dNOPAUSE',
                '-q',
                '-sDEVICE=pdfwrite',
                '-sOutputFile=' . escapeshellarg($outputPath),
            ];
            foreach ($pdfPaths as $path) {
                $parts[] = escapeshellarg($path);
            }

            if ($this->runPdfMergeCommand(implode(' ', $parts)) && is_file($outputPath) && filesize($outputPath) > 0) {
                return true;
            }
        }

        return false;
    }

    public function bulkPrintLabels(Request $request)
    {
        $this->authorizeUspsLabelManagement($request);

        $data = $request->validate([
            'shipment_ids' => 'required|array|min:1|max:100',
            'shipment_ids.*' => 'required|integer|distinct|exists:shipping_labels,id',
        ]);

        $profiles = UspsShipmentProfile::with('shippingLabel')
            ->whereIn('shipping_label_id', $data['shipment_ids'])
            ->whereNotNull('label_path')
            ->get()
            ->keyBy('shipping_label_id');

        if ($profiles->isEmpty()) {
            return back()->with('error', 'No saved label PDFs were found for the selected shipments.');
        }

        $pdfPaths = [];
        foreach ($data['shipment_ids'] as $shipmentId) {
            $profile = $profiles->get((int) $shipmentId);
            if (!$profile) {
                continue;
            }
            if (strpos((string) $profile->label_path, 'usps-labels/') !== 0 || !Storage::disk('local')->exists($profile->label_path)) {
                continue;
            }
            $pdfPaths[] = Storage::disk('local')->path($profile->label_path);
        }

        if (empty($pdfPaths)) {
            return back()->with('error', 'No valid saved label PDFs were available for the selected shipments.');
        }

        if (count($pdfPaths) === 1) {
            return response()->download($pdfPaths[0], 'usps-label-' . date('Ymd-His') . '.pdf', [
                'Content-Type' => 'application/pdf',
            ]);
        }

        $tmpDir = storage_path('app/usps-label-bulk');
        if (!is_dir($tmpDir)) {
            @mkdir($tmpDir, 0775, true);
        }

        $mergedPath = $tmpDir . '/usps-labels-' . date('Ymd-His') . '-' . uniqid() . '.pdf';

        if ($this->mergeExistingPdfFiles($pdfPaths, $mergedPath)) {
            return response()
                ->download($mergedPath, 'usps-labels-' . date('Ymd-His') . '.pdf', [
                    'Content-Type' => 'application/pdf',
                ])
                ->deleteFileAfterSend(true);
        }

        return back()->with(
            'error',
            'Unable to merge the selected USPS labels into one PDF because no existing PDF merge command is available on this server. ZIP download is still available.'
        );
    }

    // ==================== USPS SHIPPING HISTORY IMPORT ====================

    public function showImportForm(Request $request)
    {
        $this->authorizeUspsLabelManagement($request);

        return view('pages.shipping_labels.import', [
            'previewRows' => null,
            'detectedHeaders' => [],
            'sourceFileName' => null,
        ]);
    }

    private function normalizeUspsImportHeader($value): string
    {
        $value = preg_replace('/^\xEF\xBB\xBF/', '', (string) $value);
        $value = html_entity_decode($value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $value = strtolower(trim($value));
        $value = str_replace(['#', '/', '\\', '-', '_', '.'], ' ', $value);
        $value = preg_replace('/[^a-z0-9 ]+/', ' ', $value);

        return trim((string) preg_replace('/\s+/', ' ', $value));
    }

    private function findUspsImportColumn(array $normalizedMap, array $aliases): ?string
    {
        foreach ($aliases as $alias) {
            $key = $this->normalizeUspsImportHeader($alias);
            if (isset($normalizedMap[$key])) {
                return $normalizedMap[$key];
            }
        }

        return null;
    }

    private function cleanUspsImportCost($value): float
    {
        $value = trim((string) $value);
        if ($value === '') {
            return 0.00;
        }
        $clean = preg_replace('/[^0-9.\-]/', '', $value);

        return is_numeric($clean) ? round((float) $clean, 2) : 0.00;
    }

    private function importedUspsEstimatedDays($serviceType, $existing = null): string
    {
        $service = strtoupper(trim((string) $serviceType));
        if (strpos($service, 'EXPRESS') !== false) {
            return '1-2 Days';
        }
        if (strpos($service, 'PRIORITY') !== false) {
            return '1-3 Days';
        }
        if (strpos($service, 'GROUND') !== false) {
            return '2-5 Days';
        }

        return $existing ?: '1-3 Days';
    }

    private function resolveOrderByReference(string $referenceNumber): ?Order
    {
        $ref = trim($referenceNumber);
        if ($ref === '') {
            return null;
        }

        $cleanRef = ltrim($ref, '#');

        $existingShipment = ShippingLabel::where('order_no', $cleanRef)->first();
        if ($existingShipment && $existingShipment->order) {
            return $existingShipment->order;
        }

        if (ctype_digit($cleanRef)) {
            return Order::find((int) $cleanRef);
        }

        return null;
    }

    public function import(Request $request)
    {
        $this->authorizeUspsLabelManagement($request);

        $request->validate([
            'xlsx_file' => ['required', 'file', 'mimes:xlsx,xls,csv,txt', 'max:20480'],
        ]);

        try {
            $spreadsheet = IOFactory::load($request->file('xlsx_file')->getRealPath());
            $sheet = $spreadsheet->getActiveSheet();
            $rows = $sheet->toArray(null, true, true, true);

            if (empty($rows)) {
                return back()->with('error', 'The uploaded file is empty.');
            }

            $headerRowKey = null;
            $headerRow = null;

            foreach ($rows as $rowKey => $candidateRow) {
                $candidateHeaders = [];
                foreach ($candidateRow as $column => $heading) {
                    $normalized = $this->normalizeUspsImportHeader($heading);
                    if ($normalized !== '') {
                        $candidateHeaders[$normalized] = $column;
                    }
                }

                if ($this->findUspsImportColumn($candidateHeaders, ['Reference Number', 'Reference #', 'Customer Reference Number', 'Reference ID']) !== null) {
                    $headerRowKey = $rowKey;
                    $headerRow = $candidateRow;
                    break;
                }
            }

            if ($headerRowKey === null || !$headerRow) {
                return back()->with('error', 'Could not find the USPS header row. A Reference Number column is required.');
            }

            $normalizedMap = [];
            $detectedHeaders = [];
            foreach ($headerRow as $column => $heading) {
                $heading = trim((string) $heading);
                if ($heading === '') {
                    continue;
                }
                $detectedHeaders[] = $heading;
                $normalizedMap[$this->normalizeUspsImportHeader($heading)] = $column;
            }

            $columns = [
                'reference_number' => $this->findUspsImportColumn($normalizedMap, [
                    'Reference Number', 'Reference #', 'Customer Reference Number', 'Customer Reference', 'Reference ID',
                ]),
                'tracking_number' => $this->findUspsImportColumn($normalizedMap, [
                    'Tracking Number', 'Tracking No', 'Tracking #', 'Label / Tracking Number', 'Label Tracking Number', 'Label Number',
                ]),
                'service_type' => $this->findUspsImportColumn($normalizedMap, ['Service Type', 'Service', 'Mail Class']),
                'cost' => $this->findUspsImportColumn($normalizedMap, ['Cost', 'Postage', 'Amount', 'Label Cost']),
                'date' => $this->findUspsImportColumn($normalizedMap, ['Date', 'Ship Date', 'Shipping Date', 'Label Date']),
            ];

            if ($columns['reference_number'] === null) {
                return back()->with('error', 'Missing Reference Number column.');
            }

            $previewRows = [];
            $previewIndex = 0;

            foreach ($rows as $rowKey => $row) {
                if ($rowKey == $headerRowKey) {
                    continue;
                }

                $referenceNumber = trim((string) ($row[$columns['reference_number']] ?? ''));
                $trackingNumber = $columns['tracking_number'] !== null ? trim((string) ($row[$columns['tracking_number']] ?? '')) : '';
                $serviceType = $columns['service_type'] !== null ? trim((string) ($row[$columns['service_type']] ?? '')) : '';
                $cost = $columns['cost'] !== null ? $this->cleanUspsImportCost($row[$columns['cost']] ?? '') : 0.00;
                $date = $columns['date'] !== null ? $this->parseUspsDate($row[$columns['date']] ?? null) : null;

                if ($referenceNumber === '' && $trackingNumber === '' && $serviceType === '' && (float) $cost == 0.0 && empty($date)) {
                    continue;
                }

                $order = $this->resolveOrderByReference($referenceNumber);
                $shipment = $order ? ShippingLabel::where('order_id', $order->id)->first() : null;
                $profile = ($shipment && Schema::hasTable('usps_shipment_profiles'))
                    ? UspsShipmentProfile::where('shipping_label_id', $shipment->id)->first()
                    : null;

                if ($trackingNumber === '' && $shipment) {
                    $trackingNumber = (string) $shipment->tracking_number;
                }
                if ($serviceType === '' && $shipment) {
                    $serviceType = (string) ($shipment->selected_rate ?: $shipment->service);
                }
                if ((float) $cost == 0.0 && $shipment) {
                    $cost = (float) $shipment->rate;
                }

                $previewRows[] = [
                    'index' => $previewIndex,
                    'source_row' => (int) $rowKey,
                    'reference_number' => $referenceNumber,
                    'tracking_number' => $trackingNumber,
                    'service_type' => $serviceType,
                    'cost' => number_format((float) $cost, 2, '.', ''),
                    'date' => $date,
                    'order_exists' => (bool) $order,
                    'shipment_exists' => (bool) $shipment,
                    'existing_shipment_id' => $shipment ? (int) $shipment->id : null,
                    'existing_label' => $profile && !empty($profile->label_path),
                    'current_status' => $profile ? $profile->status : null,
                ];

                $previewIndex++;
            }

            if (empty($previewRows)) {
                return back()->with('error', 'No importable USPS rows were found in the uploaded file.');
            }

            return view('pages.shipping_labels.import', [
                'previewRows' => $previewRows,
                'detectedHeaders' => $detectedHeaders,
                'sourceFileName' => $request->file('xlsx_file')->getClientOriginalName(),
            ]);
        } catch (\Throwable $e) {
            return back()->with('error', 'Unable to read the import file: ' . $e->getMessage());
        }
    }

    public function saveImportedLabels(Request $request)
    {
        $this->authorizeUspsLabelManagement($request);

        $request->validate([
            'rows' => ['required', 'array', 'min:1'],
            'rows.*.include' => ['nullable'],
            'rows.*.reference_number' => ['nullable', 'string', 'max:100'],
            'rows.*.tracking_number' => ['nullable', 'string', 'max:100'],
            'rows.*.service_type' => ['nullable', 'string', 'max:190'],
            'rows.*.cost' => ['nullable', 'numeric', 'min:0'],
            'rows.*.date' => ['nullable', 'date_format:Y-m-d'],
            'label_files' => ['nullable', 'array'],
            'label_files.*' => ['nullable', 'file', 'mimes:pdf', 'max:20480'],
        ]);

        $this->ensureUspsLabelTables();

        $createdCount = 0;
        $updatedCount = 0;
        $labelCount = 0;
        $skippedCount = 0;
        $errors = [];

        foreach ($request->input('rows', []) as $index => $row) {
            if (empty($row['include'])) {
                $skippedCount++;
                continue;
            }

            $referenceNumber = trim((string) ($row['reference_number'] ?? ''));
            $trackingNumber = trim((string) ($row['tracking_number'] ?? ''));
            $serviceType = trim((string) ($row['service_type'] ?? ''));
            $cost = $this->cleanUspsImportCost($row['cost'] ?? 0);
            $date = $this->parseUspsDate($row['date'] ?? null);

            if ($referenceNumber === '') {
                $errors[] = 'Row ' . ((int) $index + 1) . ': Reference Number is required.';
                continue;
            }
            if ($trackingNumber === '') {
                $errors[] = 'Order ' . $referenceNumber . ': Tracking Number is required.';
                continue;
            }

            $order = $this->resolveOrderByReference($referenceNumber);
            if (!$order) {
                $errors[] = 'Order ' . $referenceNumber . ': Order was not found.';
                continue;
            }

            $labelFile = $request->file('label_files.' . $index);
            $newStoredPath = null;
            $oldStoredPath = null;

            DB::beginTransaction();
            try {
                $shipment = ShippingLabel::where('order_id', $order->id)->lockForUpdate()->first();
                $isNew = !$shipment;
                $orderNo = $this->order_number($order->id);

                if (!$shipment) {
                    $recipient = $this->extractRecipientFromOrder($order);
                    $shipment = new ShippingLabel();
                    $shipment->order_id = $order->id;
                    $shipment->order_no = $orderNo;
                    $shipment->shipping_name = trim($recipient['first_name'] . ' ' . $recipient['last_name']) ?: ($order->userDetails->name ?? 'Customer');
                    $shipment->shipment_id = 'USPS-IMPORT-' . preg_replace('/[^A-Za-z0-9_-]/', '', $orderNo) . '-' . uniqid();
                    $shipment->is_shipping_removed = 0;
                    $shipment->is_shipped = 0;
                }

                $trackingUrl = 'https://tools.usps.com/go/TrackConfirmAction?tLabels=' . urlencode($trackingNumber);

                $shipment->carrier = 'USPS';
                if (empty($shipment->shipment_id)) {
                    $shipment->shipment_id = 'USPS-IMPORT-' . preg_replace('/[^A-Za-z0-9_-]/', '', $orderNo) . '-' . uniqid();
                }
                $shipment->estimated_days = $this->importedUspsEstimatedDays($serviceType, $shipment->estimated_days);
                $shipment->selected_rate = $serviceType;
                $shipment->service = $serviceType;
                $shipment->rate = $cost;
                $shipment->tracking_object_id = $trackingNumber;
                $shipment->tracking_number = $trackingNumber;
                $shipment->tracking_url = $trackingUrl;
                $shipment->save();

                $profile = $this->ensureUspsLabelProfile($shipment, true);
                $oldStoredPath = $profile->label_path;

                if ($labelFile) {
                    $safeRef = preg_replace('/[^A-Za-z0-9_-]/', '', $orderNo);
                    $safeTracking = preg_replace('/[^A-Za-z0-9_-]/', '', $trackingNumber);
                    $filename = 'USPS-' . $safeRef . '-' . $safeTracking . '-' . date('YmdHis') . '.pdf';

                    $newStoredPath = $labelFile->storeAs('usps-labels/imported', $filename, 'local');
                    if (!$newStoredPath) {
                        throw new \RuntimeException('Unable to save the uploaded PDF label.');
                    }

                    $shipment->label_url = route('usps.label.view', ['id' => $shipment->id]);
                    $shipment->save();

                    $profile->status = 'created';
                    $profile->label_path = $newStoredPath;
                    $profile->label_created_at = $date ? Carbon::parse($date)->startOfDay() : now();
                    $profile->suppress_postage = 0;
                    $profile->reprint_count = 0;
                    $labelCount++;
                } elseif (!empty($profile->label_path)) {
                    $shipment->label_url = route('usps.label.view', ['id' => $shipment->id]);
                    $shipment->save();

                    if (in_array($profile->status, ['draft', 'legacy', 'created'], true)) {
                        $profile->status = 'created';
                    }
                } else {
                    if (empty($shipment->label_url)) {
                        $shipment->label_url = $trackingUrl;
                        $shipment->save();
                    }

                    if (in_array($profile->status, ['draft', 'legacy', 'created'], true)) {
                        $profile->status = 'legacy';
                    }
                    $profile->suppress_postage = 0;
                }

                $profile->actual_postage = $cost;
                if ($date) {
                    $profile->mailing_date = $date;
                }

                $metadata = $this->profileMetadata($profile);
                if (!isset($metadata['_local']) || !is_array($metadata['_local'])) {
                    $metadata['_local'] = [];
                }
                $metadata['_local']['imported'] = true;
                $metadata['_local']['imported_at'] = now()->toDateTimeString();
                $metadata['_local']['import_source'] = 'USPS Shipping History';
                $profile->label_metadata = $metadata;
                $profile->save();

                DB::commit();

                if (
                    $newStoredPath &&
                    $oldStoredPath &&
                    $oldStoredPath !== $newStoredPath &&
                    strpos((string) $oldStoredPath, 'usps-labels/') === 0 &&
                    Storage::disk('local')->exists($oldStoredPath)
                ) {
                    Storage::disk('local')->delete($oldStoredPath);
                }

                if ($isNew) {
                    $createdCount++;
                } else {
                    $updatedCount++;
                }
            } catch (\Throwable $e) {
                DB::rollBack();
                if ($newStoredPath && Storage::disk('local')->exists($newStoredPath)) {
                    Storage::disk('local')->delete($newStoredPath);
                }
                $errors[] = 'Order ' . $referenceNumber . ': ' . $e->getMessage();
            }
        }

        $message = $createdCount . ' created, ' . $updatedCount . ' updated, ' . $labelCount . ' PDF label(s) uploaded, ' . $skippedCount . ' skipped.';

        if (!empty($errors)) {
            return redirect()
                ->route('usps.labels.import')
                ->with('warning', $message)
                ->with('import_errors', $errors);
        }

        return redirect()
            ->route('usps.labels.import')
            ->with('success', $message);
    }

    private function parseUspsDate($date): ?string
    {
        if ($date === null || trim((string) $date) === '') {
            return null;
        }

        try {
            if (is_numeric($date) && (float) $date > 20000) {
                return Carbon::instance(ExcelDate::excelToDateTimeObject((float) $date))->format('Y-m-d');
            }

            return Carbon::parse(trim((string) $date))->format('Y-m-d');
        } catch (\Throwable $e) {
            return null;
        }
    }
}

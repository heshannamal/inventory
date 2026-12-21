<?php

namespace domain\Services\ShippingService;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Shipping;
use App\Models\ShippingLabel;
use App\Services\USPSService;
use App\Traits\OrderHelper;
use Carbon\Carbon;
use Exception;

class USPShippingService
{

    use OrderHelper;

    protected $cart;
    protected $order;
    protected $order_items;
    protected $shipping_label;
    protected $uspsService;
    protected $mailClass = 'USPS_GROUND_ADVANTAGE';


    public function __construct(USPSService $uspsService)
    {
        $this->uspsService = $uspsService;
        $this->cart = new Cart();
        $this->order = new Order();
        $this->order_items = new OrderItem();
        $this->shipping_label = new ShippingLabel();
    }

    public function getShippingFee($billingData, $totalAmount, $totalWeight)
    {
        try {
            $totalWeightOz = $totalWeight > 0 ? round($totalWeight, 2) : 1;
            $totalWeightLb = $this->convertOzToLb($totalWeightOz);

            if($billingData->is_shipping_address_available == 1){
                $postalCode = $billingData->shipping_postal_code;
            }else{
                $postalCode = $billingData->postal_code;
            }

            $payload = $this->buildUspsPayload(
                $postalCode,
                $totalWeightLb
            );

            $result = $this->uspsService->getDomesticRates($payload);

            $rates = $this->formatUspsRates($result, $this->mailClass);

            if ($rates->isEmpty()) {
                // return response()->json([
                //     'success' => false,
                //     'message' => 'No USPS shipping rates available.',
                //     'details' => $result,
                // ]);
                return [
                    'success' => false,
                    'message' => 'No USPS shipping rates available.',
                    'details' => $result,
                ];
            }

            $cheapestRate = $rates->first();

            // return response()->json([
            //     'success' => true,
            //     'rate' => [
            //         'amount' => $cheapestRate['amount'],
            //         'currency' => $cheapestRate['currency'],
            //         'provider' => $cheapestRate['provider'],
            //         'service' => $cheapestRate['service'],
            //         'estimated_days' => $cheapestRate['estimated_days'],
            //     ],
            //     'customsItem' => null,
            //     'weight_oz' => $totalWeightOz,
            //     'weight_lb' => $totalWeightLb,
            //     'rates' => $rates,
            //     'usps_payload' => $payload,
            // ]);

            return [
                    'success' => true,
                    'amount' => $cheapestRate['amount'],
                    'currency' => $cheapestRate['currency'],
                    'provider' => $cheapestRate['provider'],
                    'service' => $cheapestRate['service'],
                    'estimated_days' => $cheapestRate['estimated_days'],
            ];

        } catch (\Exception $e) {
            // return response()->json([
            //     'success' => false,
            //     'message' => $e->getMessage(),
            // ]);
            return [
                'success' => false,
                'message' => 'No shipping rates available.',
                'details' => $e->getMessage()
            ];
        }
    }

    private function buildUspsPayload($destinationZip, $weightLb)
    {
        return [
            'originZIPCode' => config('services.usps.origin_zip', '94901'),
            'destinationZIPCode' => $destinationZip,
            'weight' => $weightLb,

            // Apparel parcel dimensions
            'length' => 14,
            'width' => 12,
            'height' => 4,

            // Single mail class only
            'mailClass' => $this->mailClass,

            'processingCategory' => 'MACHINABLE',
            'destinationEntryFacilityType' => 'NONE',
            'rateIndicator' => 'SP',
            'priceType' => 'COMMERCIAL',
        ];
    }

    private function formatUspsRates($result, $defaultMailClass)
    {
        return collect($result['rates'] ?? $result['rateOptions'] ?? $result ?? [])
            ->filter(function ($rate) {
                return isset($rate['price']) || isset($rate['totalBasePrice']) || isset($rate['amount']);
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

    private function convertOzToLb($weightOz)
    {
        $weightLb = round($weightOz / 16, 2);

        if ($weightLb <= 0) {
            return 1;
        }

        return $weightLb;
    }

    private function freeShippingResponse()
    {
        return response()->json([
            'success' => true,
            'rate' => [
                'amount' => 0.00,
                'currency' => 'USD',
                'provider' => 'USPS',
                'service' => 'N/A',
                'estimated_days' => 'N/A',
            ]
        ]);
    }

    private function getUspsEstimatedDays($mailClass)
    {
        switch ($mailClass) {
            case 'PRIORITY_MAIL_EXPRESS':
                return '1-2 Days';

            case 'PRIORITY_MAIL':
                return '1-3 Days';

            case 'USPS_GROUND_ADVANTAGE':
                return '2-5 Days';

            default:
                return 'N/A';
        }
    }

    public function create_shipping_label($orderId)
    {
        $order = $this->order->with(['orderItems.subProductDetail', 'orderItems.productDetail', 'customerDetails', 'orderBillingDetail', 'userDetails'])
            ->where('id', $orderId)
            ->first();

        if (!$order) {
            throw new \RuntimeException('Order not found.');
        }

        if (ShippingLabel::where('order_id', $order->id)->where('direction', 'outbound')->exists()) {
            throw new \RuntimeException('Shipment already exists for this order.');
        }

        if ($order->orderItems->isEmpty()) {
            throw new \RuntimeException('Order has no items.');
        }

        $totalWeightOz = 0.0;
        foreach ($order->orderItems as $item) {
            $qty = max(1, (int) ($item->quantity ?? $item->qty ?? 1));
            $subWeight = $item->subProductDetail->weight ?? null;
            $prodWeight = $item->productDetail->shipping_weight ?? null;
            $itemWeightOz = (float) ($subWeight ?: ($prodWeight ?: 5));
            $totalWeightOz += $itemWeightOz * $qty;
        }

        $totalWeightOz = max(1, round($totalWeightOz, 2));
        $totalWeightLb = max(0.01, round($totalWeightOz / 16, 4));

        $billing = $order->orderBillingDetail;
        $customer = $order->customerDetails;
        $useAltShipping = $billing && (int) $billing->is_shipping_address_available === 1;

        $firstName = $useAltShipping
            ? ($billing->shipping_first_name ?: $billing->first_name)
            : ($billing->first_name ?? $customer->first_name ?? '');
        $lastName = $useAltShipping
            ? ($billing->shipping_last_name ?: $billing->last_name)
            : ($billing->last_name ?? $customer->last_name ?? '');

        if ((int) $order->shipping_method_id === 1) {
            $shippingName = trim($firstName . ' ' . $lastName) ?: ($order->userDetails->name ?? 'Encore Custom');
            $destinationZip = (string) ($order->shipping_postal_code ?: config('services.usps.origin_zip', '94901'));
        } else {
            $shippingName = trim($firstName . ' ' . $lastName) ?: ($order->userDetails->name ?? 'Customer');
            $destinationZip = (string) (
                ($useAltShipping ? $billing->shipping_postal_code : null)
                ?: $order->shipping_postal_code
                ?: ($billing->postal_code ?? null)
                ?: ($customer->postal_code ?? '')
            );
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
            'mailingDate' => now()->format('Y-m-d'),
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

        return $shipment;
    }
}
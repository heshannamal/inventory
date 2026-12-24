<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\ShippingLabel;
use App\Models\UspsShipmentProfile;
use App\Traits\OrderHelper;
use domain\Facades\OrderFacade\OrderFacade;
use domain\Facades\ShippingFacade\USPShippingFacade;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class ShippingLabelController extends Controller
{
    use OrderHelper;

    /**
     * Display a listing of the shipping labels (shipments).
     */
    public function index()
    {
        if (auth()->user()->can('manage shipping labels')) {
            $relations = ['order.userDetails'];
            if (Schema::hasTable('usps_shipment_profiles')) {
                $relations[] = 'uspsProfile';
            }

            $shippingLabels = ShippingLabel::with($relations)->latest()->get();
            $orders = Order::withoutShopifyPosOrders()->whereDoesntHave('shippingLabel')->with('userDetails')->latest()->get();

            $uspsLabelProfiles = collect();
            if (Schema::hasTable('usps_shipment_profiles') && $shippingLabels->isNotEmpty()) {
                $uspsLabelProfiles = UspsShipmentProfile::whereIn('shipping_label_id', $shippingLabels->pluck('id'))
                    ->get()
                    ->keyBy('shipping_label_id');
            }

            return view('pages.shipping_labels.index', compact('shippingLabels', 'orders', 'uspsLabelProfiles'));
        } else {
            return redirect()->back()->with('error', 'Permission Error!');
        }
    }

    /**
     * Show the form for creating a new shipping label.
     */
    public function create()
    {
        if (auth()->user()->can('manage shipping labels')) {
            return redirect()->route('shipping_labels.index');
        } else {
            return redirect()->back()->with('error', 'Permission Error!');
        }
    }

    /**
     * Store a newly created USPS shipment record (draft, no postage purchased yet).
     */
    public function store(Request $request)
    {
        if (auth()->user()->can('manage shipping labels') || auth()->user()->can('create shipping labels')) {
            $request->validate([
                'order_id' => 'required|exists:orders,id|unique:shipping_labels,order_id',
            ]);

            try {
                $order = Order::findOrFail($request->order_id);
                if ($order->isShopifyPosOrder()) {
                    return redirect()->back()->with('error', 'Shopify POS orders do not require a shipment.');
                }
                $shippingLabel = USPShippingFacade::create_shipping_label($request->order_id);

                try {
                    app_Notify()->sendNotification('key_shipping_label_created', [
                        '{order_no}'   => str_pad((string) $request->order_id, 4, '0', STR_PAD_LEFT),
                        '{created_by}' => auth()->user()->name ?? 'Staff',
                    ], [
                        'order_id'          => (int) $request->order_id,
                        'shipping_label_id' => $shippingLabel->id ?? null,
                        'actor_user_id'     => auth()->id(),
                        'category'          => 'shipping',
                        'action_url'        => route('shipping_labels.index'),
                    ]);
                } catch (\Throwable $e) {
                    \Log::error('Failed to send shipping label notification: ' . $e->getMessage());
                }

                try {
                    $orderForEmail = Order::select('id', 'inventory_type_id')->find((int) $request->order_id);
                    $inventoryEmails = ($orderForEmail && $orderForEmail->inventory_type_id)
                        ? email_Notify()->getInventoryStaffEmails([(int) $orderForEmail->inventory_type_id])
                        : [];

                    email_Notify()->sendEmailFromTemplate('key_email_shipping_label_created', [
                        'orderId'                   => (int) $request->order_id,
                        'skip_order_customer_email' => true,
                        'orderNo'                   => str_pad((string) $request->order_id, 4, '0', STR_PAD_LEFT),
                        'createdBy'                 => auth()->user()->name ?? 'Staff',
                        'carrier'                   => $shippingLabel->carrier ?? 'USPS',
                        'service'                   => $shippingLabel->service ?? 'USPS Ground Advantage',
                        'shippingRate'              => isset($shippingLabel->rate) && $shippingLabel->rate !== null
                            ? '$' . number_format((float) $shippingLabel->rate, 2)
                            : 'N/A',
                        'createdAt'                 => now()->format('m/d/Y, h:i a'),
                        'actionUrl'                 => route('shipping_labels.index'),
                        'additional_to'             => $inventoryEmails,
                    ]);
                } catch (\Throwable $emailEx) {
                    \Log::error('Failed to send shipping label email notification: ' . $emailEx->getMessage());
                }

                return redirect()->back()->with('success', 'USPS shipment record created. Select it to create or manage the shipping label.');
            } catch (\Throwable $th) {
                return redirect()->back()->with('error', $th->getMessage());
            }
        } else {
            return redirect()->back()->with('error', 'Permission Error!');
        }
    }

    /**
     * Show the form for editing the specified shipping label.
     */
    public function edit(string $id)
    {
        if (auth()->user()->can('manage shipping labels')) {
            try {
                $shippingLabel = ShippingLabel::with('order.userDetails')->findOrFail($id);
                return response()->json([
                    'status' => 'success',
                    'data' => [
                        'id' => $shippingLabel->id,
                        'order_id' => $shippingLabel->order_id,
                        'label_text' => $shippingLabel->label_text,
                        'order_details' => [
                            'id' => $shippingLabel->order->id,
                            'customer_name' => $shippingLabel->order->userDetails->name ?? 'N/A',
                            'sub_total' => number_format($shippingLabel->order->sub_total, 2),
                        ],
                    ],
                ]);
            } catch (\Throwable $th) {
                return response()->json(['status' => 'error', 'message' => $th->getMessage()]);
            }
        } else {
            return response()->json(['status' => 'error', 'message' => 'Permission Error!'], 403);
        }
    }

    /**
     * Update the specified shipping label in storage.
     */
    public function update(Request $request, ShippingLabel $shippingLabel)
    {
        if (auth()->user()->can('manage shipping labels')) {
            $request->validate([
                'label_text' => 'required|string',
            ]);

            $shippingLabel->update([
                'label_text' => $request->label_text,
            ]);

            return redirect()->route('shipping_labels.index')->with('success', 'Shipping label updated successfully.');
        } else {
            return redirect()->back()->with('error', 'Permission Error!');
        }
    }

    /**
     * Remove the specified shipping label from storage.
     */
    public function destroy(ShippingLabel $shippingLabel)
    {
        if (auth()->user()->can('manage shipping labels') || auth()->user()->can('delete shipping labels')) {
            $shippingLabel->delete();
            return redirect()->route('shipping_labels.index')->with('success', 'Shipping label deleted successfully.');
        } else {
            return redirect()->back()->with('error', 'Permission Error!');
        }
    }

    public function fullfillShipment($labelId)
    {
        if (auth()->user()->can('manage shipping labels') || auth()->user()->can('edit shipping labels')) {
            try {
                $fullfillShipment = ShippingLabel::find($labelId);

                if ($fullfillShipment) {
                    OrderFacade::fullfillOrder($fullfillShipment->order_id);
                    $fullfillShipment->update(['is_shipped' => 1]);

                    try {
                        app_Notify()->sendNotification('key_order_fulfilled', [
                            '{order_no}'     => str_pad((string) $fullfillShipment->order_id, 4, '0', STR_PAD_LEFT),
                            '{fulfilled_by}' => auth()->user()->name ?? 'Staff',
                        ], [
                            'order_id'          => (int) $fullfillShipment->order_id,
                            'shipping_label_id' => $fullfillShipment->id,
                            'actor_user_id'     => auth()->id(),
                            'category'          => 'shipping',
                            'action_url'        => route('shipping_labels.index'),
                        ]);
                    } catch (\Throwable $e) {
                        \Log::error('Failed to send shipment fulfilled notification: ' . $e->getMessage());
                    }

                    return response()->json(['status' => 'success', 'message' => 'Shipment fullfilled successfully']);
                } else {
                    return response()->json(['status' => 'error', 'message' => 'Shipping label not found']);
                }
            } catch (\Throwable $th) {
                return response()->json(['status' => 'error', 'message' => $th->getMessage()], 500);
            }
        } else {
            return response()->json(['status' => 'error', 'message' => 'Permission Error!'], 403);
        }
    }

    public function export_shippo_csv(Request $request)
    {
        if (!auth()->user()->can('manage shipping labels') && !auth()->user()->can('manage orders')) {
            return response()->json(['error' => 'Permission Error!'], 403);
        }

        $orderIds = [];
        if ($request->filled('order_ids') && is_array($request->input('order_ids'))) {
            $orderIds = array_values(array_unique(array_filter(array_map('intval', $request->input('order_ids')))));
        } elseif ($request->filled('order_id')) {
            $orderIds = [(int) $request->input('order_id')];
        }

        if (empty($orderIds)) {
            return response()->json(['error' => 'No orders selected'], 422);
        }

        $headers = [
            'Reference ID',
            'Reference ID 2',
            'Shipping Date',
            'Item Description',
            'Item Quantity',
            'Item Weight (lb)',
            'Item Weight (oz)',
            'Item Value',
            'HS Tariff #',
            'Country of Origin',

            'Sender First Name',
            'Sender Middle Initial',
            'Sender Last Name',
            'Sender Company/Org Name',
            'Sender Address Line 1',
            'Sender Address Line 2',
            'Sender Address Line 3',
            'Sender Address Town/City',
            'Sender State',
            'Sender Country',
            'Sender ZIP Code',
            'Sender Urbanization Code',
            'Ship From Another ZIP Code',
            'Sender Email',
            'Sender Cell Phone',

            'Recipient Country',
            'Recipient First Name',
            'Recipient Middle Initial',
            'Recipient Last Name',
            'Recipient Company/Org Name',
            'Recipient Address Line 1',
            'Recipient Address Line 2',
            'Recipient Address Line 3',
            'Recipient Address Town/City',
            'Recipient Province',
            'Recipient State',
            'Recipient ZIP Code',
            'Recipient Urbanization Code',
            'Recipient Phone',
            'Recipient Email',

            'Service Type',
            'Package Type',
            'Package Weight (lb)',
            'Package Weight (oz)',
            'Length',
            'Width',
            'Height',
            'Girth',
            'Insured Value',
            'Contents',
            'Contents Description',
            'Package Comments',
            'Customs Form Reference #',
            'License #',
            'Certificate #',
            'Invoice #',
            'Customs Form Reference # Type',
        ];

        $rows = [];
        $rows[] = $headers;

        $orders = Order::with([
            'orderItems.subProductDetail',
            'orderItems.productDetail',
            'customerDetails',
            'orderBillingDetail',
            'userDetails',
        ])->withoutShopifyPosOrders()->whereIn('id', $orderIds)->get();

        if ($orders->isEmpty()) {
            return response()->json(['error' => 'No selected orders require shipping.'], 422);
        }

        foreach ($orders as $order) {
            $totalWeightOz = 0.0;
            foreach ($order->orderItems as $item) {
                $qty = max(1, (int) ($item->quantity ?? $item->qty ?? 1));
                $weight = (float) ($item->subProductDetail->weight ?? $item->productDetail->shipping_weight ?? 5);
                $totalWeightOz += ($weight * $qty);
            }

            $totalWeightOz = max(1, (int) round($totalWeightOz));
            $pkgLb = intdiv($totalWeightOz, 16);
            $pkgOz = $totalWeightOz % 16;
            if ($pkgLb === 0 && $pkgOz === 0) {
                $pkgLb = 1;
            }

            $billing = $order->orderBillingDetail;
            $customer = $order->customerDetails;
            $useAlt = $billing && (int) $billing->is_shipping_address_available === 1;

            $firstName = $useAlt
                ? ($billing->shipping_first_name ?: $billing->first_name)
                : ($billing->first_name ?? $customer->first_name ?? '');
            $lastName = $useAlt
                ? ($billing->shipping_last_name ?: $billing->last_name)
                : ($billing->last_name ?? $customer->last_name ?? '');
            $addr1 = $useAlt
                ? ($billing->shipping_address ?: $billing->shipping_street)
                : ($order->shipping_address ?: ($billing->address ?? $customer->address ?? ''));
            $addr2 = $useAlt
                ? ($billing->shipping_street ?: '')
                : ($order->shipping_street ?: ($billing->street ?? $customer->street ?? ''));
            if ($addr1 && $addr2 && strcasecmp(trim((string) $addr1), trim((string) $addr2)) === 0) {
                $addr2 = '';
            }
            $city = $useAlt ? ($billing->shipping_city ?: $billing->city) : ($order->shipping_city ?: ($billing->city ?? $customer->city ?? ''));
            $state = $useAlt ? ($billing->shipping_state ?: $billing->state) : ($order->shipping_state ?: ($billing->state ?? $customer->state ?? ''));
            $zip = $useAlt ? ($billing->shipping_postal_code ?: $billing->postal_code) : ($order->shipping_postal_code ?: ($billing->postal_code ?? $customer->postal_code ?? ''));
            $country = $useAlt ? ($billing->shipping_country ?: $billing->country) : ($order->shipping_country ?: ($billing->country ?? $customer->country ?? 'United States'));
            $phone = $useAlt ? ($billing->shipping_phone ?: $billing->phone) : ($order->shipping_phone ?: ($billing->phone ?? $customer->phone_number ?? ''));
            $email = $useAlt ? ($billing->shipping_email ?: $billing->email) : ($billing->email ?? $order->userDetails->email ?? '');

            $rows[] = [
                $this->order_number($order->id),
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                'US',

                'Neil',
                '',
                'Butterfield',
                'Encore Custom',
                '891 4th St.',
                '',
                '',
                'San Rafael',
                'CA',
                'US',
                (string) config('services.usps.origin_zip', '94901'),
                '',
                '',
                'info@encorecustom.com',
                '8885014999',

                $country ?? '',
                $firstName ?? '',
                '',
                $lastName ?? '',
                '',
                $addr1 ?? '',
                $addr2 ?? '',
                '',
                $city ?? '',
                '',
                $state ?? '',
                $zip ?? '',
                '',
                $phone ?? '',
                $email ?? '',

                'USPS Ground Advantage',
                'my own package',
                $pkgLb,
                $pkgOz,
                14,
                12,
                4,
                32,
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                '',
            ];
        }

        $handle = fopen('php://temp', 'r+');
        foreach ($rows as $row) {
            fputcsv($handle, $row);
        }

        rewind($handle);
        $csv = stream_get_contents($handle);
        fclose($handle);

        return response()->json([
            'csv_content' => $csv,
        ]);
    }
}

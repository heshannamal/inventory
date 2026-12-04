<?php

namespace App\Http\Controllers;

use ZipArchive;
use App\Models\Order;
use App\Models\PackingSlip;
use App\Models\PackingSlipItem;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class PackingSlipController extends Controller
{
    /**
     * Display a listing of the packing slips.
     */
    public function index()
    {
        if (auth()->user()->can('manage packing slips')) {
            $packingSlips = PackingSlip::with('order.userDetails')->latest()->get();
            $orders = Order::whereDoesntHave('packingSlip')->with('userDetails')->latest()->get();
            // $orders = Order::with('userDetails')->latest()->get();
            return view('pages.packing_slips.index', compact('packingSlips', 'orders'));
        } else {
            return redirect()->back()->with('error', 'Permission Error!');
        }
    }

    /**
     * Show the form for creating a new packing slip.
     */
    public function create()
    {
        if (auth()->user()->can('manage packing slips')) {
            // Redirecting back to index as the create form is now a modal
            return redirect()->route('packing_slips.index');
        } else {
            return redirect()->back()->with('error', 'Permission Error!');
        }
    }

    /**
     * Store a newly created packing slip in storage.
     */
    public function store(Request $request)
    {
        if (auth()->user()->can('manage packing slips')) {
            return redirect()->route('packing_slips.index')->with('success', 'Packing slip created successfully.');
        } else {
            return redirect()->back()->with('error', 'Permission Error!');
        }
    }

    /**
     * Display the specified packing slip.
     */
    public function show(string $id)
    {
        if (auth()->user()->can('manage packing slips')) {
            try {
                $packingSlip = PackingSlip::with('items')->findOrFail($id);

                $html = view('pages.packing_slips.view_slip', compact('packingSlip'))->render();
                return response()->json(['status' => 'success', 'html' => $html]);
            } catch (\Throwable $th) {
                return response()->json(['status' => 'error', 'message' => $th->getMessage()]);
            }
        } else {
            return response()->json(['status' => 'error', 'message' => 'Permission Error!'], 403);
        }
    }

    /**
     * Show the form for editing the specified packing slip.
     */
    public function edit(string $id)
    {
        if (auth()->user()->can('manage packing slips')) {
            try {
                $packingSlip = PackingSlip::with('order.userDetails')->findOrFail($id);
                return response()->json([
                    'status' => 'success',
                    'data' => [
                        'id' => $packingSlip->id,
                        'order_id' => $packingSlip->order_id,
                        'slip_text' => $packingSlip->slip_text,
                        'order_details' => [
                            'id' => $packingSlip->order->id,
                            'customer_name' => $packingSlip->order->userDetails->name ?? 'N/A',
                            'sub_total' => number_format($packingSlip->order->sub_total, 2)
                        ]
                    ]
                ]);
            } catch (\Throwable $th) {
                return response()->json(['status' => 'error', 'message' => $th->getMessage()]);
            }
        } else {
            return response()->json(['status' => 'error', 'message' => 'Permission Error!'], 403);
        }
    }

    /**
     * Update the specified packing slip in storage.
     */
    public function update(Request $request, string $id)
    {
        if (auth()->user()->can('manage packing slips')) {
            $packingSlip = PackingSlip::findOrFail($id);

            $request->validate([
                'slip_text' => 'required|string',
            ]);

            $packingSlip->update([
                'slip_text' => $request->slip_text,
            ]);

            return redirect()->route('packing_slips.index')->with('success', 'Packing slip updated successfully.');
        } else {
            return redirect()->back()->with('error', 'Permission Error!');
        }
    }

    /**
     * Remove the specified packing slip from storage.
     */
    public function destroy(string $id)
    {
        if (auth()->user()->can('manage packing slips')) {
            $packingSlip = PackingSlip::findOrFail($id);
            $packingSlip->delete();
            return redirect()->route('packing_slips.index')->with('success', 'Packing slip deleted successfully.');
        } else {
            return redirect()->back()->with('error', 'Permission Error!');
        }
    }

    public function download_packing_slip(Request $request)
    {
        if (!auth()->user()->can('manage packing slips')) {
            return redirect()->back()->with('error', 'Permission Error!');
        }

        $orderIds = $request->order_ids ?? [];
        // $customSort = $request->custom_sort ?? 1;
        // $downloadMode = $request->download_mode ?? 'merged';

        if (empty($orderIds)) {
            return redirect()->back()->with('error', 'No orders selected.');
        }

        // Fetch Orders
        $storeOrdersQuery = Order::with([
            'orderItems',
            'orderItems.sizeDetail',
            'orderItems.productDetail',
            'customerDetails',
            'shippingMethodDetail',
        ])->where('id', $orderIds);

        // Sorting
        // if ($customSort != 0) {
        //     $storeOrdersQuery->orderBy(
        //         $customSort == 1 ? 'id' : ($customSort == 2 ? 'id' : 'created_at'),
        //         ($customSort == 1 || $customSort == 3) ? 'asc' : 'desc'
        //     );
        // }

        $order = $storeOrdersQuery->first();
        $orderDetailArr = [
            'order_id'=> $order->id,
            'order_created_at'=> $order->created_at,
            'customer_first_name'=> $order->customerDetails->first_name,
            'customer_last_name'=> $order->customerDetails->last_name,
            'customer_phone_number'=> $order->customerDetails->phone_number,
            'customer_email'=> $order->customerDetails->email,
            'shipping_method_id'=> $order->shipping_method_id,
            'shipping_first_name'=> $order->customerDetails->first_name,
            'shipping_last_name'=> $order->customerDetails->last_name,
            'shipping_street'=> $order->shipping_street,
            'shipping_city'=> $order->shipping_city,
            'shipping_state'=> $order->shipping_state,
            'shipping_postal_code'=> $order->shipping_postal_code,
            'shipping_country'=> $order->shipping_country,
            'billing_first_name'=> $order->customerDetails->first_name,
            'billing_last_name'=> $order->customerDetails->last_name,
            'billing_street'=> $order->customerDetails->street,
            'billing_city'=> $order->customerDetails->city,
            'billing_state'=> $order->customerDetails->state,
            'billing_postal_code'=> $order->customerDetails->postal_code,
            'billing_country'=> $order->customerDetails->country,
            'store_id'=>null,
            'store_name'=>null,
            'store_code'=>null,
            'order_item_count'=>null,
            'dealer_email'=>'info@encr.co',
            'dealer_phone_number'=>'+1 888-501-4999',
            'dealer_website'=>'www.encorecustom.com'
        ];

        $packingSlip = PackingSlip::create($orderDetailArr);

        // foreach ($orders as $order) {
        foreach ($order->orderItems as $item) {

            $firstImage = $item->subProductDetail->mockup_img_1;

            if ($firstImage) {

                $assetUrl = ec_asset($firstImage);
                $imagePath = str_replace(' ', '%20', $assetUrl);

                if (file_exists($imagePath)) {
                    $imageDataContent = @file_get_contents($imagePath);
        
                    if ($imageDataContent === false) {
                        return response()->json([
                            'success' => false,
                            'message' => "Could not fetch image from: {$imagePath}. Ensure allow_url_fopen is enabled and the URL is accessible."
                        ]);
                    }

                    $finfo = new \finfo(FILEINFO_MIME_TYPE);
                    $mimeType = $finfo->buffer($imageDataContent);
                    
                    $imageData = base64_encode($imageDataContent);

                    $item->base64_image = "data:{$mimeType};base64,{$imageData}";
                    continue;
                }
            }

            $item->base64_image = null;

            $orderItemDetailsArr = [
                'packing_slip_id'=>$packingSlip->id,
                'order_id'=>$order->id,
                'order_item_id'=>$item->id,
                'product_id'=>$item->product_id,
                'sub_product_id'=>$item->sub_product_id,
                'product_image_url'=>ec_asset($item->subProductDetail->mockup_img_1),
                'product_name'=>$item->subProductDetail->product_name,
                'color_id'=>$item->color_master_id,
                'size_id'=>$item->size_id,
                'quantity'=>$item->quantity,
                'base64_image'=>$item->base64_image
            ];

            PackingSlipItem::create($orderItemDetailsArr);
        }
        // }

        // if (!$order) {
        //     return redirect()->back()->with('error', 'No valid orders found.');
        // }

        // if ($downloadMode === 'merged') {

        //     // Create ONE PDF including ALL orders
        //     $pdf = \PDF::loadView('pages.stores.packing_slip.merged', [
        //         'orders' => $orders
        //     ])->setPaper('a4');

        //     $fileName = 'packing_slips_' . now()->format('Ymd_His') . '.pdf';

        //     return $pdf->download($fileName);
        // }

        $zipFileName = 'packing_slips_' . now()->format('Ymd_His') . '.zip';
        $zipFilePath = storage_path("app/{$zipFileName}");

        $zip = new ZipArchive;

        if ($zip->open($zipFilePath, ZipArchive::CREATE | ZipArchive::OVERWRITE) === true) {

            // foreach ($orders as $order) {

            $pdf = Pdf::loadView('pages.packing_slips.single', [
                'order' => $order
            ])->setPaper('a4');

            $pdfContent = $pdf->output();

            $pdfFileName = "packing_slip_{$order->id}.pdf";
            $zip->addFromString($pdfFileName, $pdfContent);
            // }

            $zip->close();
        } else {
            return redirect()->back()->with('error', 'Unable to create ZIP file.');
        }

        return response()->download($zipFilePath)->deleteFileAfterSend(true);
    }
}

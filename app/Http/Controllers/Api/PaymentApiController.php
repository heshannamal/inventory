<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\TempOrderBillingDetail;
use domain\Facades\PaymentFacade\PaymentFacade;
use domain\Facades\ProductMasterFacade\ProductMasterFacade;
use domain\Facades\ShippingFacade\USPShippingFacade;
use Illuminate\Http\Request;

class PaymentApiController extends Controller
{
    public function getPaymentDetails(Request $request){
        try{
            $inventoryTypeId = $this->resolveInventoryTypeId($request);
            $paymentDetails = Cart::with('subProduct.retailPrice')->where('is_purchased', 0)->where('user_id', auth()->user()->id)->get();
            $totalItemQty = $paymentDetails->sum('quantity');

            $subTotal = $paymentDetails->sum(function($cart) use($inventoryTypeId){
                ProductMasterFacade::bindProductDisplayDetails([$cart->subProduct], $inventoryTypeId);
                return $cart->subProduct->display_product_price ? $cart->subProduct->display_product_price * $cart->quantity : 0;
                // return $cart->subProduct->retailPrice ? $cart->subProduct->retailPrice->price * $cart->quantity : $cart->subProduct->default_price * $cart->quantity;
            });
            $totalWeight = $paymentDetails->sum(function($cart){
                return $cart->subProduct->weight ? $cart->subProduct->weight * $cart->quantity : 1;
            });

            $orderBillingDetail = TempOrderBillingDetail::where('user_id', auth()->user()->id)->first();
            
            if($orderBillingDetail){
                // $shippingFee = ShippingFacade::getShippingFee($orderBillingDetail, $subTotal, $totalWeight);
                $shippingFee = USPShippingFacade::getShippingFee($orderBillingDetail, $subTotal, $totalWeight);
                if($shippingFee['success']){
                    $shippingFeeAmount = $shippingFee['amount'];
                    $shippingFeePercentage = round(($shippingFee['amount'] / $subTotal) * 100, 2);
                } else {
                    $shippingFeeAmount = 0;
                    $shippingFeePercentage = 0;
                }
                
                $salesTax = PaymentFacade::getSalesTax($orderBillingDetail);
                
                if (isset($salesTax['success']) && $salesTax['success']) {
                    $salesTaxRate = (float) ($salesTax['tax_rate'] ?? 0);
                    $salesTaxPercentage = $salesTax['tax_percentage'] ?? (round($salesTaxRate * 100, 2) . '%');
                } else {
                    $salesTaxRate = 0;
                    $salesTaxPercentage = '0%';
                }
            } else {
                $shippingFeeAmount = 0;
                $salesTaxRate = 0;
                $salesTaxPercentage = '0%';
            }

            $salesTaxAmount = round($subTotal * $salesTaxRate, 2);
            $totalInvoiceTd = $subTotal + $salesTaxAmount + $shippingFeeAmount;
            $balanceInvoiceTd = $totalInvoiceTd;
            $processingFeeTd = round($balanceInvoiceTd * 3 / 100, 2);
            $amountToPay = $balanceInvoiceTd + $processingFeeTd;

            $paymentArr = [
                'total_item_qty' => $totalItemQty,
                'sub_total' => number_format($subTotal, 2),
                'invoice_total' => number_format($totalInvoiceTd, 2),
                'balance_invoice' => number_format($balanceInvoiceTd, 2),
                'processing_fee' => number_format($processingFeeTd, 2),
                'amount_to_pay' => number_format($amountToPay, 2),
            ];

            $subPaymentArr = [
                'sales_tax' => number_format($salesTaxAmount, 2),
                'sales_tax_rate' => $salesTaxRate*100,
                'sales_tax_percentage' => $salesTaxPercentage,
                'shipping_fee' => number_format($shippingFeeAmount, 2),
                'shipping_fee_rate' => $shippingFeePercentage,
                'shipping_fee_percentage' => $shippingFeePercentage,
                'other_fee' => number_format(0, 2),
            ];

            $data = ['payment' => $paymentArr, 'sub_payment' => $subPaymentArr];
            return response()->json([
                'success' => true,
                'data' => $data
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => $th->getMessage(),
            ], 500);
        }
    }

    public function updateBillingDetails(Request $request){
        try{
            $formData = $request->all();

            // $formData['user_id'] = auth()->user()->id;
            // $formData['is_shipping_address_available'] = isset($request->use_same_as_billing_address) ? 0 : 1;

            $orderBillingDetail = TempOrderBillingDetail::where('user_id', auth()->user()->id)->first();

            if ($orderBillingDetail) {
                $orderBillingDetail->update($formData);
            } else {
                $orderBillingDetail = TempOrderBillingDetail::create($formData);
            }
            return response()->json([
                'success' => true,
                'data' => $orderBillingDetail
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => $th->getMessage(),
            ], 500);
        }
    }

    private function resolveInventoryTypeId(Request $request): ?int
    {
        if ($request->header('inventory-type-id') && $request->header('inventory-type-id') != null) {
            return (int) $request->header('inventory-type-id');
        }

        if ($request->header('inventory_type_id') && $request->header('inventory_type_id') != null) {
            return (int) $request->header('inventory_type_id');
        }

        if ($request->filled('inventory_type_id')) {
            return (int) $request->input('inventory_type_id');
        }

        return null;
    }
}

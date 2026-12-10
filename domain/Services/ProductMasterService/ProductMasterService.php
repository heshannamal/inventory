<?php

namespace domain\Services\ProductMasterService;

use App\Models\ProductDisplayDetail;
use App\Models\SubProductPrice;
use Carbon\Carbon;

class ProductMasterService
{

    /**
     * Binds product display details (or fallback sub product details)
     * to a collection or array of sub products.
     */
    public function bindProductDisplayDetails($subProducts, ?int $inventoryTypeId = null)
    {
        if (empty($subProducts)) {
            return;
        }

        $subProductCollection = is_array($subProducts) ? collect($subProducts) : $subProducts;
        if ($subProductCollection->isEmpty()) {
            return;
        }

        $subProductIds = $subProductCollection->pluck('id')->filter()->unique()->toArray();
        $subProductNos = $subProductCollection->pluck('sub_product_no')->filter()->unique()->toArray();

        // Fetch ProductDisplayDetail matching sub_product_id and inventory_type_id
        $displayDetailsMap = collect();
        if (!empty($subProductIds) && $inventoryTypeId) {
            $query = ProductDisplayDetail::whereIn('sub_product_id', $subProductIds)->where('inventory_type_id', $inventoryTypeId);
            $displayDetailsMap = $query->get()->keyBy('sub_product_id');
        }

        // Fetch retail prices from SubProductPrice model as fallback
        $pricesMap = collect();
        if (!empty($subProductNos)) {
            $pricesMap = SubProductPrice::whereIn('sub_product_no', $subProductNos)
                ->where('price_type', 1)
                ->where('active', 1)
                ->pluck('price', 'sub_product_no');
        }

        foreach ($subProductCollection as $subProduct) {
            $detail = $displayDetailsMap->get($subProduct->id);

            // Default fallback values from SubProduct / Parent Product
            $defaultName = !empty($subProduct->show_in_catalog_name)
                ? $subProduct->show_in_catalog_name
                : (!empty($subProduct->product_name)
                    ? $subProduct->product_name
                    : ($subProduct->productDetails->product_name ?? ('Sub Product #' . $subProduct->id)));

            $defaultPrice = $pricesMap->get($subProduct->sub_product_no);
            if ($defaultPrice !== null) {
                $defaultPrice = (float) $defaultPrice;
            }

            // Preserve the front, side and back slots independently.
            $parent = $subProduct->productDetails;
            $front = $subProduct->mockup_img_1 ?: ($parent?->mockup_img_1);
            $side = $subProduct->mockup_img_2 ?: ($parent?->mockup_img_2);
            $back = $subProduct->mockup_img_3 ?: ($parent?->mockup_img_3);

            $mainImage = $front ? ec_asset($front) : asset('assets/img/products/product_no_image.png');
            $subImage1 = $side ? ec_asset($side) : null;
            $subImage2 = $back ? ec_asset($back) : null;
            $subImage3 = null;

            if ($detail) {
                $name = !empty($detail->product_name) ? $detail->product_name : $defaultName;
                $price = $detail->product_price !== null ? (float) $detail->product_price : $defaultPrice;
                $mainImage = $detail->product_main_image ? $detail->product_main_image_url : $mainImage;
                $subImage1 = $detail->product_sub_image_1 ? $detail->product_sub_image_1_url : $subImage1;
                $subImage2 = $detail->product_sub_image_2 ? $detail->product_sub_image_2_url : $subImage2;
                $subImage3 = $detail->product_sub_image_3_url;
                $hasCustomDisplay = true;
            } else {
                $name = $defaultName;
                $price = $defaultPrice;
                $hasCustomDisplay = false;
            }

            $displayDetailData = [
                'id'                  => $detail?->id ?? null,
                'sub_product_id'      => $subProduct->id,
                'inventory_type_id'   => $inventoryTypeId ?? $detail?->inventory_type_id ?? null,
                'product_name'        => $name,
                'product_price'       => $price,
                'price_formatted'     => $price !== null ? '$' . number_format($price, 2) : 'N/A',
                'product_main_image'  => $mainImage,
                'product_sub_image_1' => $subImage1,
                'product_sub_image_2' => $subImage2,
                'product_sub_image_3' => $subImage3,
                'has_custom_display'  => $hasCustomDisplay,
            ];

            // Set dynamic attributes on subProduct object
            $subProduct->display_product_name    = $name;
            $subProduct->display_product_price   = $price;
            $subProduct->display_price_formatted = $displayDetailData['price_formatted'];
            $subProduct->display_main_image      = $mainImage;
            $subProduct->display_sub_image_1     = $subImage1;
            $subProduct->display_sub_image_2     = $subImage2;
            $subProduct->display_sub_image_3     = $subImage3;
            $subProduct->has_custom_display      = $hasCustomDisplay;
            $subProduct->product_display_detail  = $displayDetailData;
        }
    }
}

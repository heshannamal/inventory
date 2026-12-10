<?php

namespace domain\Services\ProductMasterService;

use App\Models\ProductDisplayDetail;
use App\Models\SubProductPrice;

class ProductMasterService
{
    public function imagePlaceholder(): string
    {
        return asset('assets/img/products/product_no_image.png');
    }

    /**
     * Resolve custom images first, then Encore mockups. Do not issue remote
     * HTTP requests during catalog rendering; clients can try the next URL.
     *
     * @return list<string>
     */
    public function imageCandidates(object $product, ?ProductDisplayDetail $detail = null): array
    {
        $images = [];

        foreach (['product_main_image', 'product_sub_image_1', 'product_sub_image_2', 'product_sub_image_3'] as $field) {
            $url = $this->resolveImageUrl($detail?->{$field}, false);
            if ($url !== null) {
                $images[] = $url;
            }
        }

        // The inventory and API models expose the same parent through different
        // relations. Both callers already eager-load their respective parent.
        $parent = $product->productDetails ?? $product->product ?? null;

        foreach ([$product, $parent] as $source) {
            if ($source === null) {
                continue;
            }

            foreach (['mockup_img_1', 'mockup_img_2', 'mockup_img_3', 'mockup_img_4', 'mockup_img'] as $field) {
                $url = $this->resolveImageUrl($source->{$field} ?? null, true);
                if ($url !== null) {
                    $images[] = $url;
                }
            }
        }

        return array_values(array_unique($images));
    }

    private function resolveImageUrl(?string $value, bool $remote): ?string
    {
        $value = str_replace('\\', '/', trim($value ?? ''));
        if ($value === '' || in_array(strtolower($value), ['null', 'undefined'], true)) {
            return null;
        }

        $path = parse_url($value, PHP_URL_PATH);
        if (!is_string($path) || $path === '') {
            return null;
        }

        $filename = strtolower(basename(rawurldecode($path)));
        if (preg_match('/(?:no[\s_-]*image|image[\s_-]*not[\s_-]*available|placeholder|default[\s_-]*image)/i', $filename)) {
            return null;
        }

        if (filter_var($value, FILTER_VALIDATE_URL) && in_array(strtolower((string) parse_url($value, PHP_URL_SCHEME)), ['http', 'https'], true)) {
            return $value;
        }

        if (str_starts_with($value, '//') || parse_url($value, PHP_URL_SCHEME) !== null) {
            return null;
        }

        $relative = ltrim($path, '/');
        if ($remote) {
            $base = rtrim((string) config('app.ec_app_url'), '/');
            // Legacy records sometimes already contain the assets prefix.
            if (str_ends_with(strtolower($base), '/assets') && str_starts_with(strtolower($relative), 'assets/')) {
                $relative = substr($relative, 7);
            }
        }
        $encoded = implode('/', array_map(
            static fn ($part) => rawurlencode(rawurldecode($part)),
            explode('/', $relative)
        ));
        return $remote ? ec_asset($encoded) : asset($encoded);
    }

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

            if ($detail) {
                $name = !empty($detail->product_name) ? $detail->product_name : $defaultName;
                $price = $detail->product_price !== null ? (float) $detail->product_price : $defaultPrice;
                $hasCustomDisplay = true;
            } else {
                $name = $defaultName;
                $price = $defaultPrice;
                $hasCustomDisplay = false;
            }

            $images = $this->imageCandidates($subProduct, $detail);
            $mainImage = $images[0] ?? $this->imagePlaceholder();
            $subImage1 = $images[1] ?? null;
            $subImage2 = $images[2] ?? null;
            $subImage3 = $images[3] ?? null;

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


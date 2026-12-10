<?php

namespace App\Services;

use App\Models\ProductDisplayDetail;

class ProductImageService
{
    public function placeholder(): string
    {
        return asset('assets/img/products/product_no_image.png');
    }

    /**
     * Resolve custom images first, then Encore mockups. Do not issue remote
     * HTTP requests during catalog rendering; clients can try the next URL.
     *
     * @return list<string>
     */
    public function candidates(object $product, ?ProductDisplayDetail $detail = null): array
    {
        $images = [];

        foreach (['product_main_image', 'product_sub_image_1', 'product_sub_image_2', 'product_sub_image_3'] as $field) {
            $url = $this->url($detail?->{$field}, false);
            if ($url !== null) {
                $images[] = $url;
            }
        }

        foreach (['mockup_img_1', 'mockup_img_2', 'mockup_img_3'] as $field) {
            $url = $this->url($product->{$field} ?? null, true);
            if ($url !== null) {
                $images[] = $url;
            }
        }

        return array_values(array_unique($images));
    }

    private function url(?string $value, bool $remote): ?string
    {
        $value = trim($value ?? '');
        if ($value === '' || in_array(strtolower($value), ['null', 'undefined'], true)) {
            return null;
        }

        $path = parse_url($value, PHP_URL_PATH);
        if (!is_string($path) || $path === '') {
            return null;
        }

        $filename = strtolower(basename(rawurldecode($path)));
        if (preg_match('/^(?:product[_-])?(?:no[_-]?image(?:[_-]available)?|placeholder|default[_-]image)(?:\.[a-z0-9]+)?$/i', $filename)) {
            return null;
        }

        if (filter_var($value, FILTER_VALIDATE_URL) && in_array(strtolower((string) parse_url($value, PHP_URL_SCHEME)), ['http', 'https'], true)) {
            return $value;
        }

        if (str_starts_with($value, '//') || parse_url($value, PHP_URL_SCHEME) !== null) {
            return null;
        }

        return $remote ? ec_asset($value) : asset($value);
    }
}

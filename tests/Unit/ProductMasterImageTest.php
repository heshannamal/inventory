<?php

namespace Tests\Unit;

use App\Models\ProductDisplayDetail;
use domain\Services\ProductMasterService\ProductMasterService;
use Tests\TestCase;

class ProductMasterImageTest extends TestCase
{
    public function test_missing_primary_uses_secondary_and_excludes_placeholder(): void
    {
        config(['app.ec_app_url'=>'https://example.com']);
        $product = (object) [
            'mockup_img_1'=>'assets/img/products/product_no_image.png',
            'mockup_img_2'=>'images/side.jpg',
            'mockup_img_3'=>'images/back.jpg',
        ];

        $this->assertSame([
            'https://example.com/images/side.jpg',
            'https://example.com/images/back.jpg',
        ], app(ProductMasterService::class)->imageCandidates($product));
    }

    public function test_custom_images_take_priority_and_duplicates_are_removed(): void
    {
        config(['app.ec_app_url'=>'https://example.com']);
        $detail = new ProductDisplayDetail([
            'product_main_image'=>null,
            'product_sub_image_1'=>'https://example.com/side.jpg',
            'product_sub_image_2'=>'https://example.com/side.jpg',
        ]);
        $product = (object) ['mockup_img_1'=>'https://example.com/side.jpg','mockup_img_2'=>'back.jpg'];

        $this->assertSame([
            'https://example.com/side.jpg',
            'https://example.com/back.jpg',
        ], app(ProductMasterService::class)->imageCandidates($product,$detail));
    }

    public function test_no_images_returns_empty_candidates(): void
    {
        $this->assertSame([],app(ProductMasterService::class)->imageCandidates((object) ['mockup_img_1'=>null]));
    }
}

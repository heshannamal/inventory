<?php

namespace Tests\Feature;

use App\Services\ShopifyProductImageService;
use App\Services\ShopifyService;
use Illuminate\Support\Facades\Http;
use Mockery;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Tests\TestCase;

class ShopifyProductImageTest extends TestCase
{
    private function photo(string $id, string $url): array
    {
        return ['id'=>'gid://shopify/MediaImage/'.$id,'image'=>['url'=>$url,'altText'=>'Product photo']];
    }

    private function page(array $nodes, ?string $next=null): array
    {
        return ['product'=>['title'=>'Encore Tee','status'=>'ACTIVE','media'=>[
            'nodes'=>$nodes,'pageInfo'=>['hasNextPage'=>$next!==null,'endCursor'=>$next],
        ]]];
    }

    public function test_gallery_reads_every_page_and_excludes_non_images(): void
    {
        $api = Mockery::mock(ShopifyService::class);
        $api->shouldReceive('query')->once()->with(Mockery::type('string'),['id'=>'gid://shopify/Product/1','after'=>null])
            ->andReturn($this->page([$this->photo('11','https://cdn.shopify.com/s/files/front.jpg'),[],['id'=>'gid://shopify/MediaImage/12','image'=>null]],'next'));
        $api->shouldReceive('query')->once()->with(Mockery::type('string'),['id'=>'gid://shopify/Product/1','after'=>'next'])
            ->andReturn($this->page([$this->photo('13','https://cdn.shopify.com/s/files/back.png')]));

        $gallery = (new ShopifyProductImageService($api))->gallery('gid://shopify/Product/1');
        self::assertSame(['11','13'],array_column($gallery['images'],'id'));
    }

    public function test_download_returns_attachment_for_selected_product_image(): void
    {
        $url = 'https://cdn.shopify.com/s/files/front.png';
        $api = Mockery::mock(ShopifyService::class);
        $api->shouldReceive('query')->once()->andReturn($this->page([$this->photo('11',$url)]));
        Http::preventStrayRequests();
        Http::fake([$url=>Http::response('test image bytes',200,['Content-Type'=>'image/png'])]);

        $response = (new ShopifyProductImageService($api))->download('gid://shopify/Product/1','11');
        self::assertStringContainsString('attachment',$response->headers->get('Content-Disposition'));
        self::assertStringContainsString('front-11.png',$response->headers->get('Content-Disposition'));
        ob_start();
        ($response->getCallback())();
        self::assertSame('test image bytes',ob_get_clean());
        Http::assertSentCount(1);
    }

    public function test_unrelated_image_cannot_be_downloaded(): void
    {
        $api = Mockery::mock(ShopifyService::class);
        $api->shouldReceive('query')->once()->andReturn($this->page([$this->photo('11','https://cdn.shopify.com/s/files/front.png')]));
        Http::fake();
        $this->expectException(NotFoundHttpException::class);
        try {
            (new ShopifyProductImageService($api))->download('gid://shopify/Product/1','99');
        } finally {
            Http::assertNothingSent();
        }
    }

    public function test_non_shopify_host_is_rejected_before_request(): void
    {
        $api = Mockery::mock(ShopifyService::class);
        $api->shouldReceive('query')->once()->andReturn($this->page([$this->photo('11','https://example.com/front.png')]));
        Http::fake();
        $this->expectException(\RuntimeException::class);
        try {
            (new ShopifyProductImageService($api))->download('gid://shopify/Product/1','11');
        } finally {
            Http::assertNothingSent();
        }
    }
}

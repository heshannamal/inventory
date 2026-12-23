<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ShopifyProductImageService
{
    private const MAX_BYTES = 50 * 1024 * 1024;

    public function __construct(private ShopifyService $api) {}

    /**
     * Retrieve all ready product photos (including images assigned to variants).
     * Ignore videos and models; follow all Shopify media pages.
     */
    public function gallery(string $productId): array
    {
        $after = null;
        $seen = $images = [];
        do {
            $product = $this->api->query('query($id:ID!,$after:String){
                product(id:$id){
                    title status
                    media(first:100,after:$after){
                        nodes{... on MediaImage{id image{url altText}}}
                        pageInfo{hasNextPage endCursor}
                    }
                }
            }', ['id'=>$productId,'after'=>$after])['product'] ?? null;

            abort_unless($product && $product['status']==='ACTIVE',404);

            foreach ($product['media']['nodes'] as $node) {
                $id = $node['id'] ?? null;
                $url = $node['image']['url'] ?? null;
                if (!$id || !preg_match('~^gid://shopify/MediaImage/[0-9]+$~D',$id) || !$url) continue;
                $images[$id] = ['id'=>basename($id),'url'=>$url,'alt'=>$node['image']['altText']??null];
            }
            $page = $product['media']['pageInfo'];
            if (!$page['hasNextPage']) break;
            $after = $page['endCursor'];
            if (!$after || isset($seen[$after])) throw new RuntimeException('Invalid Shopify media pagination.');
            $seen[$after] = true;
        } while (true);

        return ['title'=>$product['title'],'images'=>array_values($images)];
    }

    public function download(string $productId, string $imageId): StreamedResponse
    {
        $gallery = $this->gallery($productId);
        $image = collect($gallery['images'])->first(fn ($row)=>$row['id']===$imageId);
        abort_unless($image,404);

        ['stream'=>$file,'extension'=>$extension,'bytes'=>$bytes,'path'=>$path] = $this->fetchImage($image);
        $original = pathinfo(rawurldecode(basename($path)),PATHINFO_FILENAME);
        $name = Str::limit(Str::slug($original) ?: Str::slug($gallery['title']) ?: 'shopify-image',100,'');
        $filename = $name.'-'.$imageId.'.'.$extension;

        return response()->streamDownload(function () use ($file) {
            try { fpassthru($file); } finally { fclose($file); }
        },$filename,[
            'Content-Type'=>'application/octet-stream',
            'Content-Length'=>(string)$bytes,
            'X-Content-Type-Options'=>'nosniff',
            'Cache-Control'=>'private, no-store',
        ]);
    }

    /**
     * Fetch an image already resolved from the authenticated Shopify gallery.
     * The caller owns the returned temporary stream and must close it.
     */
    public function fetchImage(array $image,int $maxBytes=self::MAX_BYTES): array
    {
        // Never proxy a URL supplied by the browser, or follow arbitrary redirects.
        // Product image URLs are resolved from the authenticated Shopify API.
        $url = $image['url'];
        $parts = parse_url($url);
        $host = strtolower($parts['host']??'');
        if (($parts['scheme']??'') !== 'https' || $host !== 'cdn.shopify.com'
            || isset($parts['user']) || isset($parts['pass']) || (isset($parts['port']) && $parts['port']!==443)) {
            throw new RuntimeException('Shopify returned an unsupported image host.');
        }

        $response = Http::withOptions(['stream'=>true,'allow_redirects'=>false,'read_timeout'=>15])
            ->connectTimeout(5)->timeout(30)->get($url);
        if (!$response->successful()) throw new RuntimeException('Shopify image download failed (HTTP '.$response->status().').');

        $mime = strtolower(trim(explode(';',$response->header('Content-Type')??'')[0]));
        $extension = match ($mime) {
            'image/jpeg','image/jpg'=>'jpg',
            'image/png'=>'png',
            'image/gif'=>'gif',
            'image/webp'=>'webp',
            'image/avif'=>'avif',
            'image/heic'=>'heic',
            'image/heif'=>'heif',
            'image/tiff'=>'tiff',
            'image/bmp'=>'bmp',
            'image/svg+xml'=>'svg',
            default=>throw new RuntimeException('Shopify did not return a supported image file.'),
        };
        $length = $response->header('Content-Length');
        if ($length && (int)$length > $maxBytes) throw new RuntimeException('The image exceeds the download size limit.');

        // Buffer to a temporary stream (spills to disk), avoiding an unbounded
        // in-memory response or a partially downloaded file on upstream failure.
        $body = $response->toPsrResponse()->getBody();
        $file = fopen('php://temp/maxmemory:2097152','w+b');
        if ($file === false) throw new RuntimeException('Unable to prepare image download.');
        $bytes = 0;
        $deadline = microtime(true)+60;
        try {
            while (!$body->eof()) {
                $chunk = $body->read(65536);
                if ($chunk === '' && !$body->eof()) throw new RuntimeException('Image download was interrupted.');
                $bytes += strlen($chunk);
                if ($bytes > $maxBytes || microtime(true)>$deadline) throw new RuntimeException('Image download exceeded the size or time limit.');
                if ($chunk !== '' && fwrite($file,$chunk)!==strlen($chunk)) throw new RuntimeException('Unable to save image download.');
            }
            if (!$bytes) throw new RuntimeException('Shopify returned an empty image.');
            rewind($file);
        } catch (\Throwable $e) {
            fclose($file);
            throw $e;
        } finally {
            $body->close();
        }

        return ['stream'=>$file,'extension'=>$extension,'bytes'=>$bytes,'path'=>$parts['path']??''];
    }
}

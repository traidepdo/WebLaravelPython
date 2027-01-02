<?php
namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Collection;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Blade;

class CollectionController extends Controller
{
    public function show(Request $request, string $slug)
    {
        $collection = Collection::where('slug', $slug)->firstOrFail();
        $html = $collection->builder_html ?? '';

        // 1. Quét toàn bộ ID sản phẩm được chèn trong HTML
        preg_match_all('/data-luxe-product="(\d+)"/', $html, $matches);
        $productIds = array_unique($matches[1] ?? []);

        // 2. Query 1 lần duy nhất (tránh N+1 query)
        $products = Product::with('primaryimage')
            ->whereIn('id', $productIds)
            ->get()
            ->keyBy('id');

        // 3. Thay thế an toàn thẻ có data-luxe-product bằng DOMDocument (tránh lỗi lồng nhiều thẻ div)
        $renderedHtml = $html;
        if (trim($html) !== '') {
            $dom = new \DOMDocument('1.0', 'UTF-8');
            libxml_use_internal_errors(true);
            $dom->loadHTML('<?xml encoding="utf-8" ?><div id="__luxe_root__">' . $html . '</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
            libxml_clear_errors();

            $xpath = new \DOMXPath($dom);
            $nodes = $xpath->query('//*[@data-luxe-product]');
            $wishlistIds = $request->user()
                ? $request->user()->wishlists()->pluck('product_id')->all()
                : [];

            if ($nodes) {
                foreach (iterator_to_array($nodes) as $node) {
                    if (!$node instanceof \DOMElement) {
                        continue;
                    }
                    $productId = (int) $node->getAttribute('data-luxe-product');
                    $product = $products->get($productId);

                    if (!$product) {
                        $node->parentNode?->removeChild($node);
                        continue;
                    }

                    $cardHtml = Blade::render(
                        '<x-user.product-card :product="$product" :is-wishlisted="$isWishlisted" />',
                        [
                            'product' => $product,
                            'isWishlisted' => in_array($product->id, $wishlistIds, true),
                        ]
                    );

                    $cardDom = new \DOMDocument('1.0', 'UTF-8');
                    $cardDom->loadHTML('<?xml encoding="utf-8" ?><div id="__card_root__">' . $cardHtml . '</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
                    $cardRoot = $cardDom->getElementById('__card_root__');

                    if ($cardRoot && $cardRoot->firstChild) {
                        $imported = $dom->importNode($cardRoot->firstChild, true);
                        $node->parentNode?->replaceChild($imported, $node);
                    }
                }
            }

            $root = $dom->getElementById('__luxe_root__');
            if ($root) {
                $renderedHtml = '';
                foreach ($root->childNodes as $child) {
                    $renderedHtml .= $dom->saveHTML($child);
                }
            }
        }

        return view('users.collections.show', compact('collection', 'renderedHtml'));
    }
}
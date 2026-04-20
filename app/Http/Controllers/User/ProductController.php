<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function show(Product $product): View
    {
        $product->load(['category', 'variants', 'images']);
        $canPurchase = $product->variants->where('stock', '>', 0)->isNotEmpty();

        $sizes = ProductVariant::query()
            ->where('product_id', $product->id)
            ->whereNotNull('size')
            ->where('size', '!=', '')
            ->distinct()
            ->orderBy('size')
            ->pluck('size')
            ->all();

        $colors = ProductVariant::query()
            ->where('product_id', $product->id)
            ->whereNotNull('color')
            ->where('color', '!=', '')
            ->distinct()
            ->orderBy('color')
            ->pluck('color')
            ->all();

        $systemColors = (array) config('atelier.system_colors', []);
        $colorHexMap = collect($systemColors)
            ->mapWithKeys(fn ($v, $k) => [$k => (string) ($v['hex'] ?? '')])
            ->all();

        $colorBgMap = [];
        foreach ($colors as $c) {
            $raw = trim((string) $c);
            $key = mb_strtolower($raw);

            $hex = null;
            if (preg_match('/^#([0-9a-f]{3}|[0-9a-f]{6})$/i', $raw)) {
                $hex = $raw;
            }

            $sysHex = $colorHexMap[$raw] ?? $colorHexMap[strtoupper($raw)] ?? null;
            $named = null;

            if (! $hex && ! $sysHex) {
                if (str_contains($key, 'black') || str_contains($key, 'onyx') || $key === 'den' || str_contains($key, 'đen')) {
                    $named = '#0b0b0b';
                } elseif (str_contains($key, 'white') || str_contains($key, 'ivory') || $key === 'trang' || str_contains($key, 'trắng') || str_contains($key, 'cream') || str_contains($key, 'crème')) {
                    $named = '#f0edec';
                } elseif (str_contains($key, 'charcoal') || str_contains($key, 'graphite')) {
                    $named = '#2d2d2d';
                } elseif (str_contains($key, 'gray') || str_contains($key, 'grey') || $key === 'xam' || str_contains($key, 'xám')) {
                    $named = '#7b7b7b';
                } elseif (str_contains($key, 'navy') || str_contains($key, 'midnight')) {
                    $named = '#0b1d3a';
                } elseif (str_contains($key, 'blue')) {
                    $named = '#1d4ed8';
                } elseif (str_contains($key, 'red') || str_contains($key, 'đỏ') || $key === 'do') {
                    $named = '#b91c1c';
                } elseif (str_contains($key, 'green') || str_contains($key, 'xanh lá') || str_contains($key, 'xanh la')) {
                    $named = '#166534';
                } elseif (str_contains($key, 'brown') || str_contains($key, 'tan') || str_contains($key, 'camel')) {
                    $named = '#8b5e34';
                } elseif (str_contains($key, 'beige') || str_contains($key, 'oat')) {
                    $named = '#d8c7a8';
                }
            }

            $colorBgMap[$raw] = $hex ?: $sysHex ?: $named ?: '#e5e2e1';
        }

        $related = Product::query()
            ->with('category')
            ->where('id', '!=', $product->id)
            ->where('category_id', $product->category_id)
            ->latest()
            ->limit(4)
            ->get();

        $isWishlisted = false;
        if (auth()->check()) {
            $isWishlisted = auth()->user()
                ->wishlistProducts()
                ->whereKey($product->id)
                ->exists();
        }

        return view('user.product-show', compact('product', 'canPurchase', 'sizes', 'colors', 'related', 'isWishlisted', 'colorHexMap', 'colorBgMap'));
    }
}

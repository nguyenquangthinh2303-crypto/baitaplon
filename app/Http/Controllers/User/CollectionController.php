<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CollectionController extends Controller
{
    public function index(Request $request): View
    {
        $query = Product::query()->with(['category', 'variants'])->latest();

        if ($request->filled('category')) {
            $query->where('category_id', $request->integer('category'));
        }

        if ($request->filled('q')) {
            $q = trim((string) $request->input('q', ''));
            $query->where(function ($qry) use ($q) {
                $qry->where('name', 'like', '%'.$q.'%')
                    ->orWhere('description', 'like', '%'.$q.'%');
            });
        }

        if ($request->filled('size')) {
            $size = trim((string) $request->input('size', ''));
            $query->whereHas('variants', function ($v) use ($size) {
                $v->where('size', $size);
            });
        }

        if ($request->filled('color')) {
            $color = trim((string) $request->input('color', ''));
            $query->whereHas('variants', function ($v) use ($color) {
                $v->where('color', $color);
            });
        }

        $min = $request->input('min_price');
        if ($min !== null && $min !== '') {
            $query->where('price', '>=', (float) $min);
        }

        $max = $request->input('max_price');
        if ($max !== null && $max !== '') {
            $query->where('price', '<=', (float) $max);
        }

        $sort = (string) $request->input('sort', 'newest');
        if ($sort === 'price_asc') {
            $query->orderBy('price');
        } elseif ($sort === 'price_desc') {
            $query->orderByDesc('price');
        } else {
            $query->latest();
        }

        $products = $query->paginate(9)->withQueryString();

        $categories = Category::orderBy('name')->get();
        $sizes = ProductVariant::query()
            ->whereNotNull('size')
            ->where('size', '!=', '')
            ->distinct()
            ->orderBy('size')
            ->pluck('size')
            ->all();

        $colors = ProductVariant::query()
            ->whereNotNull('color')
            ->where('color', '!=', '')
            ->distinct()
            ->orderBy('color')
            ->pluck('color')
            ->all();

        if ($request->boolean('partial') || $request->header('X-Requested-With') === 'XMLHttpRequest') {
            return view('user.partials.collection-grid', compact('products'));
        }

        return view('user.collection', compact('products', 'categories', 'sizes', 'colors', 'sort'));
    }
}


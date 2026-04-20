<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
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

        $products = $query->paginate(12)->withQueryString();
        $categories = Category::orderBy('name')->get();

        if ($request->boolean('partial') || $request->header('X-Requested-With') === 'XMLHttpRequest') {
            return view('user.partials.product-grid', compact('products'));
        }

        return view('user.home', compact('products', 'categories'));
    }
}

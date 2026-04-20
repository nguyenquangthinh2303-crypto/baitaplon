<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WishlistController extends Controller
{
    public function index(Request $request): View
    {
        $products = $request->user()
            ->wishlistProducts()
            ->with('category')
            ->latest('wishlists.created_at')
            ->paginate(12);

        return view('user.wishlist.index', compact('products'));
    }

    public function toggle(Request $request, Product $product): RedirectResponse
    {
        $user = $request->user();

        $exists = $user->wishlistProducts()->whereKey($product->id)->exists();
        if ($exists) {
            $user->wishlistProducts()->detach($product->id);

            return back()->with('success', 'Đã gỡ khỏi wishlist.');
        }

        $user->wishlistProducts()->attach($product->id);

        return back()->with('success', 'Đã thêm vào wishlist.');
    }
}


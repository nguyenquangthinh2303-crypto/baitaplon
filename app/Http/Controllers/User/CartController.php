<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\ProductVariant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class CartController extends Controller
{
    public const SESSION_KEY = 'cart';

    public function index(Request $request): View
    {
        $lines = self::linesFromSession($request);

        return view('user.cart', ['lines' => $lines]);
    }

    public function add(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'variant_id' => ['required', 'exists:product_variants,id'],
            'quantity' => ['required', 'integer', 'min:1', 'max:99'],
        ]);

        $variant = ProductVariant::with('product')->findOrFail($data['variant_id']);
        $qty = (int) $data['quantity'];

        if ($variant->stock < 1) {
            return back()->with('error', 'Biến thể này đã hết hàng.');
        }

        $cart = $request->session()->get(self::SESSION_KEY, []);
        $current = (int) ($cart[$variant->id] ?? 0);
        $merged = $current + $qty;
        $merged = min($merged, 99, $variant->stock);

        if ($merged < 1) {
            return back()->with('error', 'Không thể thêm số lượng yêu cầu (tồn kho).');
        }

        $cart[$variant->id] = $merged;
        $request->session()->put(self::SESSION_KEY, $cart);

        return redirect()->route('cart.index')->with('success', 'Đã thêm vào giỏ hàng.');
    }

    public function update(Request $request, ProductVariant $variant): RedirectResponse
    {
        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:0', 'max:99'],
        ]);

        $cart = $request->session()->get(self::SESSION_KEY, []);

        if (! array_key_exists($variant->id, $cart)) {
            return redirect()->route('cart.index')->with('error', 'Sản phẩm không có trong giỏ.');
        }

        $qty = (int) $data['quantity'];

        if ($qty === 0) {
            unset($cart[$variant->id]);
            $request->session()->put(self::SESSION_KEY, $cart);

            return redirect()->route('cart.index')->with('success', 'Đã xóa khỏi giỏ hàng.');
        }

        $qty = min($qty, max(0, $variant->stock), 99);
        if ($qty < 1) {
            unset($cart[$variant->id]);
            $request->session()->put(self::SESSION_KEY, $cart);

            return redirect()->route('cart.index')->with('error', 'Không đủ tồn kho cho số lượng này — đã gỡ khỏi giỏ.');
        }

        $cart[$variant->id] = $qty;
        $request->session()->put(self::SESSION_KEY, $cart);

        if ($request->expectsJson() || $request->header('X-Requested-With') === 'XMLHttpRequest') {
            return $this->cartJson($request);
        }

        return redirect()->route('cart.index')->with('success', 'Giỏ hàng đã cập nhật.');
    }

    public function remove(Request $request, ProductVariant $variant): RedirectResponse
    {
        $cart = $request->session()->get(self::SESSION_KEY, []);
        unset($cart[$variant->id]);
        $request->session()->put(self::SESSION_KEY, $cart);

        if ($request->expectsJson() || $request->header('X-Requested-With') === 'XMLHttpRequest') {
            return $this->cartJson($request);
        }

        return redirect()->route('cart.index')->with('success', 'Đã xóa khỏi giỏ hàng.');
    }

    private function cartJson(Request $request): Response
    {
        $lines = self::linesFromSession($request);
        $cartRaw = $request->session()->get(self::SESSION_KEY, []);
        $cartCount = is_array($cartRaw) ? array_sum($cartRaw) : 0;

        return response()->json([
            'html' => view('user.partials.cart-body', ['lines' => $lines])->render(),
            'cartCount' => $cartCount,
        ]);
    }

    /**
     * Đồng bộ session với DB: bỏ biến thể không còn, giới hạn theo tồn kho.
     *
     * @return array<int, array{variant: ProductVariant, quantity: int, subtotal: float}>
     */
    public static function linesFromSession(Request $request): array
    {
        $cart = $request->session()->get(self::SESSION_KEY, []);
        if (! is_array($cart) || $cart === []) {
            return [];
        }

        $ids = array_map('intval', array_keys($cart));
        $variants = ProductVariant::with('product')->whereIn('id', $ids)->get()->keyBy('id');

        $cleaned = [];
        $lines = [];

        foreach ($cart as $variantId => $quantity) {
            $vid = (int) $variantId;
            $variant = $variants->get($vid);
            if (! $variant) {
                continue;
            }

            $qty = max(0, (int) $quantity);
            $qty = min($qty, max(0, $variant->stock), 99);
            if ($qty < 1) {
                continue;
            }

            $cleaned[$vid] = $qty;
            $price = (float) $variant->product->price;
            $lines[] = [
                'variant' => $variant,
                'quantity' => $qty,
                'subtotal' => $price * $qty,
            ];
        }

        $request->session()->put(self::SESSION_KEY, $cleaned);

        return $lines;
    }

    /**
     * @param  array<int, array{variant: ProductVariant, quantity: int, subtotal: float}>  $lines
     */
    public static function cartTotal(array $lines): float
    {
        return (float) array_sum(array_column($lines, 'subtotal'));
    }
}

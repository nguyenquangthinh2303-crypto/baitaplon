<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\ProductVariant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function create(Request $request): View|RedirectResponse
    {
        $lines = CartController::linesFromSession($request);
        if ($lines === []) {
            return redirect()->route('cart.index')->with('error', 'Giỏ hàng trống.');
        }

        $total = CartController::cartTotal($lines);
        $user = $request->user();

        return view('user.checkout', [
            'lines' => $lines,
            'total' => $total,
            'defaultName' => $user->name,
            'defaultPhone' => '',
            'defaultAddress' => '',
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $lines = CartController::linesFromSession($request);
        if ($lines === []) {
            return redirect()->route('cart.index')->with('error', 'Giỏ hàng trống.');
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'address' => ['required', 'string', 'max:2000'],
        ]);

        DB::transaction(function () use ($request, $lines, $data) {
            $order = Order::create([
                'user_id' => $request->user()->id,
                'name' => $data['name'],
                'phone' => $data['phone'],
                'address' => $data['address'],
                'total' => 0,
                'status' => Order::STATUS_PENDING,
            ]);

            $sum = 0;

            foreach ($lines as $line) {
                $variantId = (int) $line['variant']->id;
                $q = (int) $line['quantity'];

                $variant = ProductVariant::with('product')->findOrFail($variantId);

                $affected = ProductVariant::query()
                    ->whereKey($variantId)
                    ->where('stock', '>=', $q)
                    ->decrement('stock', $q);

                if ($affected !== 1) {
                    throw ValidationException::withMessages([
                        'cart' => 'Giỏ hàng đã thay đổi (tồn kho không đủ). Vui lòng kiểm tra lại.',
                    ]);
                }

                $unit = (float) $variant->product->price;
                $lineTotal = $unit * $q;
                $sum += $lineTotal;

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $variant->product_id,
                    'variant_id' => $variant->id,
                    'quantity' => $q,
                    'price' => $unit,
                ]);
            }

            $order->update(['total' => $sum]);
        });

        $request->session()->forget(CartController::SESSION_KEY);

        return redirect()->route('orders.index')->with('success', 'Đặt hàng thành công (COD).');
    }
}

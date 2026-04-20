<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $query = Order::with('user')->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        if ($request->filled('q')) {
            $q = $request->string('q')->trim();
            $query->where(function ($qry) use ($q) {
                $qry->where('id', 'like', '%'.$q.'%')
                    ->orWhere('name', 'like', '%'.$q.'%')
                    ->orWhere('phone', 'like', '%'.$q.'%')
                    ->orWhere('address', 'like', '%'.$q.'%')
                    ->orWhereHas('user', function ($uq) use ($q) {
                        $uq->where('email', 'like', '%'.$q.'%')
                            ->orWhere('name', 'like', '%'.$q.'%');
                    });
            });
        }

        $orders = $query->paginate(10)->withQueryString();

        $now = now();
        $monthStart = $now->copy()->startOfMonth();
        $monthEnd = $now->copy()->endOfMonth();
        $todayStart = $now->copy()->startOfDay();
        $todayEnd = $now->copy()->endOfDay();

        $monthlyRevenue = (float) Order::query()
            ->where('status', Order::STATUS_COMPLETED)
            ->whereBetween('created_at', [$monthStart, $monthEnd])
            ->sum('total');

        $awaitingShipment = (int) Order::query()
            ->whereIn('status', [Order::STATUS_PENDING, Order::STATUS_SHIPPING])
            ->count();

        $vipToday = (int) Order::query()
            ->where('status', Order::STATUS_COMPLETED)
            ->whereBetween('created_at', [$todayStart, $todayEnd])
            ->count();

        if ($request->boolean('partial') || $request->expectsJson() || $request->header('X-Requested-With') === 'XMLHttpRequest') {
            return view('admin.orders.partials.ledger-table', compact('orders'));
        }

        return view('admin.orders.index', compact('orders', 'monthlyRevenue', 'awaitingShipment', 'vipToday'));
    }

    public function show(Order $order): View
    {
        $order->load('user', 'items.product.images', 'items.variant');

        return view('admin.orders.show', compact('order'));
    }

    public function export(Request $request)
    {
        $query = Order::query()->with('user')->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        if ($request->filled('q')) {
            $q = $request->string('q')->trim();
            $query->where(function ($qry) use ($q) {
                $qry->where('id', 'like', '%'.$q.'%')
                    ->orWhere('name', 'like', '%'.$q.'%')
                    ->orWhere('phone', 'like', '%'.$q.'%')
                    ->orWhere('address', 'like', '%'.$q.'%')
                    ->orWhereHas('user', function ($uq) use ($q) {
                        $uq->where('email', 'like', '%'.$q.'%')
                            ->orWhere('name', 'like', '%'.$q.'%');
                    });
            });
        }

        $filename = 'orders-ledger-'.now()->format('Ymd-His').'.csv';
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ];

        return response()->streamDownload(function () use ($query) {
            $out = fopen('php://output', 'w');
            // UTF-8 BOM for Excel
            fwrite($out, "\xEF\xBB\xBF");

            fputcsv($out, ['Order ID', 'Customer', 'Email', 'Phone', 'Address', 'Total', 'Status', 'Created At']);

            $query->chunk(500, function ($orders) use ($out) {
                foreach ($orders as $o) {
                    fputcsv($out, [
                        '#'.$o->id,
                        (string) $o->name,
                        (string) ($o->user?->email ?? ''),
                        (string) $o->phone,
                        preg_replace("/\\s+/", ' ', (string) $o->address),
                        (string) $o->total,
                        (string) $o->status,
                        (string) optional($o->created_at)->format('Y-m-d H:i:s'),
                    ]);
                }
            });

            fclose($out);
        }, $filename, $headers);
    }

    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in([
                Order::STATUS_PENDING,
                Order::STATUS_SHIPPING,
                Order::STATUS_COMPLETED,
                Order::STATUS_CANCELLED,
            ])],
        ]);

        $order->update(['status' => $data['status']]);

        return back()->with('success', 'Đã cập nhật trạng thái đơn hàng.');
    }
}

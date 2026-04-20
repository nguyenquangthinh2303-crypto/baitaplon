<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $now = CarbonImmutable::now();
        $thisStart = $now->subDays(30);
        $prevStart = $now->subDays(60);
        $prevEnd = $now->subDays(30);

        $revenueBase = Order::query()->where('status', '!=', Order::STATUS_CANCELLED);

        $totalRevenue = (float) (clone $revenueBase)->sum('total');
        $revThis = (float) (clone $revenueBase)->whereBetween('created_at', [$thisStart, $now])->sum('total');
        $revPrev = (float) (clone $revenueBase)->whereBetween('created_at', [$prevStart, $prevEnd])->sum('total');

        $revenueChangePct = $revPrev > 0 ? (($revThis - $revPrev) / $revPrev) * 100 : null;

        // 7 bars: weekly revenue totals (last 7 weeks)
        $bars = collect(range(0, 6))
            ->map(function (int $i) use ($now, $revenueBase) {
                $end = $now->subWeeks($i)->endOfWeek();
                $start = $end->startOfWeek();
                $sum = (float) (clone $revenueBase)->whereBetween('created_at', [$start, $end])->sum('total');

                return ['week' => $start->format('Y-m-d'), 'sum' => $sum];
            })
            ->reverse()
            ->values();

        $max = max(1.0, (float) $bars->max('sum'));
        $revenueBars = $bars->map(fn ($b) => (int) round(($b['sum'] / $max) * 90) + 10)->all(); // 10–100%

        $stats = [
            'orders_pending' => Order::where('status', Order::STATUS_PENDING)->count(),
            'products' => Product::count(),
            'users' => User::where('role', 'user')->count(),
        ];

        $activeUnits = (int) ProductVariant::query()->sum('stock');
        $recentOrders = Order::with(['user', 'items.product'])->latest()->limit(6)->get();

        return view('admin.dashboard', compact(
            'stats',
            'recentOrders',
            'totalRevenue',
            'revenueChangePct',
            'activeUnits',
            'revenueBars'
        ));
    }
}

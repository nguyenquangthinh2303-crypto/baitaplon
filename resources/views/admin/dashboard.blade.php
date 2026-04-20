@extends('layouts.admin')

@section('title', 'Tổng quan')

@section('content')
@php
    $labels = \App\Models\Order::statusLabels();
    $fmtMoney = fn (float $v) => number_format($v, 0, ',', '.').' ₫';
    $pct = $revenueChangePct;
@endphp

<div class="mb-16">
    <span class="text-secondary uppercase tracking-[0.3em] text-[10px] font-semibold">Operational Status</span>
    <h2 class="text-5xl font-headline mt-4 text-primary leading-tight">Workspace Overview</h2>
    <div class="w-24 h-1 bg-secondary mt-6"></div>
</div>

<div class="grid grid-cols-12 gap-8 mb-16">
    <div class="col-span-12 lg:col-span-8 bg-surface-container-low p-10 flex flex-col justify-between overflow-hidden relative">
        <div class="z-10">
            <p class="uppercase tracking-widest text-[11px] text-stone-500 mb-2">Total Revenue</p>
            <h3 class="text-6xl font-headline text-secondary tracking-tighter">{{ $fmtMoney($totalRevenue) }}</h3>
            <p class="text-xs text-stone-400 mt-4 flex items-center gap-2">
                @if($pct !== null)
                    <span class="material-symbols-outlined text-xs {{ $pct >= 0 ? 'text-green-600' : 'text-red-600' }}">north_east</span>
                    <span class="font-medium {{ $pct >= 0 ? 'text-green-600' : 'text-red-600' }}">
                        {{ ($pct >= 0 ? '+' : '').number_format($pct, 1, ',', '.') }}%
                    </span>
                    vs last 30 days
                @else
                    <span class="opacity-60">No comparison data</span>
                @endif
            </p>
        </div>

        <div class="mt-12 h-32 w-full flex items-end gap-1 overflow-hidden">
            @foreach($revenueBars as $i => $h)
                <div class="{{ $i >= count($revenueBars) - 3 ? 'bg-secondary/60' : 'bg-stone-200' }} w-full" style="height: {{ $h }}%"></div>
            @endforeach
        </div>
    </div>

    <div class="col-span-12 lg:col-span-4 flex flex-col gap-8">
        <div class="bg-primary p-8 flex flex-col justify-between">
            <div>
                <p class="uppercase tracking-widest text-[11px] text-stone-400 mb-2">Active Catalog</p>
                <h3 class="text-4xl font-headline text-white">{{ number_format($activeUnits) }} Units</h3>
            </div>
            <a class="text-white text-[10px] uppercase tracking-widest border-b border-white/20 pb-1 self-start hover:border-white transition-all" href="{{ route('admin.products.index') }}">View inventory</a>
        </div>

        <div class="bg-surface-container-highest p-8 flex flex-col justify-between">
            <div>
                <p class="uppercase tracking-widest text-[11px] text-stone-500 mb-2">Pending Orders</p>
                <h3 class="text-4xl font-headline text-primary">{{ number_format($stats['orders_pending']) }}</h3>
            </div>
            <a class="text-[10px] uppercase tracking-widest text-stone-500 hover:text-secondary transition-colors self-start" href="{{ route('admin.orders.index', ['status' => \App\Models\Order::STATUS_PENDING]) }}">
                Review queue
            </a>
        </div>
    </div>
</div>

<div class="grid grid-cols-12 gap-12 items-start">
    <div class="col-span-12 lg:col-span-7">
        <div class="flex justify-between items-end mb-8">
            <h4 class="text-2xl font-headline">Recent Orders</h4>
            <span class="text-[11px] uppercase tracking-widest text-stone-400">{{ str_pad((string) min(6, $recentOrders->count()), 2, '0', STR_PAD_LEFT) }} / {{ str_pad((string) $recentOrders->count(), 2, '0', STR_PAD_LEFT) }} Results</span>
        </div>
        <div class="space-y-2">
            @foreach($recentOrders as $o)
                @php
                    $firstItem = $o->items->first();
                    $desc = $firstItem ? ($firstItem->product->name) : 'Order';
                @endphp
                <a href="{{ route('admin.orders.show', $o) }}" class="flex items-center justify-between py-6 border-b border-stone-200/50 hover:bg-stone-50 transition-colors px-4">
                    <div class="flex gap-6 items-center min-w-0">
                        <div class="w-12 h-16 bg-stone-100 flex-shrink-0 overflow-hidden">
                            <img class="w-full h-full object-cover" src="{{ $firstItem?->product?->imageUrl() ?? asset('images/placeholder-product.svg') }}" alt=""/>
                        </div>
                        <div class="min-w-0">
                            <p class="text-sm font-medium">#SA-{{ str_pad((string) $o->id, 4, '0', STR_PAD_LEFT) }}</p>
                            <p class="text-[11px] uppercase tracking-widest text-stone-400 truncate">{{ $desc }}</p>
                        </div>
                    </div>
                    <div class="text-right shrink-0">
                        <p class="text-sm font-semibold">{{ $fmtMoney((float) $o->total) }}</p>
                        <p class="text-[10px] uppercase tracking-widest {{ $o->status === \App\Models\Order::STATUS_SHIPPING ? 'text-secondary' : 'text-stone-400' }} font-bold">
                            {{ $labels[$o->status] ?? $o->status }}
                        </p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>

    <div class="col-span-12 lg:col-span-5">
        <div class="bg-surface-container-low p-10 h-full border border-outline-variant/10">
            <p class="text-[10px] uppercase tracking-widest text-stone-400 mb-4">Stock Insights</p>
            <h4 class="text-3xl font-headline mb-6">Stock Insights</h4>
            <p class="text-sm text-on-surface-variant leading-relaxed max-w-md">
                Tổng sản phẩm: <strong>{{ number_format($stats['products']) }}</strong>. Khách hàng: <strong>{{ number_format($stats['users']) }}</strong>.
                Ưu tiên xử lý đơn chờ và kiểm tra tồn kho các biến thể bán chạy.
            </p>
            <a href="{{ route('admin.products.index') }}" class="mt-10 inline-flex items-center justify-center px-10 py-4 bg-primary text-white text-[10px] tracking-widest uppercase hover:bg-stone-800 transition-colors">
                Generate full report →
            </a>
        </div>
    </div>
</div>
@endsection

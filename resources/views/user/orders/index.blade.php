@extends('layouts.app')

@section('title', 'Đơn hàng — SILENT ATELIER')

@section('content')
@php
    $labels = \App\Models\Order::statusLabels();
@endphp

<div class="flex min-h-[calc(100vh-92px)] pt-0">
    @include('user.partials.member-sidebar')

    <main class="flex-1 md:ml-64 px-4 sm:px-6 md:px-20 py-10 md:py-12 bg-surface">
        <header class="mb-14 md:mb-16">
            <h1 class="font-headline text-4xl md:text-6xl tracking-tight text-primary mb-4 leading-none">Order Archive</h1>
            <div class="h-px w-24 bg-secondary/30 mb-8"></div>
            <p class="text-sm text-on-surface-variant max-w-lg tracking-wide leading-relaxed">
                Lịch sử đơn hàng của bạn. Xem trạng thái, theo dõi giao hàng và quản lý kho lưu trữ riêng tư.
            </p>
        </header>

        <div class="space-y-10 md:space-y-12">
            @forelse($orders as $order)
                @php
                    $items = $order->items ?? collect();
                    $thumbs = $items->take(2);
                    $more = max(0, $items->count() - $thumbs->count());

                    $status = (string) $order->status;
                    $dot = match ($status) {
                        \App\Models\Order::STATUS_COMPLETED => 'bg-secondary',
                        \App\Models\Order::STATUS_SHIPPING => 'bg-outline-variant',
                        \App\Models\Order::STATUS_PENDING => 'bg-outline-variant',
                        \App\Models\Order::STATUS_CANCELLED => 'bg-error',
                        default => 'bg-outline-variant',
                    };
                @endphp

                <article class="group relative bg-surface-container-low border-b border-outline-variant/10 pb-10 md:pb-12">
                    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-8">
                        <div class="flex-1 grid grid-cols-2 md:grid-cols-4 gap-8">
                            <div class="space-y-1">
                                <span class="text-[10px] tracking-widest text-on-surface-variant uppercase">Order Number</span>
                                <p class="font-body font-semibold text-primary">#SA-{{ str_pad((string) $order->id, 5, '0', STR_PAD_LEFT) }}</p>
                            </div>
                            <div class="space-y-1">
                                <span class="text-[10px] tracking-widest text-on-surface-variant uppercase">Purchase Date</span>
                                <p class="font-body text-primary">{{ $order->created_at->format('d/m/Y') }}</p>
                            </div>
                            <div class="space-y-1">
                                <span class="text-[10px] tracking-widest text-on-surface-variant uppercase">Total Value</span>
                                <p class="font-body text-primary">{{ number_format($order->total, 0, ',', '.') }} ₫</p>
                            </div>
                            <div class="space-y-1">
                                <span class="text-[10px] tracking-widest text-on-surface-variant uppercase">Current Status</span>
                                <div class="flex items-center gap-2">
                                    <span class="w-1.5 h-1.5 {{ $dot }}"></span>
                                    <p class="font-body uppercase tracking-tighter text-xs font-bold {{ $status === \App\Models\Order::STATUS_COMPLETED ? 'text-secondary' : 'text-on-surface-variant' }}">
                                        {{ $labels[$order->status] ?? $order->status }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center -space-x-4">
                            @foreach($thumbs as $it)
                                <div class="w-20 h-24 bg-surface-container-highest ring-4 ring-surface overflow-hidden">
                                    <img alt="{{ $it->product?->name ?? 'Product' }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" src="{{ $it->product?->imageUrl() ?? asset('images/placeholder-product.svg') }}"/>
                                </div>
                            @endforeach
                            @if($more > 0)
                                <div class="w-20 h-24 ring-4 ring-surface flex items-center justify-center text-[10px] text-on-surface-variant bg-surface-container-high">
                                    +{{ $more }}
                                </div>
                            @endif
                        </div>

                        <div class="flex items-center">
                            <a href="{{ route('orders.show', $order) }}" class="px-8 py-4 bg-primary text-white text-[10px] tracking-widest uppercase hover:bg-secondary transition-colors duration-300">
                                View Details
                            </a>
                        </div>
                    </div>
                </article>
            @empty
                <p class="text-primary/60">Chưa có đơn hàng.</p>
            @endforelse
        </div>

        <div class="flex justify-between items-center py-16 md:py-24 px-0 border-t border-outline-variant/15 mt-16 md:mt-24">
            <p class="text-[10px] tracking-widest uppercase opacity-40">
                Showing {{ $orders->count() }} of {{ $orders->total() }} acquisitions
            </p>
            <div class="flex items-center gap-8 text-[10px] tracking-widest uppercase">
                @if($orders->onFirstPage())
                    <span class="opacity-30">Previous</span>
                @else
                    <a class="hover:text-secondary transition-colors" href="{{ $orders->previousPageUrl() }}">Previous</a>
                @endif

                @if($orders->hasMorePages())
                    <a class="hover:text-secondary transition-colors" href="{{ $orders->nextPageUrl() }}">Next archive</a>
                @else
                    <span class="opacity-30">Next archive</span>
                @endif
            </div>
        </div>
    </main>
</div>
@endsection

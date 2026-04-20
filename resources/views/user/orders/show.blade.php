@extends('layouts.app')

@section('title', 'Đơn #'.$order->id.' — SILENT ATELIER')

@section('content')
@php
    $labels = \App\Models\Order::statusLabels();
    $status = (string) $order->status;
    $dot = match ($status) {
        \App\Models\Order::STATUS_COMPLETED => 'bg-secondary',
        \App\Models\Order::STATUS_SHIPPING => 'bg-outline-variant',
        \App\Models\Order::STATUS_PENDING => 'bg-outline-variant',
        \App\Models\Order::STATUS_CANCELLED => 'bg-error',
        default => 'bg-outline-variant',
    };
@endphp

<div class="flex min-h-[calc(100vh-92px)] pt-0">
    @include('user.partials.member-sidebar')

    <main class="flex-1 md:ml-64 px-4 sm:px-6 md:px-20 py-10 md:py-12 bg-surface">
        <header class="mb-14 md:mb-16">
            <p class="text-[10px] tracking-[0.3em] uppercase text-secondary mb-2">Order Detail</p>
            <h1 class="font-headline text-4xl md:text-6xl tracking-tight text-primary mb-4 leading-none">#SA-{{ str_pad((string) $order->id, 5, '0', STR_PAD_LEFT) }}</h1>
            <div class="h-px w-24 bg-secondary/30 mb-8"></div>
            <div class="flex items-center gap-2">
                <span class="w-1.5 h-1.5 {{ $dot }}"></span>
                <p class="text-xs tracking-widest uppercase {{ $status === \App\Models\Order::STATUS_COMPLETED ? 'text-secondary' : 'text-on-surface-variant' }}">
                    {{ $labels[$order->status] ?? $order->status }}
                </p>
            </div>
        </header>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 mb-14 md:mb-16">
            <section class="lg:col-span-7 bg-surface-container-low border border-outline-variant/10 p-8">
                <h2 class="text-[10px] tracking-widest uppercase text-on-surface-variant mb-6">Shipping Information</h2>
                <div class="space-y-3 text-sm">
                    <p class="text-primary">{{ $order->name }}</p>
                    <p class="text-primary/70">{{ $order->phone }}</p>
                    <p class="text-primary/70 whitespace-pre-line">{{ $order->address }}</p>
                </div>
            </section>

            <section class="lg:col-span-5 bg-surface-container-low border border-outline-variant/10 p-8">
                <h2 class="text-[10px] tracking-widest uppercase text-on-surface-variant mb-6">Order Summary</h2>
                <div class="space-y-6">
                    <div class="flex justify-between text-[10px] tracking-widest uppercase text-on-surface-variant">
                        <span>Subtotal</span>
                        <span class="text-primary font-medium">{{ number_format($order->total, 0, ',', '.') }} ₫</span>
                    </div>
                    <div class="flex justify-between text-[10px] tracking-widest uppercase text-on-surface-variant">
                        <span>Shipping</span>
                        <span class="text-secondary font-medium">Complimentary</span>
                    </div>
                    <div class="pt-6 border-t border-outline-variant/15 flex justify-between items-end">
                        <div class="text-[10px] tracking-widest uppercase text-on-surface-variant">Total</div>
                        <div class="font-headline text-3xl text-primary">{{ number_format($order->total, 0, ',', '.') }} ₫</div>
                    </div>
                </div>
            </section>
        </div>

        <section class="border-t border-outline-variant/15 pt-10">
            <h2 class="text-[10px] tracking-widest uppercase text-on-surface-variant mb-8">Items</h2>
            <div class="space-y-8">
                @foreach($order->items as $item)
                    <div class="flex flex-col sm:flex-row gap-6 pb-8 border-b border-outline-variant/10">
                        <div class="w-24 h-28 bg-surface-container-highest overflow-hidden shrink-0">
                            <img src="{{ $item->product?->imageUrl() ?? asset('images/placeholder-product.svg') }}" alt="{{ $item->product?->name ?? 'Product' }}" class="w-full h-full object-cover"/>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="font-headline text-lg truncate">{{ $item->product->name }}</p>
                            <p class="mt-2 text-[10px] tracking-widest uppercase opacity-50">
                                {{ $item->variant->size }} / {{ $item->variant->color }}
                            </p>
                            <p class="mt-4 text-sm text-on-surface-variant">
                                SL: <span class="tabular-nums">{{ $item->quantity }}</span>
                            </p>
                        </div>
                        <div class="text-right">
                            <p class="text-sm text-on-surface-variant">Line total</p>
                            <p class="font-headline text-xl">{{ number_format($item->price * $item->quantity, 0, ',', '.') }} ₫</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        <a href="{{ route('orders.index') }}" class="inline-block mt-12 text-[10px] tracking-widest uppercase text-primary/50 hover:text-secondary transition-colors">
            ← Back to archive
        </a>
    </main>
</div>
@endsection

@extends('layouts.admin')

@section('title', 'Đơn #'.$order->id)

@section('content')
@php
    $labels = \App\Models\Order::statusLabels();
    $statusLabel = $labels[$order->status] ?? $order->status;
@endphp

<div class="flex flex-col lg:flex-row lg:justify-between lg:items-end gap-8 mb-10">
    <div>
        <span class="text-[10px] tracking-[0.3em] uppercase text-secondary font-bold block mb-3">Order Detail</span>
        <h1 class="font-headline text-4xl tracking-tight">#SA-{{ str_pad((string) $order->id, 4, '0', STR_PAD_LEFT) }}</h1>
        <p class="mt-2 text-[11px] tracking-widest uppercase text-stone-500">
            {{ optional($order->created_at)->format('M d, Y • H:i') }} • {{ number_format((float) $order->total, 0, ',', '.') }} ₫
        </p>
    </div>
    <div class="flex flex-wrap gap-3">
        <a href="{{ route('admin.orders.index') }}" class="bg-white border border-stone-200 px-6 py-3 uppercase tracking-widest text-[10px] font-bold">
            Back to Ledger
        </a>
        <a href="{{ route('admin.orders.export', ['q' => $order->id]) }}" class="bg-primary text-white px-6 py-3 uppercase tracking-widest text-[10px] font-bold">
            Export This
        </a>
    </div>
</div>

<div class="grid grid-cols-12 gap-8 mb-12">
    <div class="col-span-12 lg:col-span-7 bg-white p-10 border border-stone-100">
        <div class="flex items-start justify-between gap-6">
            <div>
                <p class="text-[10px] tracking-[0.2em] uppercase text-stone-400 mb-2">Customer</p>
                <p class="text-lg font-semibold">{{ $order->user->name }}</p>
                <p class="text-[11px] text-stone-400">{{ $order->user->email }}</p>
            </div>
            <div class="text-right">
                <p class="text-[10px] tracking-[0.2em] uppercase text-stone-400 mb-2">Status</p>
                <span class="inline-flex items-center px-3 py-1 text-[10px] uppercase tracking-widest font-bold bg-stone-100 text-stone-800 border-l-2 border-stone-800">
                    {{ $statusLabel }}
                </span>
            </div>
        </div>

        <div class="mt-8 pt-8 border-t border-stone-100 grid sm:grid-cols-2 gap-8">
            <div>
                <p class="text-[10px] tracking-[0.2em] uppercase text-stone-400 mb-2">Recipient</p>
                <p class="text-sm">{{ $order->name }}</p>
                <p class="text-sm">{{ $order->phone }}</p>
            </div>
            <div>
                <p class="text-[10px] tracking-[0.2em] uppercase text-stone-400 mb-2">Address</p>
                <p class="text-sm whitespace-pre-line">{{ $order->address }}</p>
            </div>
        </div>
    </div>

    <div class="col-span-12 lg:col-span-5 bg-surface-container-low p-10">
        <p class="text-[10px] tracking-[0.2em] uppercase text-stone-400 mb-4">Update Status</p>
        <form id="status" action="{{ route('admin.orders.update-status', $order) }}" method="post" class="space-y-4">
            @csrf
            @method('PATCH')
            <select name="status" class="w-full bg-white border border-stone-200 py-3 px-4 text-[11px] tracking-widest uppercase focus:ring-1 focus:ring-primary">
                @foreach(\App\Models\Order::statusLabels() as $key => $label)
                    <option value="{{ $key }}" @selected($order->status === $key)>{{ $label }}</option>
                @endforeach
            </select>
            <button type="submit" class="w-full bg-primary text-white py-4 uppercase tracking-[0.2em] text-[10px] font-bold">
                Save
            </button>
            <p class="text-[11px] text-stone-500 leading-relaxed">
                Gợi ý: “Pending” → “Shipping” → “Completed”. Nếu hủy đơn, chọn “Cancelled”.
            </p>
        </form>
    </div>
</div>

@php
    $subTotal = 0.0;
@endphp

<div class="bg-white border border-stone-100">
    <div class="px-10 py-8 border-b border-stone-100 flex items-end justify-between gap-6">
        <div>
            <p class="text-[10px] tracking-[0.3em] uppercase text-secondary font-bold mb-2">Line Items</p>
            <h2 class="font-headline text-2xl">Purchased Pieces</h2>
        </div>
        <div class="text-right">
            <p class="text-[10px] tracking-[0.2em] uppercase text-stone-400">Total</p>
            <p class="font-headline text-2xl">{{ number_format((float) $order->total, 0, ',', '.') }} ₫</p>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
            <tr class="bg-surface-container-low">
                <th class="px-10 py-5 text-[10px] uppercase tracking-[0.2em] font-bold text-stone-400">Product</th>
                <th class="px-10 py-5 text-[10px] uppercase tracking-[0.2em] font-bold text-stone-400 text-center">Qty</th>
                <th class="px-10 py-5 text-[10px] uppercase tracking-[0.2em] font-bold text-stone-400 text-right">Unit</th>
                <th class="px-10 py-5 text-[10px] uppercase tracking-[0.2em] font-bold text-stone-400 text-right">Line</th>
            </tr>
            </thead>
            <tbody class="divide-y divide-stone-100">
            @foreach($order->items as $item)
                @php
                    $img = $item->product->images->first();
                    $thumb = $img ? $img->url() : $item->product->imageUrl();
                    $line = (float) $item->price * (int) $item->quantity;
                    $subTotal += $line;
                @endphp
                <tr class="hover:bg-surface-container-lowest transition-colors">
                    <td class="px-10 py-7">
                        <div class="flex items-center gap-5">
                            <div class="w-14 h-[72px] bg-stone-100 overflow-hidden grayscale hover:grayscale-0 transition-all">
                                <img src="{{ $thumb }}" alt="" class="w-full h-full object-cover" loading="lazy" decoding="async"/>
                            </div>
                            <div>
                                <p class="text-[13px] font-semibold">{{ $item->product->name }}</p>
                                <p class="text-[11px] text-stone-400 uppercase tracking-widest mt-1">
                                    {{ $item->variant->size }} / {{ $item->variant->color }}
                                </p>
                            </div>
                        </div>
                    </td>
                    <td class="px-10 py-7 text-center tabular-nums">{{ $item->quantity }}</td>
                    <td class="px-10 py-7 text-right tabular-nums">{{ number_format((float) $item->price, 0, ',', '.') }} ₫</td>
                    <td class="px-10 py-7 text-right font-semibold tabular-nums">{{ number_format($line, 0, ',', '.') }} ₫</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>

    <div class="px-10 py-8 border-t border-stone-100 flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4">
        <p class="text-[11px] tracking-widest uppercase text-stone-400">
            Subtotal: {{ number_format($subTotal, 0, ',', '.') }} ₫
        </p>
        <p class="text-[11px] tracking-widest uppercase text-stone-400">
            Grand Total: <span class="text-black font-bold">{{ number_format((float) $order->total, 0, ',', '.') }} ₫</span>
        </p>
    </div>
</div>
@endsection

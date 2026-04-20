@extends('layouts.admin')

@section('title', 'Đơn hàng')

@section('content')
@php
    $labels = \App\Models\Order::statusLabels();
    $status = (string) request('status', '');
    $q = (string) request('q', '');
@endphp

<section class="mb-12 flex flex-col lg:flex-row lg:justify-between lg:items-end gap-8">
    <div class="max-w-2xl">
        <span class="text-[11px] uppercase tracking-[0.3em] text-secondary font-bold mb-4 block">Archive {{ now()->year }}</span>
        <h2 class="text-5xl font-headline mb-4 leading-tight">Curated Transactions</h2>
        <p class="text-stone-500 font-light leading-relaxed">
            Sổ giao dịch số hoá cho các đơn hàng gần đây. Mỗi đơn là một “khoảnh khắc” trong hành trình mua sắm.
        </p>
    </div>
    <div class="flex flex-wrap gap-4">
        <button type="button" id="orders-filter-toggle" class="bg-surface-container-high px-6 py-3 uppercase tracking-widest text-[10px] font-bold flex items-center gap-2">
            <span class="material-symbols-outlined text-sm">filter_list</span>
            Filter
        </button>
        <a
            class="bg-primary text-white px-8 py-3 uppercase tracking-widest text-[10px] font-bold"
            href="{{ route('admin.orders.export', array_filter(['status' => $status ?: null, 'q' => $q ?: null])) }}"
        >
            Export Ledger
        </a>
    </div>
</section>

<div id="filters" class="mb-8 flex flex-col md:flex-row md:items-end gap-6">
    <form id="orders-filters-form" method="get" class="flex flex-col md:flex-row md:items-end gap-6 w-full">
        <div class="w-full md:max-w-md">
            <label class="block text-[10px] tracking-[0.2em] uppercase mb-2 text-stone-400">Search</label>
            <div class="relative flex items-center">
                <span class="material-symbols-outlined absolute left-3 text-stone-400 text-sm">search</span>
                <input name="q" value="{{ $q }}" class="w-full bg-surface-container-low border-none pl-10 pr-4 py-3 text-[11px] tracking-widest focus:ring-1 focus:ring-primary uppercase placeholder:text-stone-300" placeholder="SEARCH ORDERS..." type="text"/>
            </div>
        </div>
        <div class="min-w-[220px]">
            <label class="block text-[10px] tracking-[0.2em] uppercase mb-2 text-stone-400">Status</label>
            <select name="status" class="w-full bg-surface-container-low border-none py-3 text-[11px] tracking-widest focus:ring-1 focus:ring-primary uppercase">
                <option value="">All</option>
                @foreach($labels as $key => $label)
                    <option value="{{ $key }}" @selected($status === $key)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex gap-3">
            <button type="submit" class="bg-surface-container-high px-6 py-3 uppercase tracking-widest text-[10px] font-bold flex items-center gap-2">
                <span class="material-symbols-outlined text-sm">tune</span>
                Apply
            </button>
            @if($status || $q)
                <a href="{{ route('admin.orders.index') }}" class="bg-white border border-stone-200 px-6 py-3 uppercase tracking-widest text-[10px] font-bold">
                    Clear
                </a>
            @endif
        </div>
    </form>
</div>

<div id="orders-ledger-root">
    @include('admin.orders.partials.ledger-table', ['orders' => $orders])
</div>

<section class="mt-16 grid grid-cols-12 gap-8">
    <div class="col-span-12 md:col-span-4 bg-primary p-10 flex flex-col justify-between">
        <div>
            <span class="text-[10px] uppercase tracking-[0.3em] text-stone-400 font-bold mb-2 block">Monthly Revenue</span>
            <h3 class="text-4xl font-headline text-white">{{ number_format($monthlyRevenue, 0, ',', '.') }} ₫</h3>
        </div>
        <div class="mt-8 border-t border-white/10 pt-6">
            <p class="text-[11px] text-stone-400 leading-relaxed italic">"Excellence is not a singular act, but a habit of curation."</p>
        </div>
    </div>
    <div class="col-span-12 md:col-span-8 grid grid-cols-1 sm:grid-cols-2 gap-8">
        <div class="bg-surface-container-low p-10">
            <span class="material-symbols-outlined text-secondary text-3xl mb-4">local_shipping</span>
            <h4 class="text-[11px] uppercase tracking-widest font-bold text-stone-500 mb-2">Awaiting Shipment</h4>
            <p class="text-3xl font-light tabular-nums">{{ str_pad((string) $awaitingShipment, 2, '0', STR_PAD_LEFT) }} đơn</p>
        </div>
        <div class="bg-white p-10 border border-stone-100">
            <span class="material-symbols-outlined text-black text-3xl mb-4">stars</span>
            <h4 class="text-[11px] uppercase tracking-widest font-bold text-stone-500 mb-2">V.I.P Acquisitions</h4>
            <p class="text-3xl font-light tabular-nums">{{ str_pad((string) $vipToday, 2, '0', STR_PAD_LEFT) }} today</p>
        </div>
    </div>
</section>

<div class="mt-16 text-center opacity-20 pointer-events-none select-none">
    <p class="font-headline text-7xl md:text-8xl font-black uppercase tracking-tighter">Silent Atelier</p>
</div>

<script>
    (() => {
        const root = document.getElementById('orders-ledger-root');
        const form = document.getElementById('orders-filters-form');
        const toggle = document.getElementById('orders-filter-toggle');
        const filters = document.getElementById('filters');
        if (!root || !form || !window.fetch) return;

        const setLoading = (isLoading) => {
            root.style.opacity = isLoading ? '0.55' : '1';
            root.style.pointerEvents = isLoading ? 'none' : 'auto';
        };

        const buildUrl = (baseUrl, formEl) => {
            const url = new URL(baseUrl, window.location.origin);
            const data = new FormData(formEl);
            for (const [key, value] of data.entries()) {
                if (value === null || String(value).trim() === '') continue;
                url.searchParams.set(key, String(value));
            }
            url.searchParams.set('partial', '1');
            return url.toString();
        };

        const loadPartial = async (url) => {
            setLoading(true);
            try {
                const res = await fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
                if (!res.ok) throw new Error('bad_response');
                const html = await res.text();
                root.innerHTML = html;
                history.replaceState(null, '', url.replace(/([?&])partial=1(&|$)/, '$1').replace(/[?&]$/, ''));
            } finally {
                setLoading(false);
            }
        };

        if (toggle && filters) {
            toggle.addEventListener('click', () => {
                filters.scrollIntoView({ behavior: 'smooth', block: 'start' });
            });
        }

        form.addEventListener('submit', (e) => {
            e.preventDefault();
            loadPartial(buildUrl(form.action || window.location.pathname, form));
        });

        root.addEventListener('click', (e) => {
            const a = e.target?.closest?.('a');
            if (!a) return;
            const href = a.getAttribute('href') || '';
            if (!href.match(/[?&]page=\d+/)) return;
            e.preventDefault();
            const url = new URL(href, window.location.origin);
            url.searchParams.set('partial', '1');
            loadPartial(url.toString());
        });
    })();
</script>
@endsection

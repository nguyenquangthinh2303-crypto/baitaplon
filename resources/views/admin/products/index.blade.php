@extends('layouts.admin')

@section('title', 'Sản phẩm')

@section('content')
<div class="flex flex-col md:flex-row md:items-end justify-between mb-12 md:mb-16 gap-6">
    <div>
        <span class="text-[11px] uppercase tracking-[0.3em] text-secondary font-semibold mb-2 block">Curation</span>
        <h2 class="text-5xl font-headline leading-tight">Product Archive</h2>
    </div>
    <a href="{{ route('admin.products.create') }}" class="bg-[#C9A96E] text-white px-10 py-4 text-[11px] uppercase tracking-[0.2em] font-bold shadow-sm hover:brightness-110 transition-all flex items-center gap-2 self-start md:self-auto">
        <span class="material-symbols-outlined text-sm">add</span>
        <span>Add New Product</span>
    </a>
</div>

<div class="bg-surface-container-lowest overflow-hidden border border-outline-variant/10">
    <div class="grid grid-cols-12 px-6 py-6 border-b border-surface-container-high bg-surface-container-low">
        <div class="col-span-5 text-[10px] uppercase tracking-[0.2em] text-stone-400 font-bold">Product Details</div>
        <div class="col-span-2 text-[10px] uppercase tracking-[0.2em] text-stone-400 font-bold">Category</div>
        <div class="col-span-2 text-[10px] uppercase tracking-[0.2em] text-stone-400 font-bold">Price</div>
        <div class="col-span-1 text-[10px] uppercase tracking-[0.2em] text-stone-400 font-bold">Stock</div>
        <div class="col-span-2 text-[10px] uppercase tracking-[0.2em] text-stone-400 font-bold text-right">Actions</div>
    </div>

    @foreach($products as $p)
        @php
            $stock = (int) ($p->variants?->sum('stock') ?? 0);
            $badge = $stock < 5 ? 'bg-red-50 text-red-700' : ($stock < 20 ? 'bg-stone-100 text-stone-800' : 'bg-green-50 text-green-700');
        @endphp
        <div class="grid grid-cols-12 px-6 py-8 items-center hover:bg-surface-container-low/30 transition-colors group">
            <div class="col-span-5 flex items-center gap-6 min-w-0">
                <div class="w-20 h-24 bg-surface-container-highest overflow-hidden shrink-0">
                    <img alt="{{ $p->name }}" class="w-full h-full object-cover grayscale group-hover:grayscale-0 transition-all duration-700" src="{{ $p->imageUrl() }}"/>
                </div>
                <div class="min-w-0">
                    <h3 class="font-headline text-lg text-primary truncate">{{ $p->name }}</h3>
                    <p class="text-[11px] text-stone-500 mt-1 uppercase tracking-widest truncate">
                        ID: {{ $p->id }}
                    </p>
                </div>
            </div>

            <div class="col-span-2">
                <span class="text-[11px] uppercase tracking-widest text-stone-600">{{ $p->category->name }}</span>
            </div>

            <div class="col-span-2">
                <span class="text-[13px] font-medium font-body">{{ number_format($p->price, 0, ',', '.') }} ₫</span>
            </div>

            <div class="col-span-1">
                <span class="text-[13px] font-medium py-1 px-3 {{ $badge }}">{{ str_pad((string) $stock, 2, '0', STR_PAD_LEFT) }}</span>
            </div>

            <div class="col-span-2 flex justify-end gap-6">
                <a class="text-stone-400 hover:text-black transition-colors uppercase text-[10px] tracking-widest font-bold" href="{{ route('admin.products.edit', $p) }}">Edit</a>
                <form action="{{ route('admin.products.destroy', $p) }}" method="post" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-stone-300 hover:text-error transition-colors uppercase text-[10px] tracking-widest font-bold js-confirm-delete" data-confirm-title="Delete product" data-confirm-message="Xóa sản phẩm này? Hành động không thể hoàn tác.">
                        Delete
                    </button>
                </form>
            </div>
        </div>
    @endforeach
</div>

<div class="mt-10">
    {{ $products->links() }}
</div>
@endsection

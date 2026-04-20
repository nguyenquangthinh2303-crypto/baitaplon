@extends('layouts.admin')

@section('title', 'Danh mục')

@section('content')
<section class="pt-6 pb-10 max-w-7xl mx-auto">
    <div class="flex justify-between items-end mb-12">
        <div>
            <span class="text-[10px] tracking-[0.4em] text-secondary font-bold uppercase mb-4 block">Archive Inventory</span>
            <h2 class="text-5xl font-headline font-black tracking-tight text-primary">Category Management</h2>
        </div>
        <a href="{{ route('admin.categories.create') }}" class="px-10 py-4 bg-secondary text-white text-[11px] tracking-[0.2em] font-bold hover:bg-opacity-90 transition-all flex items-center gap-2">
            <span class="material-symbols-outlined text-[16px]">add</span>
            ADD NEW CATEGORY
        </a>
    </div>

    <div class="grid grid-cols-12 gap-8 mb-12">
        <div class="col-span-12 lg:col-span-8 bg-white p-12 border-l-4 border-primary">
            <h3 class="text-2xl font-headline mb-4">Editorial Philosophy</h3>
            <p class="text-stone-500 leading-relaxed max-w-2xl font-light italic">
                Categories are the silent skeletal structures of our boutique. Each collection must represent a distinct sensory experience, organized with architectural precision to guide our patrons through the Atelier's curation.
            </p>
        </div>
        <div class="col-span-12 lg:col-span-4 bg-stone-100 p-8 flex flex-col justify-center">
            <span class="text-[10px] tracking-widest text-stone-400 mb-2 uppercase">TOTAL CATEGORIES</span>
            <span class="text-4xl font-headline font-bold tabular-nums">{{ number_format($categories->total()) }}</span>
        </div>
    </div>

    <div class="flex items-center justify-between gap-6 mb-6">
        <form action="{{ route('admin.categories.index') }}" method="get" class="flex items-center gap-3 w-full max-w-md">
            <span class="material-symbols-outlined text-stone-400">search</span>
            <input
                name="q"
                value="{{ request('q') }}"
                class="w-full bg-transparent border-b border-stone-200 focus:border-black focus:ring-0 text-[10px] tracking-[0.2em] uppercase placeholder:text-stone-300 py-2"
                placeholder="SEARCH CATEGORIES..."
                type="text"
            />
        </form>
        @if(request()->filled('q'))
            <a href="{{ route('admin.categories.index') }}" class="text-[10px] tracking-[0.2em] font-bold text-stone-400 hover:text-black transition-colors uppercase">
                Clear
            </a>
        @endif
    </div>

    <div class="bg-white overflow-hidden border border-stone-100">
        <table class="w-full text-left border-collapse">
            <thead>
            <tr class="bg-stone-50">
                <th class="py-6 px-8 text-[10px] tracking-[0.2em] font-bold text-stone-400 uppercase">Image</th>
                <th class="py-6 px-8 text-[10px] tracking-[0.2em] font-bold text-stone-400 uppercase">Category Name</th>
                <th class="py-6 px-8 text-[10px] tracking-[0.2em] font-bold text-stone-400 uppercase">Description</th>
                <th class="py-6 px-8 text-[10px] tracking-[0.2em] font-bold text-stone-400 uppercase text-center">Products</th>
                <th class="py-6 px-8 text-[10px] tracking-[0.2em] font-bold text-stone-400 uppercase text-right">Actions</th>
            </tr>
            </thead>
            <tbody class="divide-y divide-stone-100">
            @forelse($categories as $cat)
                <tr class="hover:bg-stone-50/50 transition-colors group">
                    <td class="py-6 px-8">
                        <div class="w-16 h-20 bg-stone-100 grayscale hover:grayscale-0 transition-all overflow-hidden">
                            <img
                                alt="{{ $cat->name }}"
                                class="w-full h-full object-cover"
                                src="{{ $cat->imageUrl() }}"
                                loading="lazy"
                                decoding="async"
                            />
                        </div>
                    </td>
                    <td class="py-6 px-8">
                        <span class="font-headline font-bold text-lg block">{{ $cat->name }}</span>
                        <span class="text-[9px] tracking-widest text-stone-400 uppercase">ID: CAT-{{ str_pad((string) $cat->id, 4, '0', STR_PAD_LEFT) }}</span>
                    </td>
                    <td class="py-6 px-8">
                        <p class="text-stone-500 text-sm font-light max-w-xs truncate">
                            Bộ sưu tập theo chủ đề “{{ $cat->name }}” — tinh giản, kiến trúc, và tập trung vào phom dáng.
                        </p>
                    </td>
                    <td class="py-6 px-8 text-center">
                        <span class="text-sm font-medium tabular-nums">{{ number_format($cat->products_count) }}</span>
                    </td>
                    <td class="py-6 px-8 text-right">
                        <div class="flex justify-end space-x-4 opacity-0 group-hover:opacity-100 transition-opacity">
                            <a class="text-primary hover:text-secondary transition-colors" href="{{ route('admin.categories.edit', $cat) }}" aria-label="Edit">
                                <span class="material-symbols-outlined text-[20px]">edit</span>
                            </a>
                            <form action="{{ route('admin.categories.destroy', $cat) }}" method="post">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-stone-300 hover:text-error transition-colors js-confirm-delete" data-confirm-title="Delete category" data-confirm-message="Xóa danh mục này? Các sản phẩm thuộc danh mục có thể bị ảnh hưởng theo thiết lập quan hệ.">
                                    <span class="material-symbols-outlined text-[20px]">delete</span>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="py-14 px-8 text-stone-400 text-sm">
                        Chưa có danh mục nào.
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-10 flex flex-col md:flex-row md:justify-between md:items-center gap-6 py-8 border-t border-stone-200">
        <span class="text-[10px] tracking-[0.2em] font-medium text-stone-400 uppercase">
            SHOWING {{ $categories->count() ? ($categories->firstItem() ?? 0) : 0 }}-{{ $categories->count() ? ($categories->lastItem() ?? 0) : 0 }}
            OF {{ $categories->total() }} COLLECTIONS
        </span>
        <div class="text-[10px] tracking-[0.3em] font-black text-primary uppercase">
            {{ str_pad((string) $categories->currentPage(), 2, '0', STR_PAD_LEFT) }} / {{ str_pad((string) $categories->lastPage(), 2, '0', STR_PAD_LEFT) }}
        </div>
        <div class="flex space-x-6 items-center">
            @if($categories->onFirstPage())
                <span class="text-[10px] tracking-[0.2em] font-bold text-stone-300 cursor-not-allowed uppercase">Prev</span>
            @else
                <a class="text-[10px] tracking-[0.2em] font-bold text-primary hover:opacity-50 transition-opacity uppercase" href="{{ $categories->previousPageUrl() }}">Prev</a>
            @endif

            @if($categories->hasMorePages())
                <a class="text-[10px] tracking-[0.2em] font-bold text-primary hover:opacity-50 transition-opacity uppercase" href="{{ $categories->nextPageUrl() }}">Next</a>
            @else
                <span class="text-[10px] tracking-[0.2em] font-bold text-stone-300 cursor-not-allowed uppercase">Next</span>
            @endif
        </div>
    </div>
</section>
@endsection

@extends('layouts.admin')

@section('title', 'Sửa sản phẩm')

@section('content')
<div class="flex items-end justify-between mb-12">
    <div>
        <span class="text-[11px] uppercase tracking-[0.3em] text-secondary font-semibold mb-2 block">Curation</span>
        <h1 class="text-5xl font-headline leading-tight">Edit Product</h1>
        <p class="mt-2 text-[11px] tracking-widest uppercase text-stone-500">ID: {{ $product->id }}</p>
    </div>
    <a href="{{ route('admin.products.index') }}" class="text-[10px] uppercase tracking-widest text-stone-400 hover:text-secondary transition-colors">Back</a>
</div>

<form action="{{ route('admin.products.update', $product) }}" method="post" enctype="multipart/form-data" class="max-w-3xl space-y-10">
    @csrf
    @method('PUT')
    <div>
        <label class="block text-[10px] tracking-widest uppercase text-on-surface-variant mb-2">Product Name</label>
        <input type="text" name="name" value="{{ old('name', $product->name) }}" required class="w-full border-b border-outline-variant bg-transparent py-3 focus:outline-none focus:border-primary transition-colors text-sm"/>
    </div>
    <div>
        <label class="block text-[10px] tracking-widest uppercase text-on-surface-variant mb-2">Description</label>
        <textarea name="description" rows="4" class="w-full border border-outline-variant/30 bg-surface-container-low px-4 py-3 text-sm focus:outline-none focus:border-primary">{{ old('description', $product->description) }}</textarea>
    </div>
    <div class="grid sm:grid-cols-2 gap-6">
        <div>
            <label class="block text-[10px] tracking-widest uppercase text-on-surface-variant mb-2">Price (₫)</label>
            <input type="number" name="price" value="{{ old('price', $product->price) }}" min="0" step="1000" required class="w-full border-b border-outline-variant bg-transparent py-3 focus:outline-none focus:border-primary transition-colors text-sm"/>
        </div>
        <div>
            <label class="block text-[10px] tracking-widest uppercase text-on-surface-variant mb-2">Category</label>
            <select name="category_id" required class="w-full border-b border-outline-variant bg-transparent py-3 focus:outline-none focus:border-primary transition-colors text-sm">
                @foreach($categories as $c)
                    <option value="{{ $c->id }}" @selected(old('category_id', $product->category_id) == $c->id)>{{ $c->name }}</option>
                @endforeach
            </select>
        </div>
    </div>
    <div>
        <label class="block text-[10px] tracking-widest uppercase text-on-surface-variant mb-2">Images (max 4)</label>

        @if($product->images->isNotEmpty())
            <div id="existing-images" class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-4">
                @foreach($product->images->take(4) as $img)
                    <label class="relative block aspect-[4/5] bg-surface-container overflow-hidden border border-outline-variant/10">
                        <img src="{{ $img->url() }}" alt="" class="w-full h-full object-cover"/>
                        <div class="absolute inset-0 bg-black/0 hover:bg-black/10 transition-colors"></div>
                        <div class="absolute top-2 left-2 bg-surface/90 border border-outline-variant/20 px-2 py-1 text-[10px] tracking-widest uppercase">
                            <input type="checkbox" name="remove_images[]" value="{{ $img->id }}" class="align-middle mr-2 js-remove-image">
                            Remove
                        </div>
                    </label>
                @endforeach
            </div>
            <p class="text-[11px] text-on-surface-variant/60 mb-3">Tick “Remove” để xóa ảnh. Bạn có thể upload thêm để đủ tối đa 4 ảnh.</p>
        @endif

        <input id="images-input" type="file" name="images[]" accept="image/*" multiple class="text-sm"/>
        <div id="images-preview" class="mt-4 grid grid-cols-2 sm:grid-cols-4 gap-4"></div>
    </div>

    <div>
        <p class="text-[10px] tracking-widest uppercase text-on-surface-variant mb-4">Sizes</p>
        @error('sizes')
            <p class="mb-3 text-sm text-error">{{ $message }}</p>
        @enderror

        @php
            $selectedSizes = old('sizes');
            if (! is_array($selectedSizes)) {
                $selectedSizes = $product->variants->pluck('size')->unique()->values()->all();
            }
        @endphp

        <div class="flex flex-wrap gap-4">
            @foreach($systemSizes as $sz)
                <label class="inline-flex items-center gap-2 bg-surface-container-low border border-outline-variant/10 px-4 py-3">
                    <input type="checkbox" name="sizes[]" value="{{ $sz }}" @checked(in_array($sz, (array) $selectedSizes, true)) class="rounded border-outline-variant/40">
                    <span class="text-[11px] tracking-widest uppercase">{{ $sz }}</span>
                </label>
            @endforeach
        </div>
        <p class="mt-2 text-[11px] text-on-surface-variant/60">Tích size để hiện ở trang chi tiết sản phẩm và quản lý tồn kho theo từng size.</p>
    </div>

    <div>
        <p class="text-[10px] tracking-widest uppercase text-on-surface-variant mb-4">Color variants (system colors)</p>
        @error('colors')
            <p class="mb-3 text-sm text-error">{{ $message }}</p>
        @enderror
        @error('stocks')
            <p class="mb-3 text-sm text-error">{{ $message }}</p>
        @enderror

        @php
            $oldColors = old('colors');
            $fromDbColors = $product->variants
                ->pluck('color')
                ->unique()
                ->mapWithKeys(fn ($c) => [$c => ['enabled' => 1]])
                ->toArray();
            $rows = is_array($oldColors) ? $oldColors : $fromDbColors;

            $oldStocks = old('stocks');
            $fromDbStocks = [];
            foreach ($product->variants as $v) {
                $fromDbStocks[$v->color][$v->size] = $v->stock;
            }
            $stocksMatrix = is_array($oldStocks) ? $oldStocks : $fromDbStocks;
        @endphp

        <div class="space-y-6">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                @foreach($systemColors as $key => $meta)
                    @php
                        $enabled = (bool) (($rows[$key]['enabled'] ?? 0));
                        $hex = $meta['hex'] ?? '#e5e2e1';
                        $ring = in_array(strtolower($hex), ['#f0edec', '#e5e2e1'], true) ? 'ring-1 ring-outline-variant' : '';
                    @endphp
                    <label class="flex items-center gap-4 bg-surface-container-low border border-outline-variant/10 p-4">
                        <input type="checkbox" name="colors[{{ $key }}][enabled]" value="1" @checked($enabled) class="rounded border-outline-variant/40 js-color-enabled" data-color="{{ $key }}">
                        <span class="w-6 h-6 {{ $ring }}" style="background-color: {{ $hex }};"></span>
                        <span class="text-[11px] tracking-widest uppercase flex-1">{{ $meta['label'] ?? $key }}</span>
                        <span class="text-[10px] tracking-widest uppercase text-on-surface-variant/60">Enable</span>
                    </label>
                @endforeach
            </div>

            <div class="overflow-x-auto border border-outline-variant/10">
                <table class="min-w-full text-sm">
                    <thead class="bg-surface-container-low">
                    <tr>
                        <th class="text-left p-3 text-[10px] tracking-widest uppercase text-on-surface-variant">Color</th>
                        @foreach($systemSizes as $sz)
                            <th class="text-right p-3 text-[10px] tracking-widest uppercase text-on-surface-variant">{{ $sz }}</th>
                        @endforeach
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($systemColors as $key => $meta)
                        @php
                            $hex = $meta['hex'] ?? '#e5e2e1';
                            $label = $meta['label'] ?? $key;
                        @endphp
                        <tr class="border-t border-outline-variant/10" data-color-row="{{ $key }}">
                            <td class="p-3">
                                <div class="flex items-center gap-3">
                                    <span class="w-4 h-4" style="background-color: {{ $hex }};"></span>
                                    <span class="text-[11px] tracking-widest uppercase">{{ $label }}</span>
                                </div>
                            </td>
                            @foreach($systemSizes as $sz)
                                @php
                                    $val = (int) (($stocksMatrix[$key][$sz] ?? 0));
                                @endphp
                                <td class="p-3 text-right">
                                    <input
                                        type="number"
                                        min="0"
                                        name="stocks[{{ $key }}][{{ $sz }}]"
                                        value="{{ $val }}"
                                        class="w-24 bg-transparent border-b border-outline-variant py-2 text-sm focus:ring-0 focus:border-primary text-right js-stock"
                                        data-color="{{ $key }}"
                                        data-size="{{ $sz }}"
                                        placeholder="0"
                                    >
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            <p class="text-[11px] text-on-surface-variant/60">Nhập tồn kho cho từng biến thể (màu × size). Hệ thống chỉ tạo biến thể có tồn kho &gt; 0.</p>
        </div>
    </div>

    <button type="submit" class="px-10 py-4 bg-primary text-white text-[10px] tracking-widest uppercase hover:bg-stone-800 transition-colors">
        Update
    </button>
</form>

<script>
    (() => {
        const input = document.getElementById('images-input');
        const preview = document.getElementById('images-preview');
        const existing = document.getElementById('existing-images');
        if (!input || !preview) return;

        const render = () => {
            preview.innerHTML = '';
            const files = [...(input.files || [])].slice(0, 4);
            files.forEach((file, idx) => {
                const url = URL.createObjectURL(file);
                const wrap = document.createElement('div');
                wrap.className = 'relative aspect-[4/5] bg-surface-container overflow-hidden border border-outline-variant/10';

                const img = document.createElement('img');
                img.src = url;
                img.alt = `preview-${idx+1}`;
                img.className = 'w-full h-full object-cover';

                const tag = document.createElement('div');
                tag.className = 'absolute top-2 left-2 bg-surface/90 border border-outline-variant/20 px-2 py-1 text-[10px] tracking-widest uppercase';
                tag.textContent = `New #${idx+1}`;

                wrap.appendChild(img);
                wrap.appendChild(tag);
                preview.appendChild(wrap);
            });
        };

        input.addEventListener('change', render);
        render();

        // Instant hide existing images when tick Remove
        if (existing) {
            existing.addEventListener('change', (e) => {
                const cb = e.target?.closest?.('.js-remove-image');
                if (!cb) return;
                const card = cb.closest('label');
                if (!card) return;
                card.style.opacity = cb.checked ? '0.35' : '1';
                card.style.filter = cb.checked ? 'grayscale(1)' : 'none';
            });
        }
    })();
</script>

<script>
    (() => {
        const sizeChecks = [...document.querySelectorAll('input[name="sizes[]"]')];
        const colorChecks = [...document.querySelectorAll('.js-color-enabled')];
        const stocks = [...document.querySelectorAll('.js-stock')];

        const refresh = () => {
            const enabledColors = new Set(colorChecks.filter(c => c.checked).map(c => c.dataset.color));
            const enabledSizes = new Set(sizeChecks.filter(s => s.checked).map(s => s.value));

            stocks.forEach(inp => {
                const ok = enabledColors.has(inp.dataset.color) && enabledSizes.has(inp.dataset.size);
                inp.disabled = !ok;
                inp.classList.toggle('opacity-40', !ok);
                inp.classList.toggle('cursor-not-allowed', !ok);
            });
        };

        [...sizeChecks, ...colorChecks].forEach(el => el.addEventListener('change', refresh));
        refresh();
    })();
</script>
@endsection

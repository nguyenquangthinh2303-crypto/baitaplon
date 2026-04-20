@extends('layouts.app')

@section('title', 'Collections — SILENT ATELIER')

@section('content')
<header class="px-4 sm:px-6 md:px-12 pt-10 md:pt-16 pb-10 md:pb-12">
    <div class="max-w-7xl mx-auto">
        <h1 class="font-headline text-4xl md:text-6xl lg:text-7xl tracking-tight leading-tight mb-4">The Summer Series</h1>
        <p class="font-body text-sm uppercase tracking-[0.2em] opacity-60 max-w-xl">
            A curation of movement and silence. Architecturally tailored silhouettes crafted from sustainable silks and heritage linens.
        </p>
    </div>
</header>

<section class="px-4 sm:px-6 md:px-12 mb-10 md:mb-12 sticky top-[72px] md:top-[92px] z-40 bg-surface/80 backdrop-blur-xl">
    <div class="max-w-7xl mx-auto py-5 md:py-6 border-t border-b border-outline-variant/15">
        <form id="collection-filters-form" method="get" action="{{ route('collections.index') }}" class="flex flex-col md:flex-row justify-between md:items-center gap-6">
            <div class="flex flex-wrap gap-x-8 gap-y-4">
                <label class="flex items-center gap-2 text-[10px] tracking-widest uppercase">
                    <span>Category</span>
                    <select name="category" class="bg-transparent border-0 border-b border-primary/10 px-0 py-1 text-[10px] tracking-widest uppercase focus:ring-0 focus:border-primary">
                        <option value="">All</option>
                        @foreach($categories as $c)
                            <option value="{{ $c->id }}" @selected(request('category') == $c->id)>{{ $c->name }}</option>
                        @endforeach
                    </select>
                </label>

                <label class="flex items-center gap-2 text-[10px] tracking-widest uppercase">
                    <span>Size</span>
                    <select name="size" class="bg-transparent border-0 border-b border-primary/10 px-0 py-1 text-[10px] tracking-widest uppercase focus:ring-0 focus:border-primary">
                        <option value="">All</option>
                        @foreach($sizes as $s)
                            <option value="{{ $s }}" @selected(request('size') == $s)>{{ $s }}</option>
                        @endforeach
                    </select>
                </label>

                <label class="flex items-center gap-2 text-[10px] tracking-widest uppercase">
                    <span>Color</span>
                    <select name="color" class="bg-transparent border-0 border-b border-primary/10 px-0 py-1 text-[10px] tracking-widest uppercase focus:ring-0 focus:border-primary">
                        <option value="">All</option>
                        @foreach($colors as $c)
                            <option value="{{ $c }}" @selected(request('color') == $c)>{{ $c }}</option>
                        @endforeach
                    </select>
                </label>

                <label class="flex items-center gap-2 text-[10px] tracking-widest uppercase">
                    <span>Price</span>
                    <input name="min_price" value="{{ request('min_price') }}" inputmode="decimal" placeholder="Min" class="w-16 bg-transparent border-0 border-b border-primary/10 px-0 py-1 text-[10px] tracking-widest uppercase focus:ring-0 focus:border-primary placeholder:text-primary/30"/>
                    <span class="opacity-40">—</span>
                    <input name="max_price" value="{{ request('max_price') }}" inputmode="decimal" placeholder="Max" class="w-16 bg-transparent border-0 border-b border-primary/10 px-0 py-1 text-[10px] tracking-widest uppercase focus:ring-0 focus:border-primary placeholder:text-primary/30"/>
                </label>

                <label class="flex items-center gap-2 text-[10px] tracking-widest uppercase">
                    <span class="opacity-50">Search</span>
                    <input name="q" value="{{ request('q') }}" placeholder="Name…" class="w-40 bg-transparent border-0 border-b border-primary/10 px-0 py-1 text-[10px] tracking-widest uppercase focus:ring-0 focus:border-primary placeholder:text-primary/30"/>
                </label>
            </div>

            <div class="flex items-center gap-4">
                <label class="flex items-center gap-2 text-[10px] tracking-widest uppercase">
                    <span class="opacity-50">Sort By:</span>
                    <select name="sort" class="bg-transparent border-0 border-b border-primary/10 px-0 py-1 text-[10px] tracking-widest uppercase focus:ring-0 focus:border-primary">
                        <option value="newest" @selected($sort === 'newest')>Newest</option>
                        <option value="price_asc" @selected($sort === 'price_asc')>Price ↑</option>
                        <option value="price_desc" @selected($sort === 'price_desc')>Price ↓</option>
                    </select>
                </label>

                <button type="submit" class="bg-primary text-white px-6 py-3 text-[10px] tracking-widest uppercase hover:bg-secondary transition-colors">
                    Apply
                </button>
            </div>
        </form>
    </div>
</section>

<main class="px-4 sm:px-6 md:px-12 mb-20 md:mb-32">
    <div class="max-w-7xl mx-auto">
        <div id="collection-results">
            @include('user.partials.collection-grid', ['products' => $products])
        </div>
    </div>
</main>

<script>
    (() => {
        const form = document.getElementById('collection-filters-form');
        const results = document.getElementById('collection-results');
        if (!form || !results || !window.fetch) return;

        const setLoading = (isLoading) => {
            results.style.opacity = isLoading ? '0.55' : '1';
            results.style.pointerEvents = isLoading ? 'none' : 'auto';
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

        const cleanUrl = (url) => url.replace(/([?&])partial=1(&|$)/, '$1').replace(/[?&]$/, '');

        const loadPartial = async (url) => {
            setLoading(true);
            try {
                const res = await fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
                if (!res.ok) throw new Error('bad_response');
                const html = await res.text();
                results.innerHTML = html;
                history.replaceState(null, '', cleanUrl(url));
                window.scrollTo({ top: 0, behavior: 'smooth' });
            } finally {
                setLoading(false);
            }
        };

        form.addEventListener('submit', (e) => {
            e.preventDefault();
            loadPartial(buildUrl(form.action, form));
        });

        results.addEventListener('click', (e) => {
            const a = e.target?.closest?.('a');
            if (!a) return;
            const href = a.getAttribute('href') || '';
            if (!href || href.includes('/products/')) return;
            if (!href.match(/[?&]page=\d+/)) return;
            e.preventDefault();
            const url = new URL(href, window.location.origin);
            url.searchParams.set('partial', '1');
            loadPartial(url.toString());
        });
    })();
</script>
@endsection


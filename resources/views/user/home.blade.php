@extends('layouts.app')

@section('title', 'Cửa hàng — SILENT ATELIER')

@section('content')
@php
    $focus = (string) request('focus', '');
    $heroImage = config('atelier.home_hero_image_url')
        ?: 'https://lh3.googleusercontent.com/aida-public/AB6AXuBiqA_oHKf7zRALb3CelSV5LKTjbO93ZGrE6yw-5oDjzdP4ytPpmrE7CPkLrSJVfS0qfVmtPas1Ivk8LsbEnOicCRmnXlO_uxti58BSo8Vd_9KAiDthBk88zn24kZWS7JScLg5yBl1FNJGK6kVa3pGaDE5LtraKshbiQIYPHX8QldM7C0Iw20QSv5eAylUSC2TXG2RduiJSACuL172apaDm0baz_TUubtPoiOzhrfl8ljErkjdo6pbjLkWjGTWd_wkUogq_i3EIK_L4';
@endphp

<section class="relative h-[100svh] w-full flex items-center overflow-hidden">
    <div class="absolute inset-0 z-0">
        <img
            alt="High-end fashion model"
            class="w-full h-full object-cover object-center grayscale hover:grayscale-0 transition-all duration-[2000ms]"
            src="{{ $heroImage }}"
            loading="eager"
            decoding="async"
            referrerpolicy="no-referrer"
        />
        <div class="absolute inset-0 bg-black/10"></div>
    </div>

    <div class="relative z-10 w-full max-w-screen-2xl mx-auto px-4 sm:px-6 md:px-12 mt-16">
        <div class="max-w-2xl">
            <p class="text-[0.65rem] font-medium text-white mb-6 tracking-[0.3em] uppercase">New Arrivals / FW24</p>
            <h1 class="font-headline text-white font-bold leading-[0.9] tracking-[-0.05em] mb-10 text-[clamp(3rem,8vw,9rem)]">
                THE NEW<br/>COLLECTION
            </h1>
            <div class="flex items-center gap-8 sm:gap-12">
                <a
                    class="bg-primary text-white px-10 sm:px-16 py-4 sm:py-5 text-[11px] tracking-widest font-bold hover:bg-secondary transition-colors duration-500 uppercase"
                    href="{{ route('home', ['focus' => 'curation', 'category' => request('category'), 'q' => request('q')]) }}"
                >
                    Shop now
                </a>
                <a
                    class="hidden md:flex items-center gap-4 text-white/60 hover:text-white transition-colors cursor-pointer group"
                    href="{{ route('home', ['focus' => 'categories', 'category' => request('category'), 'q' => request('q')]) }}"
                >
                    <span class="text-[11px] tracking-widest font-medium uppercase">View curation</span>
                    <span class="material-symbols-outlined text-lg group-hover:translate-x-1 transition-transform">arrow_forward</span>
                </a>
            </div>
        </div>
    </div>

    <div class="absolute bottom-10 right-6 sm:right-12 z-10 flex flex-col items-end gap-2 text-white">
        <span class="text-[0.65rem] tracking-[0.2em] uppercase">Scroll to discover</span>
        <div class="w-px h-14 bg-white/30 relative overflow-hidden">
            <div class="absolute top-0 left-0 w-full h-1/2 bg-white"></div>
        </div>
    </div>
</section>

<section id="categories" class="py-24 md:py-32 px-4 sm:px-6 md:px-12 max-w-screen-2xl mx-auto">
    <div class="grid grid-cols-1 md:grid-cols-12 gap-10 md:gap-12 items-end">
        <div class="md:col-span-7 relative group overflow-hidden bg-surface-container-low">
            <div class="aspect-[4/5]">
                <img
                    alt="Men's Collection"
                    class="w-full h-full object-cover grayscale hover:grayscale-0 transition-all duration-700 hover:scale-105"
                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuDtf5d2PXKYLw6Z0yZBzrse_iP2KfpjI-cX3GhhNLDS5JMktZ6Jo1_jeV2PJwFGE8CgltlCZVxskeRK8uDAJNmVXWZIVRJ4ry_X8zvrwv8WVu7_x-7j2WE6t5XxKtmRd54qQJto6bqnCdJtKer-72W5x8QZfyVTpx3nkMApjyNTBSVSgcCZzx1ctWk-ejVozHbWfq7G0Aijs6dNMy_GgGx7J4-0R5pfc0kKxFFDseU-rLXY-nrdaLAU-XdRaHxDpWMHePW_g5FDMZwC"
                    loading="lazy"
                    decoding="async"
                    referrerpolicy="no-referrer"
                />
            </div>
            <div class="absolute bottom-8 left-8">
                <h3 class="font-headline text-4xl text-white mb-2">MEN</h3>
                <a class="text-white text-[0.65rem] tracking-[0.2em] uppercase border-b border-white/40 pb-1 hover:border-white transition-all" href="{{ route('home') }}">Explore</a>
            </div>
        </div>

        <div class="md:col-span-5 flex flex-col gap-10 md:gap-12">
            <div class="font-headline text-4xl md:text-6xl leading-tight">
                The art of <span class="text-secondary italic">subtlety</span>. Every stitch is a statement of intent.
            </div>

            <div class="relative group overflow-hidden bg-surface-container-low">
                <div class="aspect-square">
                    <img
                        alt="Women's Collection"
                        class="w-full h-full object-cover grayscale hover:grayscale-0 transition-all duration-700 hover:scale-105"
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuAE7Zgy97bBnwfHWKKe8eKZTQhnhavAC-onh-GzXYB4OOby4TBwOynoQ1RnMguKGMkxBntjk85geXvTzVyB5E72DDNN91_OoCvag-wDoYGnaZ5-pgWBX15GOfzVXWPFFnr9w68oQj-8lTCWc5NtuRqZ_ZhbWDbqZmXXm4PtGr-2jjp8Xd2qB-sQJFCXVb5swkvNftYaO4OPg8jBVN4wmFGy-9c09a36_voxDg7cuRdPz9_vd8eT9MQMyKaC3y8X2CAOQ1RWLXtGSwXG"
                        loading="lazy"
                        decoding="async"
                        referrerpolicy="no-referrer"
                    />
                </div>
                <div class="absolute bottom-8 left-8">
                    <h3 class="font-headline text-4xl text-white mb-2">WOMEN</h3>
                    <a class="text-white text-[0.65rem] tracking-[0.2em] uppercase border-b border-white/40 pb-1 hover:border-white transition-all" href="{{ route('home') }}">Explore</a>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-12 mt-10 md:mt-12">
        <div class="md:col-start-4 md:col-span-9 relative group overflow-hidden bg-surface-container-low">
            <div class="aspect-[16/7]">
                <img
                    alt="Accessories"
                    class="w-full h-full object-cover grayscale hover:grayscale-0 transition-all duration-700 hover:scale-105"
                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuDy9YXUEQWfcVeBSGLdIgYV3XeBjPNmxD4SQGpXdp6e5WQMLaMuVky34BG9OAVWsNi4GvX0eQZlXL--7_jt5g73hTifpM0jC2vO4NWjshAfUZmj5xbBME8WQbwAig-U7jzowqhJab7RSmPc_-UrhyA6-bqe_RCv_AvpTh3pl6f6sMNaePK8sOOPncUxV59J_-Y2SLZG7Tqhx278p-6NnHjxjTAbEjE6eMJ0F2tQJsPScw80rF6g3NKap9CcDOc3qAT5vwW7CmGO1N8J"
                    loading="lazy"
                    decoding="async"
                    referrerpolicy="no-referrer"
                />
            </div>
            <div class="absolute bottom-8 left-8">
                <h3 class="font-headline text-4xl text-white mb-2">ACCESSORIES</h3>
                <a class="text-white text-[0.65rem] tracking-[0.2em] uppercase border-b border-white/40 pb-1 hover:border-white transition-all" href="{{ route('home') }}">Explore</a>
            </div>
        </div>
    </div>
</section>

<section id="curation" class="bg-surface-container-low py-24 md:py-32 px-4 sm:px-6 md:px-12">
    <div class="max-w-screen-2xl mx-auto">
        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-end gap-8 mb-14 md:mb-20">
            <div>
                <p class="text-[0.65rem] tracking-[0.2em] uppercase mb-4 opacity-60">Seasonal essentials</p>
                <h2 class="font-headline text-4xl md:text-5xl">Curated Selection</h2>
            </div>
            <a class="text-[0.65rem] tracking-[0.2em] uppercase border-b border-primary/20 pb-1 hover:border-primary transition-all" href="{{ route('home') }}">
                View all products
            </a>
        </div>

        <div id="filters" class="mb-12">
            <form id="home-filters-form" method="get" action="{{ route('home') }}" class="flex flex-col md:flex-row md:items-end gap-6 border-b border-primary/10 pb-6">
                <div class="min-w-[220px]">
                    <label class="block text-[0.65rem] tracking-[0.2em] uppercase mb-2 text-primary/60">Danh mục</label>
                    <select name="category" class="w-full bg-transparent border-0 border-b border-primary/20 px-0 py-2 text-[11px] tracking-widest uppercase focus:ring-0 focus:border-primary">
                        <option value="">Tất cả</option>
                        @foreach($categories as $c)
                            <option value="{{ $c->id }}" @selected(request('category') == $c->id)>{{ $c->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex-1 min-w-[220px]">
                    <label class="block text-[0.65rem] tracking-[0.2em] uppercase mb-2 text-primary/60">Tìm kiếm</label>
                    <input
                        type="search"
                        name="q"
                        value="{{ request('q') }}"
                        placeholder="Tên sản phẩm…"
                        class="w-full bg-transparent border-0 border-b border-primary/20 px-0 py-2 text-[11px] tracking-widest uppercase focus:ring-0 focus:border-primary placeholder:text-primary/30"
                    />
                </div>
                <button type="submit" class="bg-primary text-white px-10 py-3 text-[11px] tracking-widest font-bold hover:bg-secondary transition-colors duration-500 uppercase self-start md:self-auto">
                    Lọc
                </button>
            </form>
        </div>

        <div id="product-results">
            @include('user.partials.product-grid', ['products' => $products])
        </div>
    </div>
</section>

<section class="py-24 md:py-32 px-4 sm:px-6 md:px-12 bg-white flex flex-col items-center text-center">
    <div class="max-w-2xl w-full">
        <h2 class="font-headline text-3xl md:text-4xl mb-8">JOIN THE ATELIER</h2>
        <p class="text-sm opacity-60 mb-12 leading-loose">
            Đăng ký để nhận quyền truy cập sớm vào bộ sưu tập mới, câu chuyện editorial, và sự kiện riêng tư từ Silent Atelier.
        </p>
        <form class="w-full flex items-center gap-4 border-b border-primary/20 focus-within:border-primary transition-colors pb-4" action="{{ route('home') }}" method="get">
            <input class="bg-transparent border-none w-full text-[11px] tracking-widest focus:ring-0 placeholder:text-primary/30 uppercase" placeholder="Your email address" type="email" name="newsletter_email"/>
            <button class="text-[0.65rem] tracking-[0.2em] uppercase hover:text-secondary transition-colors font-bold whitespace-nowrap" type="submit">
                Subscribe
            </button>
        </form>
        <p class="mt-4 text-[11px] text-primary/40">
            (Demo UI theo thiết kế — chưa lưu email newsletter.)
        </p>
    </div>
</section>

<script>
    (() => {
        const form = document.getElementById('home-filters-form');
        const results = document.getElementById('product-results');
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
            url.searchParams.set('focus', 'curation');
            url.searchParams.set('partial', '1');
            return url.toString();
        };

        const loadPartial = async (url) => {
            setLoading(true);
            try {
                const res = await fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
                if (!res.ok) throw new Error('bad_response');
                const html = await res.text();
                results.innerHTML = html;
                history.replaceState(null, '', url.replace(/([?&])partial=1(&|$)/, '$1').replace(/[?&]$/, ''));
                const section = document.getElementById('curation');
                if (section) section.scrollIntoView({ behavior: 'smooth', block: 'start' });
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
            if (!href.includes('?page=') && !href.match(/[?&]page=\d+/)) return;
            e.preventDefault();
            const url = new URL(href, window.location.origin);
            url.searchParams.set('partial', '1');
            loadPartial(url.toString());
        });
    })();
</script>
@endsection

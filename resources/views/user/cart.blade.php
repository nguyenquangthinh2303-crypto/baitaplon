@extends('layouts.app')

@section('title', 'Giỏ hàng — SILENT ATELIER')

@section('content')
<main class="pt-10 md:pt-16 pb-20 md:pb-24 px-4 sm:px-6 md:px-12 max-w-screen-2xl mx-auto min-h-[calc(100vh-92px)]">
    <div id="cart-root">
        @include('user.partials.cart-body', ['lines' => $lines])
    </div>
</main>

<script>
    (() => {
        const root = document.getElementById('cart-root');
        if (!root || !window.fetch) return;

        const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

        const setLoading = (isLoading) => {
            root.style.opacity = isLoading ? '0.55' : '1';
            root.style.pointerEvents = isLoading ? 'none' : 'auto';
        };

        const updateBadge = (cartCount) => {
            const link = document.querySelector('a[aria-label="Giỏ hàng"]');
            if (!link) return;
            let badge = link.querySelector('[data-cart-badge]');
            if (!cartCount || cartCount <= 0) {
                if (badge) badge.remove();
                return;
            }
            const text = String(Math.min(99, cartCount));
            if (!badge) {
                badge = document.createElement('span');
                badge.setAttribute('data-cart-badge', '');
                badge.className = 'absolute -right-2 -top-1 inline-flex h-4 min-w-4 items-center justify-center rounded-full bg-primary px-1 text-[10px] leading-none text-white tabular-nums';
                link.appendChild(badge);
            }
            badge.textContent = text;
        };

        const requestJson = async (url, method, formData) => {
            setLoading(true);
            try {
                const res = await fetch(url, {
                    method,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json',
                        ...(csrf ? { 'X-CSRF-TOKEN': csrf } : {}),
                    },
                    body: formData,
                });
                if (!res.ok) throw new Error('bad_response');
                return await res.json();
            } finally {
                setLoading(false);
            }
        };

        root.addEventListener('click', async (e) => {
            const minus = e.target?.closest?.('.js-qty-minus');
            const plus = e.target?.closest?.('.js-qty-plus');
            const removeBtn = e.target?.closest?.('.js-remove-form button[type="submit"]');

            if (minus || plus) {
                const form = e.target.closest('.js-qty-form');
                if (!form) return;
                e.preventDefault();

                const input = form.querySelector('.js-qty-input');
                const current = parseInt(input?.value || '0', 10) || 0;
                const next = Math.max(0, Math.min(99, current + (plus ? 1 : -1)));
                const fd = new FormData();
                fd.set('quantity', String(next));

                const data = await requestJson(form.action, 'PATCH', fd);
                root.innerHTML = data.html || '';
                updateBadge(data.cartCount || 0);
                return;
            }

            if (removeBtn) {
                const form = removeBtn.closest('.js-remove-form');
                if (!form) return;
                e.preventDefault();
                const data = await requestJson(form.action, 'DELETE', undefined);
                root.innerHTML = data.html || '';
                updateBadge(data.cartCount || 0);
            }
        });
    })();
</script>
@endsection

@php
    $cartRaw = session(\App\Http\Controllers\User\CartController::SESSION_KEY, []);
    $cartCount = is_array($cartRaw) ? array_sum($cartRaw) : 0;

    $navLink = 'text-primary/70 hover:text-secondary hover:opacity-100 transition-all duration-300';
@endphp

<nav class="fixed top-0 w-full z-50 bg-[#fcf9f8]/80 backdrop-blur-xl transition-all duration-300">
    <div class="flex justify-between items-center px-4 sm:px-6 md:px-12 py-4 md:py-6 w-full max-w-screen-2xl mx-auto">
        <div class="flex items-center gap-6 md:gap-10 min-w-0">
            <a class="text-xl md:text-2xl font-headline font-bold tracking-tighter text-primary whitespace-nowrap" href="{{ route('home') }}">
                SILENT ATELIER
            </a>

            <div class="hidden md:flex gap-8 items-center font-headline text-[11px] tracking-widest uppercase">
                <a class="{{ request()->routeIs('collections.*') ? 'text-secondary border-b border-secondary' : $navLink }}" href="{{ route('collections.index') }}">Collections</a>
                @auth
                    <a class="{{ request()->routeIs('orders.*') ? 'text-secondary border-b border-secondary' : $navLink }}" href="{{ route('orders.index') }}">Archive</a>
                @else
                    <a class="{{ $navLink }}" href="{{ route('login') }}">Archive</a>
                @endauth
                @auth
                    <a class="{{ $navLink }}" href="{{ route('orders.index') }}">The Atelier</a>
                @else
                    <a class="{{ $navLink }}" href="{{ route('login') }}">The Atelier</a>
                @endauth
            </div>
        </div>

        <div class="flex items-center gap-4 md:gap-6">
            <a class="hidden md:inline-flex items-center gap-2 text-primary/70 hover:text-secondary transition-colors" href="{{ request()->routeIs('collections.*') ? route('collections.index') : route('home', ['focus' => 'filters']) }}" aria-label="Tìm kiếm">
                <span class="material-symbols-outlined text-xl">search</span>
            </a>

            <div class="flex gap-3 md:gap-4 items-center">
                @guest
                    <a class="inline-flex items-center text-primary/70 hover:text-secondary transition-colors" href="{{ route('login') }}" aria-label="Tài khoản">
                        <span class="material-symbols-outlined text-xl" data-icon="person">person</span>
                    </a>
                @else
                    <a class="inline-flex items-center text-primary/70 hover:text-secondary transition-colors" href="{{ route('account.show') }}" aria-label="My account">
                        <span class="material-symbols-outlined text-xl" data-icon="person">person</span>
                    </a>
                @endguest

                <a class="relative inline-flex items-center text-primary/70 hover:text-secondary transition-colors" href="{{ route('cart.index') }}" aria-label="Giỏ hàng">
                    <span class="material-symbols-outlined text-xl" data-icon="shopping_bag">shopping_bag</span>
                    @if($cartCount > 0)
                        <span data-cart-badge class="absolute -right-2 -top-1 inline-flex h-4 min-w-4 items-center justify-center rounded-full bg-primary px-1 text-[10px] leading-none text-white tabular-nums">
                            {{ min(99, $cartCount) }}
                        </span>
                    @endif
                </a>
            </div>
        </div>
    </div>
</nav>

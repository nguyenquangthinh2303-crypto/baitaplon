<aside class="h-screen w-64 fixed left-0 top-0 bg-stone-50 flex flex-col py-8 z-50">
    <div class="px-8 mb-12">
        <a href="{{ route('admin.dashboard') }}" class="text-xl font-bold tracking-tighter text-black font-headline">SILENT ATELIER</a>
        <p class="text-[10px] uppercase tracking-[0.2em] text-stone-400 mt-1">Management Suite</p>
    </div>

    @php
        $navBase = 'flex items-center gap-4 text-stone-400 hover:text-black transition-colors pl-8 py-3 hover:bg-stone-100/50';
        $navActive = 'flex items-center gap-4 text-black font-semibold border-l-2 border-stone-800 pl-8 py-3';
    @endphp

    <nav class="flex-1 space-y-2">
        <a class="{{ request()->routeIs('admin.dashboard') ? $navActive : $navBase }}" href="{{ route('admin.dashboard') }}">
            <span class="material-symbols-outlined text-xl">dashboard</span>
            <span class="uppercase tracking-widest text-[11px]">Dashboard</span>
        </a>
        <a class="{{ request()->routeIs('admin.products.*') ? $navActive : $navBase }}" href="{{ route('admin.products.index') }}">
            <span class="material-symbols-outlined text-xl">inventory_2</span>
            <span class="uppercase tracking-widest text-[11px]">Products</span>
        </a>
        <a class="{{ request()->routeIs('admin.categories.*') ? $navActive : $navBase }}" href="{{ route('admin.categories.index') }}">
            <span class="material-symbols-outlined text-xl">category</span>
            <span class="uppercase tracking-widest text-[11px]">Categories</span>
        </a>
        <a class="{{ request()->routeIs('admin.orders.*') ? $navActive : $navBase }}" href="{{ route('admin.orders.index') }}">
            <span class="material-symbols-outlined text-xl">shopping_bag</span>
            <span class="uppercase tracking-widest text-[11px]">Orders</span>
        </a>
        <a class="{{ request()->routeIs('admin.users.*') ? $navActive : $navBase }}" href="{{ route('admin.users.index') }}">
            <span class="material-symbols-outlined text-xl">group</span>
            <span class="uppercase tracking-widest text-[11px]">Users</span>
        </a>
    </nav>

    <div class="px-8 mt-auto space-y-4">
        <a href="{{ route('admin.products.create') }}" class="block w-full bg-primary text-white py-4 text-[11px] uppercase tracking-widest font-medium hover:bg-stone-800 transition-colors text-center">
            New Collection
        </a>
        <div class="pt-8 space-y-2 border-t border-stone-200/40">
            <a class="flex items-center gap-4 text-stone-400 hover:text-black transition-colors py-2" href="{{ route('home') }}">
                <span class="material-symbols-outlined text-lg">storefront</span>
                <span class="uppercase tracking-widest text-[11px]">View Boutique</span>
            </a>
            <form action="{{ route('logout') }}" method="post">
                @csrf
                <button type="submit" class="flex items-center gap-4 text-stone-400 hover:text-black transition-colors py-2 w-full text-left">
                    <span class="material-symbols-outlined text-lg">logout</span>
                    <span class="uppercase tracking-widest text-[11px]">Logout</span>
                </button>
            </form>
        </div>
    </div>
</aside>


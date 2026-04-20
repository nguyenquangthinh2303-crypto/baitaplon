<header class="fixed top-0 right-0 w-[calc(100%-16rem)] z-40 bg-stone-50/80 backdrop-blur-xl border-b border-stone-200/40">
    <div class="flex justify-between items-center h-20 px-10">
        <nav class="flex gap-8">
            <a class="text-black border-b border-black text-sm tracking-tight py-1" href="{{ route('admin.dashboard') }}">Overview</a>
            <a class="text-stone-500 hover:text-black transition-opacity text-sm tracking-tight py-1" href="{{ route('admin.orders.index') }}">Analytics</a>
        </nav>

        <div class="flex items-center gap-6">
            <form action="{{ route('admin.products.index') }}" method="get" class="relative">
                <input name="q" value="{{ request('q') }}" class="bg-transparent border-b border-stone-200 text-xs py-1 px-2 w-52 focus:outline-none focus:border-black transition-colors" placeholder="Search resources..." type="text"/>
            </form>
            <a class="text-stone-500 hover:text-black transition-colors" href="{{ route('admin.orders.index', ['status' => \App\Models\Order::STATUS_PENDING]) }}" aria-label="Notifications">
                <span class="material-symbols-outlined">notifications</span>
            </a>
            <div class="flex items-center gap-3 border-l border-stone-200 pl-6 ml-2">
                <span class="text-[11px] font-medium uppercase tracking-wider">{{ auth()->user()->name ?? 'Admin' }}</span>
                <span class="material-symbols-outlined text-2xl">account_circle</span>
            </div>
        </div>
    </div>
</header>


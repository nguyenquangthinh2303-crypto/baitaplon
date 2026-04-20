@extends('layouts.admin')

@section('title', 'Người dùng')

@section('content')
@php
    $role = (string) request('role', '');
    $q = (string) request('q', '');
@endphp

<section class="pt-6 pb-24 max-w-7xl mx-auto">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-8 mb-16">
        <div class="space-y-4">
            <span class="text-xs uppercase tracking-[0.3em] text-secondary font-bold">Registry Management</span>
            <h2 class="text-6xl font-headline font-light tracking-tight leading-none">
                Boutique <span class="italic">Patrons</span>
            </h2>
        </div>
        <div class="flex items-center gap-4">
            <div class="bg-surface-container-low px-6 py-4 flex flex-col">
                <span class="text-[10px] uppercase tracking-widest text-stone-400">Total Users</span>
                <span class="text-2xl font-light tracking-tighter italic tabular-nums">{{ number_format($totalUsers ?? 0) }}</span>
            </div>
            <a href="{{ route('admin.users.create') }}" class="bg-primary text-white px-10 py-4 text-xs uppercase tracking-widest font-bold hover:bg-stone-800 transition-all">
                Invite Member
            </a>
        </div>
    </div>

    <div class="flex items-center justify-between py-6 border-b border-stone-200/50 mb-8">
        <div class="flex gap-10 md:gap-12 flex-wrap">
            <a class="text-xs uppercase tracking-widest font-bold pb-2 {{ $role === '' ? 'border-b-2 border-black' : 'text-stone-400 hover:text-black transition-colors' }}"
               href="{{ route('admin.users.index', array_filter(['q' => $q ?: null])) }}">
                All Statuses
            </a>
            <a class="text-xs uppercase tracking-widest pb-2 {{ $role === 'admin' ? 'font-bold border-b-2 border-black' : 'text-stone-400 hover:text-black transition-colors' }}"
               href="{{ route('admin.users.index', array_filter(['role' => 'admin', 'q' => $q ?: null])) }}">
                Administrators
            </a>
            <a class="text-xs uppercase tracking-widest pb-2 {{ $role === 'user' ? 'font-bold border-b-2 border-black' : 'text-stone-400 hover:text-black transition-colors' }}"
               href="{{ route('admin.users.index', array_filter(['role' => 'user', 'q' => $q ?: null])) }}">
                Privileged Members
            </a>
            <span class="text-xs uppercase tracking-widest pb-2 text-stone-300 cursor-not-allowed">Archived</span>
        </div>

        <button type="button" id="users-refine-toggle" class="flex items-center gap-2 text-stone-400 hover:text-black cursor-pointer">
            <span class="material-symbols-outlined text-sm">filter_list</span>
            <span class="text-[10px] uppercase tracking-widest font-bold">Refine View</span>
        </button>
    </div>

    <div id="users-refine" class="mb-8 hidden">
        <form id="users-filters-form" method="get" action="{{ route('admin.users.index') }}" class="flex flex-col md:flex-row md:items-end gap-6">
            <input type="hidden" name="role" value="{{ $role }}">
            <div class="w-full max-w-md">
                <label class="block text-[10px] tracking-widest uppercase text-stone-400 mb-2">Search</label>
                <div class="relative w-full group">
                    <span class="material-symbols-outlined absolute left-0 top-1/2 -translate-y-1/2 text-stone-400 group-focus-within:text-black transition-colors">search</span>
                    <input name="q" value="{{ $q }}" class="w-full bg-transparent border-none focus:ring-0 text-sm pl-8 placeholder:text-stone-300 placeholder:italic" placeholder="Search curated database..." type="text"/>
                </div>
            </div>
            <div class="flex gap-3">
                <button type="submit" class="bg-primary text-white px-8 py-3 text-[10px] uppercase tracking-widest font-bold">
                    Apply
                </button>
                @if($q)
                    <a href="{{ route('admin.users.index', array_filter(['role' => $role ?: null])) }}" class="bg-white border border-stone-200 px-8 py-3 text-[10px] uppercase tracking-widest font-bold">
                        Clear
                    </a>
                @endif
            </div>
        </form>
    </div>

    <div id="users-list-root">
        @include('admin.users.partials.patrons-list', ['users' => $users])
    </div>

    <div class="mt-24 pt-16 border-t border-stone-100 flex justify-center text-center">
        <div class="max-w-md">
            <p class="font-headline italic text-stone-400 text-lg">"Exclusivity is the shadow of silence, curated with architectural precision."</p>
            <div class="w-12 h-px bg-secondary mx-auto mt-6"></div>
        </div>
    </div>
</section>

<script>
    (() => {
        const root = document.getElementById('users-list-root');
        const refine = document.getElementById('users-refine');
        const toggle = document.getElementById('users-refine-toggle');
        const form = document.getElementById('users-filters-form');
        if (!root || !window.fetch) return;

        const setLoading = (isLoading) => {
            root.style.opacity = isLoading ? '0.55' : '1';
            root.style.pointerEvents = isLoading ? 'none' : 'auto';
        };

        const loadPartial = async (url) => {
            setLoading(true);
            try {
                const res = await fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
                if (!res.ok) throw new Error('bad_response');
                root.innerHTML = await res.text();
                history.replaceState(null, '', url.replace(/([?&])partial=1(&|$)/, '$1').replace(/[?&]$/, ''));
            } finally {
                setLoading(false);
            }
        };

        const buildUrlFromForm = (formEl) => {
            const url = new URL(formEl.action, window.location.origin);
            const data = new FormData(formEl);
            for (const [key, value] of data.entries()) {
                if (value === null || String(value).trim() === '') continue;
                url.searchParams.set(key, String(value));
            }
            url.searchParams.set('partial', '1');
            return url.toString();
        };

        if (toggle && refine) {
            toggle.addEventListener('click', () => {
                refine.classList.toggle('hidden');
            });
        }

        if (form) {
            form.addEventListener('submit', (e) => {
                e.preventDefault();
                loadPartial(buildUrlFromForm(form));
            });
        }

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

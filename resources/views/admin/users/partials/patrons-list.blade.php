@php
    /** @var \Illuminate\Pagination\LengthAwarePaginator $users */
    $role = (string) request('role', '');
    $q = (string) request('q', '');

    $roleLabel = function (?string $role) {
        $r = (string) $role;
        return match ($r) {
            'admin' => 'Administrator',
            'user' => 'Privileged Member',
            default => strtoupper($r ?: 'Member'),
        };
    };
@endphp

<div class="w-full">
    <div class="grid grid-cols-12 px-6 py-4 mb-4 border-b border-stone-100 text-[10px] uppercase tracking-widest font-extrabold text-stone-400">
        <div class="col-span-5">Identity &amp; Contact</div>
        <div class="col-span-3">Assigned Role</div>
        <div class="col-span-2">Registration Date</div>
        <div class="col-span-2 text-right">Actions</div>
    </div>

    <div class="space-y-4">
        @forelse($users as $u)
            <div class="grid grid-cols-12 px-6 py-8 items-center bg-white border border-transparent hover:border-secondary/20 transition-all duration-500 group">
                <div class="col-span-5 flex items-center gap-6">
                    <div class="w-12 h-12 bg-stone-100 flex items-center justify-center">
                        <span class="material-symbols-outlined text-stone-400">account_circle</span>
                    </div>
                    <div class="min-w-0">
                        <h4 class="font-headline text-lg leading-tight font-medium truncate">{{ $u->name }}</h4>
                        <p class="text-xs text-stone-400 lowercase tracking-tight truncate">{{ $u->email }}</p>
                    </div>
                </div>

                <div class="col-span-3">
                    <span class="inline-block px-3 py-1 bg-stone-50 border border-stone-100 text-[9px] uppercase tracking-widest font-bold">
                        {{ $roleLabel($u->role) }}
                    </span>
                </div>

                <div class="col-span-2">
                    <p class="text-sm font-light italic text-stone-500">
                        {{ optional($u->created_at)->format('F d, Y') }}
                    </p>
                </div>

                <div class="col-span-2 flex justify-end gap-6 items-center">
                    <a href="{{ route('admin.users.edit', $u) }}" class="text-[10px] uppercase tracking-[0.2em] font-bold hover:text-secondary transition-colors">
                        Details
                    </a>
                    <form action="{{ route('admin.users.destroy', $u) }}" method="post">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="material-symbols-outlined text-stone-300 hover:text-black js-confirm-delete" data-confirm-title="Delete user" data-confirm-message="Xóa người dùng này?">
                            delete
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="px-6 py-10 text-stone-400 text-sm bg-white">
                Không có người dùng nào.
            </div>
        @endforelse
    </div>

    <div class="mt-14 flex items-center justify-between">
        <span class="text-[10px] uppercase tracking-[0.2em] font-bold text-stone-400">
            Viewing {{ $users->count() ? ($users->firstItem() ?? 0) : 0 }}-{{ $users->count() ? ($users->lastItem() ?? 0) : 0 }} of {{ number_format($users->total()) }}
        </span>

        <div class="flex items-center gap-8">
            @if($users->onFirstPage())
                <span class="text-xs uppercase tracking-widest text-stone-300 cursor-not-allowed">Previous</span>
            @else
                <a class="text-xs uppercase tracking-widest text-stone-400 hover:text-black" href="{{ $users->previousPageUrl() }}">Previous</a>
            @endif

            <div class="flex items-center gap-4">
                @php
                    $cur = $users->currentPage();
                    $last = $users->lastPage();
                    $start = max(1, $cur - 1);
                    $end = min($last, $cur + 1);
                    if ($end - $start < 2) $start = max(1, $end - 2);
                @endphp

                @for($p = $start; $p <= $end; $p++)
                    @if($p === $cur)
                        <span class="w-8 h-8 flex items-center justify-center text-xs font-bold bg-primary text-white">{{ str_pad((string) $p, 2, '0', STR_PAD_LEFT) }}</span>
                    @else
                        <a class="w-8 h-8 flex items-center justify-center text-xs font-bold text-stone-400 hover:text-black" href="{{ $users->url($p) }}">{{ str_pad((string) $p, 2, '0', STR_PAD_LEFT) }}</a>
                    @endif
                @endfor

                @if($last > $end + 1)
                    <span class="text-stone-300">…</span>
                    <a class="w-8 h-8 flex items-center justify-center text-xs font-bold text-stone-400 hover:text-black" href="{{ $users->url($last) }}">{{ str_pad((string) $last, 2, '0', STR_PAD_LEFT) }}</a>
                @endif
            </div>

            @if($users->hasMorePages())
                <a class="text-xs uppercase tracking-widest font-bold hover:text-secondary" href="{{ $users->nextPageUrl() }}">Next Page</a>
            @else
                <span class="text-xs uppercase tracking-widest text-stone-300 cursor-not-allowed">Next Page</span>
            @endif
        </div>
    </div>
</div>


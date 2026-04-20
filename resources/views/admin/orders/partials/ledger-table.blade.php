@php
    /** @var \Illuminate\Pagination\LengthAwarePaginator $orders */
    $labels = \App\Models\Order::statusLabels();
    $status = (string) request('status', '');
    $q = (string) request('q', '');

    $badge = function (string $st) {
        return match ($st) {
            \App\Models\Order::STATUS_PENDING => ['bg-stone-100 text-stone-800 border-stone-800', 'Pending'],
            \App\Models\Order::STATUS_SHIPPING => ['bg-secondary/10 text-secondary border-secondary', 'Shipping'],
            \App\Models\Order::STATUS_COMPLETED => ['bg-black text-white border-black', 'Completed'],
            \App\Models\Order::STATUS_CANCELLED => ['bg-error/10 text-error border-error', 'Cancelled'],
            default => ['bg-stone-100 text-stone-800 border-stone-400', strtoupper($st)],
        };
    };

    $initials = function (?string $name, ?string $email) {
        $src = trim((string) ($name ?: $email ?: ''));
        if ($src === '') return 'NA';
        $parts = preg_split('/\s+/', $src) ?: [];
        $a = mb_strtoupper(mb_substr((string) ($parts[0] ?? $src), 0, 1));
        $b = mb_strtoupper(mb_substr((string) ($parts[1] ?? ''), 0, 1));
        return $a.($b ?: $a);
    };
@endphp

<div class="bg-white border-0">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
            <tr class="bg-surface-container-low">
                <th class="px-8 py-6 text-[10px] uppercase tracking-[0.2em] font-bold text-stone-400">Order ID</th>
                <th class="px-8 py-6 text-[10px] uppercase tracking-[0.2em] font-bold text-stone-400">Customer</th>
                <th class="px-8 py-6 text-[10px] uppercase tracking-[0.2em] font-bold text-stone-400">Date</th>
                <th class="px-8 py-6 text-[10px] uppercase tracking-[0.2em] font-bold text-stone-400">Total</th>
                <th class="px-8 py-6 text-[10px] uppercase tracking-[0.2em] font-bold text-stone-400">Status</th>
                <th class="px-8 py-6 text-[10px] uppercase tracking-[0.2em] font-bold text-stone-400 text-right">Actions</th>
            </tr>
            </thead>
            <tbody class="divide-y divide-stone-100">
            @forelse($orders as $o)
                @php
                    [$cls, $txt] = $badge((string) $o->status);
                    $email = (string) ($o->user->email ?? '');
                    $avatar = $initials($o->name ?: ($o->user->name ?? null), $email);
                @endphp
                <tr class="hover:bg-surface-container-lowest transition-colors group">
                    <td class="px-8 py-8">
                        <span class="text-[12px] font-medium tracking-tight text-stone-500">#SA-{{ str_pad((string) $o->id, 4, '0', STR_PAD_LEFT) }}</span>
                    </td>
                    <td class="px-8 py-8">
                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 bg-stone-100 flex items-center justify-center">
                                <span class="text-[11px] font-bold">{{ $avatar }}</span>
                            </div>
                            <div>
                                <p class="text-[13px] font-semibold">{{ $o->name ?: ($o->user->name ?? '—') }}</p>
                                <p class="text-[11px] text-stone-400">{{ $email ?: '—' }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-8 py-8 text-[12px] text-stone-500">
                        {{ optional($o->created_at)->format('M d, Y') }}
                    </td>
                    <td class="px-8 py-8 font-semibold text-[13px]">
                        {{ number_format((float) $o->total, 0, ',', '.') }} ₫
                    </td>
                    <td class="px-8 py-8">
                        <span class="px-3 py-1 text-[10px] uppercase tracking-widest font-bold border-l-2 {{ $cls }}">
                            {{ $labels[$o->status] ?? $txt }}
                        </span>
                    </td>
                    <td class="px-8 py-8 text-right">
                        <div class="flex justify-end gap-3 opacity-0 group-hover:opacity-100 transition-opacity">
                            <a href="{{ route('admin.orders.show', $o) }}" class="w-8 h-8 flex items-center justify-center bg-stone-50 hover:bg-black hover:text-white transition-colors" aria-label="View">
                                <span class="material-symbols-outlined text-[18px]">visibility</span>
                            </a>
                            <a href="{{ route('admin.orders.show', $o) }}#status" class="w-8 h-8 flex items-center justify-center bg-stone-50 hover:bg-black hover:text-white transition-colors" aria-label="Edit status">
                                <span class="material-symbols-outlined text-[18px]">edit</span>
                            </a>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-8 py-14 text-stone-400 text-sm">
                        Không có đơn hàng nào.
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="p-8 flex flex-col md:flex-row md:justify-between md:items-center gap-6 border-t border-stone-100">
        <span class="text-[11px] text-stone-400 uppercase tracking-widest">
            Showing {{ $orders->count() ? ($orders->firstItem() ?? 0) : 0 }} - {{ $orders->count() ? ($orders->lastItem() ?? 0) : 0 }}
            of {{ $orders->total() }} Orders
        </span>

        <div class="flex gap-2">
            @if($orders->onFirstPage())
                <span class="w-10 h-10 border border-stone-200 flex items-center justify-center text-stone-300 cursor-not-allowed">
                    <span class="material-symbols-outlined text-sm">chevron_left</span>
                </span>
            @else
                <a class="w-10 h-10 border border-stone-200 flex items-center justify-center hover:bg-black hover:text-white transition-colors" href="{{ $orders->previousPageUrl() }}"> 
                    <span class="material-symbols-outlined text-sm">chevron_left</span>
                </a>
            @endif

            @php
                $cur = $orders->currentPage();
                $last = $orders->lastPage();
                $start = max(1, $cur - 1);
                $end = min($last, $cur + 2);
                if ($end - $start < 3) {
                    $start = max(1, $end - 3);
                }
            @endphp
            @for($p = $start; $p <= $end; $p++)
                @if($p === $cur)
                    <span class="w-10 h-10 border border-black bg-black text-white flex items-center justify-center text-[11px] font-bold">{{ $p }}</span>
                @else
                    <a class="w-10 h-10 border border-stone-200 flex items-center justify-center text-[11px] font-bold hover:bg-stone-50" href="{{ $orders->url($p) }}">{{ $p }}</a>
                @endif
            @endfor

            @if($orders->hasMorePages())
                <a class="w-10 h-10 border border-stone-200 flex items-center justify-center hover:bg-black hover:text-white transition-colors" href="{{ $orders->nextPageUrl() }}">
                    <span class="material-symbols-outlined text-sm">chevron_right</span>
                </a>
            @else
                <span class="w-10 h-10 border border-stone-200 flex items-center justify-center text-stone-300 cursor-not-allowed">
                    <span class="material-symbols-outlined text-sm">chevron_right</span>
                </span>
            @endif
        </div>
    </div>
</div>

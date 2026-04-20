@if(session('success'))
    <div class="mb-8 text-sm border border-outline-variant/40 px-4 py-3 bg-surface/80 text-on-surface" role="status">{{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="mb-8 text-sm border border-red-200 text-red-900 px-4 py-3 bg-red-50" role="alert">{{ session('error') }}</div>
@endif
@if ($errors->any())
    <div class="mb-8 text-sm text-red-800 border border-red-100 px-4 py-3 bg-red-50/90" role="alert">
        <ul class="space-y-1 list-disc list-inside">
            @foreach ($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif

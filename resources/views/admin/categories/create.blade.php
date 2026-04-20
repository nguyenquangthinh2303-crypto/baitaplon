@extends('layouts.admin')

@section('title', 'Thêm danh mục')

@section('content')
<h1 class="font-headline text-2xl mb-8">Thêm danh mục</h1>
<form action="{{ route('admin.categories.store') }}" method="post" enctype="multipart/form-data" class="max-w-md space-y-6">
    @csrf
    <div>
        <label class="block text-[0.65rem] tracking-widest uppercase mb-2">Tên</label>
        <input type="text" name="name" value="{{ old('name') }}" required class="w-full border border-outline-variant/50 px-3 py-2 bg-surface-container-low focus:ring-0 focus:border-primary"/>
    </div>
    <div>
        <label class="block text-[0.65rem] tracking-widest uppercase mb-2">Ảnh danh mục</label>
        @error('image')
            <p class="mb-2 text-sm text-error">{{ $message }}</p>
        @enderror
        <input type="file" name="image" accept="image/*" class="block w-full text-sm"/>
        <p class="mt-2 text-[11px] text-on-surface-variant/60">Ảnh này sẽ hiển thị ở danh sách Category Management.</p>
    </div>
    <button type="submit" class="px-6 py-3 bg-primary text-white text-xs tracking-widest uppercase">Lưu</button>
</form>
@endsection

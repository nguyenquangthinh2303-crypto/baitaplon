@extends('layouts.admin')

@section('title', 'Sửa danh mục')

@section('content')
<h1 class="font-headline text-2xl mb-8">Sửa danh mục</h1>
<form action="{{ route('admin.categories.update', $category) }}" method="post" enctype="multipart/form-data" class="max-w-md space-y-6">
    @csrf
    @method('PUT')
    <div>
        <label class="block text-[0.65rem] tracking-widest uppercase mb-2">Tên</label>
        <input type="text" name="name" value="{{ old('name', $category->name) }}" required class="w-full border border-outline-variant/50 px-3 py-2 bg-surface-container-low focus:ring-0 focus:border-primary"/>
    </div>
    <div>
        <label class="block text-[0.65rem] tracking-widest uppercase mb-2">Ảnh danh mục</label>
        @error('image')
            <p class="mb-2 text-sm text-error">{{ $message }}</p>
        @enderror

        <div class="flex items-start gap-4">
            <div class="w-20 aspect-[4/5] bg-surface-container-low overflow-hidden border border-outline-variant/20">
                <img src="{{ $category->imageUrl() }}" alt="" class="w-full h-full object-cover"/>
            </div>
            <div class="flex-1 space-y-3">
                <input type="file" name="image" accept="image/*" class="block w-full text-sm"/>
                @if($category->image)
                    <label class="inline-flex items-center gap-2 text-sm text-on-surface-variant">
                        <input type="checkbox" name="remove_image" value="1" class="rounded border-outline-variant/40">
                        Xóa ảnh hiện tại
                    </label>
                @endif
                <p class="text-[11px] text-on-surface-variant/60">Upload ảnh mới sẽ thay thế ảnh cũ.</p>
            </div>
        </div>
    </div>
    <button type="submit" class="px-6 py-3 bg-primary text-white text-xs tracking-widest uppercase">Cập nhật</button>
</form>
@endsection

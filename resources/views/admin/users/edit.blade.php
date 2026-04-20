@extends('layouts.admin')

@section('title', 'Sửa người dùng')

@section('content')
<section class="pt-6 pb-24 max-w-3xl mx-auto">
    <div class="flex items-end justify-between mb-12">
        <div>
            <span class="text-[10px] tracking-[0.3em] uppercase text-secondary font-bold block mb-3">Registry Management</span>
            <h1 class="font-headline text-4xl tracking-tight">User Details</h1>
            <p class="mt-2 text-[11px] tracking-widest uppercase text-stone-500">ID: {{ $user->id }}</p>
        </div>
        <a href="{{ route('admin.users.index') }}" class="text-[10px] uppercase tracking-widest text-stone-400 hover:text-secondary transition-colors">Back</a>
    </div>

    <form action="{{ route('admin.users.update', $user) }}" method="post" class="bg-white border border-stone-100 p-10 space-y-8">
        @csrf
        @method('PUT')

        <div class="grid md:grid-cols-2 gap-6">
            <div>
                <label class="block text-[10px] tracking-widest uppercase text-stone-400 mb-2">Name</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full bg-surface-container-low border-none py-3 px-4 text-sm focus:ring-1 focus:ring-primary"/>
                @error('name')<p class="mt-2 text-sm text-error">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-[10px] tracking-widest uppercase text-stone-400 mb-2">Email</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full bg-surface-container-low border-none py-3 px-4 text-sm focus:ring-1 focus:ring-primary"/>
                @error('email')<p class="mt-2 text-sm text-error">{{ $message }}</p>@enderror
            </div>
        </div>

        <div>
            <label class="block text-[10px] tracking-widest uppercase text-stone-400 mb-2">Role</label>
            <select name="role" class="w-full bg-surface-container-low border-none py-3 px-4 text-[11px] tracking-widest uppercase focus:ring-1 focus:ring-primary">
                <option value="user" @selected(old('role', $user->role) === 'user')>Privileged Member</option>
                <option value="admin" @selected(old('role', $user->role) === 'admin')>Administrator</option>
            </select>
            @error('role')<p class="mt-2 text-sm text-error">{{ $message }}</p>@enderror
        </div>

        <div class="grid md:grid-cols-2 gap-6">
            <div>
                <label class="block text-[10px] tracking-widest uppercase text-stone-400 mb-2">New password</label>
                <input type="password" name="password" class="w-full bg-surface-container-low border-none py-3 px-4 text-sm focus:ring-1 focus:ring-primary"/>
                <p class="mt-2 text-[11px] text-stone-500">Để trống nếu không đổi.</p>
                @error('password')<p class="mt-2 text-sm text-error">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-[10px] tracking-widest uppercase text-stone-400 mb-2">Confirm</label>
                <input type="password" name="password_confirmation" class="w-full bg-surface-container-low border-none py-3 px-4 text-sm focus:ring-1 focus:ring-primary"/>
            </div>
        </div>

        <div class="flex gap-4">
            <button type="submit" class="bg-primary text-white px-10 py-4 text-[10px] uppercase tracking-widest font-bold hover:bg-stone-800 transition-all">
                Save
            </button>
            <a href="{{ route('admin.users.index') }}" class="bg-white border border-stone-200 px-10 py-4 text-[10px] uppercase tracking-widest font-bold">
                Cancel
            </a>
        </div>
    </form>

    <form action="{{ route('admin.users.destroy', $user) }}" method="post" class="mt-8" onsubmit="return confirm('Xóa người dùng này?');">
        @csrf
        @method('DELETE')
        <button type="submit" class="w-full bg-white border border-error/30 text-error px-10 py-4 text-[10px] uppercase tracking-widest font-bold hover:bg-error/5 transition-colors">
            Delete user
        </button>
    </form>
</section>
@endsection

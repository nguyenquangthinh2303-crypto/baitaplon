@extends('layouts.admin')

@section('title', 'Invite member')

@section('content')
<section class="pt-6 pb-24 max-w-3xl mx-auto">
    <div class="flex items-end justify-between mb-12">
        <div>
            <span class="text-[10px] tracking-[0.3em] uppercase text-secondary font-bold block mb-3">Registry Management</span>
            <h1 class="font-headline text-4xl tracking-tight">Invite Member</h1>
            <p class="mt-2 text-[11px] tracking-widest uppercase text-stone-500">Tạo tài khoản người dùng mới.</p>
        </div>
        <a href="{{ route('admin.users.index') }}" class="text-[10px] uppercase tracking-widest text-stone-400 hover:text-secondary transition-colors">Back</a>
    </div>

    <form action="{{ route('admin.users.store') }}" method="post" class="bg-white border border-stone-100 p-10 space-y-8">
        @csrf

        <div class="grid md:grid-cols-2 gap-6">
            <div>
                <label class="block text-[10px] tracking-widest uppercase text-stone-400 mb-2">Name</label>
                <input type="text" name="name" value="{{ old('name') }}" required class="w-full bg-surface-container-low border-none py-3 px-4 text-sm focus:ring-1 focus:ring-primary"/>
                @error('name')<p class="mt-2 text-sm text-error">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-[10px] tracking-widest uppercase text-stone-400 mb-2">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required class="w-full bg-surface-container-low border-none py-3 px-4 text-sm focus:ring-1 focus:ring-primary"/>
                @error('email')<p class="mt-2 text-sm text-error">{{ $message }}</p>@enderror
            </div>
        </div>

        <div>
            <label class="block text-[10px] tracking-widest uppercase text-stone-400 mb-2">Role</label>
            <select name="role" class="w-full bg-surface-container-low border-none py-3 px-4 text-[11px] tracking-widest uppercase focus:ring-1 focus:ring-primary">
                <option value="user" @selected(old('role', 'user') === 'user')>Privileged Member</option>
                <option value="admin" @selected(old('role') === 'admin')>Administrator</option>
            </select>
            @error('role')<p class="mt-2 text-sm text-error">{{ $message }}</p>@enderror
        </div>

        <div class="grid md:grid-cols-2 gap-6">
            <div>
                <label class="block text-[10px] tracking-widest uppercase text-stone-400 mb-2">Password</label>
                <input type="password" name="password" required class="w-full bg-surface-container-low border-none py-3 px-4 text-sm focus:ring-1 focus:ring-primary"/>
                @error('password')<p class="mt-2 text-sm text-error">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-[10px] tracking-widest uppercase text-stone-400 mb-2">Confirm</label>
                <input type="password" name="password_confirmation" required class="w-full bg-surface-container-low border-none py-3 px-4 text-sm focus:ring-1 focus:ring-primary"/>
            </div>
        </div>

        <div class="flex gap-4">
            <button type="submit" class="bg-primary text-white px-10 py-4 text-[10px] uppercase tracking-widest font-bold hover:bg-stone-800 transition-all">
                Create
            </button>
            <a href="{{ route('admin.users.index') }}" class="bg-white border border-stone-200 px-10 py-4 text-[10px] uppercase tracking-widest font-bold">
                Cancel
            </a>
        </div>
    </form>
</section>
@endsection


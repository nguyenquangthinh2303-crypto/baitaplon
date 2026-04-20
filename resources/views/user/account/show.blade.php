@extends('layouts.app')

@section('title', 'My Account — SILENT ATELIER')

@section('content')
<div class="flex min-h-[calc(100vh-92px)] pt-0">
    @include('user.partials.member-sidebar')

    <main class="flex-1 md:ml-64 px-4 sm:px-6 md:px-20 py-10 md:py-12 bg-surface">
        <header class="mb-14 md:mb-16">
            <h1 class="font-headline text-4xl md:text-6xl tracking-tight text-primary mb-4 leading-none">My Account</h1>
            <div class="h-px w-24 bg-secondary/30 mb-8"></div>
            <p class="text-sm text-on-surface-variant max-w-lg tracking-wide leading-relaxed">
                Cập nhật thông tin tài khoản và bảo mật.
            </p>
        </header>

        <form method="post" action="{{ route('account.update') }}" class="max-w-2xl space-y-10">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div>
                    <label class="block text-[10px] tracking-widest uppercase text-on-surface-variant mb-2" for="name">Name</label>
                    <input id="name" name="name" value="{{ old('name', $user->name) }}" class="w-full bg-transparent border-0 border-b border-outline-variant/30 px-0 py-3 text-sm focus:ring-0 focus:border-primary"/>
                </div>
                <div>
                    <label class="block text-[10px] tracking-widest uppercase text-on-surface-variant mb-2" for="email">Email</label>
                    <input id="email" name="email" value="{{ old('email', $user->email) }}" class="w-full bg-transparent border-0 border-b border-outline-variant/30 px-0 py-3 text-sm focus:ring-0 focus:border-primary"/>
                </div>
            </div>

            <div class="border-t border-outline-variant/15 pt-10 space-y-8">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div>
                        <label class="block text-[10px] tracking-widest uppercase text-on-surface-variant mb-2" for="password">New password</label>
                        <input id="password" name="password" type="password" class="w-full bg-transparent border-0 border-b border-outline-variant/30 px-0 py-3 text-sm focus:ring-0 focus:border-primary"/>
                        <p class="mt-2 text-[11px] text-on-surface-variant/60">Để trống nếu không đổi.</p>
                    </div>
                    <div>
                        <label class="block text-[10px] tracking-widest uppercase text-on-surface-variant mb-2" for="password_confirmation">Confirm</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" class="w-full bg-transparent border-0 border-b border-outline-variant/30 px-0 py-3 text-sm focus:ring-0 focus:border-primary"/>
                    </div>
                </div>
            </div>

            <div class="pt-2">
                <div class="flex flex-wrap items-center gap-4">
                    <button type="submit" class="px-10 py-4 bg-primary text-white text-[10px] tracking-widest uppercase hover:bg-secondary transition-colors">
                    Save changes
                    </button>

                    @if($user->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="px-10 py-4 border border-outline-variant/30 text-[10px] tracking-widest uppercase hover:bg-surface-container-low transition-colors">
                            Admin
                        </a>
                    @endif

                    <form action="{{ route('logout') }}" method="post" class="inline">
                        @csrf
                        <button type="submit" class="px-10 py-4 border border-outline-variant/30 text-[10px] tracking-widest uppercase hover:bg-surface-container-low transition-colors">
                            Đăng xuất
                        </button>
                    </form>
                </div>
            </div>
        </form>
    </main>
</div>
@endsection


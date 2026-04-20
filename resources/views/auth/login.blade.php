@extends('layouts.auth')

@section('title', 'Đăng nhập — Silent Atelier')

@section('content')
<header class="mb-10 sm:mb-12 md:mb-14 lg:mb-16">
    <span class="font-label mb-2 block text-[9px] uppercase tracking-[0.2em] text-secondary sm:text-[10px]">Xác thực</span>
    <h2
        class="font-headline mb-3 uppercase leading-tight tracking-tighter text-primary sm:mb-4
            text-[clamp(2rem,calc(3.5vw+1.25rem),3.25rem)]"
    >
        The Atelier
    </h2>
    <p class="font-body text-[13px] font-light leading-relaxed text-on-surface-variant sm:text-sm">
        Nhập thông tin đăng nhập của bạn để truy cập kho lưu trữ thành viên riêng tư và các đơn hàng đặt riêng.
    </p>
</header>

<form method="post" action="{{ route('login') }}" class="space-y-10">
    @csrf
    <div class="space-y-8">
        <div class="group">
            <label class="font-label text-[10px] tracking-widest text-on-surface-variant/60 block uppercase mb-2" for="email">Địa chỉ email</label>
            <input
                class="w-full bg-transparent border-t-0 border-x-0 border-b border-outline-variant/30 py-3 text-on-surface font-light text-sm focus:border-primary transition-all duration-500"
                id="email"
                name="email"
                type="email"
                value="{{ old('email') }}"
                placeholder="ten@silent-atelier.com"
                required
                autofocus
                autocomplete="username"
            />
        </div>
        <div class="group">
            <div class="flex justify-between items-end mb-2">
                <label class="font-label text-[10px] tracking-widest text-on-surface-variant/60 uppercase" for="password">Mật khẩu</label>
                <a href="#" class="font-label text-[10px] tracking-widest text-secondary hover:text-on-surface transition-colors duration-500 uppercase" title="Tính năng khôi phục mật khẩu sẽ được bổ sung sau" onclick="return false;">Quên?</a>
            </div>
            <input
                class="w-full bg-transparent border-t-0 border-x-0 border-b border-outline-variant/30 py-3 text-on-surface font-light text-sm focus:border-primary transition-all duration-500"
                id="password"
                name="password"
                type="password"
                placeholder="••••••••"
                required
                autocomplete="current-password"
            />
        </div>
    </div>

    <div class="space-y-5 pt-2 sm:space-y-6 sm:pt-4">
        <button class="group flex w-full items-center justify-center bg-primary py-4 font-label text-[11px] uppercase tracking-[0.25em] text-on-primary silk-sheen transition-all duration-500 hover:opacity-90 sm:py-5 sm:text-xs sm:tracking-[0.3em]" type="submit">
            Đăng nhập vào tài khoản
            <span class="material-symbols-outlined ml-3 text-[16px] group-hover:translate-x-1 transition-transform" aria-hidden="true">arrow_forward</span>
        </button>
        <div class="flex items-center justify-center space-x-4">
            <div class="h-[1px] w-8 bg-outline-variant/20"></div>
            <span class="font-label text-[9px] tracking-widest text-on-surface-variant/40 uppercase">Hoặc</span>
            <div class="h-[1px] w-8 bg-outline-variant/20"></div>
        </div>
        <a
            href="{{ route('register') }}"
            class="block w-full border border-outline-variant/30 py-4 text-center font-label text-[11px] uppercase tracking-[0.25em] text-on-surface transition-all duration-500 hover:bg-surface-container-highest sm:py-5 sm:text-xs sm:tracking-[0.3em]"
        >
            Tạo tài khoản
        </a>
    </div>
</form>
@endsection

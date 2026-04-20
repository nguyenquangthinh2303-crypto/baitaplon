@extends('layouts.auth')

@section('title', 'Đăng ký — Silent Atelier')

@section('content')
<header class="mb-6 sm:mb-8">
    <span class="font-label mb-1.5 block text-[10px] uppercase tracking-[0.2em] text-secondary sm:mb-2">Đăng ký</span>
    <h2
        class="font-headline mb-2 uppercase leading-tight tracking-tighter text-primary sm:mb-3
            text-[clamp(1.75rem,calc(2.5vw+1rem),3rem)]"
    >
        The Atelier
    </h2>
    <p class="font-body text-[13px] font-light leading-snug text-on-surface-variant sm:text-sm sm:leading-relaxed">
        Tạo tài khoản để lưu đơn hàng, theo dõi giao hàng và truy cập trải nghiệm dành cho thành viên.
    </p>
</header>

<form method="post" action="{{ route('register') }}" class="space-y-6 sm:space-y-7">
    @csrf
    <div class="space-y-4 sm:space-y-5">
        <div class="group">
            <label class="font-label mb-1 block text-[10px] uppercase tracking-widest text-on-surface-variant/60" for="name">Họ và tên</label>
            <input
                class="w-full border-x-0 border-b border-t-0 border-outline-variant/30 bg-transparent py-2.5 text-sm font-light text-on-surface transition-all duration-500 focus:border-primary sm:py-3"
                id="name"
                name="name"
                type="text"
                value="{{ old('name') }}"
                placeholder="Nguyễn Văn A"
                required
                autofocus
                autocomplete="name"
            />
        </div>
        <div class="group">
            <label class="font-label mb-1 block text-[10px] uppercase tracking-widest text-on-surface-variant/60" for="email">Địa chỉ email</label>
            <input
                class="w-full border-x-0 border-b border-t-0 border-outline-variant/30 bg-transparent py-2.5 text-sm font-light text-on-surface transition-all duration-500 focus:border-primary sm:py-3"
                id="email"
                name="email"
                type="email"
                value="{{ old('email') }}"
                placeholder="ten@silent-atelier.com"
                required
                autocomplete="email"
            />
        </div>
        <div class="group">
            <label class="font-label mb-1 block text-[10px] uppercase tracking-widest text-on-surface-variant/60" for="password">Mật khẩu</label>
            <input
                class="w-full border-x-0 border-b border-t-0 border-outline-variant/30 bg-transparent py-2.5 text-sm font-light text-on-surface transition-all duration-500 focus:border-primary sm:py-3"
                id="password"
                name="password"
                type="password"
                placeholder="••••••••"
                required
                autocomplete="new-password"
            />
        </div>
        <div class="group">
            <label class="font-label mb-1 block text-[10px] uppercase tracking-widest text-on-surface-variant/60" for="password_confirmation">Xác nhận mật khẩu</label>
            <input
                class="w-full border-x-0 border-b border-t-0 border-outline-variant/30 bg-transparent py-2.5 text-sm font-light text-on-surface transition-all duration-500 focus:border-primary sm:py-3"
                id="password_confirmation"
                name="password_confirmation"
                type="password"
                placeholder="••••••••"
                required
                autocomplete="new-password"
            />
        </div>
    </div>

    <div class="space-y-4 pt-1 sm:space-y-5 sm:pt-2">
        <button class="group flex w-full items-center justify-center bg-primary py-3.5 font-label text-[11px] uppercase tracking-[0.25em] text-on-primary silk-sheen transition-all duration-500 hover:opacity-90 sm:py-4 sm:text-xs sm:tracking-[0.3em]" type="submit">
            Tạo tài khoản
            <span class="material-symbols-outlined ml-3 text-[16px] transition-transform group-hover:translate-x-1" aria-hidden="true">arrow_forward</span>
        </button>
        <div class="flex items-center justify-center space-x-4">
            <div class="h-px w-8 bg-outline-variant/20"></div>
            <span class="font-label text-[9px] uppercase tracking-widest text-on-surface-variant/40">Hoặc</span>
            <div class="h-px w-8 bg-outline-variant/20"></div>
        </div>
        <a
            href="{{ route('login') }}"
            class="block w-full border border-outline-variant/30 py-3.5 text-center font-label text-[11px] uppercase tracking-[0.25em] text-on-surface transition-all duration-500 hover:bg-surface-container-highest sm:py-4 sm:text-xs sm:tracking-[0.3em]"
        >
            Đăng nhập
        </a>
    </div>
</form>
@endsection

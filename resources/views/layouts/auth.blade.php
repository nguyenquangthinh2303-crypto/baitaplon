<!DOCTYPE html>
<html class="light" lang="vi">
<head>
    <title>@yield('title', 'SILENT ATELIER')</title>
    @include('partials.auth-head')
    @stack('head')
</head>
<body class="bg-surface font-body text-on-surface antialiased">
<main
    class="auth-shell flex w-full max-w-[100vw] flex-col overflow-x-hidden min-h-[100vh] min-h-[100dvh] lg:h-[min(100dvh,100vh)] lg:min-h-0 lg:flex-row lg:overflow-hidden"
>
    {{-- Ảnh: object-center như code.html; chữ overlay bottom-left cố định --}}
    <section
        class="relative shrink-0 overflow-hidden bg-primary
            h-[min(36vh,320px)] min-h-[180px] max-h-[380px]
            sm:h-[min(38vh,360px)] sm:min-h-[220px]
            md:h-[min(40vh,400px)]
            lg:h-full lg:max-h-none lg:min-h-0 lg:min-w-0 lg:flex-[7] lg:basis-0 lg:self-stretch"
        aria-label="Thương hiệu"
    >
        <img
            src="{{ config('atelier.auth_hero_image_url') }}"
            alt="High-fashion editorial portrait of a model wearing a structured black silk suit in a minimalist architectural setting"
            class="absolute inset-0 h-full w-full object-cover object-center grayscale brightness-90 contrast-110"
            data-alt="editorial high-fashion portrait of a model in a sharp black silk suit standing in a minimalist concrete gallery with harsh artistic shadows"
            width="1200"
            height="1600"
            loading="eager"
            decoding="async"
            referrerpolicy="no-referrer"
        />
        <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
        <div class="absolute bottom-8 left-6 z-10 max-w-[calc(100%-3rem)] sm:bottom-12 sm:left-10 lg:bottom-16 lg:left-16 lg:max-w-[42rem]">
            <h1
                class="font-headline leading-none tracking-tighter text-surface opacity-90
                    text-[clamp(1.75rem,calc(3.5vw+1rem),5rem)]"
            >
                SILENT ATELIER
            </h1>
            <p class="font-label mt-3 text-xs tracking-[0.4em] text-surface/70 sm:mt-4">
                THE PERMANENT COLLECTION NO. 04
            </p>
        </div>
    </section>

    {{-- Form: không justify-center (tránh form dài bị cắt); cuộn trong cột khi cần --}}
    <section
        class="relative flex min-h-0 min-w-0 flex-1 flex-col justify-start overflow-y-auto overscroll-y-contain bg-surface-container-low
            px-[clamp(1rem,4vw,1.75rem)] pb-[max(1.5rem,env(safe-area-inset-bottom,0px))] pt-16
            sm:px-10 sm:pb-8 sm:pt-20
            md:px-12
            lg:flex-[5] lg:basis-0 lg:px-[clamp(1.5rem,3vw,2.5rem)] lg:pb-10 lg:pt-20 xl:px-16 2xl:px-20"
    >
        <div
            class="absolute right-[max(1rem,env(safe-area-inset-right,0px))] top-[max(1rem,env(safe-area-inset-top,0px))] z-20 sm:right-8 sm:top-8 lg:right-12 lg:top-12"
        >
            <a
                class="font-label text-right text-[10px] uppercase tracking-widest text-on-surface/50 transition-colors duration-500 hover:text-on-surface"
                href="{{ route('home') }}"
            >
                Quay lại bộ sưu tập
            </a>
        </div>

        <div
            class="auth-form-inner mx-auto w-full min-w-0 max-w-md pb-6 pt-2 lg:max-w-[min(100%,28rem)] xl:max-w-[min(100%,30rem)]"
        >
            @include('partials.flash-inline-auth')

            @yield('content')

            <footer class="mt-10 sm:mt-12 md:mt-16">
                <p class="font-body text-[10px] leading-relaxed text-on-surface-variant/40 sm:leading-loose">
                    Bằng cách vào The Atelier, bạn xác nhận
                    <a class="underline decoration-outline-variant underline-offset-4 hover:text-on-surface" href="#">Chính sách bảo mật</a>
                    và
                    <a class="underline decoration-outline-variant underline-offset-4 hover:text-on-surface" href="#">Điều khoản dịch vụ</a>
                    của chúng tôi. Quyền truy cập độc quyền chỉ dành cho các thành viên đã đăng ký.
                </p>
            </footer>
        </div>
    </section>
</main>

<div
    class="pointer-events-none fixed bottom-[max(0.5rem,env(safe-area-inset-bottom,0px))] left-0 flex w-full justify-center px-6 lg:hidden"
>
    <p class="font-label text-[8px] uppercase tracking-widest text-on-surface/30 sm:text-[9px]">© {{ date('Y') }} Silent Atelier</p>
</div>
</body>
</html>

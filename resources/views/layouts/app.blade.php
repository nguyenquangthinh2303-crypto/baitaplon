<!DOCTYPE html>
<html lang="vi">
<head>
    <title>@yield('title', 'SILENT ATELIER')</title>
    @include('partials.atelier-head')
    @stack('head')
</head>
<body class="bg-background text-on-background min-h-screen flex flex-col overflow-x-hidden">
@hasSection('custom_header')
    @yield('custom_header')
@else
    @include('partials.site-header')
@endif

<main class="flex-1 pt-[72px] md:pt-[92px]">
    @include('partials.flash')
    @stack('breadcrumb')
    @yield('content')
</main>

@hasSection('custom_footer')
    @yield('custom_footer')
@else
    @include('partials.site-footer')
@endif
</body>
</html>

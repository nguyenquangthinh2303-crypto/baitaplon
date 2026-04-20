<!DOCTYPE html>
<html lang="vi">
<head>
    <title>@yield('title', 'Admin') — SILENT ATELIER</title>
    @include('partials.atelier-head')
    @stack('head')
</head>
<body class="bg-surface text-on-surface min-h-screen overflow-x-hidden">
@include('partials.admin-sidebar')
@include('partials.admin-topbar')

<main class="ml-64 pt-20 min-h-screen bg-surface">
    <div class="p-10 max-w-[1600px] mx-auto">
        @include('partials.flash')
        @yield('content')
    </div>
</main>

@include('partials.confirm-delete-modal')
</body>
</html>

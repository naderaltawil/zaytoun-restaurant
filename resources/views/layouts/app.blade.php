<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'مطعم زيتون')</title>

    {{-- Bootstrap 5 بنسخة RTL --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.rtl.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource-variable/cairo@5/index.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body class="d-flex flex-column min-vh-100">

    <nav class="navbar navbar-expand-lg navbar-dark site-nav">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('home') }}">مطعم زيتون</a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"
                    aria-controls="mainNav" aria-expanded="false" aria-label="فتح القائمة">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a href="{{ route('home') }}" @class(['nav-link', 'active' => request()->routeIs('home')])>الرئيسية</a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('dishes.index') }}" @class(['nav-link', 'active' => request()->routeIs('dishes.*')])>قائمة الأطباق</a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('hours') }}" @class(['nav-link', 'active' => request()->routeIs('hours')])>أوقات الدوام</a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('about') }}" @class(['nav-link', 'active' => request()->routeIs('about')])>من نحن</a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('contact') }}" @class(['nav-link', 'active' => request()->routeIs('contact')])>تواصل معنا</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="flex-grow-1">
        @yield('content')
    </main>

    <footer class="site-footer py-4 text-center">
        <div class="container">جميع الحقوق محفوظة &copy; {{ date('Y') }} مطعم زيتون</div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

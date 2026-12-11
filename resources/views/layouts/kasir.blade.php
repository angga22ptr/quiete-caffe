<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Dashboard') | Quiete Caffe</title>

    <link rel="stylesheet"
          href="{{ asset('assets/css/admin.css') }}">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <script>
        try {
            document.documentElement.dataset.theme =
                localStorage.getItem('quiete_theme') || 'light';
        } catch (e) {}
    </script>

    @stack('styles')
</head>

<body>

    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    @include('components.kasir.sidebar')

    <div class="main-wrapper">

        @include('components.kasir.navbar')

        <main class="main-content">

            @yield('content')

        </main>

        <footer class="main-footer">
            &copy; {{ date('Y') }} Quiete Caffe.
            All Rights Reserved.
        </footer>

    </div>

    <script src="{{ asset('assets/js/admin.js') }}"></script>

    @stack('scripts')

</body>
</html>
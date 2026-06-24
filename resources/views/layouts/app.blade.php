<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — {{ config('app.name') }}</title>
    <style>@import url("https://rsms.me/inter/inter.css");</style>
    <link rel="stylesheet" href="{{ asset('vendor/tabler/css/tabler.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/tabler/css/tabler-smamita.css') }}">
    @vite(['resources/sass/app.scss'])
    @stack('styles')
</head>
<body class="antialiased">
    <script src="{{ asset('vendor/tabler/js/tabler-theme.min.js') }}"></script>

    <div class="page">

        {{-- ════ SIDEBAR ════ --}}
        @include('partials.sidebar')

        {{-- ════ PAGE WRAPPER ════ --}}
        <div class="page-wrapper">

            {{-- TOPBAR --}}
            @include('partials.topbar')

            {{-- PAGE BODY --}}
            <div class="page-body">
                <div class="container-xl">

                    @if (session('status'))
                        <div class="alert alert-success alert-dismissible mb-4" role="alert">
                            <i class="bi bi-check-circle-fill me-2"></i>
                            {{ session('status') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif
                    @if (session('error'))
                        <div class="alert alert-danger alert-dismissible mb-4" role="alert">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i>
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @yield('content')

                </div>
            </div>

            {{-- FOOTER --}}
            <footer class="footer footer-transparent d-print-none">
                <div class="container-xl">
                    <div class="row text-center align-items-center">
                        <div class="col-12 col-lg-auto">
                            <p class="mb-0 text-secondary small">
                                &copy; {{ date('Y') }}
                                <strong>{{ config('app.name') }}</strong>
                                — SMA Muhammadiyah 1 Taman
                            </p>
                        </div>
                    </div>
                </div>
            </footer>

        </div>
        {{-- End Page Wrapper --}}

    </div>

    <script src="{{ asset('vendor/tabler/js/tabler.min.js') }}" defer></script>
    @stack('scripts')

    {{-- Chart.js --}}
    @vite(['resources/js/app.js'])
</body>
</html>

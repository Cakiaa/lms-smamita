<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Masuk') — {{ config('app.name') }}</title>
    <style>@import url("https://rsms.me/inter/inter.css");</style>
    <link rel="stylesheet" href="{{ asset('vendor/tabler/css/tabler.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/tabler/css/tabler-smamita.css') }}">
    @vite(['resources/sass/app.scss'])
</head>
<body class="antialiased">
    <script src="{{ asset('vendor/tabler/js/tabler-theme.min.js') }}"></script>

    <div class="page page-center">
        <div class="container container-tight py-4">

            {{-- Logo --}}
            <div class="text-center mb-4">
                <a href="{{ url('/') }}" class="navbar-brand navbar-brand-autodark d-inline-block">
                    <img src="{{ asset('images/logo-vertical.png') }}"
                         alt="{{ config('app.name') }}"
                         style="max-height:140px; width:auto;">
                </a>
            </div>

            {{-- Alert --}}
            @if (session('status'))
                <div class="alert alert-success alert-dismissible mb-3" role="alert">
                    {{ session('status') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger alert-dismissible mb-3" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            {{-- Card --}}
            @yield('content')

        </div>
    </div>

    <script src="{{ asset('vendor/tabler/js/tabler.min.js') }}" defer></script>
</body>
</html>

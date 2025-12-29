<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>

    @hasSection('title')
        @yield('title') — 
    @else
        {{ $config['site_name'] }} — 
    @endif

    Admin

    </title>

    @if(!empty($config['logo_path']))
        <link rel="icon" type="image/png" href="{{ asset('storage/' . $config['logo_path']) }}">
    @else
        <link rel="icon" type="image/png" href="{{ asset('images/web/aurora-logo-white.png') }}">
    @endif

    @vite('resources/css/app.css')
    @stack('styles')

</head>
<body>

    @include('admin.partials.header')

        <main class="aurora-main">
            @yield('content')
        </main>

    @include('admin.partials.footer')

    @vite('resources/js/app.js')
    @stack('scripts')

</body>
</html>
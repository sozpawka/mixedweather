@php
    $theme = request()->cookie('theme') === 'dark' ? 'dark' : 'light';
    $tempUnit = request()->cookie('temp_unit') === 'F' ? 'F' : 'C';
    $authModal = session('auth_modal');
    foreach (['login', 'register', 'forgot', 'code', 'reset'] as $bag) {
        if ($errors->hasBag($bag)) {
            $authModal = $bag;
            break;
        }
    }
@endphp
<!DOCTYPE html>
<html lang="ru"@if($theme === 'dark') class="dark-theme"@endif>
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'MixedWeather')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
    <link rel="stylesheet" href="{{ asset('css/search.css') }}">
    <link rel="stylesheet" href="{{ asset('css/weather.css') }}">
    <link rel="stylesheet" href="{{ asset('css/favorites.css') }}">
    @stack('styles')
    <link rel="icon" type="image/png" href="{{ asset('img/favicon.png') }}">
</head>
<body class="{{ request()->routeIs('admin.*') ? 'admin-body' : '' }}" data-auth="{{ auth()->check() ? '1' : '0' }}" data-temp="{{ $tempUnit }}">
@include('partials.header')
@include('partials.left-menu')
@unless(request()->routeIs('admin.*'))
@include('partials.news-aside')
@endunless
@yield('content')
@include('partials.footer')
<script src="{{ asset('js/script.js') }}"></script>
<script src="{{ asset('js/search.js') }}"></script>
@stack('scripts')
@if(session('alert'))
<script>alert(@json(session('alert')));</script>
@endif
</body>
</html>

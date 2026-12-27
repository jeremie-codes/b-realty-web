<!doctype html>
<html lang="{{ app()->getLocale() }}">

<head>
    @include('layouts.head')

    @stack('styles')
    @if (auth()->check() && request()->routeIs('account.*'))
        <link rel="stylesheet" href="{{ asset('assets/css/realty-account.css') }}">
    @endif
</head>

<body class="rt-body {{ request()->routeIs('home', 'properties.index', 'services.index', 'partners.index', 'financing.index', 'privacy', 'about.*') ? 'br-public-pages' : '' }}">

    @php
        $locale = app()->getLocale();
        $currentLang = $locale === 'en' ? 'en' : 'fr';
        $loginUrl = Route::has('login') ? route('login') : url($locale . '/login');
    @endphp

    @include('layouts.header', ['locale' => $locale, 'currentLang' => $currentLang, 'loginUrl' => $loginUrl])

    @if (auth()->check() && request()->routeIs('account.*'))
        <div class="ra-layout">
            @include('layouts.account-sidebar', ['locale' => $locale])
            <main class="rt-main ra-main">
                @yield('content')
            </main>
        </div>
    @else
        <main class="rt-main">
            @yield('content')
        </main>
    @endif

    @include('layouts.footer')
    
    @include('layouts.scripts')
    @include('layouts.assistant')
</body>

</html>

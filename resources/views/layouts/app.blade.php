<!doctype html>
<html lang="{{ app()->getLocale() }}">

<head>
    @include('layouts.head')

    @stack('styles')
</head>

<body class="rt-body">

    @php
        $locale = app()->getLocale();
        $currentLang = $locale === 'en' ? 'en' : 'fr';
        $loginUrl = Route::has('login') ? route('login') : url($locale . '/login');
    @endphp

    @include('layouts.header', ['locale' => $locale, 'currentLang' => $currentLang, 'loginUrl' => $loginUrl])

    <main class="rt-main">
        @yield('content')
    </main>

    @include('layouts.footer')
    
    @include('layouts.scripts')
</body>

</html>

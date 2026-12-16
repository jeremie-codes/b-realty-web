<!doctype html>
<html lang="{{ app()->getLocale() }}">

<head>
    @include('layouts.head')
    @stack('styles')
</head>

<body class="rt-body login-body">
    <main>
        @yield('content')
    </main>
</body>

</html>

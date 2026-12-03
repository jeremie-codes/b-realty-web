<!doctype html>
<html class="no-js" lang="zxx">


<!-- Mirrored from html.vecurosoft.com/ebukz/demo/index.html by HTTrack Website Copier/3.x [XR&CO'2014], Thu, 23 Apr 2026 23:46:25 GMT -->

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <title> @yield('title') | B-realty</title>

    @include('layouts::head')

    @yield('style')

</head>

<body class="body counter-scroll">

    <!-- preload -->
    <div class="preload preload-container">
        <div class="preload-logo">
            <div class="spinner"></div>
            <span class="icon icon-villa-fill"></span>
        </div>
    </div>
    <!-- /preload -->

    <div id="wrapper">

        <div id="page" class="clearfix">

            <div class="layout-wrap">

                @include('layouts::header')

                @auth
                <div class="main-content">
                @endauth

                    @yield('body')

                    @include('layouts::footer')

                @auth
                </div>
                @endauth

            </div>

        </div>

    </div>

    @include('layouts::script')

    @yield('script')
</body>

</html>

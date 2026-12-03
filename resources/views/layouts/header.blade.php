@php
    $currentLang = app()->getLocale() ?? auth()->user()->langue ?? 'fr';
@endphp

<!-- Main Header -->
<header class="main-header fixed-header border {{ auth() ? 'header-dashboard': '' }}">
    <!-- Header Lower -->
    <div class="header-lower">
        <div class="row">
            <div class="col-lg-12">
                <div class="inner-header">
                    <div class="inner-header-left">
                        <div class="flex logo-box">
                            <div class="logo">
                                <a href="{{ route('home') }}">
                                    <img src="{{ asset('assets/images/logo/logo%402x.png') }}" alt="logo" width="166"
                                        height="48">
                                </a>
                            </div>

                            @auth
                            <div class="button-show-hide">
                                <span class="icon icon-categories"></span>
                            </div>
                            @endauth
                        </div>

                        {{-- @guest --}}
                            <div class="flex nav-outer align-center">
                                <!-- Main Menu -->
                                <nav class="main-menu show navbar-expand-md">
                                    <div class="clearfix navbar-collapse collapse" id="navbarSupportedContent">
                                        <ul class="clearfix navigation">
                                            <li class="home {{ request()->routeIs('home') ? 'current': '' }}"><a href="{{ route('home') }}">{{ __('ui.nav.home') }}</a></li>
                                            <li class="property {{ request()->routeIs('properties.index') ? 'current' : '' }}"><a href="{{ route('properties.index') }}">{{ __('ui.nav.properties') }}</a></li>
                                            <li class="service {{ request()->routeIs('services.index') ? 'current': '' }}"><a href="{{ route('services.index') }}">{{ __('ui.nav.services') }}</a></li>
                                            <li class="partner {{ request()->routeIs('partners.index') ? 'current': '' }}"><a href="{{ route('partners.index') }}">{{ __('ui.nav.partners') }}</a></li>
                                            <li class="pret {{ request()->routeIs('financing.index') ? 'current': '' }}"><a href="{{ route('financing.index') }}">{{ __('ui.nav.financing') }}</a></li>
                                        </ul>
                                    </div>
                                </nav>
                                <!-- Main Menu End-->
                            </div>
                        {{-- @endguest --}}
                    </div>

                    <div class="header-account inner-header-right" style="display: flex !important;">
                        <div class="dropdown">
                            <div class="box-avatar dropdown-toggle" data-bs-toggle="dropdown">
                                <div class="avatar avt-34 round">
                                    @if($currentLang == 'en')
                                        <img src="{{ asset('assets/images/flags/flag1.png') }}"
                                            class="w-24 h-24 object-fit-cover rounded-circle">
                                    @else
                                        <img src="{{ asset('assets/images/flags/flag3.png') }}"
                                            class="w-24 h-24 object-fit-cover rounded-circle">
                                    @endif
                                </div>
                                <p class="name">
                                    @if($currentLang == 'en')
                                        EN
                                    @else
                                        FR
                                    @endif
                                    <span class="icon icon-arr-down"></span>
                                </p>
                            </div>
                            <div class="dropdown-menu">
                                <a class="dropdown-item" href="{{ route(Route::currentRouteName(), array_merge(request()->route()->parameters(), ['locale' => 'fr'])) }}">FR</a>
                                <a class="dropdown-item" href="{{ route(Route::currentRouteName(), array_merge(request()->route()->parameters(), ['locale' => 'en'])) }}">EN</a>
                            </div>
                        </div>

                        @auth
                            <div class="dropdown">
                                <div class="box-avatar dropdown-toggle" data-bs-toggle="dropdown">
                                    <div class="avatar avt-34 round">
                                        <img src="{{ asset('assets/images/avatar/avt-5.jpg') }}" alt="avt">
                                    </div>
                                    <p class="name">{{ auth()->user()->name }}<span class="icon icon-arr-down"></span></p>
                                </div>
                                <div class="dropdown-menu">
                                    <a class="dropdown-item" href="{{ route('account.index') }}">{{ auth()->user()->name }}</a>
                                    <a class="dropdown-item" href="{{ route('account.profile') }}">{{ __('ui.nav.profile') }}</a>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button class="dropdown-item" type="submit">{{ __('ui.nav.logout') }}</button>
                                    </form>
                                </div>
                            </div>
                        @endauth

                        @guest
                            <div class="header-account inner-header-right">
                                <a href="#modalLogin" data-bs-toggle="modal" class="p-0 tf-btn btn-line btn-login">
                                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none"
                                        xmlns="../www.w3.org/2000/svg.html">
                                        <path
                                            d="M13.1251 5C13.1251 5.8288 12.7959 6.62366 12.2099 7.20971C11.6238 7.79576 10.8289 8.125 10.0001 8.125C9.17134 8.125 8.37649 7.79576 7.79043 7.20971C7.20438 6.62366 6.87514 5.8288 6.87514 5C6.87514 4.1712 7.20438 3.37634 7.79043 2.79029C8.37649 2.20424 9.17134 1.875 10.0001 1.875C10.8289 1.875 11.6238 2.20424 12.2099 2.79029C12.7959 3.37634 13.1251 4.1712 13.1251 5ZM3.75098 16.765C3.77776 15.1253 4.44792 13.5618 5.61696 12.4117C6.78599 11.2616 8.36022 10.6171 10.0001 10.6171C11.6401 10.6171 13.2143 11.2616 14.3833 12.4117C15.5524 13.5618 16.2225 15.1253 16.2493 16.765C14.2888 17.664 12.1569 18.1279 10.0001 18.125C7.77014 18.125 5.65348 17.6383 3.75098 16.765Z"
                                            stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                    {{ __('ui.nav.login') }}
                                </a>
                            </div>
                        @endguest
                    </div>


                    <div class="mobile-nav-toggler mobile-button"><span></span></div>

                </div>
            </div>
        </div>
    </div>
    <!-- End Header Lower -->

    <!-- Mobile Menu  -->
    <div class="close-btn"><span class="icon flaticon-cancel-1"></span></div>

    <div class="mobile-menu">
        <div class="menu-backdrop"></div>
        <nav class="menu-box">
            <div class="nav-logo">
                <a href="{{ route('home') }}">
                    <img src="{{ asset('assets/images/logo/logo%402x.png') }}" alt="nav-logo" width="174" height="44">
                </a>
            </div>
            <div class="bottom-canvas">
                @guest
                <div class="flex login-box align-center">
                    <a href="#modalLogin" data-bs-toggle="modal">{{ __('ui.nav.login') }}</a>
                    <span>/</span>
                    <a href="#modalRegister" data-bs-toggle="modal">{{ __('ui.nav.register') }}</a>
                </div>
                @endguest
                <div class="menu-outer"></div>
                <div class="mobi-icon-box">
                    <div class="box d-flex align-items-center">
                        <span class="icon icon-phone2"></span>
                        <div>+243 819 429 904</div>
                    </div>
                    <div class="box d-flex align-items-center">
                        <span class="icon icon-phone2"></span>
                        <div>+1 206 372 9574</div>
                    </div>
                    <div class="box d-flex align-items-center">
                        <span class="icon icon-mail"></span>
                        <div>themesflat@gmail.com</div>
                    </div>
                </div>
            </div>
        </nav>
    </div>
    <!-- End Mobile Menu -->

</header>
<!-- End Main Header -->

@auth
    @include('layouts.sidebar')
@endauth

<header class="rh-header" id="rhHeader">
    <div class="rh-in">
        <a class="rh-logo" href="{{ route('home') }}" aria-label="B-Realty">
            <span class="rh-logo-mark" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none">
                    <circle cx="12" cy="12" r="7.5"/>
                    <path d="M4.8 9h14.4M4.8 15h14.4M12 4.5c2.2 2 3.2 4.5 3.2 7.5s-1 5.5-3.2 7.5c-2.2-2-3.2-4.5-3.2-7.5s1-5.5 3.2-7.5Z"/>
                </svg>
            </span>
            {{-- <img src="{{ asset('assets/images/logo/icons.png') }}" alt="B-Realty" class="rh-logo-img" aria-hidden="true"
                style="width: 100px; height: auto;"> --}}
            <span class="rh-logo-word" aria-hidden="true">
                <span class="rh-logo-prefix">B-</span><span class="rh-logo-accent">Realty</span>
            </span>
        </a>

        <nav class="rh-menu" aria-label="{{ __('ui.nav.home') }}">
            <ul class="rh-nav">
                <li class="{{ request()->routeIs('home') ? 'current' : '' }}"><a
                        href="{{ route('home') }}">{{ __('ui.nav.home') }}</a></li>
                <li class="{{ request()->routeIs('properties.*') ? 'current' : '' }}"><a
                        href="{{ route('properties.index') }}">{{ __('ui.nav.properties') }}</a></li>
                <li class="{{ request()->routeIs('services.*') ? 'current' : '' }}"><a
                        href="{{ route('services.index') }}">{{ __('ui.nav.services') }}</a></li>
                <li class="{{ request()->routeIs('partners.*') ? 'current' : '' }}"><a
                        href="{{ route('partners.index') }}">{{ __('ui.nav.partners') }}</a></li>
                <li class="{{ request()->routeIs('financing.*') ? 'current' : '' }}"><a
                        href="{{ route('financing.index') }}">{{ __('ui.nav.financing') }}</a></li>
                <li class="{{ request()->routeIs('about.*') ? 'current' : '' }}"><a
                        href="{{ route('about.index') }}">{{ __('ui.nav.about') }}</a></li>
            </ul>
        </nav>

        <div class="rh-right">
            {{-- Langue --}}
            <div class="rh-dd">
                <button type="button" class="rh-lang rh-dd-btn" aria-haspopup="true" aria-expanded="false"
                    aria-label="{{ $currentLang == 'en' ? 'Change language (English)' : 'Changer de langue (Français)' }}">
                    <img src="{{ asset($currentLang == 'en' ? 'assets/images/flags/flag1.png' : 'assets/images/flags/flag3.png') }}"
                        alt="{{ $currentLang == 'en' ? 'English' : 'Français' }}">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M6 9l6 6 6-6" />
                    </svg>
                </button>
                <div class="rh-dd-menu">
                    <a class="rh-dd-item {{ $currentLang == 'fr' ? 'active-lang' : '' }}"
                        href="{{ route(Route::currentRouteName(), array_merge(request()->route()->parameters(), ['locale' => 'fr'])) }}">Français</a>
                    <a class="rh-dd-item {{ $currentLang == 'en' ? 'active-lang' : '' }}"
                        href="{{ route(Route::currentRouteName(), array_merge(request()->route()->parameters(), ['locale' => 'en'])) }}">English</a>
                </div>
            </div>

            @auth
                <div class="rh-dd">
                    <button type="button" class="rh-user rh-dd-btn" aria-haspopup="true" aria-expanded="false"
                        aria-label="{{ auth()->user()->name }}">
                        <span class="rh-user-avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr(trim(auth()->user()->name), 0, 1)) }}</span>
                        <span>{{ auth()->user()->name }}</span>
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M6 9l6 6 6-6" />
                        </svg>
                    </button>
                    <div class="rh-dd-menu">
                        <a class="rh-dd-item" href="{{ route('account.index') }}">Mon compte</a>
                        <a class="rh-dd-item" href="{{ route('account.profile') }}">{{ __('ui.nav.profile') }}</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="rh-dd-item" type="submit">{{ __('ui.nav.logout') }}</button>
                        </form>
                    </div>
                </div>
            @endauth

            @guest
                <a href="{{ $loginUrl }}" class="rh-login">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="8" r="4" />
                        <path d="M4 21c0-4 4-6 8-6s8 2 8 6" />
                    </svg>
                    <span>{{ __('ui.nav.login') }}</span>
                </a>
            @endguest

            <button type="button" class="rh-burger" id="rhBurger" aria-label="Menu" aria-expanded="false"
                aria-controls="rhMobile">
                <span></span><span></span><span></span>
            </button>
        </div>
    </div>

    {{-- Menu mobile --}}
    <nav class="rh-mobile" id="rhMobile" aria-label="{{ __('ui.nav.home') }}">
        <a class="{{ request()->routeIs('home') ? 'current' : '' }}"
            href="{{ route('home') }}">{{ __('ui.nav.home') }}</a>
        <a class="{{ request()->routeIs('properties.*') ? 'current' : '' }}"
            href="{{ route('properties.index') }}">{{ __('ui.nav.properties') }}</a>
        <a class="{{ request()->routeIs('services.*') ? 'current' : '' }}"
            href="{{ route('services.index') }}">{{ __('ui.nav.services') }}</a>
        <a class="{{ request()->routeIs('partners.*') ? 'current' : '' }}"
            href="{{ route('partners.index') }}">{{ __('ui.nav.partners') }}</a>
        <a class="{{ request()->routeIs('financing.*') ? 'current' : '' }}"
            href="{{ route('financing.index') }}">{{ __('ui.nav.financing') }}</a>
        @auth
            <div class="rh-mobile-account">
                <div class="rh-mobile-account-heading">
                    <span class="rh-mobile-account-avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr(trim(auth()->user()->name), 0, 1)) }}</span>
                    <span>{{ auth()->user()->name }}</span>
                </div>
                <a class="{{ request()->routeIs('account.index') ? 'current' : '' }}"
                    href="{{ route('account.index') }}">{{ $locale === 'en' ? 'Dashboard' : 'Tableau de bord' }}</a>
                <a class="{{ request()->routeIs('account.profile') ? 'current' : '' }}"
                    href="{{ route('account.profile') }}">{{ __('ui.nav.profile') }}</a>
                <a class="{{ request()->routeIs('account.favorites*') ? 'current' : '' }}"
                    href="{{ route('account.favorites') }}">{{ $locale === 'en' ? 'Favorites' : 'Mes favoris' }}</a>
                @if (auth()->user()->isVerifiedAgent())
                    <a class="{{ request()->routeIs('account.properties.index', 'account.properties.edit') ? 'current' : '' }}"
                        href="{{ route('account.properties.index') }}">{{ $locale === 'en' ? 'My properties' : 'Mes biens' }}</a>
                    <a class="{{ request()->routeIs('account.properties.create') ? 'current' : '' }}"
                        href="{{ route('account.properties.create') }}">{{ $locale === 'en' ? 'Add a property' : 'Ajouter un bien' }}</a>
                    <a class="{{ request()->routeIs('account.viewing-requests*') ? 'current' : '' }}"
                        href="{{ route('account.viewing-requests.index') }}">{{ $locale === 'en' ? 'Viewing requests' : 'Demandes de visite' }}</a>
                @endif
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="rh-mobile-account-logout" type="submit">{{ __('ui.nav.logout') }}</button>
                </form>
            </div>
        @else
            <a href="{{ $loginUrl }}">{{ __('ui.nav.login') }}</a>
        @endauth
    </nav>
</header>

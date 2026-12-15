@php($locale = $locale ?? app()->getLocale())
@php($t = fn ($en, $fr) => $locale === 'en' ? $en : $fr)

<footer class="rf">
    <div class="rf-in">
        <div class="rf-brand">
            <a href="{{ route('home') }}" aria-label="B-Realty">
                <img src="{{ asset('assets/images/logo/icon.png') }}" alt="B-Realty" width="166" height="48">
            </a>
            <p>{{ $t('Verified real estate for buying, renting and financing.', 'Des biens vérifiés pour acheter, louer et financer votre projet.') }}</p>
        </div>

        <nav class="rf-col" aria-label="{{ $t('Quick links', 'Liens rapides') }}">
            <strong>{{ $t('Quick links', 'Liens rapides') }}</strong>
            <a href="{{ route('home') }}">{{ $t('Home', 'Accueil') }}</a>
            <a href="{{ route('properties.index') }}">{{ $t('Properties', 'Propriétés') }}</a>
            <a href="{{ route('services.index') }}">Services</a>
            <a href="{{ route('partners.index') }}">{{ $t('Partners', 'Partenaires') }}</a>
            <a href="{{ route('financing.index') }}">{{ $t('Financing', 'Prêts') }}</a>
        </nav>

        <div class="rf-col">
            <strong>{{ $t('My account', 'Mon compte') }}</strong>
            @auth
                <a href="{{ route('account.index') }}">{{ auth()->user()->name }}</a>
                <a href="{{ route('account.profile') }}">{{ __('ui.nav.profile') }}</a>
            @else
                <a href="{{ $loginUrl ?? url($locale . '/login') }}">{{ __('ui.nav.login') }}</a>
            @endauth
        </div>

        <div class="rf-col">
            <strong>Contact</strong>
            <span>Kinshasa, RD Congo</span>
            <a href="tel:+243819429904">+243 819 429 904</a>
        </div>
    </div>

    <div class="rf-bottom">
        <div class="rf-bottom-in">© {{ date('Y') }} B-Realty. {{ $t('All rights reserved.', 'Tous droits réservés.') }}</div>
    </div>
</footer>
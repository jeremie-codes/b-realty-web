@php($locale = $locale ?? app()->getLocale())
@php($t = fn ($en, $fr) => $locale === 'en' ? $en : $fr)

@if (request()->routeIs('home', 'properties.index', 'services.index', 'partners.index', 'financing.index'))
    <footer class="rf" id="contact">
        <div class="rf-in">
            <div class="rf-brand">
                <a href="{{ route('home') }}" aria-label="B-Realty">
                    <img src="{{ asset('assets/images/logo/icon-white.png') }}" alt="B-Realty" width="166" height="48">
                </a>
                <p>{{ $t('Real estate platform for the Congolese diaspora', 'Plateforme immobilière pour la diaspora congolaise') }}</p>
                <div class="rf-socials" aria-label="{{ $t('Social networks', 'Réseaux sociaux') }}">
                    <a href="https://facebook.com" aria-label="Facebook">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M14 8h3V4h-3a5 5 0 0 0-5 5v3H6v4h3v5h4v-5h3l1-4h-4V9a1 1 0 0 1 1-1Z"/></svg>
                    </a>
                    <a href="https://instagram.com" aria-label="Instagram">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><path d="M17.5 6.5h.01"/></svg>
                    </a>
                    <a href="https://twitter.com" aria-label="Twitter">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M22 5.9a8 8 0 0 1-2.4.7 4.2 4.2 0 0 0 1.8-2.3 8.3 8.3 0 0 1-2.7 1 4.1 4.1 0 0 0-7 3.7A11.7 11.7 0 0 1 3.2 4.8a4.1 4.1 0 0 0 1.3 5.5 4 4 0 0 1-1.9-.5v.1a4.1 4.1 0 0 0 3.3 4 4 4 0 0 1-1.8.1 4.1 4.1 0 0 0 3.8 2.8A8.3 8.3 0 0 1 2 18.5a11.7 11.7 0 0 0 17.9-9.9v-.5A8.3 8.3 0 0 0 22 5.9Z"/></svg>
                    </a>
                    <a href="https://youtube.com" aria-label="YouTube">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="4"/><path d="m10 9 5 3-5 3z"/></svg>
                    </a>
                </div>
            </div>

            <nav class="rf-col" aria-label="{{ $t('Navigation', 'Navigation') }}">
                <strong>{{ $t('Navigation', 'Navigation') }}</strong>
                <a href="{{ route('properties.index') }}">{{ $t('Properties', 'Propriétés') }}</a>
                <a href="{{ route('partners.index') }}">{{ $t('Partners', 'Partenaires') }}</a>
                <a href="{{ route('financing.index') }}">{{ $t('Calculator', 'Calculateur') }}</a>
                <a href="{{ route('services.index') }}">{{ $t('Services', 'Services') }}</a>
                <a href="#contact">{{ $t('Contact', 'Contact') }}</a>
            </nav>

            <div class="rf-col">
                <strong>{{ $t('Information', 'Informations') }}</strong>
                <ul class="rf-info-list">
                    <li>{{ $t('About us', 'À propos') }}</li>
                    <li>{{ $t('Terms and conditions', 'Conditions générales') }}</li>
                    <li>{{ $t('Privacy policy', 'Politique de confidentialité') }}</li>
                    <li>{{ $t('Cookies', 'Cookies') }}</li>
                </ul>
            </div>

            <div class="rf-col rf-contact-list">
                <strong>{{ $t('Contact', 'Contact') }}</strong>
                <span>
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 21s7-6 7-11a7 7 0 0 0-14 0c0 5 7 11 7 11Z"/><circle cx="12" cy="10" r="2"/></svg>
                    Kinshasa, RD Congo
                </span>
                <span>
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 21s7-6 7-11a7 7 0 0 0-14 0c0 5 7 11 7 11Z"/><circle cx="12" cy="10" r="2"/></svg>
                    USA
                </span>
                <a href="tel:+243819429904">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.4 19.4 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7l.5 2.8a2 2 0 0 1-.6 1.9L7.7 9.7a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 1.9-.6l2.8.5a2 2 0 0 1 1.7 2.6Z"/></svg>
                    +243 819 429 904
                </a>
                <a href="tel:+12063729574">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.4 19.4 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7l.5 2.8a2 2 0 0 1-.6 1.9L7.7 9.7a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 1.9-.6l2.8.5a2 2 0 0 1 1.7 2.6Z"/></svg>
                    +1 206 372 9574
                </a>
            </div>
        </div>

        <div class="rf-bottom">
            <div class="rf-bottom-in">
                <span>© {{ date('Y') }} B-Realty. {{ $t('All rights reserved to Balezi Group.', 'Tous droits réservés à Balezi Group.') }}</span>
                <span>{{ $t('Real estate platform for the Congolese diaspora', 'Plateforme immobilière pour la diaspora congolaise') }}</span>
            </div>
        </div>
    </footer>
@else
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
@endif

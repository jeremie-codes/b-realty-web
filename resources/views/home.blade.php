@extends('layouts::app')
@section('title', app()->getLocale() === 'en' ? 'Find your next home' : 'Trouvez votre prochain logement')

{{-- Nécessite @stack('styles') dans le <head> du layout. Sinon, mettez ces 2 lignes directement dans le layout. --}}
@push('styles')
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">
@endpush

@section('content')
    @php($locale = app()->getLocale())
    @php($t = fn($en, $fr) => $locale === 'en' ? $en : $fr)

    <div class="rh">
        {{-- 1. Bannière d'accueil --}}
        <div class="rh-wrap">
            <section class="rh-hero">
                <div class="rh-hero-text">
                    <h1><i class="rh-bar"></i>{{ $t('Find the', 'Trouvez la') }} <span
                            class="rh-grey">{{ $t('right home', 'maison idéale') }}</span>
                        {{ $t('with confidence', 'en toute confiance') }}</h1>
                    <p>{{ $t('Verified listings and trusted support, whether you are buying, renting or selling.', 'Des annonces vérifiées et un accompagnement de confiance, que vous achetiez, louiez ou vendiez.') }}
                    </p>
                    <div class="rh-actions">
                        <a class="rh-btn"
                            href="{{ route('properties.index') }}">{{ $t('Browse properties', 'Parcourir les biens') }}</a>
                        <a class="rh-link"
                            href="{{ route('financing.index') }}">{{ $t('Financing advice', 'Conseil financement') }}</a>
                    </div>
                </div>

                {{-- Déposez votre image dans public/images/home-hero.jpg --}}
                <div class="rh-photo" role="img" aria-label="{{ $t('Featured property', 'Bien immobilier à la une') }}"
                    style="background-image:url('{{ asset('assets/images/banner/img-w-text1.jpg') }}')"></div>

                <form class="rh-search" method="GET" action="{{ route('properties.index') }}">
                    <div class="rh-tabs">
                        <label>
                            <input type="radio" name="listing_type" value="sale" @checked(request('listing_type') === 'sale')>
                            <span>{{ $t('Buy', 'Acheter') }}</span>
                        </label>
                        <label>
                            <input type="radio" name="listing_type" value="rent" @checked(request('listing_type') === 'rent')>
                            <span>{{ $t('Rent', 'Louer') }}</span>
                        </label>
                    </div>

                    <label class="rh-search-field">
                        <input name="city" value="{{ request('city') }}" aria-label="{{ $t('City', 'Ville') }}" 
                            placeholder="{{ $t('Neighborhood, city…', 'Quartier, commune, ville…') }}">
                        <button class="rh-round" type="submit" aria-label="{{ $t('Search', 'Rechercher') }}">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" aria-hidden="true">
                                <circle cx="11" cy="11" r="7" />
                                <path d="M21 21l-5-5" />
                            </svg>
                        </button>
                    </label>
                </form>
            </section>
        </div>

        {{-- 2. Parcours --}}
        <div class="rh-wrap">
            <section class="rh-feat">
                <div class="rh-feat-l">
                    <h2 class="rh-h2"><span class="rh-grey">{{ $t('Every step', 'Chaque étape') }}</span>
                        {{ $t('of your journey,', 'de votre parcours,') }} <span
                            class="rh-grey">{{ $t('made simple', 'simplifiée') }}</span></h2>
                    <p class="rh-lead">
                        {{ $t('A simpler way to buy, rent and finance: checked listings, online viewing requests and financing applications followed from start to finish.', 'Une façon plus simple d’acheter, de louer et de financer : annonces contrôlées, visites planifiées en ligne et demandes de financement suivies de bout en bout.') }}
                    </p>
                </div>
                <div class="rh-feat-r">
                    <div class="rh-feature">
                        <span class="rh-ico">
                            <svg viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                aria-hidden="true">
                                <path d="M12 3l8 3v6c0 5-4 8-8 9-4-1-8-4-8-9V6z" />
                                <path d="M9 12l2 2 4-4" />
                            </svg>
                        </span>
                        <div>
                            <strong>{{ $t('Trusted agents', 'Agents de confiance') }}</strong><span>{{ $t('Local experts guide you.', 'Des experts locaux vous guident.') }}</span>
                        </div>
                    </div>
                    <div class="rh-feature">
                        <span class="rh-ico">
                            <svg viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                aria-hidden="true">
                                <circle cx="12" cy="8" r="4" />
                                <path d="M4 21c0-4 4-6 8-6s8 2 8 6" />
                            </svg>
                        </span>
                        <div>
                            <strong>{{ $t('Tailored services', 'Services sur mesure') }}</strong><span>{{ $t('Support for buyers and renters.', 'Pour acheter ou louer.') }}</span>
                        </div>
                    </div>
                    <div class="rh-feature">
                        <span class="rh-ico">
                            <svg viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                aria-hidden="true">
                                <path d="M13 2L4 14h7l-1 8 9-12h-7z" />
                            </svg>
                        </span>
                        <div>
                            <strong>{{ $t('A clear process', 'Un processus simple') }}</strong><span>{{ $t('From viewing to closing.', 'De la visite à la signature.') }}</span>
                        </div>
                    </div>
                    <div class="rh-feature">
                        <span class="rh-ico">
                            <svg viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                aria-hidden="true">
                                <path d="M12 3l2.7 5.6 6.1.9-4.4 4.3 1 6.1L12 17l-5.4 2.9 1-6.100-4.400-4.300 6.100-.9z" />
                            </svg>
                        </span>
                        <div>
                            <strong>{{ $t('Trusted partners', 'Partenaires fiables') }}</strong><span>{{ $t('Professionals for your project.', 'Des professionnels pour votre projet.') }}</span>
                        </div>
                    </div>
                </div>
            </section>
        </div>

        {{-- 3. Biens à découvrir --}}
        <div class="rh-wrap">
            <div class="rh-tab"></div>
            <section class="rh-panel">
                <h2 class="rh-h2 rh-center"><span class="rh-grey">{{ $t('Properties', 'Biens') }}</span>
                    {{ $t('to discover', 'à découvrir') }}</h2>
                <p class="rh-sub">
                    {{ $t('A selection of verified properties that match your lifestyle.', 'Une sélection de biens vérifiés qui correspondent à votre style de vie.') }}
                </p>

                {{-- Adaptez les noms des champs à ceux attendus par PropertyController@index --}}
                <form class="rh-filters" method="GET" action="{{ route('properties.index') }}">
                    <select name="property_type" aria-label="{{ $t('Property type', 'Type de bien') }}">
                        <option value="">{{ $t('Property type', 'Type de bien') }}</option>
                        <option value="house" @selected(request('property_type') === 'house')>{{ $t('House / Villa', 'Maison / Villa') }}
                        </option>
                        <option value="apartment" @selected(request('property_type') === 'apartment')>{{ $t('Apartment', 'Appartement') }}
                        </option>
                        <option value="land" @selected(request('property_type') === 'land')>{{ $t('Land', 'Terrain') }}</option>
                        <option value="office" @selected(request('property_type') === 'office')>{{ $t('Office', 'Bureau') }}</option>
                    </select>
                    <input type="number" name="min_price" value="{{ request('min_price') }}" min="0"
                        placeholder="{{ $t('Min price', 'Prix min') }}" aria-label="{{ $t('Min price', 'Prix min') }}">
                    <input type="number" name="max_price" value="{{ request('max_price') }}" min="0"
                        placeholder="{{ $t('Max price', 'Prix max') }}" aria-label="{{ $t('Max price', 'Prix max') }}">
                    <input type="text" name="city" value="{{ request('city') }}"
                        placeholder="{{ $t('City', 'Ville') }}" aria-label="{{ $t('City', 'Ville') }}">
                    <button class="rh-btn" type="submit">{{ $t('Search', 'Rechercher') }}</button>
                </form>

                <div class="rh-grid">
                    @forelse($featuredProperties as $property)
                        @include('properties._card', ['property' => $property, 'locale' => $locale])
                    @empty
                        <div class="rh-empty">
                            {{ $t('New verified properties are coming soon.', 'De nouveaux biens vérifiés seront bientôt disponibles.') }}
                        </div>
                    @endforelse
                </div>
            </section>
            <a class="rh-all" href="{{ route('properties.index') }}">{{ $t('View all', 'Tout voir') }}</a>
        </div>

        {{-- 4. Partenaires --}}
        <div class="rh-wrap">
            <section class="rh-panel rh-partners">
                <h2 class="rh-h2 rh-center">{{ $t('Our', 'Nos') }} <span
                        class="rh-grey">{{ $t('partners', 'partenaires') }}</span>
                    {{ $t('you can trust', 'de confiance') }}</h2>
                <p class="rh-sub">
                    {{ $t('Banks, notaries, insurers and providers who support you at every step.', 'Banques, notaires, assureurs et prestataires qui vous accompagnent à chaque étape.') }}
                </p>
                @if ($homePartners->isNotEmpty())
                    <div class="rh-partner-controls">
                        <button class="rh-partner-arrow" type="button" data-partner-direction="previous"
                            aria-label="{{ $t('Previous partners', 'Partenaires précédents') }}" disabled>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="m15 18-6-6 6-6" />
                            </svg>
                        </button>
                        <button class="rh-partner-arrow" type="button" data-partner-direction="next"
                            aria-label="{{ $t('Next partners', 'Partenaires suivants') }}">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="m9 18 6-6-6-6" />
                            </svg>
                        </button>
                    </div>
                    <div class="rh-logos" data-partner-slider role="region" tabindex="0"
                        aria-label="{{ $t('Our trusted partners', 'Nos partenaires de confiance') }}">
                        @foreach ($homePartners as $partner)
                            <div class="rh-partner-card">{{ $partner->name }}</div>
                        @endforeach
                    </div>
                @else
                    <p class="rh-partner-empty">
                        {{ $t('Our partners will be listed here soon.', 'Nos partenaires seront bientôt affichés ici.') }}
                    </p>
                @endif
                <a class="rh-btn"
                    href="{{ url($locale . '/partners') }}">{{ $t('See all partners', 'Voir tous les partenaires') }}</a>
            </section>
        </div>

        {{-- 5. Appel à l'action --}}
        <div class="rh-wrap rh-last">
            <section class="rh-cta">
                <div>
                    <h2>{{ $t('Plan a viewing or financing request', 'Planifiez une visite ou demandez un financement') }}
                    </h2>
                    <p>{{ $t('Our team answers within 24 hours.', 'Notre équipe vous répond sous 24 h.') }}</p>
                </div>
                <a class="rh-btn"
                    href="{{ route('properties.index') }}">{{ $t('Browse properties', 'Parcourir les biens') }}</a>
            </section>
        </div>
    </div>
    
    <script>
        (function() {
            var slider = document.querySelector('[data-partner-slider]');
            if (!slider) return;

            var previous = document.querySelector('[data-partner-direction="previous"]');
            var next = document.querySelector('[data-partner-direction="next"]');

            function updateControls() {
                previous.disabled = slider.scrollLeft <= 1;
                next.disabled = slider.scrollLeft + slider.clientWidth >= slider.scrollWidth - 1;
            }

            function moveSlider(direction) {
                var card = slider.querySelector('.rh-partner-card');
                if (!card) return;

                var gap = parseFloat(window.getComputedStyle(slider).columnGap) || 0;
                var reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                slider.scrollBy({
                    left: direction * (card.getBoundingClientRect().width + gap),
                    behavior: reducedMotion ? 'auto' : 'smooth'
                });
            }

            previous.addEventListener('click', function() {
                moveSlider(-1);
            });
            next.addEventListener('click', function() {
                moveSlider(1);
            });
            slider.addEventListener('scroll', updateControls, { passive: true });
            window.addEventListener('resize', updateControls);
            updateControls();
        })();
    </script>
@endsection

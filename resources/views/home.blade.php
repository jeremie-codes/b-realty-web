@extends('layouts::app')

@section('title', 'B-Realty — Immobilier pour la Diaspora Congolaise')

@section('content')
    @php($locale = app()->getLocale())
    @php($t = fn ($en, $fr) => $locale === 'en' ? $en : $fr)

    <div class="br-home">
        <section class="br-home-hero" style="--hero-image: url('{{ asset('assets/images/banner/hero-kinshasa.jpg') }}')">
            <div class="br-home-hero-content">
                <p class="br-home-eyebrow">
                    <span aria-hidden="true">◎</span>
                    {{ $t('#1 platform for the Congolese diaspora', 'Plateforme #1 pour la diaspora congolaise') }}
                </p>
                <h1>
                    {{ $t('Invest in Congo,', 'Investissez au Congo,') }}
                    <span>{{ $t('with confidence', 'en toute confiance') }}</span>
                </h1>
                <p class="br-home-intro">
                    {{ $t('Discover verified properties, estimate your budget and connect with trusted partners — all remotely.', 'Découvrez des propriétés vérifiées, estimez votre budget et connectez-vous avec des partenaires de confiance — le tout à distance.') }}
                </p>
                <div class="br-home-actions">
                    <a class="br-button br-button-gold" href="{{ route('properties.index') }}">
                        {{ $t('Explore properties', 'Explorer les biens') }}
                        <span aria-hidden="true">→</span>
                    </a>
                    <a class="br-button br-button-gold" href="{{ route('financing.index') }}">
                        {{ $t('Apply for a loan', 'Faire une demande de prêt') }}
                    </a>
                </div>
            </div>
        </section>

        <section class="br-home-benefits">
            <div class="br-home-wrap">
                <header class="br-section-heading">
                    <h2>{{ $t('Why B-Realty?', 'Pourquoi B-Realty?') }}</h2>
                    <p>{{ $t('The first real estate platform designed for Congolese people around the world.', 'La première plateforme immobilière conçue pour les Congolais du monde entier.') }}</p>
                </header>

                <div class="br-benefit-grid">
                    <article class="br-benefit-card">
                        <span class="br-benefit-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24"><path d="M12 3 20 6v6c0 5-4 8-8 9-4-1-8-4-8-9V6l8-3Z"/><path d="m9 12 2 2 4-4"/></svg>
                        </span>
                        <h3>{{ $t('Verified properties', 'Propriétés vérifiées') }}</h3>
                        <p>{{ $t('Every property is verified with transparent land-title status.', 'Chaque bien est vérifié avec statut de titre foncier transparent.') }}</p>
                    </article>
                    <article class="br-benefit-card">
                        <span class="br-benefit-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c3 3 3 15 0 18M12 3c-3 3-3 15 0 18"/></svg>
                        </span>
                        <h3>{{ $t('For the diaspora', 'Pour la diaspora') }}</h3>
                        <p>{{ $t('Buy from abroad with remote support.', 'Achetez depuis l’étranger avec accompagnement à distance.') }}</p>
                    </article>
                    <article class="br-benefit-card">
                        <span class="br-benefit-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24"><rect x="4" y="3" width="16" height="18" rx="2"/><path d="M8 7h8M8 11h2m4 0h2m-8 4h2m4 0h2m-8 4h2m4 0h2"/></svg>
                        </span>
                        <h3>{{ $t('Credit simulator', 'Simulateur crédit') }}</h3>
                        <p>{{ $t('Estimate your monthly payments and borrowing capacity.', 'Estimez vos mensualités et votre capacité d’emprunt.') }}</p>
                    </article>
                    <article class="br-benefit-card">
                        <span class="br-benefit-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24"><circle cx="9" cy="8" r="3"/><path d="M3 20v-1a6 6 0 0 1 12 0v1M16 5a3 3 0 0 1 0 6m2 3a5 5 0 0 1 3 5v1"/></svg>
                        </span>
                        <h3>{{ $t('Trusted network', 'Réseau de confiance') }}</h3>
                        <p>{{ $t('Verified agents, lawyers and notaries at your service.', 'Agents, avocats et notaires vérifiés à votre service.') }}</p>
                    </article>
                </div>
            </div>
        </section>

        <section class="br-home-listings">
            <div class="br-home-wrap">
                <header class="br-listings-heading">
                    <div>
                        <h2>{{ $t('Featured properties', 'Biens à la une') }}</h2>
                        <p>{{ $t('Verified properties selected for you', 'Propriétés vérifiées sélectionnées pour vous') }}</p>
                    </div>
                    <a class="br-outline-button" href="{{ route('properties.index') }}">
                        {{ $t('View all', 'Voir tout') }} <span aria-hidden="true">→</span>
                    </a>
                </header>

                <div class="br-property-grid">
                    @forelse ($featuredProperties as $property)
                        @include('properties._card', ['property' => $property, 'locale' => $locale])
                    @empty
                        <p class="br-empty">
                            {{ $t('No properties are available at the moment.', 'Aucune propriété n’est disponible pour le moment.') }}
                        </p>
                    @endforelse
                </div>
            </div>
        </section>

        <section class="br-home-map">
            <div class="br-home-wrap">
                <header class="br-map-heading">
                    <div>
                        <p class="br-map-kicker">{{ $t('Interactive map', 'Carte interactive') }}</p>
                        <h2>{{ $t('Find properties on the map', 'Localisez les biens sur la carte') }}</h2>
                        <p>{{ $t('Explore published properties geolocated in Kinshasa, Lubumbashi and beyond.', 'Explorez toutes les propriétés publiées géolocalisées à Kinshasa, Lubumbashi et au-delà.') }}</p>
                    </div>
                    <a class="br-outline-button" href="{{ route('properties.index') }}">
                        {{ $t('Open the full map', 'Ouvrir la carte complète') }} <span aria-hidden="true">→</span>
                    </a>
                </header>
                <iframe
                    class="br-map-frame"
                    title="{{ $t('Map of Kinshasa', 'Carte de Kinshasa') }}"
                    src="https://www.openstreetmap.org/export/embed.html?bbox=15.15%2C-4.42%2C15.46%2C-4.24&amp;layer=mapnik&amp;marker=-4.32%2C15.31"
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </section>

        <section class="br-home-cta">
            <div>
                <h2>{{ $t('Ready to invest?', 'Prêt à investir ?') }}</h2>
                <p>{{ $t('Join thousands of Congolese people in the diaspora investing safely.', 'Rejoignez des milliers de Congolais de la diaspora qui investissent en toute sécurité.') }}</p>
                <div class="br-home-actions br-home-cta-actions">
                    <a class="br-button br-button-gold" href="{{ route('properties.index') }}">{{ $t('Get started', 'Commencer maintenant') }}</a>
                    <a class="br-button br-button-gold" href="{{ route('partners.index') }}">{{ $t('Find a partner', 'Trouver un partenaire') }}</a>
                </div>
            </div>
        </section>
    </div>
@endsection

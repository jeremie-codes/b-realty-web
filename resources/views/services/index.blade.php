@extends('layouts::app')

@section('title', app()->getLocale() === 'en' ? 'Service providers' : 'Prestataires de services')

@section('content')
    @php($locale = app()->getLocale())
    @php($t = fn ($en, $fr) => $locale === 'en' ? $en : $fr)

    <div class="br-directory">
        <section class="br-directory-hero">
            <div class="br-directory-hero-inner">
                <h1>{{ $t('Service Providers', 'Prestataires de services') }}</h1>
                <p>{{ $t('Verified title companies, appraisers, inspectors, insurance providers and builders', 'Sociétés de titre, évaluateurs, inspecteurs, assurances et constructeurs vérifiés') }}</p>
            </div>
        </section>

        <div class="br-directory-wrap">
            <form class="br-service-filters" method="GET" action="{{ route('services.index') }}">
                <label class="br-service-search">
                    <span class="sr-only">{{ $t('Search service providers', 'Rechercher un prestataire') }}</span>
                    <input type="search" name="search" value="{{ request('search') }}"
                        placeholder="{{ $t('Search', 'Rechercher') }}">
                </label>
                <label>
                    <span class="sr-only">{{ $t('All categories', 'Toutes catégories') }}</span>
                    <select name="specialty">
                        <option value="">{{ $t('All categories', 'Toutes catégories') }}</option>
                        @foreach ($categories as $category)
                            @php($categoryLabels = [
                                'title_company' => $t('Title company', 'Société de titre'),
                                'appraiser' => $t('Appraiser', 'Évaluateur'),
                                'inspector' => $t('Inspector', 'Inspecteur'),
                                'insurance' => $t('Insurance', 'Assurance'),
                                'builder' => $t('Builder', 'Constructeur'),
                            ])
                            <option value="{{ $category }}" @selected(request('specialty') === $category)>{{ $categoryLabels[$category] }}</option>
                        @endforeach
                    </select>
                </label>
                <button class="br-service-search-button" type="submit">{{ $t('Search', 'Rechercher') }}</button>
            </form>

            <div class="br-directory-grid br-service-grid">
                @forelse ($services as $service)
                    @php($phoneDigits = preg_replace('/\D+/', '', $service->phone ?? ''))
                    @php($specialty = collect($service->specialties ?? [])->first())
                    @php($specialtyLabels = [
                        'title_company' => $t('Title company', 'Société de titre'),
                        'appraiser' => $t('Appraiser', 'Évaluateur'),
                        'inspector' => $t('Inspector', 'Inspecteur'),
                        'insurance' => $t('Insurance', 'Assurance'),
                        'builder' => $t('Builder', 'Constructeur'),
                    ])
                    @php($specialty = $specialtyLabels[$specialty] ?? $specialty)
                    <article class="br-directory-card">
                        <div class="br-directory-card-heading">
                            <h2>{{ $service->name }}</h2>
                            @if ($specialty)
                                <span class="br-service-category">{{ $specialty }}</span>
                            @endif
                        </div>
                        @if ($service->city)
                            <p class="br-directory-location">
                                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 21s7-6 7-11a7 7 0 0 0-14 0c0 5 7 11 7 11Z"/><circle cx="12" cy="10" r="2"/></svg>
                                {{ $service->city }}
                            </p>
                        @endif
                        @if ($service->description)
                            <p class="br-directory-description">{{ $service->description }}</p>
                        @endif
                        <div class="br-contact-actions">
                            @if ($service->phone)
                                <a href="tel:{{ $service->phone }}">
                                    <span aria-hidden="true">⌕</span> {{ $service->phone }}
                                </a>
                            @endif
                            @if ($service->email)
                                <a href="mailto:{{ $service->email }}">
                                    <span aria-hidden="true">✉</span> {{ $t('Email', 'Email') }}
                                </a>
                            @endif
                            @if ($service->website)
                                <a href="{{ $service->website }}" target="_blank" rel="noopener noreferrer">
                                    {{ $t('Website', 'Site web') }}
                                </a>
                            @endif
                            @unless ($service->phone || $service->email || $service->website)
                                <span class="br-no-contact">{{ $t('Contact details unavailable', 'Coordonnées indisponibles') }}</span>
                            @endunless
                        </div>
                    </article>
                @empty
                    <p class="br-directory-empty">{{ $t('No providers found in this category.', 'Aucun prestataire trouvé dans cette catégorie.') }}</p>
                @endforelse
            </div>

            @if ($services->hasPages())
                <nav class="br-directory-pagination" aria-label="{{ $t('Pagination', 'Pagination') }}">
                    {{ $services->links() }}
                </nav>
            @endif
        </div>
    </div>
@endsection

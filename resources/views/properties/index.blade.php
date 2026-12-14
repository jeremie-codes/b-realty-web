@extends('layouts::app')
@section('title', app()->getLocale() === 'en' ? 'Properties' : 'Propriétés')

@push('styles')
    <link href="{{ asset('assets/css/realty-properties.css') }}" rel="stylesheet">
@endpush

@section('content')
    @php($locale = app()->getLocale())
    @php($t = fn($en, $fr) => $locale === 'en' ? $en : $fr)
    @php($paginator = $properties->withQueryString())
    @php($offer = request('listing_type'))
    @php($chipUrl = fn($value) => route('properties.index', array_filter(array_merge(request()->except(['page', 'listing_type']), ['listing_type' => $value]), fn($v) => $v !== null && $v !== '')))

    <div class="rp" style="background: #f4f3f3; padding-bottom: 3rem;">
        {{-- Bannière (image floutée : déposez public/images/banner-properties.jpg) --}}
        <section class="rp-banner">
            <div class="rp-banner-img" style="background-image:url('{{ asset('assets/images/page-title/page-title-7.jpg') }}')"></div>
            <div class="rp-banner-veil"></div>
            <div class="rp-wrap rp-banner-in">
                <nav class="rp-crumbs" aria-label="{{ $t('Breadcrumb', 'Fil d’Ariane') }}">
                    <a href="{{ route('home') }}">{{ $t('Home', 'Accueil') }}</a> /
                    <span>{{ $t('Properties', 'Propriétés') }}</span>
                </nav>
                <h1>
                    @if ($locale === 'en')
                        <span class="rp-grey">Properties</span> for sale and rent
                    @else
                        Nos <span class="rp-grey">propriétés</span> à vendre et à louer
                    @endif
                </h1>
                <p>{{ $t('Browse published properties and find the right place for your plans.', 'Parcourez les biens publiés et trouvez celui qui correspond à votre projet.') }}
                </p>
            </div>
        </section>

        <div class="rp-wrap">
            {{-- Filtres --}}
            <form class="rp-filters" id="rp-filters" method="GET" action="{{ route('properties.index') }}">
                <input type="hidden" name="listing_type" value="{{ $offer }}">
                <input class="rp-field" type="search" name="search" value="{{ request('search') }}"
                    placeholder="{{ $t('Keyword', 'Mot-clé') }}" aria-label="{{ $t('Keyword', 'Mot-clé') }}">
                <input class="rp-field" type="text" name="city" value="{{ request('city') }}"
                    placeholder="{{ $t('City', 'Ville') }}" aria-label="{{ $t('City', 'Ville') }}">
                <select class="rp-field" name="type" aria-label="{{ $t('Property type', 'Type de bien') }}">
                    <option value="">{{ $t('All types', 'Tous les types') }}</option>
                    @foreach ($propertyTypes as $type)
                        <option value="{{ $type }}" @selected(request('type') === $type)>{{ __('ui.types.' . $type) }}
                        </option>
                    @endforeach
                </select>
                <input class="rp-field" type="number" min="0" name="min_price" value="{{ request('min_price') }}"
                    placeholder="{{ $t('Min price', 'Prix min.') }}" aria-label="{{ $t('Min price', 'Prix min.') }}">
                <input class="rp-field" type="number" min="0" name="max_price" value="{{ request('max_price') }}"
                    placeholder="{{ $t('Max price', 'Prix max.') }}" aria-label="{{ $t('Max price', 'Prix max.') }}">
                <button class="rp-btn" type="submit">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" aria-hidden="true">
                        <circle cx="11" cy="11" r="7" />
                        <path d="M21 21l-5-5" />
                    </svg>
                    {{ $t('Search', 'Rechercher') }}
                </button>
            </form>

            {{-- Offre + tri --}}
            <div class="rp-bar">
                <div class="rp-chips" role="group" aria-label="{{ $t('Offer', 'Offre') }}">
                    <a class="rp-chip {{ !$offer ? 'is-on' : '' }}" href="{{ $chipUrl(null) }}"
                        @if (!$offer) aria-current="true" @endif>{{ $t('All', 'Tous') }}</a>
                    <a class="rp-chip {{ $offer === 'sale' ? 'is-on' : '' }}" href="{{ $chipUrl('sale') }}"
                        @if ($offer === 'sale') aria-current="true" @endif>{{ $t('For sale', 'À vendre') }}</a>
                    <a class="rp-chip {{ $offer === 'rent' ? 'is-on' : '' }}" href="{{ $chipUrl('rent') }}"
                        @if ($offer === 'rent') aria-current="true" @endif>{{ $t('For rent', 'À louer') }}</a>
                </div>
                <div class="rp-sort">
                    <strong>{{ $paginator->total() }} {{ $t('results', 'résultats') }}</strong>
                    <select class="rp-field" name="sort" form="rp-filters" aria-label="{{ $t('Sort', 'Trier') }}"
                        onchange="document.getElementById('rp-filters').submit()">
                        <option value="newest">{{ $t('Newest', 'Plus récents') }}</option>
                        <option value="price_asc" @selected(request('sort') === 'price_asc')>
                            {{ $t('Price: low to high', 'Prix croissant') }}</option>
                        <option value="price_desc" @selected(request('sort') === 'price_desc')>
                            {{ $t('Price: high to low', 'Prix décroissant') }}</option>
                    </select>
                </div>
            </div>

            {{-- Résultats --}}
            <div class="rp-grid">
                @forelse ($paginator as $property)
                    @include('properties._card', ['property' => $property, 'locale' => $locale])
                @empty
                    <div class="rp-empty">
                        {{ $t('No properties match these filters.', 'Aucun bien ne correspond à ces critères.') }}</div>
                @endforelse
            </div>

            {{-- Pagination --}}
            @if ($paginator->hasPages())
                @php($current = $paginator->currentPage())
                @php($last = $paginator->lastPage())
                <nav class="rp-pages" aria-label="Pagination">
                    @if ($paginator->onFirstPage())
                        <span class="rp-page is-off" aria-hidden="true">←</span>
                    @else
                        <a class="rp-page" href="{{ $paginator->previousPageUrl() }}" rel="prev"
                            aria-label="{{ $t('Previous page', 'Page précédente') }}">←</a>
                    @endif

                    @foreach ($paginator->getUrlRange(max(1, $current - 2), min($last, $current + 2)) as $page => $url)
                        @if ($page === $current)
                            <span class="rp-page is-on" aria-current="page">{{ $page }}</span>
                        @else
                            <a class="rp-page" href="{{ $url }}">{{ $page }}</a>
                        @endif
                    @endforeach

                    @if ($paginator->hasMorePages())
                        <a class="rp-page" href="{{ $paginator->nextPageUrl() }}" rel="next"
                            aria-label="{{ $t('Next page', 'Page suivante') }}">→</a>
                    @else
                        <span class="rp-page is-off" aria-hidden="true">→</span>
                    @endif
                </nav>
            @endif
        </div>
    </div>
@endsection

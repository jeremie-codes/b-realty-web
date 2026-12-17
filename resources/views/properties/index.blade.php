@extends('layouts::app')

@section('title', app()->getLocale() === 'en' ? 'Properties' : 'Propriétés')

@section('content')
    @php($locale = app()->getLocale())
    @php($t = fn ($en, $fr) => $locale === 'en' ? $en : $fr)
    @php($paginator = $properties->withQueryString())

    <div class="rp br-properties">
        <section class="rp-banner">
            <div class="rp-banner-in">
                <div>
                    <h1>{{ $t('Properties', 'Propriétés') }}</h1>
                    <p>{{ $paginator->total() }} {{ $t('properties available', 'biens disponibles') }}</p>
                </div>
                <span class="rp-banner-mark" aria-hidden="true">⌂</span>
            </div>
        </section>

        <div class="rp-wrap">
            <form class="rp-filters" id="rp-filters" method="GET" action="{{ route('properties.index') }}">
                <div class="rp-filter-main">
                    <label class="rp-search-field">
                        <span class="sr-only">{{ $t('Search properties', 'Rechercher des biens') }}</span>
                        <input type="search" name="search" value="{{ request('search') }}"
                            placeholder="{{ $t('Search...', 'Rechercher...') }}">
                    </label>

                    <label>
                        <span class="sr-only">{{ $t('Property type', 'Type de bien') }}</span>
                        <select name="type">
                            <option value="">{{ $t('All types', 'Tous les types') }}</option>
                            @foreach ($propertyTypes as $type)
                                <option value="{{ $type }}" @selected(request('type') === $type)>{{ __('ui.types.' . $type) }}</option>
                            @endforeach
                        </select>
                    </label>

                    <label>
                        <span class="sr-only">{{ $t('City', 'Ville') }}</span>
                        <input type="search" name="city" value="{{ request('city') }}"
                            placeholder="{{ $t('All cities', 'Toutes les villes') }}">
                    </label>

                    <label>
                        <span class="sr-only">{{ $t('Offer type', 'Type d’offre') }}</span>
                        <select name="listing_type">
                            <option value="">{{ $t('All offers', 'Toutes les offres') }}</option>
                            <option value="sale" @selected(request('listing_type') === 'sale')>{{ $t('For sale', 'Vente') }}</option>
                            <option value="rent" @selected(request('listing_type') === 'rent')>{{ $t('For rent', 'Location') }}</option>
                        </select>
                    </label>

                    <label>
                        <span class="sr-only">{{ $t('Sort properties', 'Trier les biens') }}</span>
                        <select name="sort">
                            <option value="newest" @selected(request('sort', 'newest') === 'newest')>{{ $t('Newest', 'Plus récents') }}</option>
                            <option value="oldest" @selected(request('sort') === 'oldest')>{{ $t('Oldest', 'Plus anciens') }}</option>
                            <option value="price_asc" @selected(request('sort') === 'price_asc')>{{ $t('Price: low to high', 'Prix croissant') }}</option>
                            <option value="price_desc" @selected(request('sort') === 'price_desc')>{{ $t('Price: high to low', 'Prix décroissant') }}</option>
                        </select>
                    </label>

                    <button class="rp-submit" type="submit" aria-label="{{ $t('Search', 'Rechercher') }}">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/></svg>
                    </button>
                </div>

                <div class="rp-filter-footer">
                    <details class="rp-advanced">
                        <summary>
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 6h16M7 12h10m-7 6h4"/><circle cx="8" cy="6" r="2"/><circle cx="15" cy="12" r="2"/><circle cx="12" cy="18" r="2"/></svg>
                            {{ $t('Advanced filters', 'Filtres avancés') }}
                            @if (request()->filled('min_price') || request()->filled('max_price') || request()->filled('bedrooms') || request()->filled('bathrooms'))
                                <span class="rp-filter-count">1</span>
                            @endif
                        </summary>
                        <div class="rp-advanced-fields">
                            <label>
                                <span>{{ $t('Minimum price', 'Prix minimum') }}</span>
                                <input type="number" min="0" name="min_price" value="{{ request('min_price') }}" placeholder="0">
                            </label>
                            <label>
                                <span>{{ $t('Maximum price', 'Prix maximum') }}</span>
                                <input type="number" min="0" name="max_price" value="{{ request('max_price') }}" placeholder="—">
                            </label>
                            <label>
                                <span>{{ $t('Bedrooms', 'Chambres') }}</span>
                                <input type="number" min="0" max="30" name="bedrooms" value="{{ request('bedrooms') }}" placeholder="—">
                            </label>
                            <label>
                                <span>{{ $t('Bathrooms', 'Salles de bain') }}</span>
                                <input type="number" min="0" max="30" name="bathrooms" value="{{ request('bathrooms') }}" placeholder="—">
                            </label>
                            <button class="rp-advanced-submit" type="submit">{{ $t('Apply filters', 'Appliquer les filtres') }}</button>
                        </div>
                    </details>
                    <a href="{{ route('properties.index') }}" class="rp-clear">
                        <span aria-hidden="true">×</span> {{ $t('Clear all', 'Tout effacer') }}
                    </a>
                </div>
            </form>

            <div class="rp-results-heading">
                <p>{{ $paginator->total() }} {{ $t('properties available', 'biens disponibles') }}</p>
            </div>

            <div class="rp-grid">
                @forelse ($paginator as $property)
                    @include('properties._card', ['property' => $property, 'locale' => $locale])
                @empty
                    <div class="rp-empty">
                        {{ $t('No properties match these filters.', 'Aucun bien ne correspond à ces critères.') }}
                    </div>
                @endforelse
            </div>

            @if ($paginator->hasPages())
                @php($current = $paginator->currentPage())
                @php($last = $paginator->lastPage())
                <nav class="rp-pages" aria-label="{{ $t('Pagination', 'Pagination') }}">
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

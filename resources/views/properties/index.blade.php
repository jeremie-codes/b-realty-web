@extends('layouts::app')

@section('title', app()->getLocale() === 'en' ? 'Properties' : 'Propriétés')

@section('content')
    @php
        $locale = app()->getLocale();
        $t = fn ($en, $fr) => $locale === 'en' ? $en : $fr;
        $paginator = $properties->withQueryString();
        $initialView = request('view') === 'map' ? 'map' : 'grid';
        $listingType = $filters['listing_type'];
        $selectedSort = $filters['sort'] ?? ($nearbyActive ? 'distance' : 'newest');
        $minPriceValue = max(0, (int) ($filters['min_price'] ?? 0));
        $maxPriceValue = (int) ($filters['max_price'] ?? $priceMax);
        $minPriceValue = min($minPriceValue, $maxPriceValue);
        $advancedFiltersActive = $minPriceValue > 0
            || $maxPriceValue < $priceMax
            || request()->filled('bedrooms')
            || request()->filled('bathrooms')
            || request()->filled('min_area')
            || request()->filled('min_lot_size')
            || request()->filled('min_year_built')
            || request()->filled('min_parking_spaces')
            || request()->filled('floors')
            || request()->filled('title_status')
            || request()->filled('condition')
            || request()->boolean('verified_only');
        $filterCount = collect([
            request()->filled('search'),
            request()->filled('city'),
            request()->filled('type'),
            request()->has('listing_type') ? request()->filled('listing_type') : $listingType === 'sale',
            $minPriceValue > 0,
            $maxPriceValue < $priceMax,
            request()->filled('bedrooms'),
            request()->filled('bathrooms'),
            request()->filled('min_area'),
            request()->filled('min_lot_size'),
            request()->filled('min_year_built'),
            request()->filled('min_parking_spaces'),
            request()->filled('floors'),
            !empty($filters['amenities']),
            !empty($filters['appliances']),
            request()->filled('title_status'),
            request()->filled('condition'),
            request()->boolean('verified_only'),
            $nearbyActive,
        ])->filter()->count();
        $mapListings = $mapProperties
            ->filter(fn ($property) => is_numeric($property->latitude)
                && is_numeric($property->longitude)
                && (float) $property->latitude >= -90
                && (float) $property->latitude <= 90
                && (float) $property->longitude >= -180
                && (float) $property->longitude <= 180)
            ->map(fn ($property) => [
                'title' => $property->title,
                'price' => (float) $property->price,
                'currency' => $property->currency,
                'location' => collect([$property->neighborhood, $property->city])->filter()->join(', '),
                'latitude' => (float) $property->latitude,
                'longitude' => (float) $property->longitude,
                'url' => route('properties.show', $property),
            ])
            ->values();
        $unlocatedCount = $mapProperties->count() - $mapListings->count();
        $amenityFilterOptions = [
        'pool' => $t('Pool', 'Piscine'),
        'garden' => $t('Garden', 'Jardin'),
        'security' => $t('24-hour security', 'Sécurité 24h'),
        'generator' => $t('Generator', 'Groupe électrogène'),
        'water_tank' => $t('Water tank', 'Citerne d’eau'),
        'solar_panels' => $t('Solar panels', 'Panneaux solaires'),
        'balcony' => $t('Balcony', 'Balcon'),
        'terrace' => $t('Terrace', 'Terrasse'),
        'garage' => $t('Garage', 'Garage'),
        'fence' => $t('Fence', 'Clôture'),
        'gym' => $t('Gym', 'Salle de sport'),
        'laundry' => $t('Laundry room', 'Buanderie'),
        'storage' => $t('Storage', 'Rangement'),
        'servant_quarters' => $t('Servant quarters', 'Quartier domestique'),
        'cctv' => $t('Video surveillance', 'Vidéosurveillance'),
        ];
        $applianceFilterOptions = [
        'refrigerator' => $t('Refrigerator', 'Réfrigérateur'),
        'stove' => $t('Stove', 'Cuisinière'),
        'microwave' => $t('Microwave', 'Micro-ondes'),
        'dishwasher' => $t('Dishwasher', 'Lave-vaisselle'),
        'washer' => $t('Washing machine', 'Machine à laver'),
        'dryer' => $t('Dryer', 'Sèche-linge'),
        'water_heater' => $t('Water heater', 'Chauffe-eau'),
        'air_conditioner' => $t('Air conditioner', 'Climatiseur'),
        ];
    @endphp

    @push('styles')
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
        <style>
            .rp-view-switch {
                display: flex;
                gap: 6px;
                padding: 5px;
                border: 1px solid rgba(255, 255, 255, .28);
                border-radius: 12px;
                background: rgba(0, 0, 0, .12)
            }

            .rp-view-button {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                gap: 7px;
                min-height: 40px;
                padding: 0 12px;
                border: 0;
                border-radius: 8px;
                background: transparent;
                color: rgba(255, 255, 255, .82);
                font: 600 12px Montserrat, sans-serif;
                cursor: pointer
            }

            .rp-view-button svg {
                width: 17px;
                height: 17px;
                fill: none;
                stroke: currentColor;
                stroke-linecap: round;
                stroke-linejoin: round;
                stroke-width: 1.8
            }

            .rp-view-button.is-on {
                background: #fff;
                color: #23644d
            }

            .rp-view-button:focus-visible {
                outline: 3px solid #fff;
                outline-offset: 3px
            }
        </style>
    @endpush

    <div class="rp br-properties">
        <section class="rp-banner">
            <div class="rp-banner-in">
                <div>
                    <h1>{{ $t('Properties', 'Propriétés') }}</h1>
                    <p>{{ $paginator->total() }} {{ $t('properties available', 'biens disponibles') }}</p>
                </div>
                <div class="rp-view-switch" role="group" aria-label="{{ $t('Property view', 'Affichage des biens') }}">
                    <button class="rp-view-button {{ $initialView === 'grid' ? 'is-on' : '' }}" type="button"
                        data-rp-view="grid" aria-label="{{ $t('Grid view', 'Vue en grille') }}"
                        aria-pressed="{{ $initialView === 'grid' ? 'true' : 'false' }}">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <rect x="3" y="3" width="7" height="7" rx="1" />
                            <rect x="14" y="3" width="7" height="7" rx="1" />
                            <rect x="3" y="14" width="7" height="7" rx="1" />
                            <rect x="14" y="14" width="7" height="7" rx="1" />
                        </svg>
                        <span>{{ $t('Grid', 'Grille') }}</span>
                    </button>
                    <button class="rp-view-button {{ $initialView === 'map' ? 'is-on' : '' }}" type="button"
                        data-rp-view="map" aria-label="{{ $t('Map view', 'Vue carte') }}"
                        aria-pressed="{{ $initialView === 'map' ? 'true' : 'false' }}">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path d="m3 6 6-3 6 3 6-3v15l-6 3-6-3-6 3z" />
                            <path d="M9 3v15m6-12v15" />
                        </svg>
                        <span>{{ $t('Map', 'Carte') }}</span>
                    </button>
                </div>
            </div>
        </section>

        <div class="rp-wrap">
            <form class="rp-filters" id="rp-filters" method="GET" action="{{ route('properties.index') }}">
                <input type="hidden" name="view" value="{{ $initialView }}" id="rp-view-input">
                <input type="hidden" name="nearby_lat" id="rp-nearby-lat" value="{{ $nearbyActive ? $filters['nearby_lat'] : '' }}" @disabled(!$nearbyActive)>
                <input type="hidden" name="nearby_lng" id="rp-nearby-lng" value="{{ $nearbyActive ? $filters['nearby_lng'] : '' }}" @disabled(!$nearbyActive)>
                <input type="hidden" name="nearby_radius" id="rp-nearby-radius-input" value="{{ $nearbyActive ? ($filters['nearby_radius'] ?? 50) : '' }}" @disabled(!$nearbyActive)>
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
                            @foreach([
                                'apartment' => $t('Apartment', 'Appartement'),
                                'furnished_apartment' => $t('Furnished apartment', 'Appartement meublé'),
                                'house' => $t('Residential house', 'Maison résidentielle'),
                                'commercial' => $t('Commercial house', 'Maison commerciale'),
                                'land' => $t('Land', 'Terrain'),
                            ] as $type => $label)
                                <option value="{{ $type }}" @selected(request('type') === $type)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </label>

                    <label>
                        <span class="sr-only">{{ $t('City', 'Ville') }}</span>
                        <select name="city">
                            <option value="">{{ $t('All cities', 'Toutes les villes') }}</option>
                            @if(request('city') && !in_array(request('city'), config('drc_cities'), true))
                                <option value="{{ request('city') }}" selected>{{ request('city') }}</option>
                            @endif
                            @foreach(config('drc_cities') as $city)
                                <option value="{{ $city }}" @selected(request('city') === $city)>{{ $city }}</option>
                            @endforeach
                        </select>
                    </label>

                    <label>
                        <span class="sr-only">{{ $t('Offer type', 'Type d’offre') }}</span>
                        <select name="listing_type">
                            <option value="" @selected($listingType === null || $listingType === '')>{{ $t('All offers', 'Toutes les offres') }}</option>
                            <option value="sale" @selected($listingType === 'sale')>{{ $t('For sale', 'Vente') }}</option>
                            <option value="rent" @selected($listingType === 'rent')>{{ $t('For rent', 'Location (toutes)') }}</option>
                            <option value="rent_furnished" @selected($listingType === 'rent_furnished')>{{ $t('Furnished rental', 'Location meublée') }}</option>
                            <option value="rent_unfurnished" @selected($listingType === 'rent_unfurnished')>{{ $t('Unfurnished rental', 'Location non meublée') }}</option>
                        </select>
                    </label>

                    <label>
                        <span class="sr-only">{{ $t('Sort properties', 'Trier les biens') }}</span>
                        <select name="sort">
                            <option value="newest" @selected($selectedSort === 'newest')>{{ $t('Newest', 'Plus récents') }}</option>
                            <option value="oldest" @selected($selectedSort === 'oldest')>{{ $t('Oldest', 'Plus anciens') }}
                            </option>
                            <option value="price_asc" @selected($selectedSort === 'price_asc')>
                                {{ $t('Price: low to high', 'Prix croissant') }}</option>
                            <option value="price_desc" @selected($selectedSort === 'price_desc')>
                                {{ $t('Price: high to low', 'Prix décroissant') }}</option>
                            @if($nearbyActive)
                                <option value="distance" @selected($selectedSort === 'distance')>{{ $t('Nearest first', 'Plus proches') }}</option>
                            @endif
                        </select>
                    </label>

                    <button class="rp-submit" type="submit" aria-label="{{ $t('Search', 'Rechercher') }}">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <circle cx="11" cy="11" r="7" />
                            <path d="m20 20-4-4" />
                        </svg>
                    </button>
                </div>

                <div class="rp-location-filter">
                    <button class="rp-near-button" type="button" id="rp-near-me"
                        data-label="{{ $t('Near me', 'Près de moi') }}"
                        data-loading="{{ $t('Finding your location…', 'Localisation en cours…') }}"
                        data-unavailable="{{ $t('Location is not supported by this browser.', 'La géolocalisation n’est pas prise en charge par ce navigateur.') }}"
                        data-denied="{{ $t('Location permission was denied. Allow it in your browser settings and try again.', 'Autorisation refusée. Activez la géolocalisation dans les réglages du navigateur puis réessayez.') }}"
                        data-error="{{ $t('Unable to determine your location. Please try again.', 'Impossible de déterminer votre position. Veuillez réessayer.') }}">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <circle cx="12" cy="12" r="7"></circle>
                            <circle cx="12" cy="12" r="2"></circle>
                            <path d="M12 2v3m0 14v3M2 12h3m14 0h3"></path>
                        </svg>
                        <span>{{ $nearbyActive ? $t('Update my location', 'Actualiser ma position') : $t('Near me', 'Près de moi') }}</span>
                    </button>
                    <div class="rp-nearby-current" id="rp-nearby-current" @if(!$nearbyActive) hidden @endif>
                        <label for="rp-nearby-radius">{{ $t('Radius', 'Rayon') }}</label>
                        <select id="rp-nearby-radius">
                            @foreach([5, 10, 25, 50, 100] as $radius)
                                <option value="{{ $radius }}" @selected((int) ($filters['nearby_radius'] ?? 50) === $radius)>{{ $radius }} km</option>
                            @endforeach
                            <option value="0" @selected((int) ($filters['nearby_radius'] ?? 50) === 0)>{{ $t('Any distance', 'Sans limite') }}</option>
                        </select>
                        <button class="rp-nearby-clear" type="button" id="rp-nearby-clear">
                            {{ $t('Remove', 'Retirer') }}
                        </button>
                    </div>
                    <p class="rp-location-status" id="rp-location-status" role="status" aria-live="polite"></p>
                </div>

                <div class="rp-filter-footer">
                    <details class="rp-advanced" @if($advancedFiltersActive) open @endif>
                        <summary>
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M4 6h16M7 12h10m-7 6h4" />
                                <circle cx="8" cy="6" r="2" />
                                <circle cx="15" cy="12" r="2" />
                                <circle cx="12" cy="18" r="2" />
                            </svg>
                            {{ $t('Advanced filters', 'Filtres avancés') }}
                            @if ($filterCount > 0)
                                <span class="rp-filter-count">{{ $filterCount }}</span>
                            @endif
                        </summary>
                        <div class="rp-advanced-fields">
                            <div class="rp-price-control">
                                <div class="rp-price-heading">
                                    <span>{{ $t('Price range', 'Fourchette de prix') }}</span>
                                    <output id="rp-price-output">$0 – ${{ number_format($maxPriceValue) }}</output>
                                </div>
                                <div class="rp-price-sliders">
                                    <input type="range" id="rp-min-price" name="min_price" min="0" max="{{ $priceMax }}"
                                        step="1000" value="{{ $minPriceValue }}"
                                        aria-label="{{ $t('Minimum price', 'Prix minimum') }}">
                                    <input type="range" id="rp-max-price" name="max_price" min="0" max="{{ $priceMax }}"
                                        step="1000" value="{{ $maxPriceValue }}"
                                        aria-label="{{ $t('Maximum price', 'Prix maximum') }}">
                                </div>
                            </div>
                            <label class="rp-advanced-field">
                                <span>{{ $t('Title status', 'Statut du titre') }}</span>
                                <select name="title_status">
                                    <option value="">{{ $t('Any status', 'Tous les statuts') }}</option>
                                    <option value="verified" @selected(($filters['title_status'] ?? '') === 'verified')>{{ $t('Verified', 'Vérifié') }}</option>
                                    <option value="pending_review" @selected(($filters['title_status'] ?? '') === 'pending_review')>{{ $t('Pending review', 'En attente') }}</option>
                                    <option value="under_review" @selected(($filters['title_status'] ?? '') === 'under_review')>{{ $t('Under review', 'En cours d’examen') }}</option>
                                </select>
                            </label>
                            <label class="rp-advanced-field">
                                <span>{{ $t('Bedrooms', 'Chambres') }}</span>
                                <select name="bedrooms">
                                    <option value="">{{ $t('Any', 'Peu importe') }}</option>
                                    @foreach([1, 2, 3, 4, 5] as $bedrooms)
                                        <option value="{{ $bedrooms }}" @selected((string) ($filters['bedrooms'] ?? '') === (string) $bedrooms)>
                                            {{ $bedrooms === 5 ? '5+' : $bedrooms }}
                                        </option>
                                    @endforeach
                                </select>
                            </label>
                            <label class="rp-advanced-field">
                                <span>{{ $t('Bathrooms', 'Salles de bain') }}</span>
                                <select name="bathrooms">
                                    <option value="">{{ $t('Any', 'Peu importe') }}</option>
                                    @foreach([1, 2, 3, 4, 5] as $bathrooms)
                                        <option value="{{ $bathrooms }}" @selected((string) ($filters['bathrooms'] ?? '') === (string) $bathrooms)>
                                            {{ $bathrooms === 5 ? '5+' : $bathrooms }}
                                        </option>
                                    @endforeach
                                </select>
                            </label>
                            <label class="rp-advanced-field">
                                <span>{{ $t('Minimum area', 'Surface minimale') }}</span>
                                <select name="min_area">
                                    <option value="">{{ $t('Any size', 'Toutes surfaces') }}</option>
                                    @foreach([50, 100, 200, 500, 1000] as $area)
                                        <option value="{{ $area }}" @selected((string) ($filters['min_area'] ?? '') === (string) $area)>
                                            {{ $area }} m²+
                                        </option>
                                    @endforeach
                                </select>
                            </label>
                            <label class="rp-advanced-field">
                                <span>{{ $t('Minimum land area', 'Surface terrain minimale') }}</span>
                                <select name="min_lot_size">
                                    <option value="">{{ $t('Any size', 'Toutes surfaces') }}</option>
                                    @foreach([200, 500, 1000, 2000, 5000] as $lotSize)
                                        <option value="{{ $lotSize }}" @selected((string) ($filters['min_lot_size'] ?? '') === (string) $lotSize)>{{ $lotSize }} m²+</option>
                                    @endforeach
                                </select>
                            </label>
                            <label class="rp-advanced-field">
                                <span>{{ $t('Built from', 'Construit à partir de') }}</span>
                                <select name="min_year_built">
                                    <option value="">{{ $t('Any year', 'Toutes les années') }}</option>
                                    @foreach([2000, 2010, 2020] as $year)
                                        <option value="{{ $year }}" @selected((string) ($filters['min_year_built'] ?? '') === (string) $year)>{{ $year }}+</option>
                                    @endforeach
                                </select>
                            </label>
                            <label class="rp-advanced-field">
                                <span>{{ $t('Minimum parking spaces', 'Places de parking minimum') }}</span>
                                <select name="min_parking_spaces">
                                    <option value="">{{ $t('Any', 'Peu importe') }}</option>
                                    @foreach([1, 2, 3, 4] as $parkingSpaces)
                                        <option value="{{ $parkingSpaces }}" @selected((string) ($filters['min_parking_spaces'] ?? '') === (string) $parkingSpaces)>{{ $parkingSpaces }}+</option>
                                    @endforeach
                                </select>
                            </label>
                            <label class="rp-advanced-field">
                                <span>{{ $t('Minimum floors', 'Étages minimum') }}</span>
                                <select name="floors">
                                    <option value="">{{ $t('Any', 'Peu importe') }}</option>
                                    @foreach([1, 2, 3, 4, 5] as $floors)
                                        <option value="{{ $floors }}" @selected((string) ($filters['floors'] ?? '') === (string) $floors)>{{ $floors }}+</option>
                                    @endforeach
                                </select>
                            </label>
                            <label class="rp-advanced-field">
                                <span>{{ $t('Property condition', 'État du bien') }}</span>
                                <select name="condition">
                                    <option value="">{{ $t('Any condition', 'Tous les états') }}</option>
                                    <option value="new" @selected(($filters['condition'] ?? '') === 'new')>{{ $t('New', 'Neuf') }}</option>
                                    <option value="excellent" @selected(($filters['condition'] ?? '') === 'excellent')>{{ $t('Excellent', 'Excellent') }}</option>
                                    <option value="good" @selected(($filters['condition'] ?? '') === 'good')>{{ $t('Good', 'Bon') }}</option>
                                    <option value="fair" @selected(($filters['condition'] ?? '') === 'fair')>{{ $t('Fair', 'Correct') }}</option>
                                    <option value="needs_work" @selected(($filters['condition'] ?? '') === 'needs_work')>{{ $t('Needs work', 'À rénover') }}</option>
                                </select>
                            </label>
                            <label class="rp-verified-field">
                                <input type="checkbox" name="verified_only" value="1" @checked(request()->boolean('verified_only'))>
                                <span>{{ $t('Verified only', 'Vérifiés uniquement') }}</span>
                            </label>
                            <fieldset class="rp-advanced-field">
                                <legend>{{ $t('Amenities', 'Équipements') }}</legend>
                                <div class="rp-filter-checkboxes">
                                    @foreach($amenityFilterOptions as $value => $label)
                                        <label>
                                            <input type="checkbox" name="amenities[]" value="{{ $value }}" @checked(in_array($value, $filters['amenities'] ?? [], true))>
                                            <span>{{ $label }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </fieldset>
                            <fieldset class="rp-advanced-field">
                                <legend>{{ $t('Included appliances', 'Appareils inclus') }}</legend>
                                <div class="rp-filter-checkboxes">
                                    @foreach($applianceFilterOptions as $value => $label)
                                        <label>
                                            <input type="checkbox" name="appliances[]" value="{{ $value }}" @checked(in_array($value, $filters['appliances'] ?? [], true))>
                                            <span>{{ $label }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </fieldset>
                            <button class="rp-advanced-submit"
                                type="submit">{{ $t('Apply filters', 'Appliquer les filtres') }}</button>
                        </div>
                    </details>
                    <div class="rp-filter-actions">
                        <button class="rp-save-search" type="button" id="rp-save-search"
                            data-saved="{{ $t('Search saved on this browser (location not saved).', 'Recherche enregistrée dans ce navigateur (position non enregistrée).') }}"
                            data-save-error="{{ $t('Could not save this search in your browser.', 'Impossible d’enregistrer la recherche dans ce navigateur.') }}"
                            data-open-saved="{{ $t('Open saved search', 'Ouvrir la recherche enregistrée') }}">
                            {{ $t('Save this search', 'Sauvegarder cette recherche') }}
                        </button>
                        <span class="rp-save-status" id="rp-save-status" role="status" aria-live="polite"></span>
                        <a class="rp-saved-search-link" id="rp-saved-search-link" hidden></a>
                        <a href="{{ route('properties.index') }}" class="rp-clear">
                            <span aria-hidden="true">×</span> {{ $t('Clear all', 'Tout effacer') }}
                        </a>
                    </div>
                </div>
            </form>

            <div class="rp-results-heading">
                <p>{{ $paginator->total() }} {{ $t('properties available', 'biens disponibles') }}</p>
            </div>

            <div class="rp-grid" id="rp-grid" @if ($initialView === 'map') hidden @endif>
                @forelse ($paginator as $property)
                    @include('properties._card', ['property' => $property, 'locale' => $locale])
                @empty
                    <div class="rp-empty">
                        {{ $t('No properties match these filters.', 'Aucun bien ne correspond à ces critères.') }}
                    </div>
                @endforelse
            </div>

            <section class="rp-map-panel" id="rp-map-panel" aria-label="{{ $t('Properties map', 'Carte des biens') }}"
                @if ($initialView !== 'map') hidden @endif>
                <p class="rp-map-note" aria-live="polite">
                    {{ $mapListings->count() }} {{ $t('properties shown on the map', 'biens affichés sur la carte') }}
                    @if ($unlocatedCount > 0)
                        · {{ $unlocatedCount }} {{ $t('without location data', 'sans coordonnées') }}
                    @endif
                </p>
                <div class="rp-map-error" id="rp-map-error" role="alert" hidden>
                    {{ $t('The map could not be loaded. Please try again.', 'La carte n’a pas pu être chargée. Veuillez réessayer.') }}
                </div>
                <div class="rp-map" id="rp-map"
                    data-listings="{{ $mapListings->toJson(JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) }}"
                    data-locale="{{ $locale }}" role="region"
                    aria-label="{{ $t('Interactive properties map', 'Carte interactive des biens') }}"></div>
            </section>

            @if ($initialView === 'grid' && $paginator->hasPages())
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


    <script src="{{ asset('assets/js/property-map.js') }}?v={{ filemtime(public_path('assets/js/property-map.js')) }}" defer></script>
    <script>
        (() => {
            const errors = [];
            window.addEventListener("error", (event) => {
                const state = window.rpPropertyMapDebugState;
                if (state && !state.scriptReady) {
                    state.phase = "error";
                    state.lastError = event.message ||
                        (event.target && event.target.src ? `Failed to load: ${event.target.src}` : "Erreur JavaScript");
                }
                if (event.message) {
                    errors.push(event.message);
                } else if (event.target && event.target.src) {
                    errors.push(`Failed to load: ${event.target.src}`);
                }
            }, true);

            window.debugPropertyMap = async () => {
                const checks = [];
                const check = (name, ok, detail) => checks.push({
                    check: name,
                    status: ok ? "OK" : "ECHEC",
                    detail
                });
                const script = document.querySelector('script[src*="property-map.js"]');
                const state = window.rpPropertyMapDebugState;
                const mapButton = document.querySelector('[data-rp-view="map"]');
                const mapElement = document.getElementById("rp-map");
                let scriptContent = "";

                check("Script présent", Boolean(script), script ? script.src : "Balise script introuvable");

                if (script) {
                    try {
                        const response = await fetch(script.src, { cache: "no-store" });
                        check("Script accessible", response.ok, `HTTP ${response.status}`);
                        if (response.ok) scriptContent = await response.text();
                    } catch (error) {
                        check("Script accessible", false, error.message);
                    }
                }
                check("Version du script", scriptContent.includes("rpPropertyMapDebugState"),
                    scriptContent ? "Version avec diagnostics détectée" : "Script vide ou contenu indisponible");

                check("Script exécuté", Boolean(state && state.scriptReady),
                    state ? `Phase: ${state.phase}, démarré: ${state.scriptStarted}, prêt: ${state.scriptReady}${state.lastError ? `, erreur: ${state.lastError}` : ""}` : "Aucun état: script absent ou erreur avant son démarrage");
                check("Éléments HTML", Boolean(mapButton && mapElement && document.getElementById("rp-grid")),
                    `Bouton carte: ${Boolean(mapButton)}, carte: ${Boolean(mapElement)}, grille: ${Boolean(document.getElementById("rp-grid"))}`);
                check("Données des biens", Boolean(state && state.listingsParsed),
                    state ? `${state.listingCount} bien(s)` : "Données non lues");
                check("Gestionnaire du bouton", Boolean(mapButton && mapButton.dataset.rpViewReady === "true"),
                    mapButton && mapButton.dataset.rpViewReady === "true"
                        ? `${state ? state.buttonCount : 1} gestionnaire(s) installé(s)`
                        : `Écouteur non installé (phase: ${state ? state.phase : "script absent"})`);

                if (mapButton && mapButton.dataset.rpViewReady === "true") {
                    mapButton.click();
                    const deadline = Date.now() + 7000;
                    while (Date.now() < deadline && state && !state.mapInitialized && !state.lastError) {
                        await new Promise((resolve) => setTimeout(resolve, 100));
                    }
                    const tileDeadline = Date.now() + 5000;
                    while (Date.now() < tileDeadline && state && state.mapInitialized &&
                        state.tileLoads === 0 && state.tileErrors === 0) {
                        await new Promise((resolve) => setTimeout(resolve, 200));
                    }
                }

                const bounds = mapElement ? mapElement.getBoundingClientRect() : null;
                check("Leaflet chargé", Boolean(state && state.leafletLoaded),
                    state && state.lastError ? state.lastError : state && state.leafletLoaded ? "Bibliothèque disponible" : "En attente ou bloqué");
                check("Carte initialisée", Boolean(state && state.mapInitialized),
                    state && state.lastError ? state.lastError : state && state.mapInitialized ? "Carte créée" : "Initialisation non terminée");
                check("Dimensions de la carte", Boolean(bounds && bounds.width > 0 && bounds.height > 0),
                    bounds ? `${Math.round(bounds.width)} × ${Math.round(bounds.height)} px` : "Élément carte introuvable");
                check("Tuiles cartographiques", Boolean(state && state.tileLoads > 0),
                    state ? `${state.tileLoads} chargée(s), ${state.tileErrors} erreur(s)` : "Aucune donnée");

                console.group("Diagnostic de la carte des biens");
                console.table(checks);
                if (errors.length) console.error("Erreurs navigateur capturées :", errors);
                console.log("État complet :", state || "Le script property-map.js ne s'est pas exécuté");
                console.groupEnd();

                return {
                    ok: checks.every((result) => result.status === "OK"),
                    checks,
                    errors,
                    state
                };
            };
        })();
    </script>
@endsection

@extends('layouts::app')

@section('title', app()->getLocale() === 'en' ? 'Properties' : 'Propriétés')

@section('content')
    @php($locale = app()->getLocale())
    @php($t = fn($en, $fr) => $locale === 'en' ? $en : $fr)
    @php($paginator = $properties->withQueryString())
    @php($initialView = request('view') === 'map' ? 'map' : 'grid')
    @php(
    $mapListings = $mapProperties->filter(fn($property) => is_numeric($property->latitude) && is_numeric($property->longitude) && (float) $property->latitude >= -90 && (float) $property->latitude <= 90 && (float) $property->longitude >= -180 && (float) $property->longitude <= 180)->map(
            fn($property) => [
                'title' => $property->title,
                'price' => (float) $property->price,
                'currency' => $property->currency,
                'location' => collect([$property->neighborhood, $property->city])->filter()->join(', '),
                'latitude' => (float) $property->latitude,
                'longitude' => (float) $property->longitude,
                'url' => route('properties.show', $property)
            ]
        )->values()
)
    @php($unlocatedCount = $mapProperties->count() - $mapListings->count())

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
                    <button class="rp-view-button {{ $initialView === 'grid' ? 'is-on' : '' }}" onclick="setView('grid')" type="button"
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
                    <button class="rp-view-button {{ $initialView === 'map' ? 'is-on' : '' }}" onclick="setView('map')" type="button"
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
                                <option value="{{ $type }}" @selected(request('type') === $type)>
                                    {{ __('ui.types.' . $type) }}</option>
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
                            <option value="oldest" @selected(request('sort') === 'oldest')>{{ $t('Oldest', 'Plus anciens') }}
                            </option>
                            <option value="price_asc" @selected(request('sort') === 'price_asc')>
                                {{ $t('Price: low to high', 'Prix croissant') }}</option>
                            <option value="price_desc" @selected(request('sort') === 'price_desc')>
                                {{ $t('Price: high to low', 'Prix décroissant') }}</option>
                        </select>
                    </label>

                    <button class="rp-submit" type="submit" aria-label="{{ $t('Search', 'Rechercher') }}">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <circle cx="11" cy="11" r="7" />
                            <path d="m20 20-4-4" />
                        </svg>
                    </button>
                </div>

                <div class="rp-filter-footer">
                    <details class="rp-advanced">
                        <summary>
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M4 6h16M7 12h10m-7 6h4" />
                                <circle cx="8" cy="6" r="2" />
                                <circle cx="15" cy="12" r="2" />
                                <circle cx="12" cy="18" r="2" />
                            </svg>
                            {{ $t('Advanced filters', 'Filtres avancés') }}
                            @if (request()->filled('min_price') ||
                                    request()->filled('max_price') ||
                                    request()->filled('bedrooms') ||
                                    request()->filled('bathrooms'))
                                <span class="rp-filter-count">1</span>
                            @endif
                        </summary>
                        <div class="rp-advanced-fields">
                            <label>
                                <span>{{ $t('Minimum price', 'Prix minimum') }}</span>
                                <input type="number" min="0" name="min_price" value="{{ request('min_price') }}"
                                    placeholder="0">
                            </label>
                            <label>
                                <span>{{ $t('Maximum price', 'Prix maximum') }}</span>
                                <input type="number" min="0" name="max_price" value="{{ request('max_price') }}"
                                    placeholder="—">
                            </label>
                            <label>
                                <span>{{ $t('Bedrooms', 'Chambres') }}</span>
                                <input type="number" min="0" max="30" name="bedrooms"
                                    value="{{ request('bedrooms') }}" placeholder="—">
                            </label>
                            <label>
                                <span>{{ $t('Bathrooms', 'Salles de bain') }}</span>
                                <input type="number" min="0" max="30" name="bathrooms"
                                    value="{{ request('bathrooms') }}" placeholder="—">
                            </label>
                            <button class="rp-advanced-submit"
                                type="submit">{{ $t('Apply filters', 'Appliquer les filtres') }}</button>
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

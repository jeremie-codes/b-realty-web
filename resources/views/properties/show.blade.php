@extends('layouts::app')
@section('title', $property->title)

@section('content')
    @php($locale = app()->getLocale())
    @php($t = fn ($en, $fr) => $locale === 'en' ? $en : $fr)
    @php($titleStatus = match ($property->title_status) {
        'verified' => $t('Title verified', 'Titre vérifié'),
        'pending_review', 'under_review' => $t('Title in review', 'Titre en cours'),
        default => null,
    })
    @php($images = $property->getMedia('images'))
    @php($place = collect([$property->neighborhood ?: $property->address, $property->city])->filter()->join(', '))
    @php($hasCoordinates = $property->latitude !== null && $property->longitude !== null)
    @php($features = $property->features)
    @php($equipments = collect($features?->equipements ?? [])->filter())
    @php($agent = $property->agent)
    @php($agentName = $property->agent_name ?: $agent?->name)
    @php($phone = $property->agent_phone ?: $agent?->phone)
    @php($phoneDigits = preg_replace('/\D/', '', $phone ?? ''))
    @php($amenityLabels = [
        'pool' => $t('Pool', 'Piscine'), 'garden' => $t('Garden', 'Jardin'),
        'security' => $t('24-hour security', 'Sécurité 24h'), 'generator' => $t('Generator', 'Groupe électrogène'),
        'water_tank' => $t('Water tank', 'Citerne d’eau'), 'solar_panels' => $t('Solar panels', 'Panneaux solaires'),
        'balcony' => $t('Balcony', 'Balcon'), 'terrace' => $t('Terrace', 'Terrasse'),
        'garage' => $t('Garage', 'Garage'), 'fence' => $t('Fence', 'Clôture'),
        'gym' => $t('Gym', 'Salle de sport'), 'laundry' => $t('Laundry room', 'Buanderie'),
        'storage' => $t('Storage', 'Rangement'), 'servant_quarters' => $t('Servant quarters', 'Quartier domestique'),
        'cctv' => $t('Video surveillance', 'Vidéosurveillance'),
    ])
    @php($applianceLabels = [
        'refrigerator' => $t('Refrigerator', 'Réfrigérateur'), 'stove' => $t('Stove', 'Cuisinière'),
        'microwave' => $t('Microwave', 'Micro-ondes'), 'dishwasher' => $t('Dishwasher', 'Lave-vaisselle'),
        'washer' => $t('Washing machine', 'Machine à laver'), 'dryer' => $t('Dryer', 'Sèche-linge'),
        'water_heater' => $t('Water heater', 'Chauffe-eau'), 'air_conditioner' => $t('Air conditioner', 'Climatiseur'),
    ])
    @php($poiCategories = [
        'school' => $t('School', 'École'), 'hospital' => $t('Hospital', 'Hôpital'),
        'transport' => $t('Transport', 'Transport'), 'market' => $t('Market', 'Marché'),
        'bank' => $t('Bank', 'Banque'), 'restaurant' => $t('Restaurant', 'Restaurant'),
        'other' => $t('Other', 'Autre'),
    ])
    @php($waText = rawurlencode($t('I am interested in this property: ', 'Je suis intéressé par le bien : ') . $property->title))
    @php($formattedPrice = ($property->currency === 'USD' ? '$' : $property->currency) . ' ' . number_format((float) $property->price, 0, ',', ' '))
    @php($dash = '—')

    <div class="rd" style="background: #f8f7f4; padding-bottom: 3rem;">
        <div class="rd-wrap">
            <nav class="rd-crumbs" aria-label="{{ $t('Breadcrumb', 'Fil d’Ariane') }}">
                <a href="{{ route('properties.index') }}">← {{ $t('Back to properties', 'Retour aux propriétés') }}</a>
            </nav>

            <div class="rd-cols">
                <div class="rd-main">
                    {{-- Galerie --}}
                    <div class="rd-gallery">
                        <div class="rd-hero">
                            @if ($images->count())
                                <img id="rdMain" src="{{ $images->first()->getUrl() }}" alt="{{ $property->title }}">
                            @else
                                <div class="rd-noimg">{{ $t('No image', 'Pas d’image') }}</div>
                            @endif
                            @if ($property->developer)
                                <div>
                                    <dt>{{ $t('Developer', 'Promoteur') }}</dt>
                                    <dd>{{ $property->developer->name }}</dd>
                                </div>
                            @endif
                            <span class="rd-tag">{{ __('ui.property.' . ($property->listing_type === 'rent' ? 'rent' : $property->listing_type)) }}</span>
                            @if ($property->is_premium)
                                <span class="rd-tag">{{ $t('Premium', 'Premium') }}</span>
                            @endif
                            @include('properties._favorite-button', ['property' => $property, 'locale' => $locale, 'modifier' => 'rd'])
                        </div>
                        @if ($images->count() > 1)
                            <div class="rd-thumbs">
                                @foreach ($images as $i => $image)
                                    <button type="button" class="rd-thumb {{ $i === 0 ? 'is-on' : '' }}" data-src="{{ $image->getUrl() }}"
                                        aria-label="{{ $t('Photo', 'Photo') }} {{ $i + 1 }}">
                                        <img src="{{ $image->getUrl() }}" alt="" loading="lazy">
                                    </button>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    @if (filled($property->tour_3d_url) || filled($property->floor_plan_url))
                        <section class="rd-block rd-feature-section">
                            <h2>{{ $t('Virtual tour and floor plan', 'Visite virtuelle et plan') }}</h2>
                            <div class="rd-facts">
                                @if (filled($property->tour_3d_url))
                                    <a class="rd-btn" href="{{ $property->tour_3d_url }}" target="_blank" rel="noopener noreferrer">{{ $t('Open 3D tour', 'Ouvrir la visite 3D') }}</a>
                                @endif
                                @if (filled($property->floor_plan_url))
                                    <a class="rd-btn" href="{{ $property->floor_plan_url }}" target="_blank" rel="noopener noreferrer">{{ $t('View floor plan', 'Voir le plan d’étage') }}</a>
                                @endif
                            </div>
                        </section>
                    @endif

                    {{-- Titre, lieu, prix --}}
                    <div class="rd-head">
                        <div>
                            <div class="rd-badges">
                                <span class="rd-property-type">{{ __('ui.types.' . $property->type) }}</span>
                                @if ($property->verified)
                                    <span class="rd-ver">
                                        <svg class="rd-badge-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11z"/><path d="m9 12 2 2 4-4"/></svg>
                                        {{ $t('Verified', 'Vérifié') }}
                                    </span>
                                @endif
                                @if ($titleStatus)
                                    <span class="rd-ver">
                                        @if ($property->title_status === 'verified')
                                            <svg class="rd-badge-icon" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                                                stroke-linejoin="round" aria-hidden="true">
                                                <path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11z"/>
                                                <path d="m9 12 2 2 4-4"/>
                                            </svg>
                                        @else
                                            <svg class="rd-badge-icon" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                                                stroke-linejoin="round" aria-hidden="true">
                                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                                                <path d="M14 2v6h6M8 13h8M8 17h5"/>
                                            </svg>
                                        @endif
                                        {{ $titleStatus }}
                                    </span>
                                @endif
                            </div>
                            <h1>{{ $property->title }}</h1>
                            @if ($place)
                                <div class="rd-loc">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 21s7-6 7-11a7 7 0 0 0-14 0c0 5 7 11 7 11z"/><circle cx="12" cy="10" r="2"/></svg>
                                    {{ $place }}
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- Caractéristiques --}}
                    <div class="rd-tiles">
                        <div class="rd-tile">
                            <svg class="rd-tile-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 18V7M3 14h18v4M21 14v-3a3 3 0 0 0-3-3h-7v6"/></svg>
                            <span>{{ $features?->bedrooms ?? $dash }} {{ $t('beds', 'ch.') }}</span>
                        </div>
                        <div class="rd-tile">
                            <svg class="rd-tile-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 12h16v3a4 4 0 0 1-4 4H8a4 4 0 0 1-4-4zM6 12V6a2 2 0 0 1 4 0"/></svg>
                            <span>{{ $features?->bathrooms ?? $dash }} {{ $t('baths', 'SdB') }}</span>
                        </div>
                        <div class="rd-tile">
                            <svg class="rd-tile-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 9V4h5M20 9V4h-5M4 15v5h5M20 15v5h-5"/></svg>
                            <span>{{ $features?->area ? number_format((float) $features->area, 0, ',', ' ') . 'm²' : $dash }}</span>
                        </div>
                    </div>

                    {{-- Description --}}
                    @if ($property->description)
                        <section class="rd-block rd-description">
                            <h2>{{ __('ui.detail.description') }}</h2>
                            <p>{!! nl2br(e($property->description)) !!}</p>
                        </section>
                    @endif

                    @if (filled($property->property_condition) || filled($property->floors) || ($features && ($features->year_built || $features->lot_size || $features->parking_spaces)))
                        <section class="rd-block rd-feature-section rd-construction">
                            <h2>
                                <svg class="rd-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4" y="3" width="16" height="18" rx="2"/><path d="M9 7h.01M15 7h.01M9 11h.01M15 11h.01M9 15h.01M15 15h.01M10 21v-3h4v3"/></svg>
                                {{ $t('Construction & Land', 'Construction & terrain') }}
                            </h2>
                            <dl class="rd-facts">
                                @if (filled($property->property_condition))
                                    <div>
                                        <dt><svg class="rd-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11z"/><path d="m9 12 2 2 4-4"/></svg>{{ $t('Condition', 'État') }}</dt>
                                        <dd>{{ $property->property_condition }}</dd>
                                    </div>
                                @endif
                                @if ($features?->year_built)
                                    <div>
                                        <dt><svg class="rd-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 11h18"/></svg>{{ __('ui.detail.year_built') }}</dt>
                                        <dd>{{ $features->year_built }}</dd>
                                    </div>
                                @endif
                                @if (filled($property->floors))
                                    <div>
                                        <dt><svg class="rd-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 21h18M5 21V7l7-4v18M19 21V11l-7-4"/><path d="M8 9v.01M8 12v.01M8 15v.01M15 13v.01M15 17v.01"/></svg>{{ $t('Floors', 'Étages') }}</dt>
                                        <dd>{{ $property->floors }}</dd>
                                    </div>
                                @endif
                                @if ($features?->lot_size)
                                    <div>
                                        <dt><svg class="rd-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 9V4h5M20 9V4h-5M4 15v5h5M20 15v5h-5"/></svg>{{ __('ui.detail.lot_size') }}</dt>
                                        <dd>{{ number_format((float) $features->lot_size, 0, ',', ' ') }} m²</dd>
                                    </div>
                                @endif
                                @if ($features?->parking_spaces)
                                    <div>
                                        <dt><svg class="rd-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 17h14l1-5-2-5H6l-2 5 1 5z"/><path d="M5 17v3M19 17v3M7 12h10M7 15h.01M17 15h.01"/></svg>{{ $t('Parking spaces', 'Places de parking') }}</dt>
                                        <dd>{{ $features->parking_spaces }}</dd>
                                    </div>
                                @endif
                            </dl>
                        </section>
                    @endif

                    @if (filled($property->heating) || filled($property->air_conditioning) || filled($property->flooring) || filled($property->interior_details))
                        <section class="rd-block rd-feature-section">
                            <h2>
                                <svg class="rd-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 11h18v9H3zM5 11V7a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v4M7 20v2M17 20v2"/></svg>
                                {{ $t('Interior', 'Intérieur') }}
                            </h2>
                            <dl class="rd-facts">
                                @if (filled($property->heating))
                                    <div><dt><svg class="rd-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M8 14a4 4 0 1 0 8 0c0-2-4-5-4-9-2 3-4 6-4 9z"/><path d="M12 22v-2"/></svg>{{ $t('Heating', 'Chauffage') }}</dt><dd>{{ $property->heating }}</dd></div>
                                @endif
                                @if (filled($property->air_conditioning))
                                    <div><dt><svg class="rd-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 2v20M4 7l16 10M4 17 20 7M8 3l4 4 4-4M8 21l4-4 4 4"/></svg>{{ $t('Air conditioning', 'Climatisation') }}</dt><dd>{{ $property->air_conditioning }}</dd></div>
                                @endif
                                @if (filled($property->flooring))
                                    <div><dt><svg class="rd-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18M3 15h18M9 3v6M15 9v6M9 15v6"/></svg>{{ $t('Flooring', 'Sol') }}</dt><dd>{{ $property->flooring }}</dd></div>
                                @endif
                            </dl>
                            @if (filled($property->interior_details))
                                <p class="rd-feature-description">{{ $property->interior_details }}</p>
                            @endif
                        </section>
                    @endif

                    @if (filled($property->roof_type) || filled($property->exterior_details))
                        <section class="rd-block rd-feature-section">
                            <h2>
                                <svg class="rd-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m3 10 9-7 9 7"/><path d="M5 9v12h14V9M9 21v-7h6v7"/></svg>
                                {{ $t('Exterior', 'Extérieur') }}
                            </h2>
                            @if (filled($property->roof_type))
                                <dl class="rd-facts">
                                    <div><dt><svg class="rd-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m3 10 9-7 9 7M5 9v12h14V9"/></svg>{{ $t('Roof', 'Toiture') }}</dt><dd>{{ $property->roof_type }}</dd></div>
                                </dl>
                            @endif
                            @if (filled($property->exterior_details))
                                <p class="rd-feature-description">{{ $property->exterior_details }}</p>
                            @endif
                        </section>
                    @endif

                    @if (filled($property->water_source) || filled($property->hoa_fee))
                        <section class="rd-block rd-feature-section">
                            <h2>
                                <svg class="rd-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 22s7-4.5 7-11a7 7 0 0 0-14 0c0 6.5 7 11 7 11z"/><path d="M9 11a3 3 0 0 0 6 0"/></svg>
                                {{ $t('Services & Utilities', 'Services & utilités') }}
                            </h2>
                            <dl class="rd-facts">
                                @if (filled($property->water_source))
                                    <div><dt><svg class="rd-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 22a7 7 0 0 0 7-7c0-4-7-13-7-13S5 11 5 15a7 7 0 0 0 7 7z"/></svg>{{ $t('Water source', 'Source d’eau') }}</dt><dd>{{ $property->water_source }}</dd></div>
                                @endif
                                @if (filled($property->hoa_fee))
                                    <div>
                                        <dt><svg class="rd-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M16 8h-5a2 2 0 0 0 0 4h2a2 2 0 0 1 0 4H8M12 6v12"/></svg>{{ $t('HOA fee', 'Charges copropriété') }}</dt>
                                        <dd>{{ $property->currency === 'USD' ? '$' : $property->currency }}{{ number_format((float) $property->hoa_fee, 0, ',', ' ') }}/{{ $t('mo', 'mois') }}</dd>
                                    </div>
                                @endif
                            </dl>
                        </section>
                    @endif

                    @if ($equipments->isNotEmpty())
                        <section class="rd-block rd-feature-section">
                            <h2>
                                <svg class="rd-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 12 2 2 4-4"/><circle cx="12" cy="12" r="9"/></svg>
                                {{ $t('Equipment', 'Équipements') }}
                            </h2>
                            <ul class="rd-equipment-list">
                                @foreach ($equipments as $equipment)
                                    <li><svg class="rd-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 4 4L19 6"/></svg>{{ $amenityLabels[$equipment] ?? $equipment }}</li>
                                @endforeach
                            </ul>
                        </section>
                    @endif

                    @if (is_array($property->appliances) && count($property->appliances))
                        <section class="rd-block rd-feature-section">
                            <h2>
                                <svg class="rd-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="5" y="2" width="14" height="20" rx="2"/><path d="M5 8h14M9 5h.01M9 12h.01M9 16h.01"/></svg>
                                {{ $t('Included appliances', 'Appareils inclus') }}
                            </h2>
                            <ul class="rd-equipment-list">
                                @foreach ($property->appliances as $appliance)
                                    <li><svg class="rd-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="5" y="2" width="14" height="20" rx="2"/><path d="M5 8h14M9 5h.01"/></svg>{{ $applianceLabels[$appliance] ?? $appliance }}</li>
                                @endforeach
                            </ul>
                        </section>
                    @endif

                    {{-- Carte --}}
                    @if ($place || $property->pointsOfInterest->isNotEmpty())
                        <section class="rd-block rd-location-section">
                            <h2>
                                <svg class="rd-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0z"/><circle cx="12" cy="10" r="2.5"/></svg>
                                {{ $t('Location', 'Localisation') }}
                            </h2>
                            @if ($place)
                                <p>{{ $place }}</p>
                                <iframe class="rd-map" style="border: 1px solid rgb(195, 195, 195);" title="{{ $t('Map', 'Carte') }}" height="360" loading="lazy" allowfullscreen
                                    referrerpolicy="no-referrer-when-downgrade"
                                    src="https://www.google.com/maps?q={{ urlencode($hasCoordinates ? $property->latitude . ',' . $property->longitude : $place) }}&output=embed"></iframe>
                                @if ($hasCoordinates)
                                    <a class="rd-directions" href="https://www.google.com/maps/dir/?api=1&destination={{ urlencode($property->latitude . ',' . $property->longitude) }}" target="_blank" rel="noopener">
                                        {{ $t('Get directions', 'Itinéraire Google Maps') }}
                                    </a>
                                @endif
                            @endif
                            @if ($property->pointsOfInterest->isNotEmpty())
                                <h3>{{ $t('Nearby points of interest', 'Points d’intérêt à proximité') }}</h3>
                                <ul class="rd-equipment-list">
                                    @foreach ($property->pointsOfInterest as $point)
                                        <li>
                                            {{ $point->name }}
                                            <span>{{ $poiCategories[$point->category] ?? $point->category }}@if ($point->distance_km) · {{ $point->distance_km }} km @endif</span>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </section>
                    @endif

                    @if ($titleStatus || $property->verified || filled($property->ownership_clarity) || $property->developer)
                        <section class="rd-block rd-feature-section rd-documents">
                            <h2>
                                <svg class="rd-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M8 13h8M8 17h8"/></svg>
                                {{ $t('Document status', 'Statut des documents') }}
                            </h2>
                            <dl class="rd-facts">
                                @if ($titleStatus)
                                    <div>
                                        <dt><svg class="rd-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11z"/><path d="m9 12 2 2 4-4"/></svg>{{ $t('Title status', 'Statut du titre') }}</dt>
                                        <dd>{{ $titleStatus }}</dd>
                                    </div>
                                @endif
                                @if ($property->verified)
                                    <div>
                                        <dt><svg class="rd-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11z"/><path d="m9 12 2 2 4-4"/></svg>{{ $t('Property verification', 'Vérification du bien') }}</dt>
                                        <dd>{{ $t('Verified', 'Vérifié') }}</dd>
                                    </div>
                                @endif
                                @if (filled($property->ownership_clarity))
                                    <div>
                                        <dt><svg class="rd-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M8 13h8M8 17h8"/></svg>{{ $t('Ownership clarity', 'Clarté de propriété') }}</dt>
                                        <dd>{{ $property->ownership_clarity }}</dd>
                                    </div>
                                @endif
                            </dl>
                        </section>
                    @endif
                </div>

                {{-- Contact et demandes --}}
                <aside class="rd-side">
                    <div class="rd-card">
                        <div class="rd-label">{{ $t('Price', 'Prix') }}</div>
                        <div class="rd-side-price">{{ $formattedPrice }}@if (in_array($property->listing_type, ['rent', 'rent_furnished', 'rent_unfurnished'], true)) <small>{{ __('ui.property.monthly') }}</small>@endif</div>
                        <hr>
                        @auth
                        <div class="rd-side-label">{{ $t('Agent', 'Agent') }}</div>

                        @if ($agent || $agentName || $phone)
                            <div class="rd-agent">
                                <div class="rd-avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr($agentName ?: 'B-Realty', 0, 1)) }}</div>
                                <div>
                                    <strong>{{ $agentName ?: $t('B-Realty', 'B-Realty') }}</strong>
                                    @if ($phone)<span>{{ $phone }}</span>@endif
                                    @if ($agent?->email)<span>{{ $agent->email }}</span>@endif
                                </div>
                            </div>
                            @if ($phoneDigits)
                                <a class="rd-btn rd-wa" href="https://wa.me/{{ $phoneDigits }}?text={{ $waText }}" target="_blank" rel="noopener">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 12a8 8 0 0 1-11.8 7L4 20l1.2-4.6A8 8 0 1 1 21 12z"/></svg>
                                    {{ $t('Contact via WhatsApp', 'Contacter via WhatsApp') }}
                                </a>
                            @endif
                            @if ($phone)
                                <a class="rd-btn rd-call" href="tel:{{ $phone }}">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 4h4l2 5-2.500 1.500a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z"/></svg>
                                    {{ $t('Call', 'Appeler') }} · {{ $phone }}
                                </a>
                            @endif
                        @else
                            <p class="rd-noagent">{{ $t('No agent assigned yet.', 'Aucun agent assigné pour le moment.') }}</p>
                        @endif

                        @endauth
                        <a class="rd-btn rd-loan" href="{{ route('financing.index', ['property_id' => $property->id]) }}">
                            {{ $t('Request financing for this property', 'Demander un financement pour ce bien') }}
                        </a>
                        <a class="rd-btn rd-message-link" href="#rd-contact-form">
                            {{ $t('Send a message', 'Envoyer un message') }}
                        </a>

                        @if (session('status'))
                            <p class="rd-status" role="status">{{ session('status') }}</p>
                        @endif
                    </div>

                    <section class="rd-card rd-side-card">
                        <h2 class="rd-side-title">{{ $t('Book a viewing', 'Réserver une visite') }}</h2>
                        @if (auth()->check() && auth()->user()->role === 'client')
                            <details class="rd-viewing" @if ($errors->has('preferred_at') || $errors->has('message') || $errors->has('viewing_request')) open @endif>
                                <summary class="rd-btn rd-viewing-toggle">
                                    {{ $t('Request a viewing', 'Demander une visite') }}
                                </summary>
                                <form class="rd-viewing-form" method="POST"
                                    action="{{ route('properties.viewing-requests.store', $property) }}">
                                    @csrf
                                    <label for="preferred_at">{{ $t('Preferred date and time', 'Date et heure souhaitées') }} <span style="color:#dc2626" aria-hidden="true">*</span></label>
                                    <input id="preferred_at" name="preferred_at" type="datetime-local"
                                        min="{{ now()->format('Y-m-d\TH:i') }}" value="{{ old('preferred_at') }}" required>
                                    @error('preferred_at')
                                        <span class="rd-form-error">{{ $message }}</span>
                                    @enderror
                                    <label for="viewing_message">{{ $t('Message (optional)', 'Message (facultatif)') }}</label>
                                    <textarea id="viewing_message" name="message" rows="3" maxlength="3000">{{ old('message') }}</textarea>
                                    @error('message')
                                        <span class="rd-form-error">{{ $message }}</span>
                                    @enderror
                                    @if ($errors->has('viewing_request'))
                                        <span class="rd-form-error">{{ $errors->first('viewing_request') }}</span>
                                    @endif
                                    <button class="rd-btn rd-viewing-submit" type="submit">
                                        {{ $t('Send request', 'Envoyer la demande') }}
                                    </button>
                                </form>
                            </details>
                        @elseif (!auth()->check())
                            <a class="rd-btn rd-viewing-toggle" href="{{ route('login') }}">
                                {{ $t('Request a viewing', 'Demander une visite') }}
                            </a>
                        @else
                            <p class="rd-note">{{ $t('Sign in with a client account to request a viewing.', 'Connectez-vous avec un compte client pour demander une visite.') }}</p>
                        @endif
                    </section>

                    <section class="rd-card rd-side-card" id="rd-contact-form">
                        <h2 class="rd-side-title">{{ $t('Request information', 'Demander des informations') }}</h2>
                        <form class="rd-inquiry-form" method="POST" action="{{ route('properties.contacts.store', $property) }}">
                            @csrf
                            <label for="contact_name">{{ $t('Full name', 'Nom complet') }} <span style="color:#dc2626" aria-hidden="true">*</span></label>
                            <input id="contact_name" name="contact_name" type="text" maxlength="150" autocomplete="name"
                                value="{{ old('contact_name') }}" placeholder="{{ $t('Your full name', 'Votre nom complet') }}" required>
                            @error('contact_name')
                                <span class="rd-form-error">{{ $message }}</span>
                            @enderror

                            <label for="contact_email">{{ $t('Email', 'E-mail') }} <span style="color:#dc2626" aria-hidden="true">*</span></label>
                            <input id="contact_email" name="contact_email" type="email" maxlength="190" autocomplete="email"
                                value="{{ old('contact_email') }}" placeholder="{{ $t('you@example.com', 'vous@exemple.com') }}" required>
                            @error('contact_email')
                                <span class="rd-form-error">{{ $message }}</span>
                            @enderror

                            <label for="contact_phone">{{ $t('Phone', 'Téléphone') }} <span style="color:#dc2626" aria-hidden="true">*</span></label>
                            <input id="contact_phone" name="contact_phone" type="tel" maxlength="30" autocomplete="tel"
                                value="{{ old('contact_phone') }}" placeholder="+243..." required>
                            @error('contact_phone')
                                <span class="rd-form-error">{{ $message }}</span>
                            @enderror

                            <label for="contact_message">{{ $t('Message', 'Message') }} <span style="color:#dc2626" aria-hidden="true">*</span></label>
                            <textarea id="contact_message" name="contact_message" rows="4" maxlength="3000"
                                placeholder="{{ $t('Hello, I am interested in this property...', 'Bonjour, je suis intéressé(e) par ce bien...') }}" required>{{ old('contact_message') }}</textarea>
                            @error('contact_message')
                                <span class="rd-form-error">{{ $message }}</span>
                            @enderror
                            <button class="rd-btn rd-inquiry-submit" type="submit">
                                {{ $t('Send request', 'Envoyer la demande') }}
                            </button>
                        </form>
                    </section>
                </aside>
            </div>
        </div>
    </div>

    <script>
        (function () {
            var main = document.getElementById('rdMain');
            if (!main) return;
            document.querySelectorAll('.rd-thumb').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    main.src = btn.dataset.src;
                    document.querySelectorAll('.rd-thumb').forEach(function (b) { b.classList.remove('is-on'); });
                    btn.classList.add('is-on');
                });
            });
        })();
    </script>
@endsection
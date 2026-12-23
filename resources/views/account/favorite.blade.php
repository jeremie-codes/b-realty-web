@extends('layouts::app')

@section('title', app()->getLocale() === 'en' ? 'My favorites' : 'Mes favoris')

@section('content')
    @php($english = app()->getLocale() === 'en')
    <div class="ra-page">
        <header class="ra-page-header">
            <div>
                <span class="ra-eyebrow">{{ $english ? 'Your shortlist' : 'Votre sélection' }}</span>
                <h1 class="ra-page-title">{{ $english ? 'Saved properties' : 'Biens favoris' }}</h1>
                <p class="ra-page-description">
                    {{ $english ? 'All the properties you saved, gathered in one place.' : 'Retrouvez au même endroit tous les biens que vous avez enregistrés.' }}
                </p>
            </div>
            <span class="ra-stat-label">{{ $favorites->total() }} {{ $english ? 'saved properties' : 'biens enregistrés' }}</span>
        </header>

        @if (session('status'))
            <div class="ra-alert" role="status">{{ session('status') }}</div>
        @endif

        @if ($favorites->isNotEmpty())
            <div class="ra-property-grid">
                @foreach ($favorites as $favorite)
                    @if ($favorite->property)
                        @php($property = $favorite->property)
                        @php($image = $property->getFirstMediaUrl('images') ?: asset('assets/images/home/house-7.jpg'))
                        @php($address = collect([$property->address, $property->neighborhood, $property->city])->filter()->join(', '))
                        <article class="ra-property-card">
                            <a href="{{ route('properties.show', $property) }}">
                                <img class="ra-property-image" src="{{ $image }}" alt="{{ $property->title }}"
                                    loading="lazy">
                            </a>
                            @php($property->setAttribute('is_favorite', true))
                            @include('properties._favorite-button', ['property' => $property, 'locale' => $english ? 'en' : 'fr', 'modifier' => 'ra'])
                            <div class="ra-property-body">
                                <div class="ra-card-tags">
                                    @if ($property->verified)
                                        <span class="ra-tag">
                                            <svg class="ra-verification-icon" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                                                stroke-linejoin="round" aria-hidden="true">
                                                <path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11z"/>
                                                <path d="m9 12 2 2 4-4"/>
                                            </svg>
                                            {{ __('ui.property.verified') }}
                                        </span>
                                    @endif
                                    <span class="ra-tag ra-tag-muted">
                                        {{ __('ui.property.' . ($property->listing_type === 'rent' ? 'rent' : $property->listing_type)) }}
                                    </span>
                                </div>
                                <h2 class="ra-property-title">
                                    <a href="{{ route('properties.show', $property) }}">{{ $property->title }}</a>
                                </h2>
                                <p class="ra-property-meta">
                                    {{ $address ?: __('ui.property.address_missing') }}
                                </p>

                                @if ($property->features?->bedrooms || $property->features?->bathrooms || $property->features?->area)
                                    <div class="ra-feature-list">
                                        @if ($property->features?->bedrooms)
                                            <span>{{ $property->features->bedrooms }} {{ __('ui.property.beds') }}</span>
                                        @endif
                                        @if ($property->features?->bathrooms)
                                            <span>{{ $property->features->bathrooms }} {{ __('ui.property.baths') }}</span>
                                        @endif
                                        @if ($property->features?->area)
                                            <span>{{ number_format((float) $property->features->area, 0, ',', ' ') }} m²</span>
                                        @endif
                                    </div>
                                @endif

                                <div class="ra-property-footer">
                                    <p class="ra-property-price">
                                        {{ $property->currency }} {{ number_format((float) $property->price, 0, ',', ' ') }}
                                        @if (in_array($property->listing_type, ['rent', 'rent_furnished', 'rent_unfurnished'], true))
                                            <small>{{ __('ui.property.monthly') }}</small>
                                        @endif
                                    </p>
                                </div>
                            </div>
                        </article>
                    @endif
                @endforeach
            </div>

            @if ($favorites->hasPages())
                <div class="ra-pagination">{{ $favorites->links() }}</div>
            @endif
        @else
            <section class="ra-surface ra-empty">
                <span class="icon icon-favorite fs-1 text-primary" aria-hidden="true"></span>
                <h2 class="ra-surface-title" style="margin-top:12px">
                    {{ $english ? 'No saved properties yet' : 'Vous n’avez pas encore de favoris' }}
                </h2>
                <p class="ra-surface-description" style="margin:8px auto 20px">
                    {{ $english ? 'Save properties you like and find them here.' : 'Ajoutez les biens qui vous intéressent pour les retrouver ici.' }}
                </p>
                <a href="{{ route('properties.index') }}" class="ra-button">
                    {{ $english ? 'Explore properties' : 'Découvrir les biens' }}
                </a>
            </section>
        @endif
    </div>
@endsection

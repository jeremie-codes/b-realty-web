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
                            <div class="ra-property-body">
                                <div class="ra-card-tags">
                                    @if ($property->verified)
                                        <span class="ra-tag">{{ __('ui.property.verified') }}</span>
                                    @endif
                                    <span class="ra-tag ra-tag-muted">
                                        {{ $property->listing_type === 'rent' ? __('ui.property.rent') : __('ui.property.sale') }}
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
                                        @if ($property->listing_type === 'rent')
                                            <small>{{ __('ui.property.monthly') }}</small>
                                        @endif
                                    </p>
                                    <form method="POST" action="{{ route('account.favorites.destroy', $property) }}"
                                        onsubmit="return confirm('{{ $english ? 'Remove this property from favorites?' : 'Retirer ce bien des favoris ?' }}')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="ra-remove-button" type="submit">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                aria-hidden="true">
                                                <path d="M10 11v6" />
                                                <path d="M14 11v6" />
                                                <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6" />
                                                <path d="M3 6h18" />
                                                <path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" />
                                            </svg>
                                            {{ $english ? 'Remove' : 'Retirer' }}
                                        </button>
                                    </form>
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

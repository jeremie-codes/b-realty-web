@php($locale = $locale ?? app()->getLocale())
@php($place = collect([$property->neighborhood, $property->city])->filter()->join(', '))

@push('styles')
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/realty-home.css') }}" />
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/realty-card.css') }}" />

@endpush

<article class="rh-card">
    <a class="rh-card-img" href="{{ route('properties.show', $property) }}" aria-label="{{ $property->title }}">
        @if ($image = $property->getFirstMediaUrl('images'))
            <img src="{{ $image }}" alt="{{ $property->title }}" loading="lazy">
        @endif
        @if ($property->verified)
            <span class="rh-card-ver">✓ {{ $locale === 'en' ? 'Verified' : 'Vérifié' }}</span>
        @endif
        <span class="rh-card-tag">{{ $property->listing_type === 'rent' ? ($locale === 'en' ? 'For rent' : 'À louer') : ($locale === 'en' ? 'For sale' : 'À vendre') }}</span>
    </a>

    <h3 class="rh-card-title"><a href="{{ route('properties.show', $property) }}">{{ $property->title }}</a></h3>

    @if ($place)
        <div class="rh-card-loc">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 21s7-6 7-11a7 7 0 0 0-14 0c0 5 7 11 7 11z"/><circle cx="12" cy="10" r="2"/></svg>
            {{ $place }}
        </div>
    @endif

    <div class="rh-card-specs">
        @if ($property->features?->bedrooms)
            <span><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 18V7M3 14h18v4M21 14v-3a3 3 0 0 0-3-3h-7v6"/></svg>{{ $property->features->bedrooms }} {{ $locale === 'en' ? 'beds' : 'ch.' }}</span>
        @endif
        @if ($property->features?->bathrooms)
            <span><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 12h16v3a4 4 0 0 1-4 4H8a4 4 0 0 1-4-4zM6 12V6a2 2 0 0 1 4 0"/></svg>{{ $property->features->bathrooms }} {{ $locale === 'en' ? 'baths' : 'sdb' }}</span>
        @endif
        @if ($property->features?->area)
            <span><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 9V4h5M20 9V4h-5M4 15v5h5M20 15v5h-5"/></svg>{{ number_format((float) $property->features->area, 0, ',', ' ') }} m²</span>
        @endif
    </div>

    <div class="rh-card-foot">
        <p class="rh-card-price">{{ number_format((float) $property->price, 0, ',', ' ') }} {{ $property->currency }}@if ($property->listing_type === 'rent') <small>/ {{ $locale === 'en' ? 'month' : 'mois' }}</small>@endif</p>
        <a class="rh-card-btn" href="{{ route('properties.show', $property) }}">{{ $locale === 'en' ? 'View details' : 'Voir détails' }}</a>
    </div>
</article>

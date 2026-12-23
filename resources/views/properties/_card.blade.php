@php($locale = $locale ?? app()->getLocale())
@php($place = collect([$property->neighborhood, $property->city])->filter()->join(', '))
@php($titleStatus = match ($property->title_status) {
    'verified' => $locale === 'en' ? 'Title verified' : 'Titre vérifié',
    'pending_review', 'under_review' => $locale === 'en' ? 'Title in review' : 'Titre en cours',
    default => null,
})
@php($phoneDigits = preg_replace('/\D+/', '', $property->agent_phone ?: ($property->agent?->phone ?? '')))

<style>
    .rh-card-ver-icon {
        width: 13px;
        height: 13px;
        flex: 0 0 13px
    }
</style>

<article class="rh-card">
    <div class="rh-card-img">
        <a class="rh-card-image-link" href="{{ route('properties.show', $property) }}" aria-label="{{ $property->title }}">
            @if ($image = $property->getFirstMediaUrl('images'))
                <img src="{{ $image }}" alt="{{ $property->title }}" loading="lazy">
            @else
                <span class="rh-card-placeholder">{{ $locale === 'en' ? 'No image' : 'Pas d’image' }}</span>
            @endif

            <div class="rh-card-badges">
                <span class="rh-card-tag">{{ __('ui.property.' . ($property->listing_type === 'rent' ? 'rent' : $property->listing_type)) }}</span>
                <span class="rh-card-type">{{ __('ui.types.' . $property->type) }}</span>
                @if ($property->is_premium)
                    <span class="rh-card-ver">{{ $locale === 'en' ? 'Premium' : 'Premium' }}</span>
                @endif
                @if ($property->verified)
                    <span class="rh-card-ver">
                        <svg class="rh-card-ver-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11z"/>
                            <path d="m9 12 2 2 4-4"/>
                        </svg>
                        {{ $locale === 'en' ? 'Verified' : 'Vérifié' }}
                    </span>
                @endif
                @if ($titleStatus)
                    <span class="rh-card-title-status">
                        @if ($property->title_status === 'verified')
                            <svg class="rh-card-ver-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11z"/>
                                <path d="m9 12 2 2 4-4"/>
                            </svg>
                        @endif
                        {{ $titleStatus }}
                    </span>
                @endif
            </div>

            <p class="rh-card-price">
                {{ $property->currency === 'USD' ? '$' : $property->currency }}
                {{ number_format((float) $property->price, 0, ',', ' ') }}
            </p>
        </a>

        @if ($phoneDigits)
            <a class="rh-card-contact" href="https://wa.me/{{ $phoneDigits }}" target="_blank"
                rel="noopener noreferrer" aria-label="WhatsApp {{ $property->agent_name ?: ($property->agent?->name ?? 'B-Realty') }}">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M21 11.5a8.4 8.4 0 0 1-12.4 7.4L3 20l1.2-5.3A8.4 8.4 0 1 1 21 11.5Z"/></svg>
            </a>
        @endif

        @include('properties._favorite-button', ['property' => $property, 'locale' => $locale, 'modifier' => 'rh'])
    </div>

    <div class="rh-card-body">
        <h3 class="rh-card-title">
            <a href="{{ route('properties.show', $property) }}">{{ $property->title }}</a>
        </h3>

        @if (!empty($showDescription) && $property->description)
            <p class="rh-card-description">
                {{ \Illuminate\Support\Str::limit(trim(strip_tags($property->description)), 150) }}
            </p>
        @endif

        @if ($place)
            <div class="rh-card-loc">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 21s7-6 7-11a7 7 0 0 0-14 0c0 5 7 11 7 11Z"/><circle cx="12" cy="10" r="2"/></svg>
                {{ $place }}
            </div>
        @endif

        <div class="rh-card-specs">
            @if ($property->features?->bedrooms)
                <span><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 18V7M3 14h18v4M21 14v-3a3 3 0 0 0-3-3h-7v6"/></svg>{{ $property->features->bedrooms }}</span>
            @endif
            @if ($property->features?->bathrooms)
                <span><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h16v3a4 4 0 0 1-4 4H8a4 4 0 0 1-4-4zM6 12V6a2 2 0 0 1 4 0"/></svg>{{ $property->features->bathrooms }}</span>
            @endif
            @if ($property->features?->area)
                <span><svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M4 9V4h5M20 9V4h-5M4 15v5h5M20 15v5h-5"/>
                </svg>
                    {{ number_format((float) $property->features->area, 0, ',', ' ') }} m²</span>
            @endif
        </div>
    </div>
</article>

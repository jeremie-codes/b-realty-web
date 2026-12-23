@extends('layouts::app')

@section('title', app()->getLocale() === 'en' ? 'Trusted partners' : 'Partenaires de confiance')

@section('content')
    @php($locale = app()->getLocale())
    @php($t = fn ($en, $fr) => $locale === 'en' ? $en : $fr)
    @php($categoryUrl = fn ($value) => route('partners.index', array_filter(array_merge(request()->except(['page', 'specialty']), ['specialty' => $value]), fn ($item) => $item !== null && $item !== '')))

    <div class="br-directory">
        <section class="br-directory-hero">
            <div class="br-directory-hero-inner">
                <h1>{{ $t('Trusted Partners', 'Partenaires de confiance') }}</h1>
                <p>{{ $t('Verified network of agents, lawyers, notaries and experts', 'Réseau vérifié d’agents, avocats, notaires et experts') }}</p>
            </div>
        </section>

        <div class="br-directory-wrap">
            {{-- <nav class="br-category-pills" aria-label="{{ $t('Filter partners', 'Filtrer les partenaires') }}">
                <a class="{{ !request('specialty') ? 'is-active' : '' }}" href="{{ $categoryUrl(null) }}"
                    @if (!request('specialty')) aria-current="true" @endif>{{ $t('All', 'Tous') }}</a>
                @foreach ($categories as $category)
                    <a class="{{ request('specialty') === $category ? 'is-active' : '' }}"
                        href="{{ $categoryUrl($category) }}"
                        @if (request('specialty') === $category) aria-current="true" @endif>{{ $category }}</a>
                @endforeach
            </nav> --}}

            <div class="br-directory-grid">
                @forelse ($partners as $partner)
                    @php($phoneDigits = preg_replace('/\D+/', '', $partner->phone ?? ''))
                    <article class="br-directory-card">
                        <div class="br-directory-card-heading">
                            <h2>{{ $partner->name }}</h2>
                            @if ($partner->verified)
                                <span class="br-verified">
                                    <svg class="br-verification-icon" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                                        stroke-linejoin="round" aria-hidden="true">
                                        <path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11z"/>
                                        <path d="m9 12 2 2 4-4"/>
                                    </svg>
                                    {{ $t('Verified', 'Vérifié') }}
                                </span>
                            @endif
                        </div>
                        @if ($partner->city)
                            <p class="br-directory-location">
                                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 21s7-6 7-11a7 7 0 0 0-14 0c0 5 7 11 7 11Z"/><circle cx="12" cy="10" r="2"/></svg>
                                {{ $partner->city }}
                            </p>
                        @endif
                        @if ($partner->description)
                            <p class="br-directory-description">{{ $partner->description }}</p>
                        @endif
                        @php($specialties = collect($partner->specialties ?? [])->filter()->take(3))
                        @if ($specialties->isNotEmpty())
                            <div class="br-directory-tags">
                                @foreach ($specialties as $specialty)
                                    <span>{{ $specialty }}</span>
                                @endforeach
                            </div>
                        @endif
                        <div class="br-contact-actions">
                            @if ($phoneDigits)
                                <a class="br-contact-primary" href="https://wa.me/{{ $phoneDigits }}" target="_blank"
                                    rel="noopener noreferrer">
                                    <span aria-hidden="true">◉</span> WhatsApp
                                </a>
                                <a href="tel:{{ $partner->phone }}">
                                    <span aria-hidden="true">⌕</span> {{ $t('Call', 'Appeler') }}
                                </a>
                            @endif
                            @if ($partner->email)
                                <a href="mailto:{{ $partner->email }}">
                                    <span aria-hidden="true">✉</span> {{ $t('Email', 'Email') }}
                                </a>
                            @endif
                            @unless ($phoneDigits || $partner->email)
                                <span class="br-no-contact">{{ $t('Contact details unavailable', 'Coordonnées indisponibles') }}</span>
                            @endunless
                        </div>
                    </article>
                @empty
                    <p class="br-directory-empty">{{ $t('No partners found.', 'Aucun partenaire trouvé.') }}</p>
                @endforelse
            </div>

            @if ($partners->hasPages())
                <nav class="br-directory-pagination" aria-label="{{ $t('Pagination', 'Pagination') }}">
                    {{ $partners->links() }}
                </nav>
            @endif
        </div>
    </div>
@endsection

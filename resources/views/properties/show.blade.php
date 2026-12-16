@extends('layouts::app')
@section('title', $property->title)

@section('content')
    @php($locale = app()->getLocale())
    @php($t = fn ($en, $fr) => $locale === 'en' ? $en : $fr)
    @php($images = $property->getMedia('images'))
    @php($place = collect([$property->address, $property->neighborhood, $property->city])->filter()->join(', '))
    @php($features = $property->features)
    @php($agent = $property->agent)
    @php($phone = $agent?->phone)
    @php($phoneDigits = preg_replace('/\D/', '', $phone ?? ''))
    @php($waText = rawurlencode($t('I am interested in this property: ', 'Je suis intéressé par le bien : ') . $property->title))
    @php($dash = '—')

    <div class="rd" style="background: #f3f3f3; padding-bottom: 3rem;">
        <div class="rd-wrap">
            <nav class="rd-crumbs" aria-label="{{ $t('Breadcrumb', 'Fil d’Ariane') }}">
                <a href="{{ route('home') }}">{{ $t('Home', 'Accueil') }}</a> /
                <a href="{{ route('properties.index') }}">{{ $t('Properties', 'Propriétés') }}</a> /
                <span>{{ $property->title }}</span>
            </nav>

            <div class="rd-cols">
                <div class="rd-main">
                    {{-- Galerie --}}
                    <div class="rd-gallery">
                        <div class="rd-hero">
                            @if ($images->count())
                                <img id="rdMain" src="{{ $images->first()->getUrl() }}" alt="{{ $property->title }}">
                            @else
                                <div class="rd-noimg">{{ $t('Photos coming soon', 'Photos à venir') }}</div>
                            @endif
                            <span class="rd-tag">{{ $property->listing_type === 'rent' ? $t('For rent', 'À louer') : $t('For sale', 'À vendre') }}</span>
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

                    {{-- Titre, lieu, prix --}}
                    <div class="rd-head">
                        <div>
                            @if ($property->verified)
                                <span class="rd-ver">✓ {{ $t('Verified', 'Vérifié') }}</span>
                            @endif
                            <h1>{{ $property->title }}</h1>
                            @if ($place)
                                <div class="rd-loc">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 21s7-6 7-11a7 7 0 0 0-14 0c0 5 7 11 7 11z"/><circle cx="12" cy="10" r="2"/></svg>
                                    {{ $place }}
                                </div>
                            @endif
                        </div>
                        <div class="rd-price">{{ number_format((float) $property->price, 0, ',', ' ') }} {{ $property->currency }}@if ($property->listing_type === 'rent') <small>{{ __('ui.property.monthly') }}</small>@endif</div>
                    </div>

                    {{-- Caractéristiques --}}
                    <div class="rd-tiles">
                        <div class="rd-tile">
                            <strong>
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 18V7M3 14h18v4M21 14v-3a3 3 0 0 0-3-3h-7v6"/></svg>
                                {{ $features?->bedrooms ?? $dash }}
                            </strong>
                            <span>{{ __('ui.property.beds') }}</span>
                        </div>
                        <div class="rd-tile">
                            <strong>
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 12h16v3a4 4 0 0 1-4 4H8a4 4 0 0 1-4-4zM6 12V6a2 2 0 0 1 4 0"/></svg>
                                {{ $features?->bathrooms ?? $dash }}
                            </strong>
                            <span>{{ __('ui.property.baths') }}
                            </span>
                        </div>
                        <div class="rd-tile">
                            <strong>
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 9V4h5M20 9V4h-5M4 15v5h5M20 15v5h-5"/></svg>
                                {{ $features?->area ? number_format((float) $features->area, 0, ',', ' ') . ' m²' : $dash }}
                            </strong>
                            <span>{{ __('ui.property.area') }}
                            </span>
                        </div>
                        <div class="rd-tile">
                            <strong>
                                <svg  xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 24 24" >
                                    <path d="M12.71 2.29a.996.996 0 0 0-1.41 0l-9.01 9c-.29.29-.37.72-.22 1.09s.52.62.92.62h1v7c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2v-7h1c.4 0 .77-.24.92-.62.15-.37.07-.8-.22-1.09zM18 20H6v-9.59l6-6 6 6z"></path>
                                </svg>
                                {{ $property->type ? ucfirst($property->type) : $dash }}
                            </strong>
                            <span>{{ __('ui.detail.type') }}
                            </span>
                        </div>
                    </div>

                    {{-- Description --}}
                    @if ($property->description)
                        <section class="rd-block">
                            <h2>{{ __('ui.detail.description') }}</h2>
                            <p>{!! nl2br(e($property->description)) !!}</p>
                        </section>
                    @endif

                    {{-- Aperçu --}}
                    <section class="rd-block">
                        <h2>{{ __('ui.detail.overview') }}</h2>
                        <dl class="rd-facts">
                            {{-- <div><dt>ID</dt><dd>{{ $property->id }}</dd></div> --}}
                            <div>
                                <dt>{{ __('ui.detail.type') }}</dt>
                                <dd style="display: flex; align-items: center; column-gap: 0.5rem;">
                                    <svg  xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 24 24" >
                                        <path d="M12.71 2.29a.996.996 0 0 0-1.41 0l-9.01 9c-.29.29-.37.72-.22 1.09s.52.62.92.62h1v7c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2v-7h1c.4 0 .77-.24.92-.62.15-.37.07-.8-.22-1.09zM18 20H6v-9.59l6-6 6 6z"></path>
                                    </svg>
                                    {{ $property->type ? ucfirst($property->type) : $dash }}
                                </dd>
                            </div>
                            <div>
                                <dt>{{ $t('Bedrooms', 'Chambres') }}</dt>
                                <dd style="display: flex; align-items: center; column-gap: 0.5rem;">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 18V7M3 14h18v4M21 14v-3a3 3 0 0 0-3-3h-7v6"/></svg>
                                    {{ $features?->bedrooms ?? $dash }}
                                </dd>
                            </div>
                            <div>
                                <dt>{{ $t('Bathrooms', 'Salles de bain') }}</dt>
                                <dd style="display: flex; align-items: center; column-gap: 0.5rem;">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 12h16v3a4 4 0 0 1-4 4H8a4 4 0 0 1-4-4zM6 12V6a2 2 0 0 1 4 0"/></svg>
                                    {{ $features?->bathrooms ?? $dash }}
                                </dd>
                            </div>
                            <div>
                                <dt>{{ __('ui.detail.size') }}</dt>
                                <dd style="display: flex; align-items: center; column-gap: 0.5rem;">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 9V4h5M20 9V4h-5M4 15v5h5M20 15v5h-5"/></svg>
                                    {{ $features?->area ? $features->area . ' m²' : $dash }}
                                </dd>
                            </div>
                            <div>
                                <dt>{{ __('ui.detail.lot_size') }}</dt>
                                <dd style="display: flex; align-items: center; column-gap: 0.5rem;">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 9V4h5M20 9V4h-5M4 15v5h5M20 15v5h-5"/></svg>
                                    {{ $features?->lot_size ? $features->lot_size . ' m²' : $dash }}
                                </dd>
                            </div>
                            <div>
                                <dt>{{ __('ui.detail.year_built') }}</dt>
                                <dd>
                                    {{ $features?->year_built ?? $dash }}
                                </dd>
                            </div>
                        </dl>
                    </section>

                    {{-- Carte --}}
                    @if ($place)
                        <section class="rd-block">
                            <h2>{{ $t('Location', 'Localisation') }}</h2>
                            <iframe class="rd-map" title="{{ $t('Map', 'Carte') }}" height="360" loading="lazy" allowfullscreen
                                referrerpolicy="no-referrer-when-downgrade"
                                src="https://www.google.com/maps?q={{ urlencode($place) }}&output=embed"></iframe>
                        </section>
                    @endif
                </div>

                {{-- Bloc agent --}}
                <aside class="rd-side">
                    <div class="rd-card">
                        <div class="rd-label">{{ $t('Price', 'Prix') }}</div>
                        <div class="rd-side-price">{{ number_format((float) $property->price, 0, ',', ' ') }} {{ $property->currency }}@if ($property->listing_type === 'rent') <small>{{ __('ui.property.monthly') }}</small>@endif</div>
                        <hr>
                        <h2 class="rd-side-title">{{ __('ui.detail.contact_agent') }}</h2>

                        @if ($agent)
                            <div class="rd-agent">
                                <div class="rd-avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr($agent->name, 0, 1)) }}</div>
                                <div>
                                    <strong>{{ $agent->name }}</strong>
                                    @if ($phone)<span>{{ $phone }}</span>@endif
                                    @if ($agent->email)<span>{{ $agent->email }}</span>@endif
                                </div>
                            </div>
                            <div class="rd-contact">
                                @if ($phoneDigits)
                                    <a class="rd-btn rd-wa" href="https://wa.me/{{ $phoneDigits }}?text={{ $waText }}" target="_blank" rel="noopener">
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 12a8 8 0 0 1-11.8 7L4 20l1.2-4.6A8 8 0 1 1 21 12z"/></svg>
                                        WhatsApp
                                    </a>
                                @endif
                                @if ($agent->email)
                                    <a class="rd-btn rd-mail" href="mailto:{{ $agent->email }}?subject={{ rawurlencode($property->title) }}">
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/></svg>
                                        {{ $t('Email', 'E-mail') }}
                                    </a>
                                @endif
                            </div>
                            @if ($phone)
                                <a class="rd-btn rd-call" href="tel:{{ $phone }}">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 4h4l2 5-2.500 1.500a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z"/></svg>
                                    {{ $t('Call', 'Appeler') }} · {{ $phone }}
                                </a>
                            @endif
                        @else
                            <p class="rd-noagent">{{ $t('No agent assigned yet.', 'Aucun agent assigné pour le moment.') }}</p>
                        @endif

                        @if (auth()->check() && auth()->user()->role === 'client')
                            <details class="rd-viewing" @if ($errors->has('preferred_at') || $errors->has('message') || $errors->has('viewing_request')) open @endif>
                                <summary class="rd-btn rd-viewing-toggle">
                                    {{ $t('Request a viewing', 'Demander une visite') }}
                                </summary>
                                <form class="rd-viewing-form" method="POST"
                                    action="{{ route('properties.viewing-requests.store', $property) }}">
                                    @csrf
                                    <label for="preferred_at">{{ $t('Preferred date and time', 'Date et heure souhaitées') }}</label>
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
                        @endif

                        @if (session('status'))
                            <p class="rd-status" role="status">{{ session('status') }}</p>
                        @endif

                        <hr>
                        <a class="rd-btn rd-loan" href="{{ route('financing.index', ['property_id' => $property->id]) }}">
                            {{-- <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 10l9-6 9 6M5 10v8M9 10v8M15 10v8M19 10v8M3 20h18"/></svg> --}}
                            {{ $t('Request financing for this property', 'Demander un financement pour ce bien') }}
                        </a>
                        <p class="rd-note">{{ $t('The financing request will be linked to this property.', 'La demande de financement sera liée à ce bien.') }}</p>
                    </div>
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

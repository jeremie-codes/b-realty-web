@extends('layouts::app')

@section('title', app()->getLocale() === 'en' ? 'Service providers' : 'Prestataires de services')

@push('styles')
    <style>
        .rs {
            background: #f4f3f3;
            color: #1e1e1e;
            font-family: Montserrat, sans-serif;
            padding-bottom: 3rem;
        }

        .rs-hero {
            position: relative;
            overflow: hidden;
            background: #dadada;
            padding: 56px 0;
            margin-bottom: 40px;
        }

        .rs-hero .rs-wrap {
            position: relative;
        }

        .rs-wrap {
            max-width: 1264px;
            margin: 0 auto;
            padding: 0 24px;
            box-sizing: border-box;
        }

        .rs-crumbs {
            color: #2e2e2e;
            font-size: 13px;
            margin-bottom: 12px;
        }

        .rs-crumbs a {
            color: inherit;
            text-decoration: none;
        }

        .rs-hero h1 {
            font-size: 40px;
            font-weight: 800;
            line-height: 1.15;
            margin: 0;
        }

        .rs-hero h1 span {
            color: #6b6b6b;
        }

        .rs-hero p {
            color: #2e2e2e;
            font-size: 15px;
            line-height: 1.6;
            margin: 12px 0 0;
            max-width: 620px;
        }

        .rs-filters {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 24px;
        }

        .rs-chip {
            align-items: center;
            background: #fff;
            border-radius: 999px;
            color: #1e1e1e;
            display: inline-flex;
            font-size: 13px;
            font-weight: 600;
            min-height: 44px;
            padding: 0 20px;
            text-decoration: none;
        }

        .rs-chip.is-on {
            background: linear-gradient(135deg, #1e1e1e, #4a4a4a);
            color: #fff;
        }

        .rs-chip:focus-visible,
        .rs-contact a:focus-visible,
        .rs-page:focus-visible {
            outline: 3px solid #1e1e1e;
            outline-offset: 2px;
        }

        .rs-grid {
            display: grid;
            gap: 24px;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        }

        .rs-card {
            background: #fff;
            border-radius: 22px;
            display: flex;
            flex-direction: column;
            min-width: 0;
            overflow: hidden;
            padding: 12px;
            text-align: center;
        }

        .rs-photo {
            align-items: center;
            background: #cbd0d0;
            border-radius: 16px;
            color: #696f6f;
            display: flex;
            font-size: 12px;
            height: 170px;
            justify-content: center;
        }

        .rs-card h2 {
            font-size: 16px;
            font-weight: 700;
            line-height: 1.35;
            margin: 14px 0 6px;
        }

        .rs-specialty {
            color: #777;
            font-size: 12px;
            margin: 0 0 6px;
        }

        .rs-contact {
            display: flex;
            gap: 12px;
            margin-top: auto;
        }

        .rs-contact a {
            align-items: center;
            border-radius: 16px 0 22px 0;
            color: #fff;
            display: inline-flex;
            flex: 1;
            font-size: 13px;
            font-weight: 700;
            gap: 5px;
            justify-content: center;
            min-height: 48px;
            padding: 0 24px;
            text-decoration: none;
            white-space: nowrap;
        }

        .rs-whatsapp {
            background: #0b9650;
        }

        .rs-email {
            background: #292929;
        }

        .rs-empty {
            background: #fff;
            border-radius: 22px;
            grid-column: 1 / -1;
            padding: 48px 24px;
            text-align: center;
        }

        .rs-pages {
            display: flex;
            gap: 8px;
            justify-content: center;
            margin: 36px 0 64px;
        }

        .rs-page {
            align-items: center;
            background: #fff;
            border-radius: 50%;
            color: #1e1e1e;
            display: flex;
            height: 44px;
            justify-content: center;
            text-decoration: none;
            width: 44px;
            font: 700 13px Montserrat, sans-serif;
        }

        .rs-page.is-on {
            background: linear-gradient(135deg, #f47b0b, #ffb347);
            color: #1e1e1e;
        }

        .rs-page.is-off {
            opacity: .4;
        }

        @media (max-width: 700px) {
            .rs-hero {
                padding: 36px 0;
            }

            .rs-hero h1 {
                font-size: 30px;
            }
        }
    </style>
@endpush

@section('content')
    @php($locale = app()->getLocale())
    @php($t = fn($en, $fr) => $locale === 'en' ? $en : $fr)
    @php($categories = [
        ['Plomberie', 'Plumbing'],
        ['Électricité', 'Electrical'],
        ['Peinture', 'Painting'],
        ['Nettoyage', 'Cleaning'],
        ['Déménagement', 'Moving'],
        ['Sécurité', 'Security'],
        ['Climatisation', 'Air conditioning'],
    ])
    @php($categoryUrl = fn($value) => route('services.index', array_filter(array_merge(request()->except(['page', 'specialty']), ['specialty' => $value]), fn($item) => $item !== null && $item !== '')))

    <div class="rs">
        <section class="rs-hero">
            <div class="rp-banner-img" style="background-image:url('{{ asset('assets/images/page-title/page-title-7.jpg') }}')"></div>
            <div class="rp-banner-veil"></div>
            <div class="rs-wrap">
                <nav class="rs-crumbs" aria-label="{{ $t('Breadcrumb', 'Fil d’Ariane') }}">
                    <a href="{{ route('home') }}">{{ $t('Home', 'Accueil') }}</a> /
                    <span>{{ $t('Services', 'Services') }}</span>
                </nav>
                <h1>
                    @if ($locale === 'en')
                        Our <span>service providers</span>
                    @else
                        Nos <span>prestataires</span> de services
                    @endif
                </h1>
                <p>{{ $t('Plumbers, electricians, painters... professionals to contact directly for your property.', 'Plombiers, électriciens, peintres... des professionnels à contacter directement pour votre bien.') }}</p>
            </div>
        </section>

        <div class="rs-wrap">
            <nav class="rs-filters" aria-label="{{ $t('Filter by specialty', 'Filtrer par spécialité') }}">
                <a class="rs-chip {{ !request('specialty') ? 'is-on' : '' }}" href="{{ $categoryUrl(null) }}"
                    @if (!request('specialty')) aria-current="true" @endif>{{ $t('All', 'Tous') }}</a>
                @foreach ($categories as [$fr, $en])
                    <a class="rs-chip {{ request('specialty') === $fr ? 'is-on' : '' }}"
                        href="{{ $categoryUrl($fr) }}"
                        @if (request('specialty') === $fr) aria-current="true" @endif>{{ $t($en, $fr) }}</a>
                @endforeach
            </nav>

            <div class="rs-grid">
                @forelse ($services as $service)
                    @php($phoneDigits = preg_replace('/\D+/', '', $service->phone ?? ''))
                    @php($specialty = collect($service->specialties ?? [])->first())
                    <article class="rs-card">
                        <div class="rs-photo" aria-label="{{ $t('Logo or photo', 'Logo ou photo') }}">
                            {{ $t('Logo', 'Logo') }}
                        </div>
                        <h2>{{ $service->name }}</h2>
                        <p class="rs-specialty">{{ $specialty ?: $t('Service provider', 'Prestataire') }}</p>
                        <div class="rs-contact">
                            @if ($phoneDigits)
                                <a class="rs-whatsapp" href="https://wa.me/{{ $phoneDigits }}" target="_blank"
                                    rel="noopener noreferrer" aria-label="WhatsApp {{ $service->name }}">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M21 11.5a8.4 8.4 0 0 1-12.4 7.4L3 20l1.2-5.3A8.4 8.4 0 1 1 21 11.5Z" />
                                    </svg>
                                    WhatsApp
                                </a>
                            @endif
                            @if ($service->email)
                                <a class="rs-email" href="mailto:{{ $service->email }}"
                                    aria-label="E-mail {{ $service->name }}">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <rect x="3" y="5" width="18" height="14" rx="2" />
                                        <path d="m3 7 9 6 9-6" />
                                    </svg>
                                    E-mail
                                </a>
                            @endif
                            @unless ($phoneDigits || $service->email)
                                <span class="rs-specialty">{{ $t('Contact details unavailable', 'Coordonnées indisponibles') }}</span>
                            @endunless
                        </div>
                    </article>
                @empty
                    <div class="rs-empty">
                        {{ $t('No providers found in this category.', 'Aucun prestataire trouvé dans cette catégorie.') }}
                    </div>
                @endforelse
            </div>

            @if ($services->hasPages())
                @php($current = $services->currentPage())
                @php($last = $services->lastPage())
                <nav class="rs-pages" aria-label="{{ $t('Pagination', 'Pagination') }}">
                    @if ($services->onFirstPage())
                        <span class="rs-page is-off" aria-hidden="true">←</span>
                    @else
                        <a class="rs-page" href="{{ $services->previousPageUrl() }}" rel="prev"
                            aria-label="{{ $t('Previous page', 'Page précédente') }}">←</a>
                    @endif

                    @foreach ($services->getUrlRange(max(1, $current - 2), min($last, $current + 2)) as $page => $url)
                        @if ($page === $current)
                            <span class="rs-page is-on" aria-current="page">{{ $page }}</span>
                        @else
                            <a class="rs-page" href="{{ $url }}">{{ $page }}</a>
                        @endif
                    @endforeach

                    @if ($services->hasMorePages())
                        <a class="rs-page" href="{{ $services->nextPageUrl() }}" rel="next"
                            aria-label="{{ $t('Next page', 'Page suivante') }}">→</a>
                    @else
                        <span class="rs-page is-off" aria-hidden="true">→</span>
                    @endif
                </nav>
            @endif
        </div>
    </div>
@endsection

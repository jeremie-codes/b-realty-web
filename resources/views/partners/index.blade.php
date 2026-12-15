@extends('layouts::app')

@section('title', app()->getLocale() === 'en' ? 'Real estate partners' : 'Partenaires immobiliers')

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
            height: 140px;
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
    @php($categoryTranslations = [
        'Vente' => 'Sales',
        'Location' => 'Rentals',
        'Notariat' => 'Notary services',
        'Vérification des titres' => 'Title verification',
        'Estimation' => 'Valuation',
    ])
    @php($categoryUrl = fn($value) => route('partners.index', array_filter(array_merge(request()->except(['page', 'specialty']), ['specialty' => $value]), fn($item) => $item !== null && $item !== '')))

    <div class="rs">
        <section class="rs-hero">
            <div class="rp-banner-img" style="background-image:url('{{ asset('assets/images/page-title/page-title-7.jpg') }}')"></div>
            <div class="rp-banner-veil"></div>
            <div class="rs-wrap">
                <nav class="rs-crumbs" aria-label="{{ $t('Breadcrumb', 'Fil d’Ariane') }}">
                    <a href="{{ route('home') }}">{{ $t('Home', 'Accueil') }}</a> /
                    <span>{{ $t('Partners', 'Partenaires') }}</span>
                </nav>
                <h1>
                    @if ($locale === 'en')
                        Trusted <span>real estate</span> partners
                    @else
                        Nos <span>partenaires</span> de confiance
                    @endif
                </h1>
                <p>{{ $t('Banks, notaries, insurers and professionals selected to support your property project.', 'Banques, notaires, assureurs et professionnels sélectionnés pour vous accompagner dans votre projet immobilier.') }}</p>
            </div>
        </section>

        <div class="rs-wrap">
            {{-- <nav class="rs-filters" aria-label="{{ $t('Filter by specialty', 'Filtrer par spécialité') }}">
                <a class="rs-chip {{ !request('specialty') ? 'is-on' : '' }}" href="{{ $categoryUrl(null) }}"
                    @if (!request('specialty')) aria-current="true" @endif>{{ $t('All', 'Tous') }}</a>
                @foreach ($categories as $category)
                    @php($categoryLabel = $locale === 'en' ? ($categoryTranslations[$category] ?? $category) : $category)
                    <a class="rs-chip {{ request('specialty') === $category ? 'is-on' : '' }}"
                        href="{{ $categoryUrl($category) }}"
                        @if (request('specialty') === $category) aria-current="true" @endif>{{ $categoryLabel }}</a>
                @endforeach
            </nav> --}}

            <div class="rs-grid">
                @forelse ($partners as $partner)
                    @php($phoneDigits = preg_replace('/\D+/', '', $partner->phone ?? ''))
                    @php($specialty = collect($partner->specialties ?? [])->first())
                    <article class="rs-card">
                        <div class="rs-photo" aria-label="{{ $t('Partner logo or photo', 'Logo ou photo du partenaire') }}">
                            {{ $t('Partner logo', 'Logo du partenaire') }}
                        </div>
                        <h2>{{ $partner->name }}</h2>
                        <p class="rs-specialty">{{ $specialty ?: $t('Real estate partner', 'Partenaire immobilier') }}</p>
                        <div class="rs-contact">
                            @if ($phoneDigits)
                                <a class="rs-whatsapp" href="https://wa.me/{{ $phoneDigits }}" target="_blank"
                                    rel="noopener noreferrer" aria-label="WhatsApp {{ $partner->name }}">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M21 11.5a8.4 8.4 0 0 1-12.4 7.4L3 20l1.2-5.3A8.4 8.4 0 1 1 21 11.5Z" />
                                    </svg>
                                    WhatsApp
                                </a>
                            @endif
                            @if ($partner->email)
                                <a class="rs-email" href="mailto:{{ $partner->email }}"
                                    aria-label="E-mail {{ $partner->name }}">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <rect x="3" y="5" width="18" height="14" rx="2" />
                                        <path d="m3 7 9 6 9-6" />
                                    </svg>
                                    E-mail
                                </a>
                            @endif
                            @unless ($phoneDigits || $partner->email)
                                <span class="rs-specialty">{{ $t('Contact details unavailable', 'Coordonnées indisponibles') }}</span>
                            @endunless
                        </div>
                    </article>
                @empty
                    <div class="rs-empty">
                        {{ $t('No partners found in this category.', 'Aucun partenaire trouvé dans cette catégorie.') }}
                    </div>
                @endforelse
            </div>

            @if ($partners->hasPages())
                @php($current = $partners->currentPage())
                @php($last = $partners->lastPage())
                <nav class="rs-pages" aria-label="{{ $t('Pagination', 'Pagination') }}">
                    @if ($partners->onFirstPage())
                        <span class="rs-page is-off" aria-hidden="true">←</span>
                    @else
                        <a class="rs-page" href="{{ $partners->previousPageUrl() }}" rel="prev"
                            aria-label="{{ $t('Previous page', 'Page précédente') }}">←</a>
                    @endif

                    @foreach ($partners->getUrlRange(max(1, $current - 2), min($last, $current + 2)) as $page => $url)
                        @if ($page === $current)
                            <span class="rs-page is-on" aria-current="page">{{ $page }}</span>
                        @else
                            <a class="rs-page" href="{{ $url }}">{{ $page }}</a>
                        @endif
                    @endforeach

                    @if ($partners->hasMorePages())
                        <a class="rs-page" href="{{ $partners->nextPageUrl() }}" rel="next"
                            aria-label="{{ $t('Next page', 'Page suivante') }}">→</a>
                    @else
                        <span class="rs-page is-off" aria-hidden="true">→</span>
                    @endif
                </nav>
            @endif
        </div>
    </div>
@endsection

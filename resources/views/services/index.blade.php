@extends('layouts::app')

@section('title', app()->getLocale() === 'en' ? 'Service providers' : 'Prestataires de services')

@section('style')
<style>
    .service-hero { background: linear-gradient(115deg, rgba(14, 32, 55, .88), rgba(21, 99, 223, .62)), url("{{ asset('assets/images/page-title/page-title-5.jpg') }}") center/cover; padding: 72px 0; }
    .service-card { height: 100%; border: 1px solid #e8edf3; border-radius: 18px; background: #fff; padding: 26px; box-shadow: 0 12px 35px rgba(24, 39, 75, .06); transition: transform .2s ease, box-shadow .2s ease; }
    .service-card:hover { transform: translateY(-4px); box-shadow: 0 18px 42px rgba(24, 39, 75, .12); }
    .service-card .service-icon { width: 58px; height: 58px; border-radius: 16px; display:grid; place-items:center; color:#1563df; background:#eef4ff; font-size:25px; }
    .service-contact { display:flex; flex-wrap:wrap; gap:9px; margin-top:20px; }
    .service-contact .tf-btn { flex:1 1 125px; justify-content:center; padding:10px 12px; font-size:13px; }
    .service-search { background:#fff; padding:18px; border-radius:16px; box-shadow:0 16px 40px rgba(0,0,0,.15); }
    @media(max-width:575px) { .service-hero { padding:48px 0; } .service-card { padding:20px; } }
</style>
@endsection

@section('body')
<section class="service-hero">
    <div class="container">
        <div class="row align-items-center gy-4">
            <div class="col-lg-7">
                <span class="text-white-50 text-uppercase fw-6">{{ app()->getLocale() === 'en' ? 'B-Realty network' : 'Réseau B-Realty' }}</span>
                <h1 class="mt-2 mb-3 text-white">{{ app()->getLocale() === 'en' ? 'Local experts for every step' : 'Des experts locaux à chaque étape' }}</h1>
                <p class="mb-0 text-white">{{ app()->getLocale() === 'en' ? 'Find trusted professionals to help with your property project.' : 'Trouvez des professionnels de confiance pour vous accompagner dans votre projet immobilier.' }}</p>
            </div>
            <div class="col-lg-5">
                <form class="service-search" method="GET" action="{{ route('services.index') }}">
                    <label class="mb-2 fw-6" for="service-search">{{ app()->getLocale() === 'en' ? 'Search a service provider' : 'Rechercher un prestataire' }}</label>
                    <div class="gap-2 d-flex flex-column flex-sm-row">
                        <input id="service-search" class="form-control" name="search" value="{{ request('search') }}" placeholder="{{ app()->getLocale() === 'en' ? 'Name, service or city' : 'Nom, service ou ville' }}">
                        <button class="tf-btn primary" type="submit">{{ app()->getLocale() === 'en' ? 'Search' : 'Rechercher' }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<section class="flat-section">
    <div class="container">
        <div class="flex-wrap gap-3 mb-4 d-flex justify-content-between align-items-end">
            <div>
                <span class="text-subtitle text-primary">{{ app()->getLocale() === 'en' ? 'Our professionals' : 'Nos professionnels' }}</span>
                <h2>{{ app()->getLocale() === 'en' ? 'Service providers' : 'Prestataires de services' }}</h2>
            </div>
            <span class="text-variant-1">{{ $services->total() }} {{ app()->getLocale() === 'en' ? 'provider(s)' : 'prestataire(s)' }}</span>
        </div>

        <div class="row g-4">
            @forelse($services as $service)
                @php($phoneDigits = preg_replace('/\D+/', '', $service->phone ?? ''))
                <div class="col-12 col-md-6 col-xl-4">
                    <article class="service-card d-flex flex-column">
                        <div class="gap-3 d-flex justify-content-between align-items-start">
                            <div class="service-icon"><i class="icon icon-house-line"></i></div>
                            @if($service->verified)
                                <span class="flag-tag primary">{{ app()->getLocale() === 'en' ? 'Verified' : 'Vérifié' }}</span>
                            @endif
                        </div>
                        <h3 class="mt-4 mb-2 h5">{{ $service->name }}</h3>
                        <p class="mb-3 text-variant-1">{{ $service->description ?: (app()->getLocale() === 'en' ? 'Contact this provider to learn more about their services.' : 'Contactez ce prestataire pour en savoir plus sur ses services.') }}</p>
                        <div class="flex-wrap gap-2 mb-3 d-flex">
                            @foreach($service->specialties ?? [] as $specialty)
                                <span class="badge rounded-pill text-bg-light">{{ $specialty }}</span>
                            @endforeach
                        </div>
                        @if($service->city || $service->address)
                            <div class="mt-auto text-variant-1 small"><i class="icon icon-location me-1"></i>{{ collect([$service->address, $service->city])->filter()->join(', ') }}</div>
                        @else
                            <div class="mt-auto"></div>
                        @endif
                        <div class="service-contact">
                            @if($phoneDigits)
                                <a class="tf-btn primary" href="https://wa.me/{{ $phoneDigits }}" target="_blank" rel="noopener" aria-label="WhatsApp {{ $service->name }}"><i class="icon icon-phone me-1"></i>WhatsApp</a>
                                <a class="tf-btn btn-line" href="tel:{{ $service->phone }}" aria-label="{{ app()->getLocale() === 'en' ? 'Call' : 'Appeler' }} {{ $service->name }}"><i class="icon icon-phone me-1"></i>{{ app()->getLocale() === 'en' ? 'Call' : 'Appeler' }}</a>
                            @endif
                            @if($service->email)
                                <a class="tf-btn btn-line" href="mailto:{{ $service->email }}" aria-label="E-mail {{ $service->name }}"><i class="icon icon-mail me-1"></i>E-mail</a>
                            @endif
                            @unless($phoneDigits || $service->email)
                                <span class="text-variant-1 small">{{ app()->getLocale() === 'en' ? 'Contact details unavailable' : 'Coordonnées non disponibles' }}</span>
                            @endunless
                        </div>
                    </article>
                </div>
            @empty
                <div class="col-12">
                    <div class="px-3 py-5 text-center rounded-4 bg-light">
                        <span class="icon icon-search fs-1 text-primary"></span>
                        <h3 class="mt-3 h5">{{ app()->getLocale() === 'en' ? 'No providers found' : 'Aucun prestataire trouvé' }}</h3>
                        <p class="mb-0 text-variant-1">{{ app()->getLocale() === 'en' ? 'Try another name or search again later.' : 'Essayez un autre nom ou revenez plus tard.' }}</p>
                    </div>
                </div>
            @endforelse
        </div>

        @if($services->hasPages())
            <div class="mt-4">{{ $services->links() }}</div>
        @endif
    </div>
</section>
@endsection

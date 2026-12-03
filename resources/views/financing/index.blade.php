@extends('layouts::app')

@section('title', app()->getLocale() === 'en' ? 'Financing request' : 'Demande de prêt')

@section('style')
<style>
    .financing-hero {
        padding: 68px 0;
        color: #fff;
        background:linear-gradient(110deg, rgba(16, 35, 58, .94), rgba(21, 99, 223, .76)),
        url("{{ asset('assets/images/page-title/page-title-5.jpg') }}") center/cover;
    }

    .financing-panel {
        border: 1px solid #e8edf3;
        border-radius: 18px;
        background: #fff;
        padding: clamp(20px, 4vw, 36px);
        box-shadow: 0 16px 45px rgba(18, 38, 63, .08);
    }

    .financing-step {
        height: 100%;
        border: 1px solid #e8edf3;
        border-radius: 16px;
        padding: 20px;
        background: #fff;
    }

    .financing-step .number {
        display: grid;
        place-items: center;
        width: 38px;
        height: 38px;
        border-radius: 50%;
        background: #eef4ff;
        color: #1563df;
        font-weight: 700;
    }

    @media(max-width:575px) {
        .financing-hero {
            padding: 46px 0
        }
    }
</style>
@endsection

@section('body')
@php($english = app()->getLocale() === 'en')
<section class="financing-hero">
    <div class="container">
        <div class="row align-items-center gy-3">
            <div class="col-lg-8"><span class="text-white-50 text-uppercase fw-6">B-Realty</span>
                <h1 class="mt-2 mb-3 text-white">{{ $english ? 'Financing for your property project' : 'Un prêt pour
                    votre projet immobilier' }}</h1>
                <p class="mb-0 text-white">{{ $english ? 'Send your request directly to our team. We will review it and
                    contact you to discuss the next steps.' : 'Envoyez votre demande directement à notre équipe. Nous
                    l’étudierons et vous contacterons pour discuter des prochaines étapes.' }}</p>
            </div>
        </div>
    </div>
</section>

<section class="flat-section">
    <div class="container">
        <div class="mb-5 row g-3">
            <div class="col-12 col-md-4">
                <div class="financing-step"><span class="number">1</span>
                    <h2 class="mt-3 h6">{{ $english ? 'Tell us about your project' : 'Présentez votre projet' }}</h2>
                    <p class="mb-0 text-variant-1">{{ $english ? 'Share the property and amount you are considering.' :
                        'Indiquez le bien et le montant que vous envisagez.' }}</p>
                </div>
            </div>
            <div class="col-12 col-md-4">
                <div class="financing-step"><span class="number">2</span>
                    <h2 class="mt-3 h6">{{ $english ? 'Our team reviews your request' : 'Notre équipe étudie votre
                        demande' }}</h2>
                    <p class="mb-0 text-variant-1">{{ $english ? 'A B-Realty administrator reviews the information you
                        submit.' : 'Un administrateur B-Realty examine les informations transmises.' }}</p>
                </div>
            </div>
            <div class="col-12 col-md-4">
                <div class="financing-step"><span class="number">3</span>
                    <h2 class="mt-3 h6">{{ $english ? 'We contact you' : 'Nous vous contactons' }}</h2>
                    <p class="mb-0 text-variant-1">{{ $english ? 'We follow up with you directly about possible
                        options.' : 'Nous revenons vers vous pour discuter des possibilités.' }}</p>
                </div>
            </div>
        </div>

        @if(session('status'))<div class="alert alert-success">{{ session('status') }}</div>@endif
        @if($errors->any())<div class="alert alert-danger">
            <ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>@endif

        @auth
        @if(auth()->user()->role === 'client' && auth()->user()->status === 'active')
        <form method="POST" action="{{ route('financing.store') }}" class="financing-panel">
            @csrf
            <h2 class="mb-2 h4">{{ $english ? 'Your financing request' : 'Votre demande de prêt' }}</h2>
            <p class="mb-4 text-variant-1">{{ $english ? 'Your information is sent to the B-Realty administration for
                review.' : 'Votre demande est transmise à l’administration B-Realty pour étude.' }}</p>
            <div class="row g-3">
                <div class="col-12"><label for="property_id" class="form-label">{{ $english ? 'Property (optional)' :
                        'Bien immobilier (facultatif)' }}</label><select id="property_id" name="property_id"
                        class="form-select">
                        <option value="">{{ $english ? 'Not selected' : 'Aucun bien sélectionné' }}</option>
                        @foreach($properties as $property)<option value="{{ $property->id }}"
                            @selected(old('property_id', $selectedPropertyId)==$property->id)>{{ $property->title }} —
                            {{ $property->city }} ({{ $property->currency }} {{ number_format((float) $property->price,
                            0, ',', ' ') }})</option>@endforeach
                    </select></div>
                <div class="col-12 col-md-6"><label for="requested_amount" class="form-label">{{ $english ? 'Requested
                        amount' : 'Montant demandé' }} *</label><input id="requested_amount" name="requested_amount"
                        type="number" min="1" step="0.01" value="{{ old('requested_amount') }}" class="form-control"
                        required></div>
                <div class="col-12 col-md-6"><label for="currency" class="form-label">{{ $english ? 'Currency' :
                        'Devise' }} *</label><select id="currency" name="currency" class="form-select"
                        required>@foreach(['USD', 'CDF', 'EUR'] as $currency)<option value="{{ $currency }}"
                            @selected(old('currency', 'USD' )===$currency)>{{ $currency }}</option>@endforeach</select>
                </div>
                <div class="col-12 col-md-4"><label for="monthly_income" class="form-label">{{ $english ? 'Monthly
                        income' : 'Revenu mensuel' }}</label><input id="monthly_income" name="monthly_income"
                        type="number" min="0" step="0.01" value="{{ old('monthly_income') }}" class="form-control">
                </div>
                <div class="col-12 col-md-4"><label for="down_payment" class="form-label">{{ $english ? 'Down payment' :
                        'Apport personnel' }}</label><input id="down_payment" name="down_payment" type="number" min="0"
                        step="0.01" value="{{ old('down_payment') }}" class="form-control"></div>
                <div class="col-12 col-md-4"><label for="term_years" class="form-label">{{ $english ? 'Desired term
                        (years)' : 'Durée souhaitée (années)' }}</label><input id="term_years" name="term_years"
                        type="number" min="1" max="50" value="{{ old('term_years') }}" class="form-control"></div>
                <div class="col-12"><label for="message" class="form-label">{{ $english ? 'Additional details' :
                        'Informations complémentaires' }}</label><textarea id="message" name="message" rows="5"
                        maxlength="5000" class="form-control"
                        placeholder="{{ $english ? 'Describe your project or ask a question...' : 'Décrivez votre projet ou posez une question…' }}">{{ old('message') }}</textarea>
                </div>
            </div>
            <button class="mt-4 tf-btn primary" type="submit">{{ $english ? 'Send request to B-Realty' : 'Envoyer la
                demande à B-Realty' }} <i class="icon icon-arrow-right2 ms-2"></i></button>
        </form>
        @else
        <div class="text-center financing-panel">
            <h2 class="h5">{{ $english ? 'This request form is for client accounts.' : 'Le formulaire est réservé aux
                comptes client.' }}</h2>
            <p class="mb-0 text-variant-1">{{ $english ? 'Please sign in with a client account to send a request.' :
                'Connectez-vous avec un compte client pour envoyer une demande.' }}</p>
        </div>
        @endif
        @else
        <div class="text-center financing-panel">
            <h2 class="h5">{{ $english ? 'Sign in to submit a request' : 'Connectez-vous pour envoyer une demande' }}
            </h2>
            <p class="text-variant-1">{{ $english ? 'Financing requests are available to registered clients.' : 'Les
                demandes de prêt sont réservées aux clients inscrits.' }}</p>
                <a href="{{ route('login') }}" class="mt-20 tf-btn primary">{{ $english ? 'Sign in' : 'Se connecter' }}</a>
        </div>
        @endauth
    </div>
</section>
@endsection

@extends('layouts::app')
@section('title', app()->getLocale() === 'en' ? 'Financing' : 'Financement')
@section('content')
    @php($locale = app()->getLocale())
    <section class="rt-wrap rt-section">
        <span class="rt-kicker">B-Realty</span>
        <h1 class="rt-title">{{ $locale === 'en' ? 'Finance your property project' : 'Financez votre projet immobilier' }}</h1>
        <p class="rt-lead">
            {{ $locale === 'en' ? 'Send a request linked to a property or start with a general financing question.' : 'Déposez une demande liée à un bien ou commencez par une question générale sur le financement.' }}
        </p>
        <div class="rt-grid" style="margin:28px 0">
            <div class="rt-step"><strong>01</strong>
                <h2>{{ $locale === 'en' ? 'Send your request' : 'Déposez votre demande' }}</h2>
                <p>{{ $locale === 'en' ? 'Tell us what you need.' : 'Présentez votre projet en quelques minutes.' }}</p>
            </div>
            <div class="rt-step"><strong>02</strong>
                <h2>{{ $locale === 'en' ? 'We review it' : 'Étude du dossier' }}</h2>
                <p>{{ $locale === 'en' ? 'Our team reviews your information.' : 'Notre équipe examine les informations transmises.' }}
                </p>
            </div>
            <div class="rt-step"><strong>03</strong>
                <h2>{{ $locale === 'en' ? 'Personal follow-up' : 'Réponse personnalisée' }}</h2>
                <p>{{ $locale === 'en' ? 'We contact you about next steps.' : 'Nous vous contactons pour discuter des prochaines étapes.' }}
                </p>
            </div>
        </div>
        @if (session('status'))
            <div class="rt-alert">{{ session('status') }}</div>
        @endif
        @if ($errors->any())
            <div class="rt-alert">
                <ul style="margin:0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        @auth
            @if (auth()->user()->role === 'client' && auth()->user()->status === 'active')
                <form class="rt-panel" method="POST" action="{{ route('financing.store') }}">@csrf<h2 class="rt-title"
                        style="font-size:28px">{{ $locale === 'en' ? 'Your financing request' : 'Votre demande de financement' }}
                    </h2>
                    <div class="rt-field"><label
                            for="property_id">{{ $locale === 'en' ? 'Property (optional)' : 'Bien (facultatif)' }}</label><select
                            class="rt-select" id="property_id" name="property_id">
                            <option value="">{{ $locale === 'en' ? 'No property selected' : 'Aucun bien sélectionné' }}
                            </option>
                            @foreach ($properties as $property)
                                <option value="{{ $property->id }}" @selected(old('property_id', $selectedPropertyId) == $property->id)>{{ $property->title }} —
                                    {{ $property->city }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="rt-grid rt-grid-2">
                        <div class="rt-field"><label
                                for="requested_amount">{{ $locale === 'en' ? 'Requested amount' : 'Montant demandé' }}
                                *</label><input class="rt-input" id="requested_amount" name="requested_amount" type="number"
                                min="1" step="0.01" value="{{ old('requested_amount') }}" required></div>
                        <div class="rt-field"><label for="currency">{{ $locale === 'en' ? 'Currency' : 'Devise' }} *</label><select
                                class="rt-select" id="currency" name="currency" required>
                                @foreach (['USD', 'CDF', 'EUR'] as $currency)
                                    <option value="{{ $currency }}" @selected(old('currency', 'USD') === $currency)>{{ $currency }}
                                    </option>
                                @endforeach
                            </select></div>
                        <div class="rt-field"><label
                                for="monthly_income">{{ $locale === 'en' ? 'Monthly income' : 'Revenu mensuel' }}</label><input
                                class="rt-input" id="monthly_income" name="monthly_income" type="number" min="0"
                                step="0.01" value="{{ old('monthly_income') }}"></div>
                        <div class="rt-field"><label
                                for="down_payment">{{ $locale === 'en' ? 'Down payment' : 'Apport personnel' }}</label><input
                                class="rt-input" id="down_payment" name="down_payment" type="number" min="0"
                                step="0.01" value="{{ old('down_payment') }}"></div>
                        <div class="rt-field"><label
                                for="term_years">{{ $locale === 'en' ? 'Term (years)' : 'Durée (années)' }}</label><input
                                class="rt-input" id="term_years" name="term_years" type="number" min="1" max="50"
                                value="{{ old('term_years') }}"></div>
                    </div>
                    <div class="rt-field"><label
                            for="message">{{ $locale === 'en' ? 'Tell us about your project' : 'Parlez-nous de votre projet' }}</label>
                        <textarea class="rt-textarea" id="message" name="message" rows="5">{{ old('message') }}</textarea>
                    </div><button class="rt-button" type="submit">{{ $locale === 'en' ? 'Send request' : 'Envoyer la demande' }}
                        →</button>
                </form>
            @else<div class="rt-panel">
                    {{ $locale === 'en' ? 'Your account cannot submit financing requests.' : 'Ce compte ne peut pas déposer de demande de financement.' }}
                </div>
            @endif
        @else<div class="rt-panel">
                <h2>{{ $locale === 'en' ? 'Sign in to send a request' : 'Connectez-vous pour déposer une demande' }}</h2><a
                    class="rt-button" href="{{ route('login') }}">{{ $locale === 'en' ? 'Sign in' : 'Connexion' }}</a>
        </div>@endauth
    </section>
@endsection

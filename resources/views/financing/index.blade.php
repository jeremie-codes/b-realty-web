@extends('layouts::app')

@section('title', app()->getLocale() === 'en' ? 'Financing request' : 'Demande de financement')

@push('styles')
    <style>
        .financing-page {
            background: #f4f3f3;
            color: #1e1e1e;
            font-family: Montserrat, sans-serif;
            padding-bottom: 3rem;
        }

        .financing-wrap {
            box-sizing: border-box;
            margin: 0 auto;
            max-width: 1264px;
            padding: 0 24px;
        }

        .financing-hero {
            background: #dadada;
            margin-bottom: 40px;
            overflow: hidden;
            padding: 56px 0;
            position: relative;
        }

        .financing-hero .financing-wrap {
            position: relative;
        }

        .financing-crumbs {
            color: #2e2e2e;
            font-size: 13px;
            margin-bottom: 12px;
        }

        .financing-crumbs a {
            color: inherit;
            text-decoration: none;
        }

        .financing-hero h1 {
            font-size: 40px;
            font-weight: 800;
            line-height: 1.15;
            margin: 0;
        }

        .financing-hero h1 span {
            color: #6b6b6b;
        }

        .financing-hero p {
            color: #2e2e2e;
            font-size: 15px;
            line-height: 1.6;
            margin: 12px 0 0;
            max-width: 620px;
        }

        .financing-content {
            display: grid;
            gap: 24px;
        }

        .financing-steps {
            display: grid;
            gap: 24px;
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }

        .financing-step,
        .financing-panel {
            background: #fff;
            border-radius: 22px;
            padding: 24px;
        }

        .financing-step {
            display: flex;
            flex-direction: column;
            min-height: 190px;
        }

        .financing-step-number {
            align-items: center;
            background: #292929;
            border-radius: 50%;
            color: #fff;
            display: flex;
            font-size: 13px;
            font-weight: 700;
            height: 44px;
            justify-content: center;
            width: 44px;
        }

        .financing-step h2 {
            font-size: 16px;
            font-weight: 700;
            line-height: 1.35;
            margin: 16px 0 6px;
        }

        .financing-step p,
        .financing-panel-intro {
            color: #666;
            font-size: 13px;
            line-height: 1.6;
            margin: 0;
        }

        .financing-alert {
            border-radius: 14px;
            padding: 16px 20px;
        }

        .financing-alert-success {
            background: #e7f5eb;
            color: #155e2d;
        }

        .financing-alert-errors {
            background: #fcebea;
            color: #8c2520;
        }

        .financing-alert ul {
            margin: 0;
            padding-left: 20px;
        }

        .financing-panel {
            box-sizing: border-box;
            margin: 0 auto;
            max-width: 900px;
            width: 100%;
        }

        .financing-panel h2 {
            font-size: 28px;
            font-weight: 700;
            line-height: 1.25;
            margin: 0 0 8px;
        }

        .financing-panel-intro {
            margin-bottom: 24px;
        }

        .financing-form-grid {
            display: grid;
            gap: 20px;
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .financing-field {
            min-width: 0;
        }

        .financing-field-full {
            grid-column: 1 / -1;
        }

        .financing-field label {
            color: #303030;
            display: block;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .financing-input,
        .financing-select,
        .financing-textarea {
            background: #fff;
            border: 1px solid #d6d6d6;
            border-radius: 10px;
            box-sizing: border-box;
            color: #303030;
            font: 500 13px Montserrat, sans-serif;
            width: 100%;
        }

        .financing-input,
        .financing-select {
            height: 48px;
            padding: 0 14px;
        }

        .financing-textarea {
            min-height: 140px;
            padding: 14px;
            resize: vertical;
        }

        .financing-input:focus,
        .financing-select:focus,
        .financing-textarea:focus {
            border-color: #1e1e1e;
            outline: 2px solid rgba(30, 30, 30, .15);
        }

        .financing-submit,
        .financing-login {
            align-items: center;
            background: linear-gradient(135deg, #1e1e1e, #4a4a4a);
            border: 0;
            border-radius: 10px;
            color: #fff;
            cursor: pointer;
            display: inline-flex;
            font: 700 13px Montserrat, sans-serif;
            gap: 10px;
            justify-content: center;
            min-height: 48px;
            padding: 0 24px;
            text-decoration: none;
        }

        .financing-submit:focus-visible,
        .financing-login:focus-visible {
            outline: 3px solid #f47b0b;
            outline-offset: 3px;
        }

        .financing-access {
            text-align: center;
        }

        .financing-access h2 {
            font-size: 22px;
        }

        .financing-access p {
            color: #666;
            font-size: 14px;
            line-height: 1.6;
            margin: 0 0 20px;
        }

        @media (max-width: 700px) {
            .financing-hero {
                padding: 36px 0;
            }

            .financing-hero h1 {
                font-size: 30px;
            }

            .financing-steps {
                grid-template-columns: 1fr;
            }

            .financing-step {
                min-height: 0;
            }
        }

        @media (max-width: 520px) {
            .financing-wrap {
                padding: 0 16px;
            }

            .financing-panel {
                padding: 20px;
            }

            .financing-panel h2 {
                font-size: 23px;
            }

            .financing-form-grid {
                grid-template-columns: 1fr;
            }

            .financing-field-full {
                grid-column: auto;
            }
        }
    </style>
@endpush

@section('content')
    @php($locale = app()->getLocale())
    @php($t = fn($en, $fr) => $locale === 'en' ? $en : $fr)

    <div class="financing-page">
        <section class="financing-hero">
            <div class="rp-banner-img"
                style="background-image:url('{{ asset('assets/images/page-title/page-title-7.jpg') }}')"></div>
            <div class="rp-banner-veil"></div>
            <div class="financing-wrap">
                <nav class="financing-crumbs" aria-label="{{ $t('Breadcrumb', 'Fil d’Ariane') }}">
                    <a href="{{ route('home') }}">{{ $t('Home', 'Accueil') }}</a> /
                    <span>{{ $t('Financing', 'Financement') }}</span>
                </nav>
                <h1>
                    @if ($locale === 'en')
                        Finance your <span>property project</span>
                    @else
                        Financez votre <span>projet immobilier</span>
                    @endif
                </h1>
                <p>{{ $t('Tell us about your plans. Our team will review your request and contact you about the next steps.', 'Présentez-nous votre projet. Notre équipe étudiera votre demande et vous contactera pour discuter des prochaines étapes.') }}</p>
            </div>
        </section>

        <div class="financing-wrap financing-content">
            <section class="financing-steps" aria-label="{{ $t('How it works', 'Comment ça marche') }}">
                <article class="financing-step">
                    <span class="financing-step-number">01</span>
                    <h2>{{ $t('Tell us about your project', 'Présentez votre projet') }}</h2>
                    <p>{{ $t('Share the property and amount you are considering.', 'Indiquez le bien et le montant que vous envisagez.') }}</p>
                </article>
                <article class="financing-step">
                    <span class="financing-step-number">02</span>
                    <h2>{{ $t('We review your request', 'Nous étudions votre demande') }}</h2>
                    <p>{{ $t('Our team reviews the information you provide.', 'Notre équipe examine les informations transmises.') }}</p>
                </article>
                <article class="financing-step">
                    <span class="financing-step-number">03</span>
                    <h2>{{ $t('We get back to you', 'Nous revenons vers vous') }}</h2>
                    <p>{{ $t('We contact you to discuss the next steps.', 'Nous vous contactons pour discuter des prochaines étapes.') }}</p>
                </article>
            </section>

            @if (session('status'))
                <div class="financing-alert financing-alert-success" role="status">{{ session('status') }}</div>
            @endif

            @if ($errors->any())
                <div class="financing-alert financing-alert-errors" role="alert">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @auth
                @if (auth()->user()->role === 'client' && auth()->user()->status === 'active')
                    <form class="financing-panel" method="POST" action="{{ route('financing.store') }}">
                        @csrf
                        <h2>{{ $t('Your financing request', 'Votre demande de financement') }}</h2>
                        <p class="financing-panel-intro">
                            {{ $t('Your information will be sent securely to the B-Realty team for review.', 'Votre demande sera transmise à l’équipe B-Realty pour étude.') }}
                        </p>

                        <div class="financing-form-grid">
                            <div class="financing-field financing-field-full">
                                <label for="property_id">{{ $t('Property (optional)', 'Bien immobilier (facultatif)') }}</label>
                                <select class="financing-select" id="property_id" name="property_id">
                                    <option value="">{{ $t('No property selected', 'Aucun bien sélectionné') }}</option>
                                    @foreach ($properties as $property)
                                        <option value="{{ $property->id }}" @selected(old('property_id', $selectedPropertyId) == $property->id)>
                                            {{ $property->title }} — {{ $property->city }}
                                            ({{ $property->currency }} {{ number_format((float) $property->price, 0, ',', ' ') }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="financing-field">
                                <label for="requested_amount">{{ $t('Requested amount', 'Montant demandé') }} *</label>
                                <input class="financing-input" id="requested_amount" name="requested_amount"
                                    type="number" min="0.01" step="0.01" inputmode="decimal"
                                    value="{{ old('requested_amount') }}" required>
                            </div>

                            <div class="financing-field">
                                <label for="currency">{{ $t('Currency', 'Devise') }} *</label>
                                <select class="financing-select" id="currency" name="currency" required>
                                    @foreach (['USD', 'CDF', 'EUR'] as $currency)
                                        <option value="{{ $currency }}" @selected(old('currency', 'USD') === $currency)>
                                            {{ $currency }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="financing-field">
                                <label for="monthly_income">{{ $t('Monthly income', 'Revenu mensuel') }}</label>
                                <input class="financing-input" id="monthly_income" name="monthly_income" type="number"
                                    min="0" step="0.01" inputmode="decimal" value="{{ old('monthly_income') }}">
                            </div>

                            <div class="financing-field">
                                <label for="down_payment">{{ $t('Down payment', 'Apport personnel') }}</label>
                                <input class="financing-input" id="down_payment" name="down_payment" type="number"
                                    min="0" step="0.01" inputmode="decimal" value="{{ old('down_payment') }}">
                            </div>

                            <div class="financing-field">
                                <label for="term_years">{{ $t('Desired term (years)', 'Durée souhaitée (années)') }}</label>
                                <input class="financing-input" id="term_years" name="term_years" type="number"
                                    min="1" max="50" step="1" value="{{ old('term_years') }}">
                            </div>

                            <div class="financing-field financing-field-full">
                                <label for="message">{{ $t('Additional details', 'Informations complémentaires') }}</label>
                                <textarea class="financing-textarea" id="message" name="message" rows="5" maxlength="5000"
                                    placeholder="{{ $t('Describe your project or ask a question...', 'Décrivez votre projet ou posez une question…') }}">{{ old('message') }}</textarea>
                            </div>

                            <div class="financing-field financing-field-full">
                                <button class="financing-submit" type="submit">
                                    {{ $t('Send request to B-Realty', 'Envoyer la demande à B-Realty') }}
                                    <span aria-hidden="true">→</span>
                                </button>
                            </div>
                        </div>
                    </form>
                @else
                    <section class="financing-panel financing-access">
                        <h2>{{ $t('This form is for client accounts', 'Ce formulaire est réservé aux comptes client') }}</h2>
                        <p>{{ $t('Please sign in with an active client account to submit a financing request.', 'Connectez-vous avec un compte client actif pour envoyer une demande de financement.') }}</p>
                    </section>
                @endif
            @else
                <section class="financing-panel financing-access">
                    <h2>{{ $t('Sign in to submit a request', 'Connectez-vous pour envoyer une demande') }}</h2>
                    <p>{{ $t('Financing requests are available to registered clients.', 'Les demandes de financement sont réservées aux clients inscrits.') }}</p>
                    <a class="financing-login" href="{{ route('login') }}">{{ $t('Sign in', 'Se connecter') }}</a>
                </section>
            @endauth
        </div>
    </div>
@endsection

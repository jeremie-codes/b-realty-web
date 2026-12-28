@extends('layouts::auth')

@section('title', app()->getLocale() === 'en' ? 'Create an account' : 'Créer un compte')

@push('styles')
    <style>
        .register-page {
            --green: #23644d;
            --green-dark: #183f31;
            --gold: #e9a629;
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(0, .78fr);
            min-height: 100vh;
            background: #faf9f6;
            color: #20251f;
            font-family: 'DM Sans', Arial, sans-serif
        }

        .register-side {
            display: flex;
            align-items: flex-start;
            justify-content: center;
            padding: 42px clamp(22px, 5vw, 74px);
            background: #fff
        }

        .register-content {
            width: 100%;
            max-width: 650px
        }

        .register-lang {
            display: flex;
            border-radius: 999px;
            color: var(--login-ink);
            font-size: 12px;
            font-weight: 600;
            padding: 5px 10px;
            border: 1px solid #e6e3dc;
            margin: 0 0 18px auto;
            width: max-content;
            color: #20251f;
            justify-content: space-between;
            align-items: center;
            column-gap: 2px;
            text-decoration: none;
            font-size: 12px;
            font-weight: 700
        }

        .register-content .rh-logo {
            display: inline-flex;
            margin-bottom: 20px
        }

        .register-title {
            margin: 0 0 8px;
            font-size: clamp(29px, 3.5vw, 40px);
            line-height: 1.15;
            letter-spacing: -.04em
        }

        .register-intro {
            margin: 0 0 22px;
            color: #626262;
            font-size: 14px;
            line-height: 1.65
        }

        .register-stepper {
            display: flex;
            align-items: flex-start;
            gap: 0;
            margin: 22px 0 26px;
            padding: 0;
            list-style: none
        }

        .register-stepper li {
            position: relative;
            display: flex;
            flex: 1;
            flex-direction: column;
            align-items: center;
            gap: 7px;
            color: #909691;
            font-size: 11px;
            text-align: center
        }

        .register-stepper li:before {
            position: absolute;
            top: 15px;
            left: calc(-50% + 18px);
            right: calc(50% + 18px);
            height: 2px;
            background: #e2e6e3;
            content: ''
        }

        .register-stepper li:first-child:before {
            display: none
        }

        .register-stepper li.is-active,
        .register-stepper li.is-complete {
            color: var(--green);
            font-weight: 700
        }

        .register-stepper li.is-active:before,
        .register-stepper li.is-complete:before {
            background: #8cb9aa
        }

        .register-step-number {
            position: relative;
            z-index: 1;
            display: grid;
            place-items: center;
            width: 32px;
            height: 32px;
            border: 1px solid #d9dfdb;
            border-radius: 50%;
            background: #fff;
            font-size: 12px
        }

        .register-stepper li.is-active .register-step-number,
        .register-stepper li.is-complete .register-step-number {
            border-color: var(--green);
            background: var(--green);
            color: #fff
        }

        .register-step-panel[hidden] {
            display: none
        }

        .register-step-panel h2 {
            margin: 0 0 16px;
            font-size: 21px;
            letter-spacing: -.02em
        }

        .register-choice-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px
        }

        .register-choice {
            position: relative;
            display: flex;
            align-items: flex-start;
            gap: 12px;
            min-height: 82px;
            padding: 17px;
            border: 1px solid #e1e5e1;
            border-radius: 14px;
            background: #fff;
            cursor: pointer;
            transition: border-color .16s, background .16s, box-shadow .16s
        }

        .register-choice:hover,
        .register-choice:focus-within {
            border-color: #8bb7a8
        }

        .register-choice:has(input:checked) {
            border-color: var(--green);
            background: #f1f7f4;
            box-shadow: 0 0 0 2px #23644d14
        }

        .register-choice input {
            margin-top: 3px;
            accent-color: var(--green)
        }

        .register-choice strong,
        .register-choice small {
            display: block
        }

        .register-choice strong {
            font-size: 14px;
            line-height: 1.4
        }

        .register-choice small {
            margin-top: 4px;
            color: #68716c;
            font-size: 12px;
            line-height: 1.5
        }

        .register-field {
            margin-bottom: 14px
        }

        .register-field label {
            display: block;
            margin-bottom: 7px;
            color: #303030;
            font-size: 13px;
            font-weight: 600
        }

        .register-input {
            box-sizing: border-box;
            width: 100%;
            height: 46px;
            padding: 0 13px;
            border: 1px solid #e2e0da;
            border-radius: 10px;
            background: #fff;
            color: #303030;
            font: 14px 'DM Sans', sans-serif
        }

        .register-input:focus {
            border-color: var(--green);
            outline: 2px solid #23644d24
        }

        .register-error {
            margin: 0 0 16px;
            padding: 12px 15px;
            border: 1px solid #f2c8c3;
            border-radius: 10px;
            background: #fff0ee;
            color: #8c2520;
            font-size: 13px
        }

        .register-error ul {
            margin: 0;
            padding-left: 18px
        }

        .register-field-error {
            display: block;
            margin-top: 5px;
            color: #8c2520;
            font-size: 12px
        }

        .register-consent {
            display: flex;
            align-items: flex-start;
            gap: 9px;
            margin: 16px 0;
            color: #555;
            font-size: 12px;
            line-height: 1.6
        }

        .register-consent input {
            margin-top: 3px;
            accent-color: var(--green)
        }

        .register-consent a,
        .register-foot a {
            color: var(--green);
            font-weight: 600;
            text-decoration: underline;
            text-underline-offset: 3px
        }

        .register-submit,
        .register-next {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            min-height: 48px;
            padding: 0 20px;
            border: 0;
            border-radius: 11px 0 16px 0;
            background: linear-gradient(135deg, var(--green), var(--green-dark));
            color: #fff;
            font: 700 14px 'DM Sans', sans-serif;
            cursor: pointer
        }

        .register-submit {
            width: 100%
        }

        .register-step-actions {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            margin-top: 24px
        }

        .register-back {
            min-height: 46px;
            padding: 0 19px;
            border: 1px solid #d9dfdb;
            border-radius: 10px;
            background: #fff;
            color: #35463e;
            font: 600 13px 'DM Sans', sans-serif;
            cursor: pointer
        }

        .register-error-text {
            min-height: 20px;
            margin: 9px 0 0;
            color: #9b332b;
            font-size: 12px
        }

        .register-agent-search {
            position: relative
        }

        .register-agent-results {
            display: grid;
            gap: 8px;
            margin-top: 8px
        }

        .register-agent-result {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            width: 100%;
            padding: 12px;
            border: 1px solid #e1e5e1;
            border-radius: 10px;
            background: #fff;
            text-align: left;
            cursor: pointer
        }

        .register-agent-result:hover,
        .register-agent-result.is-selected {
            border-color: var(--green);
            background: #f1f7f4
        }

        .register-agent-result strong,
        .register-agent-result small {
            display: block
        }

        .register-agent-result strong {
            font-size: 13px
        }

        .register-agent-result small {
            margin-top: 3px;
            color: #68716c;
            font-size: 12px
        }

        .register-agent-selected {
            margin: 9px 0 0;
            color: var(--green);
            font-size: 12px;
            font-weight: 600
        }

        .register-subform {
            margin-top: 15px;
            padding: 15px;
            border-radius: 12px;
            background: #f6f8f6
        }

        .register-note {
            margin: 0 0 13px;
            color: #68716c;
            font-size: 12px;
            line-height: 1.6
        }

        .register-foot {
            margin: 16px 0 0;
            text-align: center;
            color: #666;
            font-size: 13px
        }

        .register-submit:focus-visible,
        .register-next:focus-visible,
        .register-back:focus-visible,
        .register-lang:focus-visible,
        .register-consent a:focus-visible {
            outline: 3px solid var(--gold);
            outline-offset: 3px
        }

        .register-visual {
            position: sticky;
            top: 0;
            display: flex;
            align-items: flex-end;
            min-height: 100vh;
            padding: clamp(32px, 6vw, 80px);
            background: linear-gradient(180deg, #10251e0a 20%, #10251ec7 100%), url("{{ asset('assets/images/page-title/page-title-7.jpg') }}") center/cover no-repeat;
            color: #fff
        }

        .register-visual-inner {
            max-width: 480px
        }

        .register-visual-label {
            font-size: 12px;
            font-weight: 700;
            letter-spacing: .14em;
            text-transform: uppercase;
            color: #ffffffcc
        }

        .register-visual h2 {
            margin: 14px 0 12px;
            color: #ffb347;
            font-size: clamp(32px, 4vw, 54px);
            line-height: 1.12;
            letter-spacing: -.04em
        }

        .register-visual p {
            max-width: 420px;
            margin: 0;
            color: #ffffffe0;
            font-size: 15px;
            line-height: 1.7
        }

        @media(max-width:900px) {
            .register-page {
                grid-template-columns: 1fr
            }

            .register-side {
                min-height: 100vh;
                padding: 35px 22px
            }

            .register-content {
                max-width: 620px
            }

            .register-visual {
                display: none
            }
        }

        @media(max-width:520px) {
            .register-choice-grid {
                grid-template-columns: 1fr
            }

            .register-stepper li {
                font-size: 10px
            }

            .register-step-number {
                width: 29px;
                height: 29px
            }

            .register-stepper li:before {
                top: 14px
            }

            .register-step-actions .register-next {
                flex: 1
            }
        }
    </style>
@endpush

@section('content')
    @php
        $english = app()->getLocale() === 'en';
        $oldAccountType = old('account_type', filled($invitationCode) ? 'agent' : '');
        $startStep = $errors->hasAny([
            'first_name',
            'post_name',
            'last_name',
            'name',
            'email',
            'phone',
            'password',
            'privacy_accepted',
            'professional_id',
            'invitation_code',
        ])
            ? 'profile'
            : ($errors->hasAny(['representative_choice', 'agent_id', 'invited_name', 'invited_phone', 'invited_email'])
                ? 'agent'
                : ($errors->hasAny(['client_intentions'])
                    ? 'intentions'
                    : 'type'));
        $oldClientIntentions = is_array(old('client_intentions', [])) ? old('client_intentions', []) : [];
    @endphp
    <div class="register-page">
        <section class="register-side" aria-labelledby="register-title">
            <div class="register-content">
                <a class="register-lang" href="{{ route('register', ['locale' => $english ? 'fr' : 'en']) }}">
                    <img style="border-radius: 100px;" width="20" height="20" src="{{ asset($english ? 'assets/images/flags/flag3.png' : 'assets/images/flags/flag1.png') }}"/>

                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 2 6.18 8.76c-.42.48-.08 1.24.56 1.24h10.52c.63 0 .97-.76.56-1.24z"></path>
                        <path d="M17.26 14H6.74c-.63 0-.97.76-.56 1.24L12 22l5.82-6.76c.42-.48.08-1.24-.56-1.24"></path>
                    </svg>
                </a>

                    <a class="rh-logo" href="{{ route('home') }}" aria-label="B-Realty">
                    <span class="rh-logo-mark" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none">
                            <circle cx="12" cy="12" r="7.5" />
                            <path d="M4.8 9h14.4M4.8 15h14.4M12 4.5c2.2 2 3.2 4.5 3.2 7.5s-1 5.5-3.2 7.5c-2.2-2-3.2-4.5-3.2-7.5s1-5.5 3.2-7.5Z" />
                        </svg>
                    </span>
                    <span class="rh-logo-word" aria-hidden="true">
                        <span class="rh-logo-prefix">B-</span>
                        <span class="rh-logo-accent">Realty</span>
                    </span>
                </a>
                <h1 class="register-title" id="register-title">{{ $english ? 'Create your account' : 'Créer votre compte' }}
                </h1>
                <p class="register-intro">
                    {{ $english ? 'Join our real estate platform and enjoy our services.' : 'Rejoignez notre plateforme immobilière et profitez de nos services.' }}
                </p>

                <ol class="register-stepper"
                    aria-label="{{ $english ? 'Registration progress' : 'Progression de l’inscription' }}">
                    <li data-step-indicator="type"><span
                            class="register-step-number">1</span><span>{{ $english ? 'Account type' : 'Type de compte' }}</span>
                    </li>
                    <li data-step-indicator="intentions"><span
                            class="register-step-number">2</span><span>{{ $english ? 'Your plans' : 'Votre projet' }}</span>
                    </li>
                    <li data-step-indicator="agent"><span
                            class="register-step-number">3</span><span>{{ $english ? 'Agent support' : 'Agent immobilier' }}</span>
                    </li>
                    <li data-step-indicator="profile"><span
                            class="register-step-number">4</span><span>{{ $english ? 'Your details' : 'Vos informations' }}</span>
                    </li>
                </ol>

                @if ($errors->any())
                    <div class="register-error" role="alert">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form id="register-form" method="POST" action="{{ route('register.store') }}"
                    data-search-url="{{ route('register.agents.search') }}" data-start-step="{{ $startStep }}"
                    data-no-choice="{{ $english ? 'Choose an account type to continue.' : 'Choisissez un type de compte pour continuer.' }}"
                    data-no-intention="{{ $english ? 'Select at least one property plan.' : 'Sélectionnez au moins un projet immobilier.' }}"
                    data-no-representative="{{ $english ? 'Choose how you would like to be represented.' : 'Choisissez comment vous souhaitez être accompagné.' }}"
                    data-no-agent="{{ $english ? 'Select an agent from the search results.' : 'Sélectionnez un agent dans les résultats.' }}"
                    data-invite-required="{{ $english ? 'Enter your agent’s name and phone number.' : 'Indiquez le nom et le numéro de téléphone de votre agent.' }}"
                    data-searching="{{ $english ? 'Searching…' : 'Recherche en cours…' }}"
                    data-no-results="{{ $english ? 'No verified agents found.' : 'Aucun agent vérifié trouvé.' }}"
                    data-selected="{{ $english ? 'Selected agent:' : 'Agent sélectionné :' }}">
                    @csrf
                    <input type="hidden" id="account-type" name="account_type" value="{{ $oldAccountType }}">
                    <input type="hidden" id="selected-agent-id" name="agent_id"
                        value="{{ old('agent_id', $selectedAgent?->id) }}">
                    <input type="hidden" name="invitation_code" value="{{ $invitationCode }}">

                    <section class="register-step-panel" data-register-step="type"
                        @if ($startStep !== 'type') hidden @endif>
                        <h2>{{ $english ? 'Are you a real estate agent?' : 'Êtes-vous un agent immobilier ?' }}</h2>
                        <div class="register-choice-grid">
                            <label class="register-choice"><input type="radio" name="account_type_choice" value="agent"
                                    @checked($oldAccountType === 'agent')><span><strong>{{ $english ? 'Yes, I am a real estate agent.' : 'Oui, je suis un agent immobilier.' }}</strong><small>{{ $english ? 'Your profile will be reviewed by our administration.' : 'Votre profil sera examiné par notre administration.' }}</small></span></label>
                            <label class="register-choice"><input type="radio" name="account_type_choice" value="client"
                                    @checked($oldAccountType === 'client')><span><strong>{{ $english ? 'No, I am an individual.' : 'Non, je suis un particulier.' }}</strong><small>{{ $english ? 'Tell us what you are looking for.' : 'Indiquez-nous votre projet immobilier.' }}</small></span></label>
                        </div>
                        <p class="register-error-text" data-step-error></p>
                        <div class="register-step-actions"><span></span><button class="register-next" type="button"
                                data-next>{{ $english ? 'Continue' : 'Continuer' }} <span
                                    aria-hidden="true">→</span></button></div>
                    </section>

                    <section class="register-step-panel" data-register-step="intentions" hidden>
                        <h2>{{ $english ? 'What would you like to do on our platform?' : 'Que souhaitez-vous faire sur notre plateforme ?' }}
                        </h2>
                        <div class="register-choice-grid">
                            <label class="register-choice"><input type="checkbox" name="client_intentions[]"
                                    value="buy_rent"
                                    @checked(in_array('buy_rent', $oldClientIntentions, true))><span><strong>{{ $english ? 'Buy or rent a property.' : 'Acheter ou louer un bien immobilier.' }}</strong></span></label>
                            <label class="register-choice"><input type="checkbox" name="client_intentions[]"
                                    value="sell_rent"
                                    @checked(in_array('sell_rent', $oldClientIntentions, true))><span><strong>{{ $english ? 'Sell or rent out a property.' : 'Vendre ou mettre en location un bien immobilier.' }}</strong></span></label>
                        </div>
                        <p class="register-error-text" data-step-error></p>
                        <div class="register-step-actions"><button class="register-back" type="button"
                                data-back>{{ $english ? 'Back' : 'Retour' }}</button><button class="register-next"
                                type="button" data-next>{{ $english ? 'Continue' : 'Continuer' }} <span
                                    aria-hidden="true">→</span></button></div>
                    </section>

                    <section class="register-step-panel" data-register-step="agent" hidden>
                        <h2>{{ $english ? 'Do you already have a real estate agent representing you?' : 'Avez-vous déjà un agent immobilier qui vous représente ?' }}
                        </h2>
                        <div class="register-choice-grid">
                            <label class="register-choice"><input type="radio" name="representative_choice"
                                    value="existing_agent"
                                    @checked(old('representative_choice') === 'existing_agent')><span><strong>{{ $english ? 'Yes, I already have an agent.' : 'Oui, j’ai déjà un agent immobilier.' }}</strong><small>{{ $english ? 'Search for a verified agent on B-Realty.' : 'Recherchez un agent vérifié sur B-Realty.' }}</small></span></label>
                            <label class="register-choice"><input type="radio" name="representative_choice"
                                    value="invite_agent"
                                    @checked(old('representative_choice') === 'invite_agent')><span><strong>{{ $english ? 'No, my agent is not on the platform yet.' : 'Non, mon agent n’est pas encore sur la plateforme.' }}</strong><small>{{ $english ? 'Invite them with their contact details.' : 'Invitez-le avec ses coordonnées.' }}</small></span></label>
                            <label class="register-choice" style="grid-column:1/-1"><input type="radio"
                                    name="representative_choice" value="platform_match"
                                    @checked(old('representative_choice') === 'platform_match')><span><strong>{{ $english ? 'I would like the platform to suggest an agent.' : 'Je souhaite être accompagné par un agent immobilier proposé par la plateforme.' }}</strong><small>{{ $english ? 'Our administration will review your request.' : 'L’administration prendra connaissance de votre demande.' }}</small></span></label>
                        </div>

                        <div class="register-subform" data-agent-options="existing_agent"
                            @if (old('representative_choice') !== 'existing_agent') hidden @endif>
                            <label
                                class="register-field"><span>{{ $english ? 'Search by name, phone, or professional ID' : 'Rechercher par nom, téléphone ou identifiant professionnel' }}</span><input
                                    class="register-input" type="search" autocomplete="off" data-agent-search
                                    placeholder="{{ $english ? 'Start typing…' : 'Commencez à saisir…' }}"></label>
                            <div class="register-agent-results" data-agent-results></div>
                            <p class="register-agent-selected" data-selected-agent
                                @if (!$selectedAgent) hidden @endif>
                                {{ $selectedAgent ? ($english ? 'Selected agent: ' : 'Agent sélectionné : ') . $selectedAgent->name : '' }}
                            </p>
                        </div>

                        <div class="register-subform" data-agent-options="invite_agent"
                            @if (old('representative_choice') !== 'invite_agent') hidden @endif>
                            <p class="register-note">
                                {{ $english ? 'We will create a unique invitation. If you provide an email, we will send it directly; otherwise, you can share the invitation from your account after registration.' : 'Nous créerons une invitation unique. Si vous indiquez un e-mail, nous l’enverrons directement ; sinon, vous pourrez partager l’invitation depuis votre compte après inscription.' }}
                            </p>
                            <div class="register-field"><label
                                    for="invited_name">{{ $english ? 'Agent name' : 'Nom de l’agent' }}</label><input
                                    class="register-input" id="invited_name" name="invited_name"
                                    value="{{ old('invited_name') }}" maxlength="255"></div>
                            <div class="register-field"><label
                                    for="invited_phone">{{ $english ? 'Agent phone' : 'Téléphone de l’agent' }}</label><input
                                    class="register-input" id="invited_phone" name="invited_phone" type="tel"
                                    value="{{ old('invited_phone') }}" maxlength="30"></div>
                            <div class="register-field"><label
                                    for="invited_email">{{ $english ? 'Agent email (optional)' : 'E-mail de l’agent (facultatif)' }}</label><input
                                    class="register-input" id="invited_email" name="invited_email" type="email"
                                    value="{{ old('invited_email') }}" maxlength="255"></div>
                        </div>
                        <p class="register-error-text" data-step-error></p>
                        <div class="register-step-actions"><button class="register-back" type="button"
                                data-back>{{ $english ? 'Back' : 'Retour' }}</button><button class="register-next"
                                type="button" data-next>{{ $english ? 'Continue' : 'Continuer' }} <span
                                    aria-hidden="true">→</span></button></div>
                    </section>

                    <section class="register-step-panel" data-register-step="profile"
                        @if ($startStep !== 'profile') hidden @endif>
                        <h2>{{ $english ? 'Your personal information' : 'Vos informations personnelles' }}</h2>
                        @if ($invitationCode)
                            <p class="register-note">
                                {{ $english ? 'You arrived with an agent invitation. Use the invited email address or phone number so we can match the request.' : 'Vous avez reçu une invitation d’agent. Utilisez l’adresse e-mail ou le numéro invité pour retrouver la demande.' }}
                            </p>
                        @endif
                        <div class="register-choice-grid">
                            <div class="register-field"><label
                                    for="last_name">{{ $english ? 'Last name' : 'Nom' }}</label><input
                                    class="register-input" id="last_name" name="last_name"
                                    value="{{ old('last_name') }}" autocomplete="family-name" maxlength="100" required>
                            </div>
                            <div class="register-field"><label
                                    for="post_name">{{ $english ? 'Middle name (optional)' : 'Postnom (facultatif)' }}</label><input
                                    class="register-input" id="post_name" name="post_name"
                                    value="{{ old('post_name') }}" maxlength="100"></div>
                            <div class="register-field"><label
                                    for="first_name">{{ $english ? 'First name' : 'Prénom' }}</label><input
                                    class="register-input" id="first_name" name="first_name"
                                    value="{{ old('first_name') }}" autocomplete="given-name" maxlength="100" required>
                            </div>
                            <div class="register-field"><label for="email">E-mail</label><input class="register-input"
                                    id="email" name="email" type="email" value="{{ old('email') }}"
                                    autocomplete="email" maxlength="255" required></div>
                        </div>
                        <div class="register-field"><label
                                for="phone">{{ $english ? 'Phone number' : 'Numéro de téléphone' }}</label><input
                                class="register-input" id="phone" name="phone" type="tel"
                                value="{{ old('phone') }}" autocomplete="tel" maxlength="30" required></div>
                        <div class="register-field" data-agent-professional
                            @if ($oldAccountType !== 'agent') hidden @endif><label
                                for="professional_id">{{ $english ? 'Professional ID (optional)' : 'Identifiant professionnel (facultatif)' }}</label><input
                                class="register-input" id="professional_id" name="professional_id"
                                value="{{ old('professional_id') }}" maxlength="100"></div>
                        <div class="register-choice-grid">
                            <div class="register-field"><label
                                    for="password">{{ $english ? 'Password (8 characters minimum)' : 'Mot de passe (8 caractères minimum)' }}</label><input
                                    class="register-input" id="password" name="password" type="password"
                                    autocomplete="new-password" minlength="8" required></div>
                            <div class="register-field"><label
                                    for="password_confirmation">{{ $english ? 'Confirm password' : 'Confirmer le mot de passe' }}</label><input
                                    class="register-input" id="password_confirmation" name="password_confirmation"
                                    type="password" autocomplete="new-password" minlength="8" required></div>
                        </div>
                        <label class="register-consent"><input type="checkbox" name="privacy_accepted" value="1"
                                @checked(old('privacy_accepted'))
                                required><span>{{ $english ? 'I have read and accept the' : 'J’ai lu et j’accepte la' }} <a
                                    href="{{ route('privacy') }}" target="_blank"
                                    rel="noopener">{{ $english ? 'privacy policy' : 'politique de confidentialité' }}</a>.</span></label>
                        <p class="register-error-text" data-step-error></p>
                        <div class="register-step-actions"><button class="register-back" type="button"
                                data-back>{{ $english ? 'Back' : 'Retour' }}</button><button class="register-submit"
                                type="submit">{{ $english ? 'Create my account' : 'Créer mon compte' }} <span
                                    aria-hidden="true">→</span></button></div>
                    </section>
                </form>
                <p class="register-foot">{{ $english ? 'Already have an account?' : 'Vous avez déjà un compte ?' }} <a
                        href="{{ route('login') }}">{{ $english ? 'Sign in' : 'Se connecter' }}</a></p>
            </div>
        </section>
        <aside class="register-visual">
            <div class="register-visual-inner"><span class="register-visual-label">B-Realty</span>
                <h2>{{ $english ? 'A home for every new beginning' : 'Un chez-vous pour chaque nouveau départ' }}</h2>
                <p>{{ $english ? 'Your property journey, all in one place.' : 'Toutes les étapes de votre projet immobilier, au même endroit.' }}
                </p>
            </div>
        </aside>
    </div>

    <script>
        (function() {
            var form = document.getElementById('register-form');
            if (!form) return;
            var localeEnglish = document.documentElement.lang === 'en';
            var accountType = document.getElementById('account-type');
            var agentId = document.getElementById('selected-agent-id');
            var selectedAgent = document.querySelector('[data-selected-agent]');
            var currentStep = form.dataset.startStep || 'type';
            var timers = new WeakMap();
            var messages = {
                type: form.dataset.noChoice,
                intentions: form.dataset.noIntention,
                agent: form.dataset.noRepresentative
            };
            var allSteps = ['type', 'intentions', 'agent', 'profile'];

            function path() {
                return accountType.value === 'agent' ? ['type', 'profile'] : ['type', 'intentions', 'agent', 'profile'];
            }

            function showStep(name) {
                currentStep = name;
                form.querySelectorAll('[data-register-step]').forEach(function(panel) {
                    panel.hidden = panel.dataset.registerStep !== name;
                });
                var route = path();
                form.closest('.register-content').querySelectorAll('[data-step-indicator]').forEach(function(item) {
                    var key = item.dataset.stepIndicator;
                    var visible = route.includes(key);
                    item.hidden = !visible;
                    item.classList.toggle('is-active', key === name);
                    item.classList.toggle('is-complete', visible && route.indexOf(key) < route.indexOf(name));
                });
                form.querySelectorAll('[data-step-error]').forEach(function(el) {
                    el.textContent = '';
                });
                form.querySelectorAll('[data-agent-professional]').forEach(function(el) {
                    el.hidden = accountType.value !== 'agent';
                });
                form.querySelectorAll('[data-agent-options]').forEach(function(el) {
                    el.hidden = !Array.from(form.querySelectorAll('input[name="representative_choice"]')).some(
                        function(input) {
                            return input.checked && input.value === el.dataset.agentOptions;
                        });
                });
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            }

            function errorFor(step, message) {
                var panel = form.querySelector('[data-register-step="' + step + '"]');
                var output = panel && panel.querySelector('[data-step-error]');
                if (output) output.textContent = message;
            }

            function validate(step) {
                if (step === 'type') {
                    var choice = form.querySelector('input[name="account_type_choice"]:checked');
                    if (!choice) {
                        errorFor(step, messages.type);
                        return false;
                    }
                    accountType.value = choice.value;
                }
                if (step === 'intentions' && !form.querySelector('input[name="client_intentions[]"]:checked')) {
                    errorFor(step, messages.intentions);
                    return false;
                }
                if (step === 'agent') {
                    var representative = form.querySelector('input[name="representative_choice"]:checked');
                    if (!representative) {
                        errorFor(step, messages.agent);
                        return false;
                    }
                    if (representative.value === 'existing_agent' && !agentId.value) {
                        errorFor(step, form.dataset.noAgent);
                        return false;
                    }
                    if (representative.value === 'invite_agent') {
                        var inviteName = form.querySelector('[name="invited_name"]');
                        var invitePhone = form.querySelector('[name="invited_phone"]');
                        if (!inviteName.value.trim() || !invitePhone.value.trim()) {
                            errorFor(step, form.dataset.inviteRequired);
                            return false;
                        }
                    }
                }
                return true;
            }

            function next() {
                if (!validate(currentStep)) return;
                var route = path();
                var index = route.indexOf(currentStep);
                showStep(route[Math.min(index + 1, route.length - 1)]);
            }

            form.querySelectorAll('input[name="account_type_choice"]').forEach(function(radio) {
                radio.addEventListener('change', function() {
                    accountType.value = radio.value;
                    showStep(currentStep);
                });
            });
            form.querySelectorAll('[data-next]').forEach(function(button) {
                button.addEventListener('click', next);
            });
            form.querySelectorAll('[data-back]').forEach(function(button) {
                button.addEventListener('click', function() {
                    var route = path();
                    var index = route.indexOf(currentStep);
                    showStep(route[Math.max(0, index - 1)]);
                });
            });
            form.querySelectorAll('input[name="representative_choice"]').forEach(function(radio) {
                radio.addEventListener('change', function() {
                    agentId.value = '';
                    if (selectedAgent) selectedAgent.hidden = true;
                    showStep('agent');
                });
            });
            form.addEventListener('submit', function(event) {
                if (currentStep !== 'profile' || !validate('profile')) {
                    event.preventDefault();
                    return;
                }
                if (!form.reportValidity()) event.preventDefault();
            });

            var search = form.querySelector('[data-agent-search]');
            var results = form.querySelector('[data-agent-results]');
            if (search && results) search.addEventListener('input', function() {
                clearTimeout(timers.get(search));
                var term = search.value.trim();
                agentId.value = '';
                if (selectedAgent) selectedAgent.hidden = true;
                results.replaceChildren();
                if (term.length < 2) return;
                results.textContent = form.dataset.searching;
                timers.set(search, setTimeout(async function() {
                    try {
                        var url = new URL(form.dataset.searchUrl, window.location.origin);
                        url.searchParams.set('q', term);
                        var response = await fetch(url, {
                            headers: {
                                'Accept': 'application/json'
                            }
                        });
                        var data = await response.json();
                        results.replaceChildren();
                        if (!response.ok || !data.agents.length) {
                            results.textContent = form.dataset.noResults;
                            return;
                        }
                        data.agents.forEach(function(agent) {
                            var button = document.createElement('button');
                            button.type = 'button';
                            button.className = 'register-agent-result';
                            var details = document.createElement('span');
                            var name = document.createElement('strong');
                            name.textContent = agent.name;
                            var meta = document.createElement('small');
                            meta.textContent = [agent.phone, agent.professional_id]
                                .filter(Boolean).join(' · ');
                            details.append(name, meta);
                            button.append(details);
                            button.addEventListener('click', function() {
                                agentId.value = agent.id;
                                if (selectedAgent) {
                                    selectedAgent.textContent = form.dataset
                                        .selected + ' ' + agent.name;
                                    selectedAgent.hidden = false;
                                }
                                results.querySelectorAll('button').forEach(
                                    function(item) {
                                        item.classList.toggle('is-selected',
                                            item === button);
                                    });
                            });
                            results.append(button);
                        });
                    } catch (error) {
                        results.textContent = form.dataset.noResults;
                    }
                }, 250));
            });

            if (accountType.value) {
                var selectedType = form.querySelector('input[name="account_type_choice"][value="' + accountType.value +
                    '"]');
                if (selectedType) selectedType.checked = true;
            }
            showStep(currentStep);
        })();
    </script>
@endsection

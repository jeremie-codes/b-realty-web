@extends('layouts::auth')

@section('title', app()->getLocale() === 'en' ? 'Sign in' : 'Connexion')

@push('styles')
    <style>
        .login-body {
            --login-green: #23644d;
            --login-green-dark: #183f31;
            --login-gold: #e9a629;
            --login-ink: #20251f;
            --login-paper: #faf9f6;
            background: var(--login-paper);
            color: var(--login-ink);
            font-family: 'DM Sans', Arial, sans-serif;
            margin: 0;
            min-height: 100vh;
        }

        .login-page {
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(0, .9fr);
            min-height: 90vh;
        }

        .login-form-side {
            align-items: center;
            background: #fff;
            display: flex;
            justify-content: center;
            padding: 48px clamp(24px, 7vw, 100px);
            position: relative;
        }

        .login-form-content {
            max-width: 440px;
            width: 100%;
        }

        .login-brand {
            margin-bottom: 56px;
        }

        .login-brand img {
            display: block;
            height: auto;
            max-width: 180px;
            width: 100%;
        }

        .login-language {
            border: 1px solid #e6e3dc;
            border-radius: 999px;
            color: var(--login-ink);
            font-size: 12px;
            font-weight: 600;
            padding: 9px 14px;
            display: inline-flex;
            gap: 1px;
            position: absolute;
            right: 32px;
            text-decoration: none;
            top: 28px;
        }

        .login-language:focus-visible,
        .login-brand:focus-visible,
        .login-contact a:focus-visible {
            outline: 3px solid var(--login-gold);
            outline-offset: 3px;
        }

        .login-eyebrow {
            color: var(--login-green);
            font-size: 12px;
            font-weight: 700;
            padding: 4px 8px;
            letter-spacing: .12em;
            text-transform: uppercase;
        }

        .login-title {
            font-size: clamp(32px, 4vw, 44px);
            font-weight: 800;
            letter-spacing: -.04em;
            line-height: 1.12;
            margin: 10px 0 12px;
        }

        .login-description {
            color: #626262;
            font-size: 14px;
            line-height: 1.7;
            margin: 0 0 30px;
        }

        .login-error {
            background: #fff0ee;
            border: 1px solid #f2c8c3;
            border-radius: 12px;
            color: #8c2520;
            font-size: 13px;
            line-height: 1.5;
            margin-bottom: 20px;
            padding: 14px 16px;
        }

        .login-error ul {
            margin: 0;
            padding-left: 18px;
        }

        .login-field {
            margin-bottom: 20px;
        }

        .login-field label {
            color: #303030;
            display: block;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .login-input {
            background: #fff;
            border: 1px solid #e6e3dc;
            border-radius: 10px;
            box-sizing: border-box;
            color: #303030;
            font: 500 14px 'DM Sans', sans-serif;
            height: 50px;
            padding: 0 14px;
            width: 100%;
        }

        .login-input:focus {
            border-color: var(--login-green);
            outline: 2px solid rgba(35, 100, 77, .15);
        }

        .login-field-error {
            color: #8c2520;
            display: block;
            font-size: 12px;
            margin-top: 6px;
        }

        .login-options {
            align-items: center;
            color: #555;
            display: flex;
            font-size: 13px;
            justify-content: space-between;
            margin: 4px 0 24px;
        }

        .login-remember {
            align-items: center;
            cursor: pointer;
            display: inline-flex;
            gap: 9px;
        }

        .login-remember input {
            accent-color: var(--login-green);
            height: 16px;
            margin: 0;
            width: 16px;
        }

        .login-submit {
            align-items: center;
            background: linear-gradient(135deg, var(--login-green), var(--login-green-dark));
            border: 0;
            border-radius: 12px 0 18px 0;
            color: #fff;
            cursor: pointer;
            display: flex;
            font: 700 14px 'DM Sans', sans-serif;
            gap: 10px;
            justify-content: center;
            min-height: 52px;
            width: 100%;
        }

        .login-submit:focus-visible {
            outline: 3px solid var(--login-gold);
            outline-offset: 3px;
        }

        .login-contact {
            color: #666;
            font-size: 13px;
            line-height: 1.6;
            margin: 26px 0 0;
            text-align: center;
        }

        .login-contact a {
            color: var(--login-green);
            font-weight: 600;
            text-decoration: underline;
            text-underline-offset: 3px;
        }

        .login-visual {
            align-items: flex-end;
            background: var(--login-green-dark) center/cover no-repeat;
            background-image: linear-gradient(180deg, rgba(16, 37, 30, .04) 20%, rgba(16, 37, 30, .78) 100%),
                url("{{ asset('assets/images/page-title/page-title-7.jpg') }}");
            color: #fff;
            display: flex;
            min-height: 90vh;
            padding: clamp(32px, 6vw, 80px);
        }

        .login-visual-content {
            max-width: 480px;
        }

        .login-visual-label {
            color: rgba(255, 255, 255, .8);
            font-size: 12px;
            font-weight: 700;
            letter-spacing: .14em;
            text-transform: uppercase;
        }

        .login-visual h2 {
            font-size: clamp(32px, 4vw, 54px);
            color: #FFB347;
            font-weight: 800;
            letter-spacing: -.04em;
            line-height: 1.12;
            margin: 14px 0 12px;
        }

        .login-visual p {
            color: rgba(255, 255, 255, .88);
            font-size: 15px;
            line-height: 1.7;
            margin: 0;
            max-width: 420px;
        }

        @media (max-width: 900px) {
            .login-page {
                grid-template-columns: minmax(0, 1fr) minmax(0, .8fr);
            }

            .login-form-side {
                padding: 48px 32px;
            }

            .login-brand {
                margin-bottom: 40px;
            }
        }

        @media (max-width: 700px) {
            .login-page {
                grid-template-columns: 1fr;
            }

            .login-form-side {
                min-height: 100vh;
                padding: 72px 24px 48px;
            }

            .login-visual {
                display: none;
            }

            .login-brand {
                margin-bottom: 48px;
            }

            .login-language {
                right: 20px;
                top: 20px;
            }
        }
    </style>
@endpush

@section('content')
    @php($locale = app()->getLocale())
    @php($t = fn($en, $fr) => $locale === 'en' ? $en : $fr)

    <div class="login-page">
        <section class="login-form-side" aria-labelledby="login-title">
            <a class="login-language" href="{{ route('login', ['locale' => $locale === 'en' ? 'fr' : 'en']) }}"
                aria-label="{{ $t('Switch to French', 'Passer en anglais') }}">
                {{ $locale === 'en' ? 'FR' : 'EN' }}
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 2 6.18 8.76c-.42.48-.08 1.24.56 1.24h10.52c.63 0 .97-.76.56-1.24z"></path>
                    <path d="M17.26 14H6.74c-.63 0-.97.76-.56 1.24L12 22l5.82-6.76c.42-.48.08-1.24-.56-1.24"></path>
                </svg>
            </a>
            <div class="login-form-content">
                {{-- <a class="login-brand" href="{{ route('home') }}" aria-label="B-Realty">
                    <img src="{{ asset('assets/images/logo/icon.png') }}" alt="B-Realty">
                </a> --}}
                <a class="rh-logo" href="{{ route('home') }}" aria-label="B-Realty">
                    <span class="rh-logo-mark" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none">
                            <circle cx="12" cy="12" r="7.5"/>
                            <path d="M4.8 9h14.4M4.8 15h14.4M12 4.5c2.2 2 3.2 4.5 3.2 7.5s-1 5.5-3.2 7.5c-2.2-2-3.2-4.5-3.2-7.5s1-5.5 3.2-7.5Z"/>
                        </svg>
                    </span>
                    {{-- <img src="{{ asset('assets/images/logo/icons.png') }}" alt="B-Realty" class="rh-logo-img" aria-hidden="true"
                        style="width: 100px; height: auto;"> --}}
                    <span class="rh-logo-word" aria-hidden="true">
                        <span class="rh-logo-prefix">B-</span><span class="rh-logo-accent">Realty</span>
                    </span>
                </a>

                <div class="login-eyebrow">{{ $t('Your B-Realty account', 'Votre compte B-Realty') }}</div>

                <h1 class="login-title" id="login-title">
                    {{ $t('Welcome back', 'Content de vous revoir') }}
                </h1>
                <p class="login-description">
                    {{ $t('Sign in to find your favorites and follow your property projects.', 'Connectez-vous pour retrouver vos favoris et suivre vos projets immobiliers.') }}
                </p>

                <form method="POST" action="{{ route('login.store') }}">
                    @csrf

                    @if ($errors->any())
                        <div class="login-error" role="alert">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="login-field">
                        <label for="email">E-mail</label>
                        <input class="login-input" id="email" name="email" type="email" value="{{ old('email') }}"
                            autocomplete="email" required autofocus
                            aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}">
                        @error('email')
                            <span class="login-field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="login-field">
                        <label for="password">{{ $t('Password', 'Mot de passe') }}</label>
                        <input class="login-input" id="password" name="password" type="password"
                            autocomplete="current-password" required
                            aria-invalid="{{ $errors->has('password') ? 'true' : 'false' }}">
                        @error('password')
                            <span class="login-field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="login-options">
                        <label class="login-remember" for="remember">
                            <input id="remember" type="checkbox" name="remember" value="1"
                                @checked(old('remember'))>
                            {{ $t('Remember me', 'Se souvenir de moi') }}
                        </label>
                    </div>

                    <button class="login-submit" type="submit">
                        {{ $t('Sign in', 'Se connecter') }}
                        <span aria-hidden="true">→</span>
                    </button>
                </form>

                <p class="login-contact">
                    {{ $t('Need an account?', 'Besoin d’un compte ?') }}
                    <a href="mailto:contact@b-realty.com">{{ $t('Contact our team', 'Contactez notre équipe') }}</a>
                </p>
            </div>
        </section>

        <aside class="login-visual">
            <div class="login-visual-content">
                <span class="login-visual-label">B-Realty</span>
                <h2>{{ $t('A home for every new beginning', 'Un chez-vous pour chaque nouveau départ') }}</h2>
                <p>{{ $t('Your property journey, all in one place.', 'Toutes les étapes de votre projet immobilier, au même endroit.') }}
                </p>
            </div>
        </aside>
    </div>
@endsection

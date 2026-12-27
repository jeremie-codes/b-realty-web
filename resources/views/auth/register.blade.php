@extends('layouts::auth')

@section('title', app()->getLocale() === 'en' ? 'Create an account' : 'Créer un compte')

@push('styles')
    <style>
        .register-page{--green:#23644d;--green-dark:#183f31;--gold:#e9a629;display:grid;grid-template-columns:minmax(0,1fr) minmax(0,.9fr);min-height:100vh;background:#faf9f6;color:#20251f;font-family:'DM Sans',Arial,sans-serif}.register-side{display:flex;align-items:center;justify-content:center;padding:64px clamp(24px,7vw,100px);background:#fff}.register-content{width:100%;max-width:460px}.register-lang{display:block;margin:0 0 30px auto;width:max-content;color:#20251f;text-decoration:none;font-size:12px;font-weight:700}.register-content .rh-logo{display:inline-flex;margin-bottom:30px}.register-title{margin:0 0 8px;font-size:clamp(30px,4vw,42px);line-height:1.15;letter-spacing:-.04em}.register-intro{margin:0 0 25px;color:#626262;font-size:14px;line-height:1.65}.register-field{margin-bottom:15px}.register-field label{display:block;margin-bottom:7px;color:#303030;font-size:13px;font-weight:600}.register-input{box-sizing:border-box;width:100%;height:48px;padding:0 13px;border:1px solid #e2e0da;border-radius:10px;background:#fff;color:#303030;font:14px 'DM Sans',sans-serif}.register-input:focus{border-color:var(--green);outline:2px solid #23644d24}.register-error{margin:0 0 18px;padding:12px 15px;border:1px solid #f2c8c3;border-radius:10px;background:#fff0ee;color:#8c2520;font-size:13px}.register-error ul{margin:0;padding-left:18px}.register-field-error{display:block;margin-top:5px;color:#8c2520;font-size:12px}.register-consent{display:flex;align-items:flex-start;gap:9px;margin:19px 0;color:#555;font-size:12px;line-height:1.6}.register-consent input{margin-top:3px;accent-color:var(--green)}.register-consent a,.register-foot a{color:var(--green);font-weight:600;text-decoration:underline;text-underline-offset:3px}.register-submit{display:flex;align-items:center;justify-content:center;gap:10px;width:100%;min-height:52px;border:0;border-radius:12px 0 18px 0;background:linear-gradient(135deg,var(--green),var(--green-dark));color:#fff;font:700 14px 'DM Sans',sans-serif;cursor:pointer}.register-submit:focus-visible,.register-lang:focus-visible,.register-consent a:focus-visible,.register-foot a:focus-visible{outline:3px solid var(--gold);outline-offset:3px}.register-foot{margin:20px 0 0;text-align:center;color:#666;font-size:13px}.register-visual{display:flex;align-items:flex-end;min-height:100vh;padding:clamp(32px,6vw,80px);background:linear-gradient(180deg,#10251e0a 20%,#10251ec7 100%),url("{{ asset('assets/images/page-title/page-title-7.jpg') }}") center/cover no-repeat;color:#fff}.register-visual-inner{max-width:480px}.register-visual-label{font-size:12px;font-weight:700;letter-spacing:.14em;text-transform:uppercase;color:#ffffffcc}.register-visual h2{margin:14px 0 12px;color:#ffb347;font-size:clamp(32px,4vw,54px);line-height:1.12;letter-spacing:-.04em}.register-visual p{max-width:420px;margin:0;color:#ffffffe0;font-size:15px;line-height:1.7}@media(max-width:760px){.register-page{grid-template-columns:1fr}.register-side{min-height:100vh;padding:54px 24px}.register-visual{display:none}}
    </style>
@endpush

@section('content')
    @php($english = app()->getLocale() === 'en')
    <div class="register-page">
        <section class="register-side" aria-labelledby="register-title">
            <div class="register-content">
                <a class="register-lang" href="{{ route('register', ['locale' => $english ? 'fr' : 'en']) }}">{{ $english ? 'FR' : 'EN' }}</a>
                <a class="rh-logo" href="{{ route('home') }}" aria-label="B-Realty">
                    <span class="rh-logo-mark" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="7.5"/><path d="M4.8 9h14.4M4.8 15h14.4M12 4.5c2.2 2 3.2 4.5 3.2 7.5s-1 5.5-3.2 7.5c-2.2-2-3.2-4.5-3.2-7.5s1-5.5 3.2-7.5Z"/></svg></span>
                    <span class="rh-logo-word" aria-hidden="true"><span class="rh-logo-prefix">B-</span><span class="rh-logo-accent">Realty</span></span>
                </a>
                <h1 class="register-title" id="register-title">{{ $english ? 'Create your account' : 'Créer votre compte' }}</h1>
                <p class="register-intro">{{ $english ? 'Join B-Realty to save properties and follow your real estate projects.' : 'Rejoignez B-Realty pour enregistrer des biens et suivre vos projets immobiliers.' }}</p>

                @if ($errors->any())
                    <div class="register-error" role="alert"><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
                @endif

                <form method="POST" action="{{ route('register.store') }}">
                    @csrf
                    <div class="register-field"><label for="name">{{ $english ? 'Full name' : 'Nom complet' }}</label><input class="register-input" id="name" name="name" value="{{ old('name') }}" autocomplete="name" maxlength="255" required autofocus>@error('name')<span class="register-field-error">{{ $message }}</span>@enderror</div>
                    <div class="register-field"><label for="email">E-mail</label><input class="register-input" id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" maxlength="255" required>@error('email')<span class="register-field-error">{{ $message }}</span>@enderror</div>
                    <div class="register-field"><label for="phone">{{ $english ? 'Phone (optional)' : 'Téléphone (facultatif)' }}</label><input class="register-input" id="phone" name="phone" type="tel" value="{{ old('phone') }}" autocomplete="tel" maxlength="30">@error('phone')<span class="register-field-error">{{ $message }}</span>@enderror</div>
                    <div class="register-field"><label for="password">{{ $english ? 'Password (8 characters minimum)' : 'Mot de passe (8 caractères minimum)' }}</label><input class="register-input" id="password" name="password" type="password" autocomplete="new-password" minlength="8" required>@error('password')<span class="register-field-error">{{ $message }}</span>@enderror</div>
                    <div class="register-field"><label for="password_confirmation">{{ $english ? 'Confirm password' : 'Confirmer le mot de passe' }}</label><input class="register-input" id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" minlength="8" required></div>
                    <label class="register-consent"><input type="checkbox" name="privacy_accepted" value="1" @checked(old('privacy_accepted')) required><span>{{ $english ? 'I have read and accept the' : 'J’ai lu et j’accepte la' }} <a href="{{ route('privacy') }}" target="_blank" rel="noopener">{{ $english ? 'privacy policy' : 'politique de confidentialité' }}</a>.</span></label>
                    @error('privacy_accepted')<span class="register-field-error">{{ $message }}</span>@enderror
                    <button class="register-submit" type="submit">{{ $english ? 'Create my account' : 'Créer mon compte' }} <span aria-hidden="true">→</span></button>
                </form>
                <p class="register-foot">{{ $english ? 'Already have an account?' : 'Vous avez déjà un compte ?' }} <a href="{{ route('login') }}">{{ $english ? 'Sign in' : 'Se connecter' }}</a></p>
            </div>
        </section>
        <aside class="register-visual"><div class="register-visual-inner"><span class="register-visual-label">B-Realty</span><h2>{{ $english ? 'A home for every new beginning' : 'Un chez-vous pour chaque nouveau départ' }}</h2><p>{{ $english ? 'Your property journey, all in one place.' : 'Toutes les étapes de votre projet immobilier, au même endroit.' }}</p></div></aside>
    </div>
@endsection

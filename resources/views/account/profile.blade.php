@extends('layouts::app')

@section('title', app()->getLocale() === 'en' ? 'My profile' : 'Mon profil')

@section('content')
    @php($english = app()->getLocale() === 'en')
    <div class="ra-page">
        <header class="ra-page-header">
            <div>
                <span class="ra-eyebrow">{{ $english ? 'Account settings' : 'Paramètres du compte' }}</span>
                <h1 class="ra-page-title">{{ $english ? 'My profile' : 'Mon profil' }}</h1>
                <p class="ra-page-description">
                    {{ $english ? 'Update your personal information and account password.' : 'Modifiez vos informations personnelles et le mot de passe de votre compte.' }}
                </p>
            </div>
        </header>

        @if (session('status'))
            <div class="ra-alert" role="status">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div class="ra-alert ra-alert-error" role="alert">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="ra-content-grid">
            <form method="POST" action="{{ route('account.profile.update') }}" class="ra-surface">
                @csrf
                @method('PUT')
                <h2 class="ra-surface-title">{{ $english ? 'Personal information' : 'Informations personnelles' }}</h2>
                <p class="ra-surface-description" style="margin-bottom:20px">
                    {{ $english ? 'Keep your contact details up to date.' : 'Gardez vos coordonnées à jour.' }}
                </p>

                <div class="ra-form-grid">
                    <div class="ra-form-field">
                        <label for="profile-first-name">{{ $english ? 'First name' : 'Prénom' }}</label>
                        <input id="profile-first-name" name="first_name" value="{{ old('first_name', $user->first_name) }}" class="ra-control" maxlength="100" autocomplete="given-name">
                    </div>
                    <div class="ra-form-field">
                        <label for="profile-post-name">{{ $english ? 'Middle name' : 'Postnom' }}</label>
                        <input id="profile-post-name" name="post_name" value="{{ old('post_name', $user->post_name) }}" class="ra-control" maxlength="100">
                    </div>
                    <div class="ra-form-field">
                        <label for="profile-last-name">{{ $english ? 'Last name' : 'Nom' }}</label>
                        <input id="profile-last-name" name="last_name" value="{{ old('last_name', $user->last_name) }}" class="ra-control" maxlength="100" autocomplete="family-name">
                    </div>
                    <div class="ra-form-field ra-form-field-full">
                        <label for="profile-name">{{ $english ? 'Display name' : 'Nom affiché' }} <span style="color:#dc2626" aria-hidden="true">*</span></label>
                        <input id="profile-name" name="name" value="{{ old('name', $user->name) }}"
                            class="ra-control" required maxlength="255" autocomplete="name">
                    </div>
                    <div class="ra-form-field">
                        <label for="profile-email">E-mail <span style="color:#dc2626" aria-hidden="true">*</span></label>
                        <input id="profile-email" type="email" name="email"
                            value="{{ old('email', $user->email) }}" class="ra-control" required autocomplete="email">
                    </div>
                    <div class="ra-form-field">
                        <label for="profile-phone">{{ $english ? 'Phone' : 'Téléphone' }}</label>
                        <input id="profile-phone" type="tel" name="phone"
                            value="{{ old('phone', $user->phone) }}" class="ra-control" autocomplete="tel">
                    </div>
                    <div class="ra-form-field">
                        <label for="profile-role">{{ $english ? 'Account type' : 'Type de compte' }}</label>
                        <input id="profile-role" class="ra-control" value="{{ ucfirst($user->role) }}" disabled>
                    </div>
                    <div class="ra-form-field">
                        <label for="profile-language">{{ $english ? 'Preferred language' : 'Langue préférée' }} <span style="color:#dc2626" aria-hidden="true">*</span></label>
                        <select id="profile-language" name="language" class="ra-control" required>
                            <option value="fr" @selected(old('language', $user->language) === 'fr')>Français</option>
                            <option value="en" @selected(old('language', $user->language) === 'en')>English</option>
                        </select>
                    </div>
                    @if ($user->role === 'agent')
                        <div class="ra-form-field ra-form-field-full">
                            <label for="profile-professional-id">{{ $english ? 'Professional ID' : 'Identifiant professionnel' }}</label>
                            <input id="profile-professional-id" name="professional_id" value="{{ old('professional_id', $user->professional_id) }}" class="ra-control" maxlength="100">
                            <small>{{ $english ? 'Your profile remains unavailable for professional actions until the administration verifies it.' : 'Votre profil reste bloqué pour les actions professionnelles jusqu’à sa vérification par l’administration.' }}</small>
                        </div>
                    @endif
                    <div class="ra-form-field ra-form-field-full ra-actions">
                        <button class="ra-button" type="submit">
                            {{ $english ? 'Save changes' : 'Enregistrer les changements' }}
                        </button>
                    </div>
                </div>
            </form>

            <form method="POST" action="{{ route('account.password.update') }}" class="ra-surface">
                @csrf
                @method('PUT')
                <h2 class="ra-surface-title">{{ $english ? 'Change password' : 'Changer le mot de passe' }}</h2>
                <p class="ra-surface-description" style="margin-bottom:20px">
                    {{ $english ? 'Choose a strong password you do not use elsewhere.' : 'Choisissez un mot de passe robuste et unique.' }}
                </p>

                <div class="ra-form-field" style="margin-bottom:16px">
                    <label for="current-password">{{ $english ? 'Current password' : 'Mot de passe actuel' }} <span style="color:#dc2626" aria-hidden="true">*</span></label>
                    <input id="current-password" type="password" name="current_password" class="ra-control"
                        required autocomplete="current-password">
                </div>
                <div class="ra-form-field" style="margin-bottom:16px">
                    <label for="new-password">{{ $english ? 'New password' : 'Nouveau mot de passe' }} <span style="color:#dc2626" aria-hidden="true">*</span></label>
                    <input id="new-password" type="password" name="password" class="ra-control"
                        required minlength="8" autocomplete="new-password">
                </div>
                <div class="ra-form-field" style="margin-bottom:22px">
                    <label for="confirm-password">{{ $english ? 'Confirm new password' : 'Confirmer le nouveau mot de passe' }} <span style="color:#dc2626" aria-hidden="true">*</span></label>
                    <input id="confirm-password" type="password" name="password_confirmation" class="ra-control"
                        required minlength="8" autocomplete="new-password">
                </div>
                <button class="ra-button ra-button-secondary" type="submit">
                    {{ $english ? 'Update password' : 'Mettre à jour le mot de passe' }}
                </button>
            </form>
        </div>
    </div>
@endsection
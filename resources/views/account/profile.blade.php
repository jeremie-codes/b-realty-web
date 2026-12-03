@extends('layouts::app')

@section('title', app()->getLocale() === 'en' ? 'My profile' : 'Mon profil')

@section('body')
@php($english = app()->getLocale() === 'en')
<div class="main-content-inner">
    <div class="wrapper-content row">
        <div class="col-12">
            <section class="pt-4 flat-section">
                <div class="px-3 container-fluid px-lg-4">
                    <div class="mb-4"><span class="text-subtitle text-primary">{{ $english ? 'Account settings' :
                            'Paramètres du
                            compte' }}</span>
                        <h1 class="mt-2 mb-0 h3">{{ $english ? 'My profile' : 'Mon profil' }}</h1>
                    </div>
                    @if(session('status'))<div class="alert alert-success">{{ session('status') }}</div>@endif
                    @if($errors->any())<div class="alert alert-danger">
                        <ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                    </div>@endif
                    <div class="row g-4">
                        <div class="col-12 col-xl-7">
                            <form method="POST" action="{{ route('account.profile.update') }}"
                                class="bg-white border widget-box-2">
                                @csrf @method('PUT')
                                <h2 class="mb-4 h5">{{ $english ? 'Personal information' : 'Informations personnelles'
                                    }}</h2>
                                <div class="row g-3">
                                    <div class="col-12">
                                        <label class="form-label" for="profile-name">{{ $english ? 'Full name' : 'Nom
                                            complet' }}</label>
                                        <input id="profile-name" name="name" value="{{ old('name', $user->name) }}"
                                            class="form-control" required maxlength="255">
                                    </div>
                                    <div class="col-12 col-md-6">
                                        <label class="form-label" for="profile-email">E-mail</label>
                                        <input id="profile-email" type="email" name="email"
                                            value="{{ old('email', $user->email) }}" class="form-control" required>
                                    </div>
                                    <div class="col-12 col-md-6">
                                        <label class="form-label" for="profile-phone">{{ $english ? 'Phone' :
                                            'Téléphone' }}</label>
                                        <input id="profile-phone" type="tel" name="phone"
                                            value="{{ old('phone', $user->phone) }}" class="form-control"
                                            autocomplete="tel">
                                    </div>
                                    <div class="col-12 col-md-6">
                                        <label class="form-label" for="profile-role">{{ $english ? 'Account type' :
                                            'Type de compte' }}</label>
                                        <input id="profile-role" class="form-control" value="{{ ucfirst($user->role) }}"
                                            disabled>
                                    </div>
                                    <div class="col-12 col-md-6">
                                        <label class="form-label" for="profile-language">{{ $english ? 'Preferred
                                            language' : 'Langue préférée' }}</label>
                                        <select id="profile-language" name="language" class="p-3 form-select">
                                            <option value="fr" @selected(old('language', $user->language) ===
                                                'fr')>Français</option>
                                            <option value="en" @selected(old('language', $user->language) ===
                                                'en')>English</option>
                                        </select>
                                    </div>
                                </div>

                                <button class="mt-5 tf-btn primary" type="submit">
                                    {{ $english ? 'Save changes' : 'Enregistrer les changements' }}
                                </button>
                            </form>

                            {{-- <div class="mt-5 widget-box-2">
                                <h2 class="h6">
                                    {{ $english ? 'Account status' : 'État du compte' }}
                                </h2>

                                <span class="flag-tag {{ $user->status === 'active' ? 'primary' : 'style-1' }}">
                                    {{ $user->status === 'active' ? ($english ? 'Active' : 'Actif') :
                                    ucfirst($user->status) }}
                                </span>
                            </div> --}}
                        </div>

                        <div class="col-12 col-xl-5">
                            <form method="POST" action="{{ route('account.password.update') }}"
                                class="bg-white border widget-box-2">
                                @csrf @method('PUT')
                                <h2 class="mb-4 h5">{{ $english ? 'Change password' : 'Changer le mot de passe' }}</h2>
                                <div class="mb-3">
                                    <label class="form-label" for="current-password">{{ $english ? 'Current password' :
                                        'Mot de passe actuel' }}</label>
                                    <input id="current-password" type="password" name="current_password"
                                        class="form-control" required autocomplete="current-password">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label" for="new-password">{{ $english ? 'New password' : 'Nouveau
                                        mot de passe' }}</label>
                                    <input id="new-password" type="password" name="password" class="form-control"
                                        required minlength="8" autocomplete="new-password">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label" for="confirm-password">{{ $english ? 'Confirm new
                                        password' : 'Confirmer le nouveau mot de passe' }}</label>
                                    <input id="confirm-password" type="password" name="password_confirmation"
                                        class="form-control" required minlength="8" autocomplete="new-password">
                                </div>
                                <button class="mt-5 tf-btn btn-line" type="submit">{{ $english ? 'Update password' :
                                    'Mettre à jour le mot de passe' }}</button>
                            </form>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>
</div>
@endsection

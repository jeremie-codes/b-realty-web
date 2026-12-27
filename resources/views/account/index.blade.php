@extends('layouts::app')

@section('title', app()->getLocale() === 'en' ? 'My dashboard' : 'Mon espace')

@section('content')
    @php($english = app()->getLocale() === 'en')
    <div class="ra-page">
        <header class="ra-page-header">
            <div>
                <span class="ra-eyebrow">{{ $english ? 'Welcome back' : 'Bon retour' }}</span>
                <h1 class="ra-page-title">{{ $user->name }}</h1>
                <p class="ra-page-description">
                    {{ $english ? 'Here is an overview of your property activity.' : 'Retrouvez ici un aperçu de votre activité immobilière.' }}
                </p>
            </div>
            <a class="ra-button ra-button-secondary" href="{{ route('account.profile') }}">
                {{ $english ? 'Manage my profile' : 'Gérer mon profil' }}
            </a>
        </header>

        @if (session('status'))
            <div class="ra -alert" role="status">{{ session('status') }}</div>
        @endif

        @if ($user->role === 'agent' && ! $user->isVerifiedAgent())
            <div class="ra-alert" role="status">
                {{ $english
                    ? ($user->agent_verification_status === 'rejected' ? 'Your agent profile needs updates before it can be verified. Please contact the administration.' : 'Your account is active. Your agent profile is awaiting administrative verification; professional features will become available after approval.')
                    : ($user->agent_verification_status === 'rejected' ? 'Votre profil agent doit être complété avant sa validation. Veuillez contacter l’administration.' : 'Votre compte est actif. Votre profil agent attend la vérification de l’administration ; les fonctions professionnelles seront disponibles après validation.') }}
            </div>
        @endif

        <section class="ra-stats" aria-label="{{ $english ? 'Account overview' : 'Aperçu du compte' }}">
            @foreach ([
                [$english ? 'My properties' : 'Mes biens', $propertyCount, '⌂'],
                [$english ? 'Pending visits' : 'Visites en attente', $pendingVisits, '◷'],
                [$english ? 'Favorites' : 'Favoris', $favoriteCount, '♡'],
                [$english ? 'Financing requests' : 'Demandes de financement', $financingCount, '↗'],
            ] as [$label, $number, $icon])
                <article class="ra-stat">
                    <div>
                        <div class="ra-stat-label">{{ $label }}</div>
                        <p class="ra-stat-value">{{ number_format($number) }}</p>
                    </div>
                    <span class="ra-stat-icon" aria-hidden="true">{{ $icon }}</span>
                </article>
            @endforeach
        </section>

        <section class="ra-surface">
            <div class="ra-page-header">
                <div>
                    <h2 class="ra-surface-title">{{ $english ? 'Recent properties' : 'Biens récents' }}</h2>
                    <p class="ra-surface-description">
                        {{ $english ? 'Properties assigned to or owned by your account.' : 'Biens liés à votre compte.' }}
                    </p>
                </div>
                <a class="ra-button ra-button-secondary" href="{{ route('properties.index') }}">
                    {{ $english ? 'Browse properties' : 'Voir les biens' }}
                </a>
            </div>

            @if ($recentProperties->isNotEmpty())
                <div class="ra-property-grid ra-dashboard-properties">
                    @foreach ($recentProperties as $property)
                        @include('properties._card', ['property' => $property, 'showDescription' => true])
                    @endforeach
                </div>
                @if ($recentProperties->hasPages())
                    <div class="ra-pagination">{{ $recentProperties->links() }}</div>
                @endif
            @else
                <div class="ra-empty">
                    <h3 class="ra-surface-title">
                        {{ $english ? 'No property is linked to your account yet.' : 'Aucun bien n’est encore lié à votre compte.' }}
                    </h3>
                    <p class="ra-surface-description">
                        {{ $english ? 'Explore available properties and save the ones you like.' : 'Parcourez les biens disponibles et enregistrez ceux qui vous intéressent.' }}
                    </p>
                    <a href="{{ route('properties.index') }}" class="ra-button" style="margin-top:16px">
                        {{ $english ? 'Explore properties' : 'Découvrir les biens' }}
                    </a>
                </div>
            @endif
        </section>
    </div>
@endsection

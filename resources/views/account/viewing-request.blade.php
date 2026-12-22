@extends('layouts::app')

@section('title', app()->getLocale() === 'en' ? 'Viewing request details' : 'Détails de la demande')

@section('content')
    @php($english = app()->getLocale() === 'en')
    <div class="ra-page">
        <header class="ra-page-header">
            <div>
                <span class="ra-eyebrow">{{ $english ? 'Viewing request' : 'Demande de visite' }}</span>
                <h1 class="ra-page-title">{{ $viewingRequest->property->title }}</h1>
            </div>
            <a class="ra-button ra-button-secondary" href="{{ route('account.viewing-requests.index') }}">
                {{ $english ? 'Back to requests' : 'Retour aux demandes' }}
            </a>
        </header>

        <section class="ra-surface">
            <div class="ra-content-grid">
                <article>
                    <h2 class="ra-surface-title">{{ $english ? 'Client' : 'Client' }}</h2>
                    <p><strong>{{ $viewingRequest->client->name }}</strong></p>
                    @if ($viewingRequest->client->phone)
                        <p>{{ $english ? 'Phone' : 'Téléphone' }} :
                            <a href="tel:{{ $viewingRequest->client->phone }}">{{ $viewingRequest->client->phone }}</a>
                        </p>
                    @endif
                    <p>{{ $english ? 'Email' : 'Adresse e-mail' }} :
                        <a href="mailto:{{ $viewingRequest->client->email }}">{{ $viewingRequest->client->email }}</a>
                    </p>
                </article>
                <article>
                    <h2 class="ra-surface-title">{{ $english ? 'Visit details' : 'Détails de la visite' }}</h2>
                    <p>{{ $english ? 'Requested date' : 'Date souhaitée' }} :
                        <strong>{{ $viewingRequest->preferred_at?->format($english ? 'M j, Y H:i' : 'd/m/Y H:i') }}</strong>
                    </p>
                    @php($statusLabels = $english
                        ? ['pending' => 'Pending', 'confirmed' => 'Confirmed', 'declined' => 'Declined', 'cancelled' => 'Cancelled']
                        : ['pending' => 'En attente', 'confirmed' => 'Confirmée', 'declined' => 'Refusée', 'cancelled' => 'Annulée'])
                    <p>{{ $english ? 'Status' : 'Statut' }} :
                        <span class="ra-status {{ $viewingRequest->status === 'pending' ? 'is-pending' : '' }} is-{{ $viewingRequest->status }}">
                            {{ $statusLabels[$viewingRequest->status] ?? ucfirst($viewingRequest->status) }}
                        </span>
                    </p>
                    @if ($viewingRequest->message)
                        <p><strong>{{ $english ? 'Client message' : 'Message du client' }}</strong></p>
                        <p>{{ $viewingRequest->message }}</p>
                    @endif
                    @if ($viewingRequest->agent_response)
                        <p><strong>{{ $english ? 'Your response' : 'Votre réponse' }}</strong></p>
                        <p>{{ $viewingRequest->agent_response }}</p>
                    @endif
                </article>
            </div>
        </section>
    </div>
@endsection

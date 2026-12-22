@extends('layouts::app')

@section('title', app()->getLocale() === 'en' ? 'Viewing requests' : 'Demandes de visite')

@section('content')
    @php($english = app()->getLocale() === 'en')
    <div class="ra-page">
        <header class="ra-page-header">
            <div>
                <span class="ra-eyebrow">{{ $english ? 'Agent activity' : 'Activité agent' }}</span>
                <h1 class="ra-page-title">{{ $english ? 'Viewing requests' : 'Demandes de visite' }}</h1>
                <p class="ra-page-description">{{ $english ? 'Requests linked to properties assigned to you.' : 'Demandes liées aux biens qui vous sont attribués.' }}</p>
            </div>
        </header>

        <section class="ra-surface">
            <div class="ra-table-wrap">
                <table class="ra-table ra-listing-table">
                    <thead>
                        <tr>
                            <th>{{ $english ? 'Client' : 'Client' }}</th>
                            <th>{{ $english ? 'Property' : 'Bien immobilier' }}</th>
                            <th>{{ $english ? 'Requested date' : 'Date souhaitée' }}</th>
                            <th>{{ $english ? 'Status' : 'Statut' }}</th>
                            <th>{{ $english ? 'Details' : 'Détails' }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($requests as $request)
                            <tr>
                                <td>
                                    <strong>{{ $request->client->name }}</strong>
                                    <div class="ra-property-meta">{{ $request->client->phone ?: '—' }}</div>
                                </td>
                                <td>{{ $request->property->title }}</td>
                                <td>{{ $request->preferred_at?->format($english ? 'M j, Y H:i' : 'd/m/Y H:i') }}</td>
                                @php($statusLabels = $english
                                    ? ['pending' => 'Pending', 'confirmed' => 'Confirmed', 'declined' => 'Declined', 'cancelled' => 'Cancelled']
                                    : ['pending' => 'En attente', 'confirmed' => 'Confirmée', 'declined' => 'Refusée', 'cancelled' => 'Annulée'])
                                <td>
                                    <span class="ra-status {{ $request->status === 'pending' ? 'is-pending' : '' }} is-{{ $request->status }}">
                                        {{ $statusLabels[$request->status] ?? ucfirst($request->status) }}
                                    </span>
                                </td>
                                <td>
                                    <a class="ra-button ra-button-secondary" href="{{ route('account.viewing-requests.show', $request) }}">
                                        {{ $english ? 'View' : 'Consulter' }}
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5"><div class="ra-empty">{{ $english ? 'No viewing request is linked to your account.' : 'Aucune demande de visite n’est liée à votre compte.' }}</div></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($requests->hasPages())
                <div class="ra-pagination">{{ $requests->links() }}</div>
            @endif
        </section>
    </div>
@endsection

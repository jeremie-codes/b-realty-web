@extends('layouts::app')

@section('title', app()->getLocale() === 'en' ? 'Agent representation' : 'Accompagnement immobilier')

@section('content')
    @php
        $english = app()->getLocale() === 'en';
    @endphp
    <div class="ra-page">
        <header class="ra-page-header"><div><span class="ra-eyebrow">{{ $agentView ? ($english ? 'Agent workspace' : 'Espace agent') : ($english ? 'My account' : 'Mon compte') }}</span><h1 class="ra-page-title">{{ $agentView ? ($english ? 'Representation requests' : 'Demandes de rattachement') : ($english ? 'Agent support' : 'Mon accompagnement') }}</h1><p class="ra-page-description">{{ $agentView ? ($english ? 'Review requests from clients who selected or invited you.' : 'Consultez les demandes des clients qui vous ont choisi ou invité.') : ($english ? 'Follow your agent connection request.' : 'Suivez votre demande de mise en relation avec un agent.') }}</p></div></header>

        @if (session('status'))<div class="ra-alert" role="status">{{ session('status') }}</div>@endif

        <section class="ra-surface">
            @forelse ($requests as $representationRequest)
                @php
                    $statusLabels = $english
                        ? ['pending_agent' => 'Waiting for agent', 'pending_invitation' => 'Invitation sent', 'pending_assignment' => 'Waiting for platform assignment', 'active' => 'Active', 'declined' => 'Declined']
                        : ['pending_agent' => 'En attente de l’agent', 'pending_invitation' => 'Invitation envoyée', 'pending_assignment' => 'En attente d’une attribution', 'active' => 'Actif', 'declined' => 'Refusé'];
                @endphp
                <article style="padding:20px 0;border-bottom:1px solid #e5e9e7">
                    <div class="ra-page-header" style="margin:0">
                        <div>
                            <h2 class="ra-surface-title">{{ $agentView ? ($representationRequest->client?->name ?? $representationRequest->client_name) : ($representationRequest->agent?->name ?? $representationRequest->invited_name ?? ($english ? 'Agent to be assigned' : 'Agent à attribuer')) }}</h2>
                            <p class="ra-surface-description">{{ $agentView ? $representationRequest->client_email : ($representationRequest->agent?->email ?? $representationRequest->invited_email ?? '') }}</p>
                            <p class="ra-surface-description">{{ $english ? 'Request type' : 'Type de demande' }}: {{ str_replace('_', ' ', $representationRequest->request_type) }} · {{ $representationRequest->created_at->format('d/m/Y') }}</p>
                            <span class="ra-status {{ $representationRequest->status === 'active' ? 'is-active' : ($representationRequest->status === 'declined' ? 'is-declined' : 'is-pending') }}">{{ $statusLabels[$representationRequest->status] ?? $representationRequest->status }}</span>
                            @if (! $agentView && $representationRequest->request_type === 'invitation' && $representationRequest->status === 'pending_invitation' && $representationRequest->invite_code)
                                <p class="ra-surface-description" style="margin-top:12px">{{ $english ? 'Share this invitation link with your agent:' : 'Partagez ce lien d’invitation avec votre agent :' }}</p>
                                <input class="ra-control" readonly value="{{ route('register', ['locale' => app()->getLocale(), 'invitation' => $representationRequest->invite_code]) }}" aria-label="{{ $english ? 'Agent invitation link' : 'Lien d’invitation de l’agent' }}">
                            @endif
                        </div>
                        @if ($agentView && ! $canRespond && $representationRequest->status === 'pending_agent')
                            <p class="ra-page-description">{{ $english ? 'You can respond after the administration verifies your agent profile.' : 'Vous pourrez répondre après la vérification de votre profil par l’administration.' }}</p>
                        @endif
                        @if ($canRespond && $representationRequest->status === 'pending_agent')
                            <div style="display:flex;gap:8px;flex-wrap:wrap">
                                <form method="POST" action="{{ route('account.agent-representation.respond', $representationRequest) }}">@csrf<button class="ra-button" name="decision" value="accept" type="submit">{{ $english ? 'Accept' : 'Accepter' }}</button></form>
                                <form method="POST" action="{{ route('account.agent-representation.respond', $representationRequest) }}">@csrf<button class="ra-button ra-button-secondary" name="decision" value="decline" type="submit">{{ $english ? 'Decline' : 'Refuser' }}</button></form>
                            </div>
                        @endif
                    </div>
                </article>
            @empty
                <div class="ra-empty"><h2 class="ra-surface-title">{{ $english ? 'No representation requests yet.' : 'Aucune demande de rattachement pour le moment.' }}</h2></div>
            @endforelse
            @if ($requests->hasPages())<div class="ra-pagination">{{ $requests->links() }}</div>@endif
        </section>
    </div>
@endsection

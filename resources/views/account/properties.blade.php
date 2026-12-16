@extends('layouts::app')

@section('title', app()->getLocale() === 'en' ? 'My properties' : 'Mes biens')

@section('content')
    @php($english = app()->getLocale() === 'en')
    <div class="ra-page">
        <header class="ra-page-header">
            <div>
                <span class="ra-eyebrow">{{ $english ? 'Property management' : 'Gestion immobilière' }}</span>
                <h1 class="ra-page-title">{{ $english ? 'My properties' : 'Mes biens' }}</h1>
                <p class="ra-page-description">
                    {{ $english ? 'Manage your listings, update their details or publication status.' : 'Gérez vos annonces, modifiez leurs informations ou leur statut de publication.' }}
                </p>
            </div>
            <a class="ra-button" href="{{ route('account.properties.create') }}">
                {{ $english ? 'Add a property' : 'Ajouter un bien' }}
            </a>
        </header>

        @if (session('status'))
            <div class="ra-alert" role="status">{{ session('status') }}</div>
        @endif

        <section class="ra-surface">
            <form method="GET" action="{{ route('account.properties.index') }}" class="ra-filters">
                <div class="ra-form-field">
                    <label for="property-status">{{ $english ? 'Publication status' : 'Statut de publication' }}</label>
                    <select id="property-status" name="status" class="ra-control">
                        <option value="">{{ $english ? 'All statuses' : 'Tous les statuts' }}</option>
                        <option value="published" @selected(request('status') === 'published')>{{ $english ? 'Published' : 'Publié' }}</option>
                        <option value="draft" @selected(request('status') === 'draft')>{{ $english ? 'Draft' : 'Brouillon' }}</option>
                    </select>
                </div>
                <div class="ra-form-field ra-filter-search">
                    <label for="property-search">{{ $english ? 'Search' : 'Rechercher' }}</label>
                    <input id="property-search" type="search" name="search" class="ra-control"
                        value="{{ request('search') }}"
                        placeholder="{{ $english ? 'Search by title or city' : 'Rechercher par titre ou ville' }}">
                </div>
                <button type="submit" class="ra-button">{{ $english ? 'Apply filters' : 'Filtrer' }}</button>
                @if (request()->filled('search') || request()->filled('status'))
                    <a class="ra-button ra-button-secondary" href="{{ route('account.properties.index') }}">
                        {{ $english ? 'Clear' : 'Effacer' }}
                    </a>
                @endif
            </form>

            <div class="ra-table-heading">
                <h2 class="ra-surface-title">{{ $english ? 'Your listings' : 'Vos annonces' }}</h2>
                <span class="ra-surface-description">{{ $properties->total() }} {{ $english ? 'property(ies)' : 'bien(s)' }}</span>
            </div>

            <div class="ra-table-wrap">
                <table class="ra-table ra-listing-table">
                    <thead>
                        <tr>
                            <th>{{ $english ? 'Property' : 'Bien immobilier' }}</th>
                            <th>{{ $english ? 'Status' : 'Statut' }}</th>
                            <th>{{ $english ? 'Actions' : 'Actions' }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($properties as $property)
                            @php($image = $property->getFirstMediaUrl('images') ?: asset('assets/images/home/house-7.jpg'))
                            <tr>
                                <td>
                                    <div class="ra-table-property">
                                        <img src="{{ $image }}" alt="{{ $property->title }}" loading="lazy">
                                        <div>
                                            @if ($property->published)
                                                <a href="{{ route('properties.show', $property) }}">{{ $property->title }}</a>
                                            @else
                                                <strong>{{ $property->title }}</strong>
                                            @endif
                                            <div class="ra-property-meta">
                                                {{ $property->city }} · {{ $property->created_at->format($english ? 'M j, Y' : 'd/m/Y') }}
                                            </div>
                                            <div class="ra-property-meta">
                                                {{ $property->currency }} {{ number_format((float) $property->price, 0, ',', ' ') }}
                                                · {{ $property->listing_type === 'rent' ? ($english ? 'For rent' : 'À louer') : ($english ? 'For sale' : 'À vendre') }}
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="ra-status {{ $property->published ? '' : 'is-draft' }}">
                                        {{ $property->published ? ($english ? 'Published' : 'Publié') : ($english ? 'Draft' : 'Brouillon') }}
                                    </span>
                                </td>
                                <td>
                                    <div class="ra-table-actions">
                                        <a class="ra-button ra-button-secondary"
                                            href="{{ route('account.properties.edit', $property) }}">
                                            {{ $english ? 'Edit' : 'Modifier' }}
                                        </a>
                                        @if ($property->published)
                                            <form method="POST" action="{{ route('account.properties.destroy', $property) }}"
                                                onsubmit="return confirm('{{ $english ? 'Unpublish this property?' : 'Retirer ce bien de la publication ?' }}')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="ra-remove-button" type="submit">
                                                    {{ $english ? 'Unpublish' : 'Dépublier' }}
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3">
                                    <div class="ra-empty">
                                        <p>{{ $english ? 'No properties match your search.' : 'Aucun bien ne correspond à votre recherche.' }}</p>
                                        <a class="ra-button" href="{{ route('account.properties.create') }}">
                                            {{ $english ? 'Add your first property' : 'Ajouter votre premier bien' }}
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($properties->hasPages())
                @php($firstPage = max(1, $properties->currentPage() - 2))
                @php($lastPage = min($properties->lastPage(), $properties->currentPage() + 2))
                <nav class="ra-pagination" aria-label="{{ $english ? 'Pagination' : 'Pagination' }}">
                    @if ($properties->previousPageUrl())
                        <a class="ra-page-link" href="{{ $properties->previousPageUrl() }}" rel="prev"
                            aria-label="{{ $english ? 'Previous page' : 'Page précédente' }}">←</a>
                    @endif
                    @if ($firstPage > 1)
                        <a class="ra-page-link" href="{{ $properties->url(1) }}">1</a>
                        @if ($firstPage > 2)
                            <span class="ra-page-ellipsis">…</span>
                        @endif
                    @endif
                    @foreach ($properties->getUrlRange($firstPage, $lastPage) as $page => $url)
                        <a class="ra-page-link {{ $page === $properties->currentPage() ? 'is-active' : '' }}"
                            href="{{ $url }}" @if ($page === $properties->currentPage()) aria-current="page" @endif>
                            {{ $page }}
                        </a>
                    @endforeach
                    @if ($lastPage < $properties->lastPage())
                        @if ($lastPage < $properties->lastPage() - 1)
                            <span class="ra-page-ellipsis">…</span>
                        @endif
                        <a class="ra-page-link" href="{{ $properties->url($properties->lastPage()) }}">{{ $properties->lastPage() }}</a>
                    @endif
                    @if ($properties->nextPageUrl())
                        <a class="ra-page-link" href="{{ $properties->nextPageUrl() }}" rel="next"
                            aria-label="{{ $english ? 'Next page' : 'Page suivante' }}">→</a>
                    @endif
                </nav>
            @endif
        </section>
    </div>
@endsection

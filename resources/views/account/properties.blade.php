@extends('layouts::app')

@section('title', app()->getLocale() === 'en' ? 'My Properties' : 'Mes biens')

@section('body')
@php($english = app()->getLocale() === 'en')
<div class="main-content-inner wrap-dashboard-content">

    @if(session('status'))
        <div class="alert alert-success" role="status">{{ session('status') }}</div>
    @endif

    <form method="GET" action="{{ route('account.properties.index') }}" class="row mb-20">
        <div class="col-md-3">
            <fieldset class="box-fieldset">
                <label for="property-status">{{ $english ? 'Post Status' : 'Statut' }}:</label>
                <select id="property-status" name="status" class="select_js">
                    <option value="">{{ $english ? 'All statuses' : 'Tous les statuts' }}</option>
                    <option value="published" @selected(request('status') === 'published')>{{ $english ? 'Published' : 'Publié' }}</option>
                    <option value="draft" @selected(request('status') === 'draft')>{{ $english ? 'Draft' : 'Brouillon' }}</option>
                </select>
            </fieldset>
        </div>
        <div class="col-md-6">
            <fieldset class="box-fieldset">
                <label for="property-search">{{ $english ? 'Search' : 'Rechercher' }}:</label>
                <input id="property-search" type="search" name="search" class="form-control"
                    value="{{ request('search') }}"
                    placeholder="{{ $english ? 'Search by title or city' : 'Rechercher par titre ou ville' }}">
            </fieldset>
        </div>
        <div class="col-md-3 d-flex justify-content-center align-items-end">
            <button type="submit" class="tf-btn primary">{{ $english ? 'Filter' : 'Filtrer' }}</button>
        </div>
    </form>

    <div class="widget-box-2 wd-listing border ">
        <div class="d-flex flex-wrap gap-3 justify-content-between align-items-center">
            <h5 class="title">{{ $english ? 'My Properties' : 'Mes biens' }}</h5>
            <a class="tf-btn " href="{{ route('account.properties.create') }}">
                {{ $english ? 'Add a property' : 'Ajouter un bien' }}
            </a>
        </div>

        <div class="wrap-table">
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>{{ $english ? 'Listing' : 'Bien' }}</th>
                            <th>{{ $english ? 'Status' : 'Statut' }}</th>
                            <th>{{ $english ? 'Actions' : 'Actions' }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($properties as $property)
                            <tr>
                                <td>
                                    <div class="listing-box">
                                        <div class="images">
                                            @php($image = $property->getFirstMediaUrl('images') ?: asset('assets/images/home/house-7.jpg'))
                                            <img src="{{ $image }}" alt="{{ $property->title }}" loading="lazy">
                                        </div>
                                        <div class="content">
                                            <div class="title">
                                                @if($property->published)
                                                    <a href="{{ route('properties.show', $property) }}" class="link">{{ $property->title }}</a>
                                                @else
                                                    <span class="link">{{ $property->title }}</span>
                                                @endif
                                            </div>
                                            <div class="text-date">
                                                {{ $property->city }} · {{ $property->created_at->format($english ? 'M j, Y' : 'd/m/Y') }}
                                            </div>
                                            <div class="text-btn text-primary">
                                                {{ $property->currency }} {{ number_format((float) $property->price, 0, ',', ' ') }}
                                                · {{ $property->listing_type === 'rent' ? ($english ? 'For rent' : 'À louer') : ($english ? 'For sale' : 'À vendre') }}
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="status-wrap">
                                        <span class="btn-status {{ $property->published ? '' : 'pending' }}">
                                            {{ $property->published ? ($english ? 'Published' : 'Publié') : ($english ? 'Draft' : 'Brouillon') }}
                                        </span>
                                    </div>
                                </td>
                                <td>
                                    <ul class="list-action">
                                        <li>
                                            <a class="item btn" href="{{ route('account.properties.edit', $property) }}">
                                                <span class="icon icon-edit"></span>{{ $english ? 'Edit' : 'Modifier' }}
                                            </a>
                                        </li>
                                        @if($property->published)
                                            <li>
                                                <form method="POST" action="{{ route('account.properties.destroy', $property) }}"
                                                    onsubmit="return confirm('{{ $english ? 'Unpublish this property?' : 'Retirer ce bien de la publication ?' }}')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="item btn" type="submit" >
                                                        <span class="icon icon-eye-off"></span>{{ $english ? 'Unpublish' : 'Dépublier' }}
                                                    </button>
                                                </form>
                                            </li>
                                        @endif
                                    </ul>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center">
                                    <p class="mb-3">{{ $english ? 'No properties match your search.' : 'Aucun bien ne correspond à votre recherche.' }}</p>
                                    <a class="tf-btn primary" href="{{ route('account.properties.create') }}">
                                        {{ $english ? 'Add your first property' : 'Ajouter votre premier bien' }}
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($properties->hasPages())
                @php($firstPage = max(1, $properties->currentPage() - 2));
                @php($lastPage = min($properties->lastPage(), $properties->currentPage() + 2));

                <ul class="wd-navigation">
                    @if($properties->previousPageUrl())
                        <li><a href="{{ $properties->previousPageUrl() }}" class="nav-item"><i class="icon icon-arr-l"></i></a></li>
                    @endif
                    @if($firstPage > 1)
                        <li><a href="{{ $properties->url(1) }}" class="nav-item">1</a></li>
                        @if($firstPage > 2)
                            <li><span class="nav-item">...</span></li>
                        @endif
                    @endif
                    @foreach($properties->getUrlRange($firstPage, $lastPage) as $page => $url)
                        <li><a href="{{ $url }}" class="nav-item {{ $page === $properties->currentPage() ? 'active' : '' }}">{{ $page }}</a></li>
                    @endforeach
                    @if($lastPage < $properties->lastPage())
                        @if($lastPage < $properties->lastPage() - 1)
                            <li><span class="nav-item">...</span></li>
                        @endif
                        <li><a href="{{ $properties->url($properties->lastPage()) }}" class="nav-item">{{ $properties->lastPage() }}</a></li>
                    @endif
                    @if($properties->nextPageUrl())
                        <li><a href="{{ $properties->nextPageUrl() }}" class="nav-item"><i class="icon icon-arr-r"></i></a></li>
                    @endif
                </ul>
            @endif
        </div>
    </div>
</div>
@endsection

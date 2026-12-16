@extends('layouts::app')

@php
    $english = app()->getLocale() === 'en';
    $property = $property ?? null;
@endphp

@section('title', $property
    ? ($english ? 'Edit Property' : 'Modifier un bien')
    : ($english ? 'Add Property' : 'Ajouter un bien'))

@section('content')
<div class="ra-page">
    <header class="ra-page-header">
        <div>
            <span class="ra-eyebrow">{{ $english ? 'Property management' : 'Gestion immobilière' }}</span>
            <h1 class="ra-page-title">
                {{ $property ? ($english ? 'Edit property' : 'Modifier le bien') : ($english ? 'Add a property' : 'Ajouter un bien') }}
            </h1>
            <p class="ra-page-description">
                {{ $english ? 'Complete the details below to keep your listing accurate and up to date.' : 'Renseignez les informations ci-dessous pour créer ou mettre à jour votre annonce.' }}
            </p>
        </div>
    </header>

    <form method="POST"
        action="{{ $property ? route('account.properties.update', $property) : route('account.properties.store') }}"
        enctype="multipart/form-data" class="ra-property-form">
        @csrf
        @if($property) @method('PUT') @endif

        @if(session('status'))
            <div class="ra-alert" role="status">{{ session('status') }}</div>
        @endif

        @if($errors->any())
            <div class="ra-alert ra-alert-error" role="alert">
                <p class="mb-1">{{ $english ? 'Please correct the following errors:' : 'Veuillez corriger les erreurs suivantes :' }}</p>
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="widget-box-2">
            <h5 class="title">{{ $english ? 'Upload Media' : 'Photos du bien' }}</h5>
            <div class="box-uploadfile text-center">
                <div class="uploadfile">
                    <label class="btn-upload tf-btn primary">
                        {{ $english ? 'Select photos' : 'Choisir des photos' }}
                        <input id="images" name="images[]" type="file" class="ip-file" accept="image/*" multiple>
                    </label>
                    <p class="file-name fw-5">
                        {{ $english ? 'or drag photos here' : 'ou déposer les photos ici' }}<br>
                        <span>{{ $english ? '(Up to 10 photos, 10 MB each)' : '(Maximum 10 photos, 10 Mo chacune)' }}</span>
                    </p>
                </div>
            </div>
            @if($property?->getMedia('images')->isNotEmpty())
                <div class="box-img-upload">
                    @foreach($property->getMedia('images') as $image)
                        <div class="item-upload file-delete">
                            <img src="{{ $image->getUrl() }}" alt="{{ $property->title }}">
                            <button type="submit" class="icon icon-trash"
                                form="delete-image-{{ $image->id }}"
                                aria-label="{{ $english ? 'Delete image' : 'Supprimer l’image' }}"
                                title="{{ $english ? 'Delete image' : 'Supprimer l’image' }}"></button>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="widget-box-2">
            <h5 class="title">{{ $english ? 'Information' : 'Informations' }}</h5>
            <div class="box-info-property">
                <div class="box box-fieldset">
                    <label for="title">{{ $english ? 'Title' : 'Titre' }}:<span>*</span></label>
                    <input id="title" name="title" type="text" class="form-control" required maxlength="255"
                        value="{{ old('title', $property?->title) }}"
                        placeholder="{{ $english ? 'Enter the property title' : 'Saisir le titre du bien' }}">
                </div>
                <div class="box box-fieldset">
                    <label for="description">{{ $english ? 'Description' : 'Description' }}:<span>*</span></label>
                    <textarea id="description" name="description" class="textarea" required
                        placeholder="{{ $english ? 'Describe the property' : 'Décrire le bien' }}">{{ old('description', $property?->description) }}</textarea>
                </div>
                <div class="box box-fieldset">
                    <label for="address">{{ $english ? 'Full Address' : 'Adresse complète' }}:</label>
                    <input id="address" name="address" type="text" maxlength="255" class="form-control"
                        value="{{ old('address', $property?->address) }}"
                        placeholder="{{ $english ? 'Enter the property address' : 'Saisir l’adresse du bien' }}">
                </div>
                <div class="box grid-2 gap-30">
                    <div class="box-fieldset">
                        <label for="city">{{ $english ? 'City' : 'Ville' }}:<span>*</span></label>
                        <input id="city" name="city" type="text" maxlength="100" class="form-control" required
                            value="{{ old('city', $property?->city) }}">
                    </div>
                    <div class="box-fieldset">
                        <label for="neighborhood">{{ $english ? 'Neighborhood' : 'Quartier' }}:</label>
                        <input id="neighborhood" name="neighborhood" type="text" maxlength="100" class="form-control"
                            value="{{ old('neighborhood', $property?->neighborhood) }}">
                    </div>
                </div>
            </div>
        </div>

        <div class="widget-box-2">
            <h5 class="title">{{ $english ? 'Price' : 'Prix' }}</h5>
            <div class="box-price-property">
                <div class="box grid-2 gap-30">
                    <div class="box-fieldset">
                        <label for="price">{{ $english ? 'Price' : 'Prix' }}:<span>*</span></label>
                        <input id="price" name="price" type="number" min="0" step="0.01"
                            class="form-control" required value="{{ old('price', $property?->price) }}"
                            placeholder="{{ $english ? 'Enter the price' : 'Saisir le prix' }}">
                    </div>
                    <div class="box-fieldset">
                        <label for="currency">{{ $english ? 'Currency' : 'Devise' }}:<span>*</span></label>
                        <select id="currency" name="currency" class="select_js" required>
                            @foreach(['USD', 'CDF', 'EUR'] as $currency)
                                <option value="{{ $currency }}" @selected(old('currency', $property?->currency ?? 'USD') === $currency)>{{ $currency }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <div class="widget-box-2">
            <h5 class="title">{{ $english ? 'Additional Information' : 'Informations complémentaires' }}</h5>
            <div class="box grid-2 gap-30">
                <div class="box-fieldset">
                    <label for="type">{{ $english ? 'Property Type' : 'Type de bien' }}:<span>*</span></label>
                    <select id="type" name="type" class="select_js" required>
                        <option value="">{{ $english ? 'Choose a type' : 'Choisir un type' }}</option>
                        @foreach(['house' => ['House', 'Maison'], 'apartment' => ['Apartment', 'Appartement'], 'land' => ['Land', 'Terrain'], 'commercial' => ['Commercial', 'Commercial'], 'other' => ['Other', 'Autre']] as $value => $labels)
                            <option value="{{ $value }}" @selected(old('type', $property?->type) === $value)>{{ $english ? $labels[0] : $labels[1] }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="box-fieldset">
                    <label for="listing_type">{{ $english ? 'Listing Type' : 'Type d’offre' }}:<span>*</span></label>
                    <select id="listing_type" name="listing_type" class="select_js" required>
                        <option value="sale" @selected(old('listing_type', $property?->listing_type) === 'sale')>{{ $english ? 'For sale' : 'À vendre' }}</option>
                        <option value="rent" @selected(old('listing_type', $property?->listing_type) === 'rent')>{{ $english ? 'For rent' : 'À louer' }}</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="widget-box-2">
            <h5 class="title">{{ $english ? 'Property Features' : 'Caractéristiques du bien' }}</h5>
            <div class="box grid-3 gap-30">
                @foreach([
                    'bedrooms' => [$english ? 'Bedrooms' : 'Chambres', 'number'],
                    'bathrooms' => [$english ? 'Bathrooms' : 'Salles de bain', 'number'],
                    'area' => [$english ? 'Living Area (m²)' : 'Surface habitable (m²)', 'number'],
                    'lot_size' => [$english ? 'Land Area (m²)' : 'Surface du terrain (m²)', 'number'],
                    'year_built' => [$english ? 'Year Built' : 'Année de construction', 'number'],
                    'parking_spaces' => [$english ? 'Parking Spaces' : 'Places de parking', 'number'],
                ] as $field => $fieldData)
                    <div class="box-fieldset">
                        <label for="features-{{ $field }}">{{ $fieldData[0] }}:</label>
                        <input id="features-{{ $field }}" name="features[{{ $field }}]" type="{{ $fieldData[1] }}"
                            min="0" @if(in_array($field, ['area', 'lot_size'], true)) step="0.01" @endif
                            class="form-control"
                            value="{{ old('features.'.$field, $property?->features?->{$field}) }}">
                    </div>
                @endforeach
            </div>
        </div>

        <div class="widget-box-2">
            <h5 class="title">{{ $english ? 'Amenities' : 'Équipements' }}</h5>
            <div class="box-fieldset">
                <label for="equipements">{{ $english ? 'Separate amenities with commas' : 'Séparer les équipements par des virgules' }}:</label>
                <input id="equipements" name="features[equipements]" type="text" class="form-control"
                    value="{{ old('features.equipements', implode(', ', $property?->features?->equipements ?? [])) }}"
                    placeholder="{{ $english ? 'Garden, parking, security' : 'Jardin, parking, sécurité' }}">
            </div>
        </div>

        <p class="text-variant-1 text-center">
            {{ $english ? 'New properties are saved as drafts and are not visible publicly until published.' : 'Les nouveaux biens sont enregistrés comme brouillons et ne sont pas visibles publiquement avant publication.' }}
        </p>
        <div class="box-btn mt-20" >
            <button type="submit" class="tf-btn primary">
                {{ $property ? ($english ? 'Save changes' : 'Enregistrer les modifications') : ($english ? 'Add property' : 'Ajouter le bien') }}
            </button>
            <a href="{{ route('account.properties.index') }}" class="tf-btn btn-line">
                {{ $english ? 'Cancel' : 'Annuler' }}
            </a>
        </div>
    </form>

    @if($property)
        @foreach($property->getMedia('images') as $image)
            <form id="delete-image-{{ $image->id }}" method="POST"
                action="{{ route('account.properties.images.destroy', ['property' => $property, 'media' => $image]) }}"
                onsubmit="return confirm('{{ $english ? 'Delete this image?' : 'Supprimer cette image ?' }}')">
                @csrf
                @method('DELETE')
            </form>
        @endforeach
    @endif
</div>
@endsection

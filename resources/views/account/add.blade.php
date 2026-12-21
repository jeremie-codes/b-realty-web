@extends('layouts::app')

@php
    $english = app()->getLocale() === 'en';
    $property = $property ?? null;
    $existingImageCount = $property?->getMedia('images')->count() ?? 0;
    $remainingImageSlots = max(0, 5 - $existingImageCount);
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
                    <label class="ra-image-picker {{ $remainingImageSlots === 0 ? 'is-disabled' : '' }}"
                        aria-label="{{ $english ? 'Add property images' : 'Ajouter des images au bien' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                            stroke-linecap="round" aria-hidden="true">
                            <path d="M12 5v14M5 12h14" />
                        </svg>
                    </label>
                    <input id="images" name="images[]" type="file" class="ip-file" accept="image/*" multiple
                        data-max-new="{{ $remainingImageSlots }}"
                        data-existing-count="{{ $existingImageCount }}"
                        data-count-singular="{{ $english ? 'image used out of 5' : 'photo utilisée sur 5' }}"
                        data-count-plural="{{ $english ? 'images used out of 5' : 'photos utilisées sur 5' }}"
                        data-limit-message="{{ $english ? 'The total limit is 5 images. Remove a selected image before adding another.' : 'Le maximum est de 5 images au total. Supprimez une image sélectionnée avant d’en ajouter une autre.' }}"
                        data-remove-label="{{ $english ? 'Remove image' : 'Retirer l’image' }}"
                        @disabled($remainingImageSlots === 0)>
                    <p class="file-name fw-5">
                        {{ $english ? 'Add photos' : 'Ajouter des photos' }}<br>
                        <span>{{ $english ? '(Maximum 5 photos total, 10 MB each)' : '(Maximum 5 photos au total, 10 Mo chacune)' }}</span>
                    </p>
                </div>
            </div>
            <p id="image-count-label" class="ra-image-count" aria-live="polite"></p>
            <div id="image-selection-status" class="ra-image-selection-status" role="status" aria-live="polite"></div>
            <div id="selected-image-previews" class="ra-selected-images" aria-label="{{ $english ? 'New images' : 'Nouvelles images' }}" hidden></div>
            @if($property?->getMedia('images')->isNotEmpty())
                <div class="box-img-upload">
                    @foreach($property->getMedia('images') as $image)
                        <div class="item-upload file-delete">
                            <img src="{{ $image->getUrl() }}" alt="{{ $property->title }}">
                            <button type="submit" class="ra-image-remove-button"
                                form="delete-image-{{ $image->id }}"
                                aria-label="{{ $english ? 'Delete image' : 'Supprimer l’image' }}"
                                title="{{ $english ? 'Delete image' : 'Supprimer l’image' }}">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                    aria-hidden="true">
                                    <path d="M3 6h18" />
                                    <path d="M8 6V4h8v2" />
                                    <path d="m19 6-1 14H6L5 6" />
                                    <path d="M10 11v5M14 11v5" />
                                </svg>
                            </button>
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
                        @php($selectedCity = old('city', $property?->city))
                        <select id="city" name="city" class="select_js" required>
                            <option value="" disabled @selected(!$selectedCity)>
                                {{ $english ? 'Choose a city' : 'Choisir une ville' }}
                            </option>
                            @if($selectedCity && !in_array($selectedCity, config('drc_cities'), true))
                                <option value="{{ $selectedCity }}" selected>{{ $selectedCity }}</option>
                            @endif
                            @foreach(config('drc_cities') as $city)
                                <option value="{{ $city }}" @selected($selectedCity === $city)>{{ $city }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="box-fieldset">
                        <label for="neighborhood">{{ $english ? 'Neighborhood' : 'Quartier' }}:</label>
                        <input id="neighborhood" name="neighborhood" type="text" maxlength="100" class="form-control"
                            value="{{ old('neighborhood', $property?->neighborhood) }}">
                    </div>
                </div>
                <div class="box grid-2 gap-30">
                    <div class="box-fieldset">
                        <label for="latitude">{{ $english ? 'Latitude (optional)' : 'Latitude (facultatif)' }}:</label>
                        <input id="latitude" name="latitude" type="number" min="-90" max="90" step="0.0000001"
                            class="form-control" value="{{ old('latitude', $property?->latitude) }}">
                    </div>
                    <div class="box-fieldset">
                        <label for="longitude">{{ $english ? 'Longitude (optional)' : 'Longitude (facultatif)' }}:</label>
                        <input id="longitude" name="longitude" type="number" min="-180" max="180" step="0.0000001"
                            class="form-control" value="{{ old('longitude', $property?->longitude) }}">
                    </div>
                </div>
                <p class="text-variant-1">
                    {{ $english ? 'Coordinates let clients find this property with the Near me filter.' : 'Les coordonnées permettent aux clients de trouver ce bien avec le filtre « Près de moi ».' }}
                </p>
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
            <h5 class="title">{{ $english ? 'Construction and property details' : 'Construction et détails du bien' }}</h5>
            <div class="box grid-2 gap-30">
                <div class="box-fieldset">
                    <label for="property_condition">{{ $english ? 'Condition' : 'État général' }}:</label>
                    <input id="property_condition" name="property_condition" type="text" maxlength="100" class="form-control"
                        value="{{ old('property_condition', $property?->property_condition) }}">
                </div>
                <div class="box-fieldset">
                    <label for="floors">{{ $english ? 'Floors' : 'Nombre d’étages' }}:</label>
                    <input id="floors" name="floors" type="number" min="0" max="65535" class="form-control"
                        value="{{ old('floors', $property?->floors) }}">
                </div>
                <div class="box-fieldset">
                    <label for="heating">{{ $english ? 'Heating' : 'Chauffage' }}:</label>
                    <input id="heating" name="heating" type="text" maxlength="100" class="form-control"
                        value="{{ old('heating', $property?->heating) }}">
                </div>
                <div class="box-fieldset">
                    <label for="air_conditioning">{{ $english ? 'Air conditioning' : 'Climatisation' }}:</label>
                    <input id="air_conditioning" name="air_conditioning" type="text" maxlength="100" class="form-control"
                        value="{{ old('air_conditioning', $property?->air_conditioning) }}">
                </div>
                <div class="box-fieldset">
                    <label for="flooring">{{ $english ? 'Flooring' : 'Type de sol' }}:</label>
                    <input id="flooring" name="flooring" type="text" maxlength="100" class="form-control"
                        value="{{ old('flooring', $property?->flooring) }}">
                </div>
                <div class="box-fieldset">
                    <label for="roof_type">{{ $english ? 'Roof' : 'Toiture' }}:</label>
                    <input id="roof_type" name="roof_type" type="text" maxlength="100" class="form-control"
                        value="{{ old('roof_type', $property?->roof_type) }}">
                </div>
                <div class="box-fieldset">
                    <label for="water_source">{{ $english ? 'Water source' : 'Source d’eau' }}:</label>
                    <input id="water_source" name="water_source" type="text" maxlength="100" class="form-control"
                        value="{{ old('water_source', $property?->water_source) }}">
                </div>
                <div class="box-fieldset">
                    <label for="hoa_fee">{{ $english ? 'Monthly HOA fee' : 'Charges mensuelles' }}:</label>
                    <input id="hoa_fee" name="hoa_fee" type="number" min="0" step="0.01" class="form-control"
                        value="{{ old('hoa_fee', $property?->hoa_fee) }}">
                </div>
                <div class="box-fieldset">
                    <label for="interior_details">{{ $english ? 'Interior details' : 'Détails intérieurs' }}:</label>
                    <textarea id="interior_details" name="interior_details" class="textarea" maxlength="5000">{{ old('interior_details', $property?->interior_details) }}</textarea>
                </div>
                <div class="box-fieldset">
                    <label for="exterior_details">{{ $english ? 'Exterior details' : 'Détails extérieurs' }}:</label>
                    <textarea id="exterior_details" name="exterior_details" class="textarea" maxlength="5000">{{ old('exterior_details', $property?->exterior_details) }}</textarea>
                </div>
                <div class="box-fieldset">
                    <label for="appliances">{{ $english ? 'Included appliances' : 'Appareils inclus' }}:</label>
                    <input id="appliances" name="appliances" type="text" maxlength="1000" class="form-control"
                        value="{{ old('appliances', implode(', ', $property?->appliances ?? [])) }}"
                        placeholder="{{ $english ? 'Refrigerator, oven, washing machine' : 'Réfrigérateur, cuisinière, machine à laver' }}">
                </div>
                <div class="box-fieldset">
                    <label for="ownership_clarity">{{ $english ? 'Ownership clarity' : 'Clarté de propriété' }}:</label>
                    <textarea id="ownership_clarity" name="ownership_clarity" class="textarea" maxlength="5000">{{ old('ownership_clarity', $property?->ownership_clarity) }}</textarea>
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
<script>
    (function() {
        var input = document.getElementById('images');
        var previews = document.getElementById('selected-image-previews');
        if (!input || !previews) return;

        var status = document.getElementById('image-selection-status');
        var countLabel = document.getElementById('image-count-label');
        var selectedFiles = [];
        var previewUrls = [];
        var maxFiles = Number(input.dataset.maxNew);

        function syncInputFiles() {
            var transfer = new DataTransfer();
            selectedFiles.forEach(function(file) {
                transfer.items.add(file);
            });
            input.files = transfer.files;
        }

        function renderPreviews() {
            previewUrls.forEach(function(url) {
                URL.revokeObjectURL(url);
            });
            previewUrls = [];
            previews.replaceChildren();

            selectedFiles.forEach(function(file, index) {
                var url = URL.createObjectURL(file);
                previewUrls.push(url);

                var item = document.createElement('div');
                item.className = 'ra-selected-image';

                var image = document.createElement('img');
                image.src = url;
                image.alt = file.name;
                image.title = file.name;

                var removeButton = document.createElement('button');
                removeButton.type = 'button';
                removeButton.className = 'ra-image-remove-button';
                removeButton.setAttribute('aria-label', input.dataset.removeLabel);
                removeButton.title = input.dataset.removeLabel;
                removeButton.innerHTML = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 6h18"/><path d="M8 6V4h8v2"/><path d="m19 6-1 14H6L5 6"/><path d="M10 11v5M14 11v5"/></svg>';
                removeButton.addEventListener('click', function() {
                    selectedFiles.splice(index, 1);
                    status.textContent = '';
                    syncInputFiles();
                    renderPreviews();
                });

                item.appendChild(image);
                item.appendChild(removeButton);
                previews.appendChild(item);
            });

            previews.hidden = selectedFiles.length === 0;
            var totalCount = Number(input.dataset.existingCount) + selectedFiles.length;
            countLabel.textContent = totalCount + ' ' + (
                totalCount === 1 ? input.dataset.countSingular : input.dataset.countPlural
            );
        }

        input.addEventListener('change', function() {
            var files = Array.prototype.filter.call(input.files, function(file) {
                return file.type.indexOf('image/') === 0;
            });

            var availableSlots = maxFiles - selectedFiles.length;
            selectedFiles = selectedFiles.concat(files.slice(0, availableSlots));
            syncInputFiles();
            renderPreviews();

            status.textContent = files.length > availableSlots
                ? input.dataset.limitMessage
                : '';
        });

        renderPreviews();
    })();
</script>
@endsection

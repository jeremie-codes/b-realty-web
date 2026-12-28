@extends('layouts::app')

@php
    $english = app()->getLocale() === 'en';
    $property = $property ?? null;
    $existingImageCount = $property?->getMedia('images')->count() ?? 0;
    $remainingImageSlots = max(0, 5 - $existingImageCount);
    $amenityOptions = [
        'pool' => ['Pool', 'Piscine'],
        'garden' => ['Garden', 'Jardin'],
        'security' => ['24-hour security', 'Sécurité 24h'],
        'generator' => ['Generator', 'Groupe électrogène'],
        'water_tank' => ['Water tank', 'Citerne d’eau'],
        'solar_panels' => ['Solar panels', 'Panneaux solaires'],
        'balcony' => ['Balcony', 'Balcon'],
        'terrace' => ['Terrace', 'Terrasse'],
        'garage' => ['Garage', 'Garage'],
        'fence' => ['Fence', 'Clôture'],
        'gym' => ['Gym', 'Salle de sport'],
        'laundry' => ['Laundry room', 'Buanderie'],
        'storage' => ['Storage', 'Rangement'],
        'servant_quarters' => ['Servant quarters', 'Quartier domestique'],
        'cctv' => ['Video surveillance', 'Vidéosurveillance'],
    ];
    $applianceOptions = [
        'refrigerator' => ['Refrigerator', 'Réfrigérateur'],
        'stove' => ['Stove', 'Cuisinière'],
        'microwave' => ['Microwave', 'Micro-ondes'],
        'dishwasher' => ['Dishwasher', 'Lave-vaisselle'],
        'washer' => ['Washing machine', 'Machine à laver'],
        'dryer' => ['Dryer', 'Sèche-linge'],
        'water_heater' => ['Water heater', 'Chauffe-eau'],
        'air_conditioner' => ['Air conditioner', 'Climatiseur'],
    ];
    $savedAmenities = $property?->features?->equipements ?? [];
    $selectedAmenities = old('amenities', array_values(array_intersect($savedAmenities, array_keys($amenityOptions))));
    $selectedAmenities = is_array($selectedAmenities) ? $selectedAmenities : [];
    $customAmenities = old('features.equipements', implode(', ', array_diff($savedAmenities, array_keys($amenityOptions))));
    $savedAppliances = $property?->appliances ?? [];
    $selectedAppliances = old('appliance_options', array_values(array_intersect($savedAppliances, array_keys($applianceOptions))));
    $selectedAppliances = is_array($selectedAppliances) ? $selectedAppliances : [];
    $customAppliances = old('appliances', implode(', ', array_diff($savedAppliances, array_keys($applianceOptions))));
    $savedPoints = $property?->pointsOfInterest?->map(fn ($point) => [
        'name' => $point->name,
        'category' => $point->category,
        'distance_km' => $point->distance_km,
    ])->all() ?? [];
    $pointsOfInterest = old('points_of_interest', $savedPoints);
    $pointsOfInterest = is_array($pointsOfInterest) ? $pointsOfInterest : [];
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
                    <label for="title">{{ $english ? 'Title' : 'Titre' }}:<span style="color:#dc2626" aria-hidden="true">*</span></label>
                    <input id="title" name="title" type="text" class="form-control" required maxlength="255"
                        value="{{ old('title', $property?->title) }}"
                        placeholder="{{ $english ? 'Enter the property title' : 'Saisir le titre du bien' }}">
                </div>
                <div class="box box-fieldset">
                    <label for="description">{{ $english ? 'Description' : 'Description' }}:<span style="color:#dc2626" aria-hidden="true">*</span></label>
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
                        <label for="city">{{ $english ? 'City' : 'Ville' }}:<span style="color:#dc2626" aria-hidden="true">*</span></label>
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
                <div class="box-fieldset">
                    <button id="capture-property-location" type="button" class="tf-btn btn-line">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <circle cx="12" cy="12" r="7"></circle>
                            <circle cx="12" cy="12" r="2"></circle>
                            <path d="M12 2v3m0 14v3M2 12h3m14 0h3"></path>
                        </svg>
                        {{ $english ? 'Use my current location' : 'Récupérer ma position actuelle' }}
                    </button>
                    <p id="property-location-status" class="ra-location-success" role="status" aria-live="polite" hidden>
                    </p>
                </div>
                <div class="box grid-2 gap-30" hidden>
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
                        <label for="price">{{ $english ? 'Price' : 'Prix' }}:<span style="color:#dc2626" aria-hidden="true">*</span></label>
                        <input id="price" name="price" type="number" min="0" step="0.01"
                            class="form-control" required value="{{ old('price', $property?->price) }}"
                            placeholder="{{ $english ? 'Enter the price' : 'Saisir le prix' }}">
                    </div>
                    <div class="box-fieldset">
                        <label for="currency">{{ $english ? 'Currency' : 'Devise' }}:<span style="color:#dc2626" aria-hidden="true">*</span></label>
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
                    <label for="type">{{ $english ? 'Property Type' : 'Type de bien' }}:<span style="color:#dc2626" aria-hidden="true">*</span></label>
                    <select id="type" name="type" class="select_js" required>
                        <option value="">{{ $english ? 'Choose a type' : 'Choisir un type' }}</option>
                        @foreach(['house' => ['House', 'Maison'], 'apartment' => ['Apartment', 'Appartement'], 'furnished_apartment' => ['Furnished apartment', 'Appartement meublé'], 'land' => ['Land', 'Terrain'], 'commercial' => ['Commercial', 'Commercial'], 'other' => ['Other', 'Autre']] as $value => $labels)
                            <option value="{{ $value }}" @selected(old('type', $property?->type) === $value)>{{ $english ? $labels[0] : $labels[1] }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="box-fieldset">
                    <label for="listing_type">{{ $english ? 'Listing Type' : 'Type d’offre' }}:<span style="color:#dc2626" aria-hidden="true">*</span></label>
                    <select id="listing_type" name="listing_type" class="select_js" required>
                        <option value="sale" @selected(old('listing_type', $property?->listing_type) === 'sale')>{{ $english ? 'For sale' : 'À vendre' }}</option>
                        <option value="rent" @selected(old('listing_type', $property?->listing_type) === 'rent')>{{ $english ? 'For rent (all)' : 'À louer (tous)' }}</option>
                        <option value="rent_furnished" @selected(old('listing_type', $property?->listing_type) === 'rent_furnished')>{{ $english ? 'Furnished rental' : 'Location meublée' }}</option>
                        <option value="rent_unfurnished" @selected(old('listing_type', $property?->listing_type) === 'rent_unfurnished')>{{ $english ? 'Unfurnished rental' : 'Location non meublée' }}</option>
                    </select>
                </div>
                <div class="box-fieldset">
                    <label for="title_status">{{ $english ? 'Title status' : 'Statut du titre' }}:</label>
                    <select id="title_status" name="title_status" class="select_js">
                        <option value="">{{ $english ? 'Choose a status' : 'Choisir un statut' }}</option>
                        <option value="verified" @selected(old('title_status', $property?->title_status) === 'verified')>{{ $english ? 'Verified' : 'Vérifié' }}</option>
                        <option value="pending_review" @selected(old('title_status', $property?->title_status) === 'pending_review')>{{ $english ? 'Pending review' : 'En cours' }}</option>
                        <option value="under_review" @selected(old('title_status', $property?->title_status) === 'under_review')>{{ $english ? 'Under review' : 'À examiner' }}</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="widget-box-2">
            <h5 class="title">{{ $english ? 'Contact and media' : 'Contact et médias' }}</h5>
            <div class="box grid-2 gap-30">
                <div class="box-fieldset">
                    <label for="developer_id">{{ $english ? 'Associated developer' : 'Promoteur associé' }}:</label>
                    <select id="developer_id" name="developer_id" class="select_js">
                        <option value="">{{ $english ? 'No developer' : 'Aucun promoteur' }}</option>
                        @foreach($developers ?? [] as $developer)
                            <option value="{{ $developer->id }}" @selected((string) old('developer_id', $property?->developer_id) === (string) $developer->id)>{{ $developer->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="box-fieldset">
                    <label for="agent_name">{{ $english ? 'Agent name' : 'Nom de l’agent' }}:</label>
                    <input id="agent_name" name="agent_name" type="text" maxlength="100" class="form-control"
                        value="{{ old('agent_name', $property?->agent_name ?? 'B-Realty') }}">
                </div>
                <div class="box-fieldset">
                    <label for="agent_phone">{{ $english ? 'Agent phone' : 'Téléphone de l’agent' }}:</label>
                    <input id="agent_phone" name="agent_phone" type="tel" maxlength="30" class="form-control"
                        value="{{ old('agent_phone', $property?->agent_phone ?? '+243819429904') }}">
                </div>
                <div class="box-fieldset">
                    <label for="tour_3d_url">{{ $english ? '3D tour URL' : 'URL de visite 3D' }}:</label>
                    <input id="tour_3d_url" name="tour_3d_url" type="url" maxlength="2048" class="form-control"
                        placeholder="https://..." value="{{ old('tour_3d_url', $property?->tour_3d_url) }}">
                </div>
                <div class="box-fieldset">
                    <label for="floor_plan_url">{{ $english ? 'Floor plan image URL' : 'URL du plan d’étage' }}:</label>
                    <input id="floor_plan_url" name="floor_plan_url" type="url" maxlength="2048" class="form-control"
                        placeholder="https://..." value="{{ old('floor_plan_url', $property?->floor_plan_url) }}">
                </div>
            </div>
        </div>

        <div class="widget-box-2">
            <h5 class="title">{{ $english ? 'Construction and property details' : 'Construction et détails du bien' }}</h5>
            <div class="box grid-2 gap-30">
                <div class="box-fieldset">
                    <label for="property_condition">{{ $english ? 'Condition' : 'État général' }}:</label>
                    @php($conditionValue = old('property_condition', $property?->property_condition))
                    <select id="property_condition" name="property_condition" class="select_js">
                        <option value="">{{ $english ? 'Choose a condition' : 'Choisir un état' }}</option>
                        @foreach(['new' => ['New', 'Neuf'], 'excellent' => ['Excellent', 'Excellent'], 'good' => ['Good', 'Bon'], 'fair' => ['Fair', 'Correct'], 'needs_work' => ['Needs work', 'À rénover']] as $value => $labels)
                            <option value="{{ $value }}" @selected($conditionValue === $value)>{{ $english ? $labels[0] : $labels[1] }}</option>
                        @endforeach
                        @if($conditionValue && !in_array($conditionValue, ['new', 'excellent', 'good', 'fair', 'needs_work'], true))
                            <option value="{{ $conditionValue }}" selected>{{ $conditionValue }}</option>
                        @endif
                    </select>
                </div>
                <div class="box-fieldset">
                    <label for="floors">{{ $english ? 'Floors' : 'Nombre d’étages' }}:</label>
                    <input id="floors" name="floors" type="number" min="0" max="65535" class="form-control"
                        value="{{ old('floors', $property?->floors) }}">
                </div>
                <div class="box-fieldset">
                    <label for="heating">{{ $english ? 'Heating' : 'Chauffage' }}:</label>
                    @php($heatingValue = old('heating', $property?->heating))
                    <select id="heating" name="heating" class="select_js">
                        <option value="">{{ $english ? 'Choose' : 'Choisir' }}</option>
                        @foreach(['none' => ['None', 'Aucun'], 'central' => ['Central', 'Central'], 'electric' => ['Electric', 'Électrique'], 'gas' => ['Gas', 'Gaz']] as $value => $labels)
                            <option value="{{ $value }}" @selected($heatingValue === $value)>{{ $english ? $labels[0] : $labels[1] }}</option>
                        @endforeach
                        @if($heatingValue && !in_array($heatingValue, ['none', 'central', 'electric', 'gas'], true))
                            <option value="{{ $heatingValue }}" selected>{{ $heatingValue }}</option>
                        @endif
                    </select>
                </div>
                <div class="box-fieldset">
                    <label for="air_conditioning">{{ $english ? 'Air conditioning' : 'Climatisation' }}:</label>
                    @php($coolingValue = old('air_conditioning', $property?->air_conditioning))
                    <select id="air_conditioning" name="air_conditioning" class="select_js">
                        <option value="">{{ $english ? 'Choose' : 'Choisir' }}</option>
                        @foreach(['none' => ['None', 'Aucun'], 'central_ac' => ['Central air conditioning', 'Climatisation centrale'], 'split_ac' => ['Split AC', 'Split AC'], 'ceiling_fan' => ['Ceiling fan', 'Ventilateur']] as $value => $labels)
                            <option value="{{ $value }}" @selected($coolingValue === $value)>{{ $english ? $labels[0] : $labels[1] }}</option>
                        @endforeach
                        @if($coolingValue && !in_array($coolingValue, ['none', 'central_ac', 'split_ac', 'ceiling_fan'], true))
                            <option value="{{ $coolingValue }}" selected>{{ $coolingValue }}</option>
                        @endif
                    </select>
                </div>
                <div class="box-fieldset">
                    <label for="flooring">{{ $english ? 'Flooring' : 'Type de sol' }}:</label>
                    @php($flooringValue = old('flooring', $property?->flooring))
                    <select id="flooring" name="flooring" class="select_js">
                        <option value="">{{ $english ? 'Choose' : 'Choisir' }}</option>
                        @foreach(['tile' => ['Tile', 'Carrelage'], 'hardwood' => ['Hardwood', 'Parquet'], 'marble' => ['Marble', 'Marbre'], 'concrete' => ['Concrete', 'Béton'], 'vinyl' => ['Vinyl', 'Vinyle']] as $value => $labels)
                            <option value="{{ $value }}" @selected($flooringValue === $value)>{{ $english ? $labels[0] : $labels[1] }}</option>
                        @endforeach
                        @if($flooringValue && !in_array($flooringValue, ['tile', 'hardwood', 'marble', 'concrete', 'vinyl'], true))
                            <option value="{{ $flooringValue }}" selected>{{ $flooringValue }}</option>
                        @endif
                    </select>
                </div>
                <div class="box-fieldset">
                    <label for="roof_type">{{ $english ? 'Roof' : 'Toiture' }}:</label>
                    @php($roofValue = old('roof_type', $property?->roof_type))
                    <select id="roof_type" name="roof_type" class="select_js">
                        <option value="">{{ $english ? 'Choose' : 'Choisir' }}</option>
                        @foreach(['concrete_slab' => ['Concrete slab', 'Dalle béton'], 'metal_sheet' => ['Metal sheet', 'Tôle'], 'tile_roof' => ['Tiles', 'Tuiles'], 'thatch' => ['Thatch', 'Chaume']] as $value => $labels)
                            <option value="{{ $value }}" @selected($roofValue === $value)>{{ $english ? $labels[0] : $labels[1] }}</option>
                        @endforeach
                        @if($roofValue && !in_array($roofValue, ['concrete_slab', 'metal_sheet', 'tile_roof', 'thatch'], true))
                            <option value="{{ $roofValue }}" selected>{{ $roofValue }}</option>
                        @endif
                    </select>
                </div>
                <div class="box-fieldset">
                    <label for="water_source">{{ $english ? 'Water source' : 'Source d’eau' }}:</label>
                    @php($waterValue = old('water_source', $property?->water_source))
                    <select id="water_source" name="water_source" class="select_js">
                        <option value="">{{ $english ? 'Choose' : 'Choisir' }}</option>
                        @foreach(['regideso' => ['REGIDESO', 'REGIDESO'], 'well' => ['Well / borehole', 'Puits / forage'], 'tank' => ['Water tank', 'Citerne'], 'mixed' => ['Mixed', 'Mixte']] as $value => $labels)
                            <option value="{{ $value }}" @selected($waterValue === $value)>{{ $english ? $labels[0] : $labels[1] }}</option>
                        @endforeach
                        @if($waterValue && !in_array($waterValue, ['regideso', 'well', 'tank', 'mixed'], true))
                            <option value="{{ $waterValue }}" selected>{{ $waterValue }}</option>
                        @endif
                    </select>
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
                    <label for="appliances">{{ $english ? 'Other included appliances' : 'Autres appareils inclus' }}:</label>
                    <input id="appliances" name="appliances" type="text" maxlength="1000" class="form-control"
                        value="{{ $customAppliances }}"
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
            <h5 class="title">{{ $english ? 'Included appliances' : 'Appareils inclus' }}</h5>
            <div class="box grid-3 gap-20">
                @foreach($applianceOptions as $value => $labels)
                    <label class="d-flex align-items-center gap-8">
                        <input type="checkbox" name="appliance_options[]" value="{{ $value }}" @checked(in_array($value, $selectedAppliances, true))>
                        <span>{{ $english ? $labels[0] : $labels[1] }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        <div class="widget-box-2">
            <h5 class="title">{{ $english ? 'Amenities' : 'Équipements' }}</h5>
            <div class="box grid-3 gap-20">
                @foreach($amenityOptions as $value => $labels)
                    <label class="d-flex align-items-center gap-8">
                        <input type="checkbox" name="amenities[]" value="{{ $value }}" @checked(in_array($value, $selectedAmenities, true))>
                        <span>{{ $english ? $labels[0] : $labels[1] }}</span>
                    </label>
                @endforeach
            </div>
            <div class="box-fieldset mt-15">
                <label for="equipements">{{ $english ? 'Other amenities' : 'Autres équipements' }}:</label>
                <input id="equipements" name="features[equipements]" type="text" class="form-control"
                    value="{{ $customAmenities }}"
                    placeholder="{{ $english ? 'Describe other amenities' : 'Décrire les autres équipements' }}">
            </div>
        </div>

        <div class="widget-box-2">
            <h5 class="title">{{ $english ? 'Nearby points of interest' : 'Points d’intérêt à proximité' }}</h5>
            <div id="poi-rows" class="box" data-next-index="{{ count($pointsOfInterest) }}">
                @foreach($pointsOfInterest as $index => $point)
                    <div class="box grid-3 gap-20 ra-poi-row">
                        <div class="box-fieldset">
                            <label>{{ $english ? 'Place name' : 'Nom du lieu' }}</label>
                            <input name="points_of_interest[{{ $index }}][name]" type="text" maxlength="150" class="form-control"
                                value="{{ $point['name'] ?? '' }}">
                        </div>
                        <div class="box-fieldset">
                            <label>{{ $english ? 'Category' : 'Catégorie' }}</label>
                            <select name="points_of_interest[{{ $index }}][category]" class="select_js">
                                @foreach(['school' => ['School', 'École'], 'hospital' => ['Hospital', 'Hôpital'], 'transport' => ['Transport', 'Transport'], 'market' => ['Market', 'Marché'], 'bank' => ['Bank', 'Banque'], 'restaurant' => ['Restaurant', 'Restaurant'], 'other' => ['Other', 'Autre']] as $value => $labels)
                                    <option value="{{ $value }}" @selected(($point['category'] ?? 'other') === $value)>{{ $english ? $labels[0] : $labels[1] }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="box-fieldset">
                            <label>{{ $english ? 'Distance (km)' : 'Distance (km)' }}</label>
                            <input name="points_of_interest[{{ $index }}][distance_km]" type="number" min="0" max="10000" step="0.1" class="form-control"
                                value="{{ $point['distance_km'] ?? '' }}">
                        </div>
                        <button type="button" class="tf-btn btn-line ra-poi-remove">{{ $english ? 'Remove' : 'Retirer' }}</button>
                    </div>
                @endforeach
            </div>
            <button type="button" id="add-poi" class="tf-btn btn-line">{{ $english ? 'Add a point of interest' : 'Ajouter un point d’intérêt' }}</button>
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
<script>
    (function() {
        var button = document.getElementById('capture-property-location');
        var status = document.getElementById('property-location-status');
        var statusIcon = '<svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true" style="vertical-align:middle;margin-right:6px"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"></path><circle cx="12" cy="10" r="2.5"></circle></svg>';
        var latitude = document.getElementById('latitude');
        var longitude = document.getElementById('longitude');
        if (!button || !status || !latitude || !longitude) return;

        var english = @json($english);
        button.addEventListener('click', function() {
            if (!navigator.geolocation) {
                status.textContent = english ? 'Location is not supported by this browser.' : 'La géolocalisation n\'est pas disponible dans ce navigateur.';
                return;
            }
            button.disabled = true;
            status.textContent = english ? 'Getting location...' : 'Récupération de la position...';
            navigator.geolocation.getCurrentPosition(function(position) {
                latitude.value = position.coords.latitude.toFixed(7);
                longitude.value = position.coords.longitude.toFixed(7);
                button.disabled = false;
                status.innerHTML = statusIcon + (english ? 'Location retrieved' : 'Localisation récupérée');
                status.hidden = false;
                button.hidden = true;
            }, function() {
                button.disabled = false;
                button.textContent = english ? 'Try location again' : 'Réessayer la localisation';
            }, { enableHighAccuracy: true, timeout: 15000, maximumAge: 0 });
        });
    })();
</script>
<script>
    (function() {
        var rows = document.getElementById('poi-rows');
        var addButton = document.getElementById('add-poi');
        if (!rows || !addButton) return;

        var english = @json($english);
        var nextIndex = Number(rows.dataset.nextIndex);
        var categories = [
            ['school', english ? 'School' : 'École'],
            ['hospital', english ? 'Hospital' : 'Hôpital'],
            ['transport', english ? 'Transport' : 'Transport'],
            ['market', english ? 'Market' : 'Marché'],
            ['bank', english ? 'Bank' : 'Banque'],
            ['restaurant', 'Restaurant'],
            ['other', english ? 'Other' : 'Autre']
        ];

        function addField(row, labelText, name, type, placeholder) {
            var field = document.createElement('div');
            field.className = 'box-fieldset';
            var label = document.createElement('label');
            label.textContent = labelText;
            var input = document.createElement('input');
            input.name = name;
            input.type = type;
            input.className = 'form-control';
            if (placeholder) input.placeholder = placeholder;
            if (type === 'number') {
                input.min = '0';
                input.max = '10000';
                input.step = '0.1';
            } else {
                input.maxLength = 150;
            }
            field.appendChild(label);
            field.appendChild(input);
            row.appendChild(field);
        }

        function addRow() {
            var index = nextIndex++;
            var row = document.createElement('div');
            row.className = 'box grid-3 gap-20 ra-poi-row';
            addField(row, english ? 'Place name' : 'Nom du lieu', 'points_of_interest[' + index + '][name]', 'text');

            var categoryField = document.createElement('div');
            categoryField.className = 'box-fieldset';
            var categoryLabel = document.createElement('label');
            categoryLabel.textContent = english ? 'Category' : 'Catégorie';
            var categorySelect = document.createElement('select');
            categorySelect.name = 'points_of_interest[' + index + '][category]';
            categorySelect.className = 'select_js';
            categories.forEach(function(category) {
                var option = document.createElement('option');
                option.value = category[0];
                option.textContent = category[1];
                categorySelect.appendChild(option);
            });
            categoryField.appendChild(categoryLabel);
            categoryField.appendChild(categorySelect);
            row.appendChild(categoryField);
            addField(row, english ? 'Distance (km)' : 'Distance (km)', 'points_of_interest[' + index + '][distance_km]', 'number');

            var removeButton = document.createElement('button');
            removeButton.type = 'button';
            removeButton.className = 'tf-btn btn-line ra-poi-remove';
            removeButton.textContent = english ? 'Remove' : 'Retirer';
            row.appendChild(removeButton);
            rows.appendChild(row);
        }

        addButton.addEventListener('click', addRow);
        rows.addEventListener('click', function(event) {
            if (event.target.closest('.ra-poi-remove')) {
                event.target.closest('.ra-poi-row').remove();
            }
        });
    })();
</script>
@endsection

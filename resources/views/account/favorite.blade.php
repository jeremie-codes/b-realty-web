@extends('layouts::app')

@section('title', app()->getLocale() === 'en' ? 'My favorites' : 'Mes favoris')

@section('body')
@php($english = app()->getLocale() === 'en')
<div class="main-content-inner">
    <div class="wrapper-content row">
        <div class="col-12">
            <section class="pt-4 flat-section">
                <div class="px-3 container-fluid px-lg-4">
                    <div class="flex-wrap gap-3 mb-4 d-flex justify-content-between align-items-end">
                        <div><span class="text-subtitle text-primary">{{ $english ? 'Your shortlist' : 'Votre sélection'
                                }}</span>
                            <h1 class="mt-2 mb-0 h3">{{ $english ? 'Saved properties' : 'Biens favoris' }}</h1>
                        </div>
                        <span class="text-variant-1">{{ $favorites->total() }} {{ $english ? 'property(ies)' : 'bien(s)'
                            }}</span>
                    </div>
                    @if(session('status'))<div class="alert alert-success">{{ session('status') }}</div>@endif
                    @if($favorites->isNotEmpty())
                    <div class="row g-4">
                        @foreach($favorites as $favorite)
                        @if($favorite->property)
                        @php($property = $favorite->property)
                        <div class="col-12 col-md-6 col-xl-3">
                            <div class="col-12">
                                <div class="homelengo-box">
                                    <div class="archive-top">
                                        <a href="{{ route('properties.show', $property) }}" class="images-group">
                                            <div class="images-style">
                                                @php($image = $property->getFirstMediaUrl('images') ?:
                                                asset('assets/images/home/house-7.jpg'))
                                                <img class="lazyload" data-src="{{ $image }}" src="{{ $image }}"
                                                    alt="{{ $property->title }}">
                                            </div>
                                            <div class="top">
                                                <ul class="gap-6 d-flex">
                                                    @if($property->verified)<li class="flag-tag primary">{{
                                                        __('ui.property.verified') }}</li>@endif
                                                    <li class="flag-tag style-1">{{ $property->listing_type === 'rent' ?
                                                        __('ui.property.rent') : __('ui.property.sale') }}</li>
                                                </ul>
                                            </div>
                                            <div class="bottom"><i class="icon icon-location"></i>
                                                {{ collect([$property->address, $property->neighborhood,
                                                $property->city])->filter()->join(', ') ?:
                                                __('ui.property.address_missing') }}
                                            </div>
                                        </a>
                                    </div>
                                    <div class="archive-bottom">
                                        <div class="content-top">
                                            <h6 class="text-capitalize"><a
                                                    href="{{ route('properties.show', $property) }}" class="link">{{
                                                    $property->title }}</a></h6>
                                            <ul class="meta-list">
                                                @if($property->features?->bedrooms)<li class="item">
                                                    <i class="icon icon-bed"></i><span class="text-variant-1">{{
                                                        __('ui.property.beds') }} :</span><span class="fw-6">{{
                                                        $property->features->bedrooms }}</span>
                                                </li>@endif
                                                @if($property->features?->bathrooms)<li class="item">
                                                    <i class="icon icon-bath"></i><span class="text-variant-1">{{
                                                        __('ui.property.baths') }} :</span><span class="fw-6">{{
                                                        $property->features->bathrooms }}</span>
                                                </li>@endif
                                                @if($property->features?->area)<li class="item">
                                                    <i class="icon icon-sqft"></i><span class="text-variant-1">{{
                                                        __('ui.property.area') }} :</span>
                                                    <span class="fw-6">{{ number_format((float)
                                                        $property->features->area, 0, ',', '
                                                        ') }} m²</span>
                                                </li>@endif
                                            </ul>
                                        </div>
                                        <div class="content-bottom">
                                            <h6 class="price">{{ $property->currency }} {{ number_format((float)
                                                $property->price,
                                                0, ',', ' ') }}{{ $property->listing_type === 'rent' ? ' ' .
                                                __('ui.property.monthly') : '' }}
                                            </h6>

                                            <form method="POST"
                                                action="{{ route('account.favorites.destroy', $favorite->property) }}"
                                                class="mt-2 text-end"
                                                onsubmit="return confirm('{{ $english ? 'Remove this property from favorites?' : 'Retirer ce bien des favoris ?' }}')">
                                                @csrf @method('DELETE')
                                                <button class="border btn btn-light" type="submit">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                        viewBox="0 0 24 24" fill="none" stroke="red" stroke-width="2"
                                                        stroke-linecap="round" stroke-linejoin="round"
                                                        class="lucide lucide-trash preview-icon">
                                                        <path d="M10 11v6" />
                                                        <path d="M14 11v6" />
                                                        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6" />
                                                        <path d="M3 6h18" />
                                                        <path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" />
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif
                        @endforeach
                    </div>
                    @if($favorites->hasPages())<div class="mt-4">{{ $favorites->links() }}</div>@endif
                    @else
                    <div class="px-3 py-5 text-center rounded-4 bg-light"><span
                            class="icon icon-favorite fs-1 text-primary"></span>
                        <h2 class="mt-3 h5">{{ $english ? 'No saved properties yet' : 'Vous n’avez pas encore de
                            favoris' }}</h2>
                        <p class="text-variant-1">{{ $english ? 'Save properties you like and find them here.' :
                            'Ajoutez les biens
                            qui vous intéressent pour les retrouver ici.' }}</p><a
                            href="{{ route('properties.index') }}" class="tf-btn primary">{{ $english ? 'Explore
                            properties' : 'Découvrir les biens' }}</a>
                    </div>
                    @endif
                </div>
            </section>
        </div>
    </div>
</div>
@endsection

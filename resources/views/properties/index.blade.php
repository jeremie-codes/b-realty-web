@extends('layouts::app')

@section('title', __('ui.nav.properties'))

@section('body')
@php($english = app()->getLocale() === 'en')

<style>
    .service-hero { background: linear-gradient(115deg, rgba(14, 32, 55, .88), rgba(21, 99, 223, .62)), url("{{ asset('assets/images/page-title/page-title-5.jpg') }}") center/cover; padding: 72px 0; }
</style>

<section class="service-hero">
    <div class="container">
        <div class="row align-items-center gy-4">
            <div class="col-lg-7">
                <span class="text-white-50 text-uppercase fw-6">{{ app()->getLocale() === 'en' ? 'List of properties' : 'Liste de propriétés' }}</span>
                <h1 class="mt-2 mb-3 text-white">{{ __('ui.property.listing_title') }}</h1>
                {{-- Liste de propriétés disponibles --}}
                <p class="mb-0 text-white">{{ app()->getLocale() === 'en' ? 'Find properties available for sale or rent' : 'Trouvez des biens immobiliers disponibles pour la vente ou la location' }}</p>
            </div>
        </div>
    </div>
</section>

<section class="flat-section flat-recommended flat-sidebar">
    <div class="container">
        <div class="py-3 my-0 box-title-listing d-flex justify-content-end align-items-center">
            <div class="box-left">
                <p>{{ __('ui.property.results', ['count' => $properties->total()]) }}</p>
            </div>

            <div class="box-filter-tab">
                <ul class="nav-tab-filter" role="tablist">
                    <li class="nav-tab-item" role="presentation">
                        <a href="#filter" class="nav-link-item active d-flex d-md-none" data-bs-toggle="collapse" aria-expanded="false" aria-controls="filter" aria-label="{{ __('ui.property.filter') }}">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-funnel preview-icon"><path d="M10 20a1 1 0 0 0 .553.895l2 1A1 1 0 0 0 14 21v-7a2 2 0 0 1 .517-1.341L21.74 4.67A1 1 0 0 0 21 3H3a1 1 0 0 0-.742 1.67l7.225 7.989A2 2 0 0 1 10 14z"/></svg>
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <div class="row">
            <div class="col-xl-4 col-lg-5 collapse d-md-block" id="filter">
                <div class="widget-sidebar fixed-sidebar">
                    <div class="flat-tab flat-tab-form widget-filter-search widget-box">
                        <div class="box">
                            <h5 class="pb-2 mb-0">{{ __('ui.property.filter') }}</h5>

                            <form method="GET" action="{{ route('properties.index') }}">
                                <div class="mb-3 form-style ">
                                    <label class="form-label" for="filter-search">{{ __('ui.property.search') }}</label>
                                    <input id="filter-search" class="form-control" name="search" value="{{ request('search') }}" placeholder="{{ __('ui.property.search') }}">
                                </div>
                                <div class="mb-3 form-style ">
                                    <label class="form-label" for="filter-city">{{ __('ui.property.city') }}</label>
                                    <input id="filter-city" class="form-control" name="city" value="{{ request('city') }}" placeholder="{{ __('ui.property.city') }}">
                                </div>
                                <div class="mb-3 form-style ">
                                    <label class="form-label" for="filter-offer">{{ __('ui.property.offer_type') }}</label>
                                    <select id="filter-offer" name="listing_type" class="p-3 form-select">
                                        <option value="">{{ __('ui.home.any') }}</option>
                                        <option value="sale" @selected(request('listing_type')==='sale' )>{{ __('ui.property.sale') }}</option>
                                        <option value="rent" @selected(request('listing_type')==='rent' )>{{ __('ui.property.rent') }}</option>
                                    </select>
                                </div>
                                <div class="mb-3 form-style ">
                                    <label class="form-label" for="filter-type">{{ __('ui.property.property_type') }}</label>
                                    <select id="filter-type" name="type" class="p-3 form-select">
                                        <option value="">{{ __('ui.home.any') }}</option>

                                        @foreach($propertyTypes as $type)
                                        <option value="{{ $type }}" @selected(request('type')===$type)>
                                            {{ __('ui.types.' . $type) }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-3 form-style row g-2">
                                    <div class="col-6">
                                        <label class="form-label" for="filter-min">{{ __('ui.property.minimum_price') }}</label>
                                        <input id="filter-min" class="form-control" type="number" min="0" name="min_price" value="{{ request('min_price') }}">
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label" for="filter-max">{{ __('ui.property.maximum_price') }}</label>
                                        <input id="filter-max" class="form-control" type="number" min="0" name="max_price" value="{{ request('max_price') }}">
                                    </div>
                                </div>
                                <div class="mb-3 form-style row g-2">
                                    <div class="col-6">
                                        <label class="form-label" for="filter-bedrooms">{{ __('ui.property.bedrooms') }}</label>
                                        <input id="filter-bedrooms" class="form-control" type="number" min="0" name="bedrooms" value="{{ request('bedrooms') }}">
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label" for="filter-bathrooms">{{ __('ui.property.bathrooms') }}</label>
                                        <input id="filter-bathrooms" class="form-control" type="number" min="0" name="bathrooms" value="{{ request('bathrooms') }}">
                                    </div>
                                </div>
                                <div class="mb-3 form-style ">
                                    <label class="form-label" for="filter-sort">{{ __('ui.property.sort') }}</label>
                                    <select id="filter-sort" class="p-3 form-select" name="sort">
                                        <option value="newest" @selected(request('sort', 'newest' )==='newest' )>{{ __('ui.property.newest') }}</option>
                                        <option value="oldest" @selected(request('sort')==='oldest' )>{{ __('ui.property.oldest') }}</option>
                                        <option value="price_asc" @selected(request('sort')==='price_asc' )>{{ __('ui.property.price_low') }}</option>
                                        <option value="price_desc" @selected(request('sort')==='price_desc' )>{{ __('ui.property.price_high') }}</option>
                                    </select>
                                </div>
                                <button type="submit" class="tf-btn btn-view primary hover-btn-view w-100">
                                    {{ __('ui.property.apply') }}
                                    <span class="icon icon-arrow-right2"></span>
                                </button>

                                <a href="{{ route('properties.index') }}" class="mt-3 text-center d-block">
                                    {{ __('ui.property.reset') }}
                                </a>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-8 col-lg-7 flat-animate-tab">
                <div class="tab-content">
                    <div class="tab-pane active show" id="gridLayout" role="tabpanel">
                        <div class="row">
                            @forelse($properties as $property)

                            @include('properties._card', ['property' => $property])

                            @empty
                            <div class="col-12">
                                <p class="py-5 text-center">{{ __('ui.property.empty') }}</p>
                            </div>
                            @endforelse
                        </div>

                        @if($properties->hasPages())
                        <ul class="mt-20 wd-navigation">
                            @if(!$properties->onFirstPage())
                            <li>
                                <a href="{{ $properties->previousPageUrl() }}" class="nav-item">
                                    <i class="icon icon-arr-l"></i>
                                </a>
                            </li>
                            @endif

                            @foreach($properties->getUrlRange(max(1, $properties->currentPage() - 2), min($properties->lastPage(), $properties->currentPage() + 2)) as $page => $url)
                            <li>
                                <a href="{{ $url }}" class="nav-item {{ $page === $properties->currentPage() ? 'active' : '' }}">
                                    {{ $page }}
                                </a>
                            </li>
                            @endforeach

                            @if($properties->hasMorePages())
                            <li>
                                <a href="{{ $properties->nextPageUrl() }}" class="nav-item">
                                    <i class="icon icon-arr-r"></i>
                                </a>
                            </li>
                            @endif
                        </ul>
                        @endif
                    </div>
                </div>

            </div>
        </div>

    </div>
</section>

@endsection

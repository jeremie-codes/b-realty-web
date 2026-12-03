@extends('layouts::app')

@section('title', __('ui.nav.home'))

@section('body')

<!-- Slider -->
<section class="flat-slider home-3">
    <div class="container position-relative z-1">
        <div class="row position-relative">
            <div class="col-xl-8 col-lg-7">
                <div class="slider-content">
                    <div class="heading">
                        <h1 class="text-white title-large title animationtext clip">
                            {{ __('ui.home.title') }}
                            <br>
                            <span class="tf-text s1 cd-words-wrapper">
                                <span class="item-text is-visible">{{ app()->getLocale() === 'en' ? 'Your next home' : 'Votre futur chez-vous' }}</span>
                                <span class="item-text is-hidden">{{ app()->getLocale() === 'en' ? 'A new beginning' : 'Un nouveau départ' }}</span>
                            </span>
                        </h1>
                        <p class="text-white subtitle body-2 wow fadeInUp" data-wow-delay=".2s">{{ __('ui.home.subtitle') }}</p>
                    </div>
                    <a href="{{ route('financing.index') }}" class="tf-btn btn-view primary size-1 hover-btn-view">{{ __('ui.home.contact') }}
                        <span class="icon icon-arrow-right2"></span></a>
                </div>

            </div>
            <div class="col-xl-4 col-lg-5">
                <div class="flat-tab flat-tab-form">
                    <div class="tab-content">
                        <div class="tab-pane fade active show" role="tabpanel">
                            <div class="form-sl flat-filter-form">
                                <form method="GET" action="{{ route('properties.index') }}" class="home-property-search">
                                    <div class="row g-2">
                                        <div class="col-12"><label class="visually-hidden" for="home-search">{{ __('ui.home.keyword') }}</label><input id="home-search" name="search" value="{{ request('search') }}" class="form-control" placeholder="{{ __('ui.home.keyword') }}"></div>
                                        <div class="col-12"><label class="visually-hidden" for="home-city">{{ __('ui.home.location') }}</label><input id="home-city" name="city" value="{{ request('city') }}" class="form-control" placeholder="{{ __('ui.home.location') }}"></div>
                                        <div class="col-12 col-sm-6"><select class="form-select" name="listing_type"><option value="">{{ __('ui.home.offer') }}</option><option value="sale" @selected(request('listing_type') === 'sale')>{{ __('ui.property.sale') }}</option><option value="rent" @selected(request('listing_type') === 'rent')>{{ __('ui.property.rent') }}</option></select></div>
                                        <div class="col-12 col-sm-6"><select class="form-select" name="type"><option value="">{{ __('ui.home.property_type') }}</option>@foreach($propertyTypes as $type)<option value="{{ $type }}" @selected(request('type') === $type)>{{ __('ui.types.' . $type) }}</option>@endforeach</select></div>
                                        <div class="col-12 col-sm-6"><input type="number" min="0" name="min_price" value="{{ request('min_price') }}" class="form-control" placeholder="{{ __('ui.home.minimum') }}"></div>
                                        <div class="col-12 col-sm-6"><input type="number" min="0" name="max_price" value="{{ request('max_price') }}" class="form-control" placeholder="{{ __('ui.home.maximum') }}"></div>
                                        <div class="col-12"><button type="submit" class="tf-btn btn-search primary w-100">{{ __('ui.home.search') }} <i class="icon icon-search"></i></button></div>
                                    </div>
                                </form>

                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="overlay"></div>
</section>
<!-- /Slider -->

<!-- Categories -->
<section class="flat-section flat-categories">
    <div class="container">
        <div class="box-title style-1 wow fadeInUp">
            <div class="text-subtitle text-primary">{{ __('ui.home.categories') }}</div>
            <h3 class="mt-4 title">{{ __('ui.home.category_subtitle') }}</h3>
        </div>
        <div class="wrap-categories-sw wow fadeInUp" data-wow-delay=".2s">
            <div dir="ltr" class="swiper tf-sw-categories sw-over" data-preview="6" data-tablet="4" data-mobile-sm="3"
                data-mobile="2" data-space="15" data-space-md="30" data-space-lg="30">
                <div class="swiper-wrapper">
                    @foreach($propertyTypeCounts as $type => $total)
                        <div class="swiper-slide"><a href="{{ route('properties.index', ['type' => $type]) }}" class="homelengo-categories">
                            <div class="icon-box"><span class="icon {{ ['apartment' => 'icon-apartment1', 'house' => 'icon-villa-line', 'land' => 'icon-commercial', 'commercial' => 'icon-office1'][$type] ?? 'icon-house-line' }}"></span></div>
                            <div class="text-center content"><h6>{{ __('ui.types.' . $type) }}</h6><p class="mt-4 text-variant-1">{{ $total }} {{ __('ui.home.properties') }}</p></div>
                        </a></div>
                    @endforeach
                </div>
                <div class="text-center sw-pagination sw-pagination-category"></div>
            </div>
        </div>
    </div>
</section>
<!-- End Categories -->

<!-- Recommended -->
<section class="pt-0 flat-section flat-recommended">
    <div class="container">
        <div class="text-center box-title wow fadeInUp">
            <div class="text-subtitle text-primary">{{ __('ui.home.featured') }}</div>
            <h3 class="mt-4 title">{{ __('ui.home.recommended') }}</h3>
        </div>
        <div class="flat-tab-recommended flat-animate-tab wow fadeInUp" data-wow-delay=".2s">
            <ul class="nav-tab-recommended" role="tablist">
                <li class="nav-tab-item" role="presentation"><a href="#homeAll" class="nav-link-item active" data-bs-toggle="tab">Tous</a></li>
                @foreach($propertyTypes as $type)
                    <li class="nav-tab-item" role="presentation"><a href="#homeType{{ $loop->index }}" class="nav-link-item" data-bs-toggle="tab">{{ ucfirst($type) }}</a></li>
                @endforeach
            </ul>
            <div class="tab-content">
                <div class="tab-pane active show" id="homeAll" role="tabpanel">
                    <div class="row">
                        @forelse($featuredProperties as $property)
                            @include('properties._card', ['property' => $property, 'columnClass' => 'col-xl-4 col-lg-4 col-md-6'])
                        @empty
                            <div class="col-12"><p class="py-5 text-center">Aucun bien publié pour le moment.</p></div>
                        @endforelse
                    </div>
                </div>
                @foreach($propertyTypes as $type)
                    <div class="tab-pane" id="homeType{{ $loop->index }}" role="tabpanel">
                        <div class="row">
                            @forelse($featuredProperties->where('type', $type) as $property)
                                @include('properties._card', ['property' => $property, 'columnClass' => 'col-xl-4 col-lg-4 col-md-6'])
                            @empty
                                <div class="col-12"><p class="py-5 text-center">Aucun bien dans cette catégorie.</p></div>
                            @endforelse
                        </div>
                    </div>
                @endforeach
                <div class="text-center"><a href="{{ route('properties.index') }}" class="tf-btn btn-view primary size-1 hover-btn-view">{{ __('ui.home.view_all') }}<span class="icon icon-arrow-right2"></span></a></div>
            </div>
        </div>

    </div>
</section>
<!-- End Recommended -->

<!-- banner -->
<section class="pt-0 flat-section flat-banner wow fadeInUpSmall" data-wow-delay=".2s" data-wow-duration="2000ms">
    <div class="container">
        <div class="wrap-banner bg-primary-new">
            <div class="box-left">
                <div class="box-title">
                    <h3 class="mt-4 fw-8">{{ __('ui.home.invest') }}</h3>
                    <div class="text-subtitle">{{ __('ui.home.invest_text') }}</div>
                </div>
                <a href="{{ route('financing.index') }}" class="tf-btn btn-view primary size-1 hover-btn-view">
                    {{ __('ui.home.contact') }}
                    <span class="icon icon-arrow-right2"></span>
                </a>
            </div>
            <div class="box-right">
                <img src="{{ asset('assets/images/banner/banner.png') }}" alt="image">
            </div>
        </div>
    </div>
</section>
<!-- end banner -->

<!-- partner -->
<section class="pt-0 flat-section">
    <div class="container2">
        <h6 class="mb-20 text-center text-capitalize text-black-4">{{ __('ui.nav.partners') }}</h6>
        <div dir="ltr" class="swiper tf-sw-partner" data-preview="6" data-tablet="4" data-mobile-sm="3" data-mobile="2"
            data-space="15" data-space-md="30" data-space-lg="30">
            <div class="swiper-wrapper">
                @forelse($homePartners as $partner)
                    <div class="swiper-slide"><a href="{{ route('partners.index') }}" class="partner-item d-flex flex-column align-items-center justify-content-center text-center p-3 rounded-3 bg-white h-100">
                        <span class="fw-7 text-black-2">{{ $partner->name }}</span>
                        @if($partner->city)<span class="caption-2 text-variant-1 mt-1">{{ $partner->city }}</span>@endif
                    </a></div>
                @empty
                    <div class="swiper-slide"><div class="partner-item text-center p-3">{{ __('ui.home.no_partners') }}</div></div>
                @endforelse
            </div>
        </div>
    </div>
</section>
<!-- End partner -->

@endsection

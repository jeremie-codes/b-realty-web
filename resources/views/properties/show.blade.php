@extends('layouts::app')

@section('title', $property->title)

@section('body')
<div class="flat-section-v4">
    <div class="container">
        <div class="header-property-detail">
            <div class="content-top d-flex justify-content-between align-items-center">
                <h3 class="title link fw-8">{{ $property->title }}</h3>
                <div class="box-price d-flex align-items-end">
                    <h3 class="fw-8">{{ $property->currency }} {{ number_format((float) $property->price, 0, ",", " ") }}</h3>
                    @if($property->listing_type === 'rent')<span class="body-1 text-variant-1">{{ __('ui.property.monthly') }}</span>@endif
                </div>
            </div>
            <div class="content-bottom">
                <div class="box-left">
                    <div class="info-box">
                        <div class="label">{{ app()->getLocale() === 'en' ? 'Features' : 'Caractéristiques' }}</div>
                        <ul class="meta">
                            <li class="meta-item">
                                <i class="icon icon-bed"></i>
                                <span class="text-variant-1">{{ __('ui.property.beds') }}:</span>
                                <span class="fw-6">{{ $property->features?->bedrooms ?? "—" }}</span>
                            </li>
                            <li class="meta-item">
                                <i class="icon icon-bath"></i>
                                <span class="text-variant-1">{{ __('ui.property.baths') }}:</span>
                                <span class="fw-6">{{ $property->features?->bathrooms ?? "—" }}</span>
                            </li>
                            <li class="meta-item">
                                <i class="icon icon-sqft"></i>
                                <span class="text-variant-1">{{ __('ui.property.area') }}:</span>
                                <span class="fw-6">{{ $property->features?->area ?? "—" }} m²</span>
                            </li>
                        </ul>
                    </div>
                    <div class="info-box">
                        <div class="label">{{ app()->getLocale() === 'en' ? 'Location' : 'Localisation' }}</div>
                        <p class="meta-item"><span class="icon icon-mapPin"></span><span class="text-variant-1">145
                                {{ collect([$property->address, $property->neighborhood, $property->city])->filter()->join(", ") }}</span></p>
                    </div>
                </div>

                <ul class="icon-box">
                    <li><a href="#" class="item">
                            <svg class="icon" width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="../www.w3.org/2000/svg.html">
                                <path
                                    d="M15.75 6.1875C15.75 4.32375 14.1758 2.8125 12.234 2.8125C10.7828 2.8125 9.53625 3.657 9 4.86225C8.46375 3.657 7.21725 2.8125 5.76525 2.8125C3.825 2.8125 2.25 4.32375 2.25 6.1875C2.25 11.6025 9 15.1875 9 15.1875C9 15.1875 15.75 11.6025 15.75 6.1875Z"
                                    stroke="#A3ABB0" stroke-width="1.5" stroke-linecap="round"
                                    stroke-linejoin="round" />
                            </svg>

                        </a></li>
                    <li><a href="#" class="item">
                            <svg class="icon" width="18" height="18" viewBox="0 0 18 18" fill="none"
                                xmlns="../www.w3.org/2000/svg.html">
                                <path
                                    d="M5.625 15.75L2.25 12.375M2.25 12.375L5.625 9M2.25 12.375H12.375M12.375 2.25L15.75 5.625M15.75 5.625L12.375 9M15.75 5.625H5.625"
                                    stroke="#A3ABB0" stroke-width="1.5" stroke-linecap="round"
                                    stroke-linejoin="round" />
                            </svg>

                        </a></li>
                    <li><a href="#" class="item">
                            <svg class="icon" width="18" height="18" viewBox="0 0 18 18" fill="none"
                                xmlns="../www.w3.org/2000/svg.html">
                                <path
                                    d="M5.41251 8.18022C5.23091 7.85345 4.94594 7.59624 4.60234 7.44895C4.25874 7.30167 3.87596 7.27265 3.51408 7.36645C3.1522 7.46025 2.83171 7.67157 2.60293 7.96722C2.37414 8.26287 2.25 8.62613 2.25 8.99997C2.25 9.37381 2.37414 9.73706 2.60293 10.0327C2.83171 10.3284 3.1522 10.5397 3.51408 10.6335C3.87596 10.7273 4.25874 10.6983 4.60234 10.551C4.94594 10.4037 5.23091 10.1465 5.41251 9.81972M5.41251 8.18022C5.54751 8.42322 5.62476 8.70222 5.62476 8.99997C5.62476 9.29772 5.54751 9.57747 5.41251 9.81972M5.41251 8.18022L12.587 4.19472M5.41251 9.81972L12.587 13.8052M12.587 4.19472C12.6922 4.39282 12.8358 4.56797 13.0095 4.70991C13.1832 4.85186 13.3834 4.95776 13.5985 5.02143C13.8135 5.08509 14.0392 5.10523 14.2621 5.08069C14.4851 5.05614 14.7009 4.98739 14.897 4.87846C15.093 4.76953 15.2654 4.62261 15.404 4.44628C15.5427 4.26995 15.6448 4.06775 15.7043 3.85151C15.7639 3.63526 15.7798 3.40931 15.751 3.18686C15.7222 2.96442 15.6494 2.74994 15.5368 2.55597C15.3148 2.17372 14.9518 1.89382 14.5256 1.77643C14.0995 1.65904 13.6443 1.71352 13.2579 1.92818C12.8715 2.14284 12.5848 2.50053 12.4593 2.92436C12.3339 3.34819 12.3797 3.80433 12.587 4.19472ZM12.587 13.8052C12.4794 13.999 12.4109 14.2121 12.3856 14.4323C12.3603 14.6525 12.3787 14.8756 12.4396 15.0887C12.5005 15.3019 12.6028 15.5009 12.7406 15.6746C12.8784 15.8482 13.0491 15.9929 13.2429 16.1006C13.4367 16.2082 13.6498 16.2767 13.87 16.302C14.0902 16.3273 14.3133 16.3089 14.5264 16.248C14.7396 16.1871 14.9386 16.0848 15.1122 15.947C15.2858 15.8092 15.4306 15.6385 15.5383 15.4447C15.7557 15.0534 15.8087 14.5917 15.6857 14.1612C15.5627 13.7307 15.2737 13.3668 14.8824 13.1493C14.491 12.9319 14.0293 12.8789 13.5989 13.0019C13.1684 13.1249 12.8044 13.4139 12.587 13.8052Z"
                                    stroke="#A3ABB0" stroke-width="1.5" stroke-linecap="round"
                                    stroke-linejoin="round" />
                            </svg>
                        </a></li>
                    <li><a href="#" class="item">
                            <svg class="icon" width="18" height="18" viewBox="0 0 18 18" fill="none"
                                xmlns="../www.w3.org/2000/svg.html">
                                <path
                                    d="M5.04 10.3718C4.86 10.3943 4.68 10.4183 4.5 10.4438M5.04 10.3718C7.66969 10.0418 10.3303 10.0418 12.96 10.3718M5.04 10.3718L4.755 13.5M12.96 10.3718C13.14 10.3943 13.32 10.4183 13.5 10.4438M12.96 10.3718L13.245 13.5L13.4167 15.3923C13.4274 15.509 13.4136 15.6267 13.3762 15.7378C13.3388 15.8489 13.2787 15.951 13.1996 16.0376C13.1206 16.1242 13.0244 16.1933 12.9172 16.2407C12.8099 16.288 12.694 16.3125 12.5767 16.3125H5.42325C4.92675 16.3125 4.53825 15.8865 4.58325 15.3923L4.755 13.5M4.755 13.5H3.9375C3.48995 13.5 3.06072 13.3222 2.74426 13.0057C2.42779 12.6893 2.25 12.2601 2.25 11.8125V7.092C2.25 6.28125 2.826 5.58075 3.62775 5.46075C4.10471 5.3894 4.58306 5.32764 5.0625 5.2755M13.2435 13.5H14.0618C14.2834 13.5001 14.5029 13.4565 14.7078 13.3718C14.9126 13.287 15.0987 13.1627 15.2555 13.006C15.4123 12.8493 15.5366 12.6632 15.6215 12.4585C15.7063 12.2537 15.75 12.0342 15.75 11.8125V7.092C15.75 6.28125 15.174 5.58075 14.3723 5.46075C13.8953 5.38941 13.4169 5.32764 12.9375 5.2755M12.9375 5.2755C10.3202 4.99073 7.67978 4.99073 5.0625 5.2755M12.9375 5.2755V2.53125C12.9375 2.0655 12.5595 1.6875 12.0938 1.6875H5.90625C5.4405 1.6875 5.0625 2.0655 5.0625 2.53125V5.2755M13.5 7.875H13.506V7.881H13.5V7.875ZM11.25 7.875H11.256V7.881H11.25V7.875Z"
                                    stroke="#A3ABB0" stroke-width="1.5" stroke-linecap="round"
                                    stroke-linejoin="round" />
                            </svg>
                        </a></li>

                </ul>

            </div>
        </div>
    </div>
</div>

<div>
    <div class="container">
        <div class="single-property-gallery">
            <div class="position-relative">
                <div dir="ltr" class="swiper sw-single">
                    <div class="swiper-wrapper">
                        @forelse($property->getMedia('images') as $image)
                            <div class="swiper-slide"><div class="image-sw-single"><img src="{{ $image->getUrl() }}" alt="{{ $property->title }}"></div></div>
                        @empty
                            @php($fallbackImage = asset('assets/images/banner/banner-property-12.jpg'))
                            <div class="swiper-slide"><div class="image-sw-single"><img src="{{ $fallbackImage }}" alt="{{ $property->title }}"></div></div>
                        @endforelse
                    </div>

                </div>

                <div class="box-navigation">
                    <div class="navigation swiper-nav-next nav-next-single"><span class="icon icon-arr-l"></span></div>
                    <div class="navigation swiper-nav-prev nav-prev-single"><span class="icon icon-arr-r"></span></div>
                </div>
            </div>

            {{-- <div dir="ltr" class="swiper thumbs-sw-pagi">
                <div class="swiper-wrapper">
                    @forelse($property->getMedia('images') as $image)
                        <div class="swiper-slide"><div class="img-thumb-pagi"><img src="{{ $image->getUrl() }}" alt="{{ $property->title }}"></div></div>
                    @empty
                        <div class="swiper-slide"><div class="img-thumb-pagi"><img src="{{ asset('assets/images/banner/thumb-sw1.jpg') }}" alt="{{ $property->title }}"></div></div>
                    @endforelse
                </div>
            </div> --}}
        </div>
    </div>
</div>

<section class="flat-section-v3 flat-property-detail">
    <div class="container">
        <div class="row">
            <div class="col-xl-8 col-lg-7">
                <div class="single-property-element single-property-desc">
                    <h5 class="fw-6 title">{{ __('ui.detail.description') }}</h5>
                    <p class="text-variant-1">{{ $property->description }}</p>
                    <p class="mt-8 text-variant-1">An ideal choice for sports and leisure enthusiasts who
                        will be able to take advantage of its swimming pool (11m x 5m), tennis court, gym
                        and sauna.</p>
                    <a href="#" class="btn-view"><span class="text">View More</span> </a>
                </div>
                <div class="single-property-element single-property-overview">
                    <h6 class="title fw-6">{{ __('ui.detail.overview') }}</h6>
                    <ul class="info-box">
                        <li class="item">
                            <a href="#" class="box-icon w-52"><i class="icon icon-house-line"></i></a>
                            <div class="content">
                                <span class="label">ID:</span>
                                <span>{{ $property->id }}</span>
                            </div>
                        </li>
                        <li class="item">
                            <a href="#" class="box-icon w-52"><i class="icon icon-sliders-horizontal"></i></a>
                            <div class="content">
                                <span class="label">{{ __('ui.detail.type') }}:</span>
                                <span>{{ ucfirst($property->type) }}</span>
                            </div>
                        </li>
                        <li class="item">
                            <a href="#" class="box-icon w-52"><i class="icon icon-garage"></i></a>
                            <div class="content">
                                <span class="label">Garages:</span>
                                <span>1</span>
                            </div>
                        </li>
                        <li class="item">
                            <a href="#" class="box-icon w-52"><i class="icon icon-bed1"></i></a>
                            <div class="content">
                                <span class="label">Bedrooms:</span>
                                <span>{{ $property->features?->bedrooms ?? "—" }} chambres</span>
                            </div>
                        </li>
                        <li class="item">
                            <a href="#" class="box-icon w-52"><i class="icon icon-bathtub"></i></a>
                            <div class="content">
                                <span class="label">Bathrooms:</span>
                                <span>{{ $property->features?->bathrooms ?? "—" }} salles de bain</span>
                            </div>
                        </li>
                        <li class="item">
                            <a href="#" class="box-icon w-52"><i class="icon icon-crop"></i></a>
                            <div class="content">
                                <span class="label">{{ __('ui.detail.lot_size') }}:</span>
                                <span>{{ $property->features?->lot_size ?? "—" }} m²</span>
                            </div>
                        </li>
                        <li class="item">
                            <a href="#" class="box-icon w-52"><i class="icon icon-hammer"></i></a>
                            <div class="content">
                                <span class="label">{{ __('ui.detail.year_built') }}:</span>
                                <span>{{ $property->features?->year_built ?? "—" }}</span>
                            </div>
                        </li>
                        <li class="item">
                            <a href="#" class="box-icon w-52"><i class="icon icon-ruler"></i></a>
                            <div class="content">
                                <span class="label">{{ __('ui.detail.size') }}:</span>
                                <span>{{ $property->features?->area ?? "—" }} m²</span>
                            </div>
                        </li>
                    </ul>
                </div>

                <div class="single-property-element single-property-map">
                    <h5 class="title fw-6">Map localisation</h5>
                    <iframe class="map"
                        src="https://www.google.com/maps/embed?pb=!1m14!1m12!1m3!1d135905.11693909427!2d-73.95165795400088!3d41.17584829642291!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!5e0!3m2!1sen!2s!4v1727094281524!5m2!1sen!2s"
                        height="478" style="border:0;" allowfullscreen="" loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </div>
            <div class="col-xl-4 col-lg-5">
                <div class="single-sidebar fixed-sidebar">
                    <div class="widget-box single-property-contact">
                        <h5 class="title fw-6">{{ __('ui.detail.contact_agent') }}</h5>
                        <div class="box-avatar">
                            <div class="avatar avt-100 round">
                                <img src="{{ asset('assets/images/avatar/avt-lg-single.jpg') }}" alt="avatar">
                            </div>
                            <div class="info">
                                <h6 class="name">{{ $property->agent?->name ?? "Agent non assigné" }}</h6>
                                <ul class="list">
                                    <li class="gap-4 d-flex align-items-center text-variant-1"><i
                                            class="icon icon-phone"></i>{{ $property->agent?->phone ?? "" }}</li>
                                    <li class="gap-4 d-flex align-items-center text-variant-1"><i
                                            class="icon icon-mail"></i>{{ $property->agent?->email ?? "" }}</li>
                                </ul>
                            </div>
                        </div>
                        <div action="#" class="contact-form">
                            <a href="https://wa.me/{{ preg_replace('/\D/', '', $property->agent?->phone ?? '') }}?text={{ rawurlencode("Je suis intéressé par le bien : " . $property->title) }}"
                                class="mb-2 tf-btn btn-view primary hover-btn-view w-100">
                                {{ app()->getLocale() === 'en' ? '{{ __('ui.detail.contact_whatsapp') }}' : 'Contacter via WhatsApp' }}<span class="icon icon-"></span>
                            </a>
                            <a href="tel:{{ $property->agent?->phone }}" class="mb-2 tf-btn btn-view light hover-btnview w-100">
                                 <span class="icon icon-arrow-right2"></span> {{ app()->getLocale() === 'en' ? 'Phone' : 'Téléphone' }} - {{ $property->agent?->phone }}
                            </a>
                            <a href="tel:{{ $property->agent?->phone }}" class="mb-2 tf-btn btn-view light hover-btn-view w-100">
                                <span class="icon icon-arrow-right2"></span> {{ app()->getLocale() === 'en' ? 'Email' : 'Courriel' }} - {{ $property->agent?->email }}
                            </a>
                            <a href="{{ route('financing.index', ['property_id' => $property->id]) }}" class="tf-btn btn-view light hover-btn-view w-100">
                                <span class="icon icon-arrow-right2"></span>{{ app()->getLocale() === 'en' ? '{{ __('ui.detail.loan') }}' : '{{ __('ui.detail.loan') }}' }}
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

</section>
@endsection

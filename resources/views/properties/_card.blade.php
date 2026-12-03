<div class="{{ $columnClass ?? 'col-md-6' }}">
    <div class="homelengo-box">
        <div class="archive-top">
            <a href="{{ route('properties.show', $property) }}" class="images-group">
                <div class="images-style">
                    @php($image = $property->getFirstMediaUrl('images') ?: asset('assets/images/home/house-7.jpg'))
                    <img class="lazyload" data-src="{{ $image }}" src="{{ $image }}" alt="{{ $property->title }}">
                </div>
                <div class="top">
                    <ul class="gap-6 d-flex">
                        @if($property->verified)<li class="flag-tag primary">{{ __('ui.property.verified') }}</li>@endif
                        <li class="flag-tag style-1">{{ $property->listing_type === 'rent' ? __('ui.property.rent') :
                            __('ui.property.sale') }}</li>
                    </ul>
                </div>
                <div class="bottom"><i class="icon icon-location"></i>
                    {{ collect([$property->address, $property->neighborhood, $property->city])->filter()->join(', ') ?:
                    __('ui.property.address_missing') }}
                </div>
            </a>
        </div>
        <div class="archive-bottom">
            <div class="content-top">
                <h6 class="text-capitalize"><a href="{{ route('properties.show', $property) }}" class="link">{{
                        $property->title }}</a></h6>
                <ul class="meta-list">
                    @if($property->features?->bedrooms)<li class="item"><i class="icon icon-bed"></i><span
                            class="text-variant-1">{{ __('ui.property.beds') }} :</span><span class="fw-6">{{
                            $property->features->bedrooms }}</span></li>@endif
                    @if($property->features?->bathrooms)<li class="item"><i class="icon icon-bath"></i><span
                            class="text-variant-1">{{ __('ui.property.baths') }} :</span><span class="fw-6">{{
                            $property->features->bathrooms }}</span></li>@endif
                    @if($property->features?->area)<li class="item"><i class="icon icon-sqft"></i><span
                            class="text-variant-1">{{ __('ui.property.area') }} :</span><span class="fw-6">{{
                            number_format((float) $property->features->area, 0, ',', ' ') }} m²</span></li>@endif
                </ul>
            </div>
            <div class="content-bottom">
                <h6 class="price">
                    {{ $property->currency }}
                    {{ number_format((float) $property->price, 0, ',', ' ') }}
                    {{ $property->listing_type === 'rent' ? ' ' . __('ui.property.monthly') : '' }}
                </h6>

                @auth
                    @php($isFavorite = (bool) ($property->is_favorite ?? false))
                    @php($favoriteLabel = $isFavorite
                        ? (app()->getLocale() === 'en' ? 'Remove from favorites' : 'Retirer des favoris')
                        : (app()->getLocale() === 'en' ? 'Add to favorites' : 'Ajouter aux favoris'))
                    <form method="POST"
                        action="{{ $isFavorite ? route('account.favorites.destroy', $property) : route('account.favorites.store', $property) }}"
                        class="mt-2 text-end">
                        @csrf
                        @if($isFavorite) @method('DELETE') @endif
                        <button class="border btn btn-light" type="submit" title="{{ $favoriteLabel }}" aria-label="{{ $favoriteLabel }}">
                            @if($isFavorite)
                                <svg width="22" height="22" viewBox="0 0 22 22" fill="#ed2337" xmlns="../www.w3.org/2000/svg.html">
                                    <g>
                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                            d="M2.63385 10.6318C1.65026 7.56096 2.79976 4.05104 6.02368 3.01246C7.71951 2.46521 9.59135 2.78788 11.0012 3.84846C12.3349 2.81721 14.2755 2.46888 15.9695 3.01246C19.1934 4.05104 20.3503 7.56096 19.3676 10.6318C17.8368 15.4993 11.0012 19.2485 11.0012 19.2485C11.0012 19.2485 4.21601 15.5561 2.63385 10.6318Z"
                                            stroke="#ed2337" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                        <path d="M14.668 6.14258C15.6488 6.45974 16.3418 7.33516 16.4252 8.36274" stroke="#ed2337"
                                            stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                    </g>
                                </svg>
                            @else
                                <svg width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="../www.w3.org/2000/svg.html">
                                    <g>
                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                            d="M2.63385 10.6318C1.65026 7.56096 2.79976 4.05104 6.02368 3.01246C7.71951 2.46521 9.59135 2.78788 11.0012 3.84846C12.3349 2.81721 14.2755 2.46888 15.9695 3.01246C19.1934 4.05104 20.3503 7.56096 19.3676 10.6318C17.8368 15.4993 11.0012 19.2485 11.0012 19.2485C11.0012 19.2485 4.21601 15.5561 2.63385 10.6318Z"
                                            stroke="grey" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                        <path d="M14.668 6.14258C15.6488 6.45974 16.3418 7.33516 16.4252 8.36274" stroke="grey"
                                            stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                    </g>
                                </svg>
                            @endif
                        </button>
                    </form>
                @endauth
            </div>
        </div>
    </div>
</div>

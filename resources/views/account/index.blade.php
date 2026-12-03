@extends('layouts::app')

@section('title', app()->getLocale() === 'en' ? 'My dashboard' : 'Mon espace')

@section('body')
@php($english = app()->getLocale() === 'en')
<div class="main-content-inner">
    <div class="wrapper-content row">
        <div class="col-12">
            <section class="pt-4 flat-section">
                <div class="px-3 container-fluid px-lg-4">
                    <div class="flex-wrap gap-3 mb-4 d-flex justify-content-between align-items-center">
                        <div><span class="text-subtitle text-primary">{{ $english ? 'Welcome back' : 'Bon retour'
                                }}</span>
                            <h1 class="mt-2 mb-0 h3">{{ $user->name }}</h1>
                        </div>
                        {{-- <a class="tf-btn primary" href="{{ route('account.profile') }}">{{ $english ? 'Manage my
                            profile' : 'Gérer
                            mon profil' }} <i class="icon icon-arrow-right2 ms-2"></i></a> --}}
                    </div>
                    @if(session('status'))<div class="alert alert-success">{{ session('status') }}</div>@endif
                    <div class="mb-4 row g-3 ">
                        @foreach([
                        [$english ? 'My properties' : 'Mes biens', $propertyCount, 'icon-listing'],
                        [$english ? 'Pending visits' : 'Visites en attente', $pendingVisits, 'icon-pending'],
                        [$english ? 'Favorites' : 'Favoris', $favoriteCount, 'icon-favorite'],
                        [$english ? 'Financing requests' : 'Demandes de financement', $financingCount, 'icon-review'],
                        ] as [$label, $number, $icon])
                        <div class="col-6 col-xl-3">
                            <div
                                class="p-3 bg-white border counter-box h-100 d-flex justify-content-between align-items-center rounded-4">
                                <div class="content-box">
                                    <div class="title-count text-variant-1">{{ $label }}</div>
                                    <div class="box-count">
                                        <h3 class="mb-0 fw-8">{{ number_format($number) }}</h3>
                                    </div>
                                </div>
                                <div class="box-icon"><span class="icon {{ $icon }}"></span></div>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <div class="widget-box-2 wd-listing">
                        <div class="flex-wrap gap-2 mb-3 d-flex justify-content-between align-items-center">
                            <div>
                                <h2 class="mb-1 h5">{{ $english ? 'Recent properties' : 'Biens récents' }}</h2>
                                <p class="mb-0 text-variant-1">{{ $english ? 'Properties assigned to or owned by your
                                    account.' :
                                    'Biens liés à votre compte.' }}</p>
                            </div>
                            <a class="tf-btn btn-line" href="{{ route('properties.index') }}">{{ $english ? 'Browse
                                properties' :
                                'Voir les biens' }}</a>
                        </div>
                        @if($recentProperties->isNotEmpty())
                        <div class="row g-4">
                            @foreach($recentProperties as $property)
                            @include('properties._card', ['property' => $property, 'columnClass' => 'col-12 col-md-6
                            col-xl-3'])
                            @endforeach
                        </div>
                        @if($recentProperties->hasPages())<div class="mt-4">{{ $recentProperties->links() }}</div>@endif
                        @else
                        <div class="px-3 py-5 text-center rounded-4 bg-light">
                            <h3 class="h6">
                                {{ $english ? 'No property is linked to your account yet.' : 'Aucun bien n’est encore
                                lié à votre compte.' }}
                            </h3>
                            <a href="{{ route('properties.index') }}" class="mt-2 tf-btn primary">
                                {{$english ? 'Explore properties' : 'Découvrir les biens' }}</a>
                        </div>
                        @endif
                    </div>
                </div>
            </section>
        </div>
    </div>
</div>
@endsection

<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>B-Realty - Immobilier pour la Diaspora Congolaise</title>
<link rel="icon" type="image/x-icon" href="{{ asset('assets/images/logo/favicon.png') }}">

<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Montserrat:wght@400;500;600;700;800&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

{{-- <link rel="stylesheet" href="{{ asset('assets/css/app.css') }}"> --}}
<link rel="stylesheet" href="{{ asset('assets/css/realty-template.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/realty-header.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/realty-card.css') }}">
<link href="{{ asset('assets/css/realty-property.css') }}" rel="stylesheet">
<link href="{{ asset('assets/css/realty-properties.css') }}" rel="stylesheet">
<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/realty-home.css') }}" />
<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/realty-card.css') }}" />
<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/realty-footer.css') }}" /
>
@if (request()->routeIs('home', 'properties.index', 'services.index', 'partners.index', 'financing.index'))
    <link rel="stylesheet" href="{{ asset('assets/css/realty-public-pages.css') }}">
@endif

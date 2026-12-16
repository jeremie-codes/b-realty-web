<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', 'B-Realty') | B-Realty</title>
<link rel="icon" type="image/x-icon" href="{{ asset('assets/images/logo/favico.png') }}">

<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">

{{-- <link rel="stylesheet" href="{{ asset('assets/css/app.css') }}"> --}}
<link rel="stylesheet" href="{{ asset('assets/css/realty-template.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/realty-header.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/realty-card.css') }}">
<link href="{{ asset('assets/css/realty-property.css') }}" rel="stylesheet">
<link href="{{ asset('assets/css/realty-properties.css') }}" rel="stylesheet">
<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/realty-home.css') }}" />
<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/realty-card.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/css/realty-footer.css') }}">
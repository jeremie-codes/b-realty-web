<!-- Javascript -->
<script type="text/javascript" src="{{ asset('assets/js/bootstrap.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('assets/js/jquery.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('assets/js/swiper-bundle.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('assets/js/carousel.js') }}"></script>
<script type="text/javascript" src="{{ asset('assets/js/plugin.js') }}"></script>
<script type="text/javascript" src="{{ asset('assets/js/jquery.nice-select.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('assets/js/rangle-slider.js') }}"></script>
<script type="text/javascript" src="{{ asset('assets/js/animation_heading.js') }}"></script>
<script type="text/javascript" src="{{ asset('assets/js/shortcodes.js') }}"></script>
<script type="text/javascript" src="{{ asset('assets/js/main.js') }}"></script>

@if(session('auth_modal'))<script>document.addEventListener('DOMContentLoaded', function () { const modal = document.getElementById(@json(session('auth_modal'))); if (modal && window.bootstrap) bootstrap.Modal.getOrCreateInstance(modal).show(); });</script>@endif

@if(session('auth_modal'))<script>document.addEventListener('DOMContentLoaded', function () { const modal = document.getElementById(@json(session('auth_modal'))); if (modal && window.bootstrap) bootstrap.Modal.getOrCreateInstance(modal).show(); });</script>@endif

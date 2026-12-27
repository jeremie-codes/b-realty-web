<nav class="ra-sidebar" aria-label="{{ $locale === 'en' ? 'Account navigation' : 'Navigation du compte' }}">
    <div class="ra-sidebar-user">
        <span class="ra-sidebar-avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr(trim(auth()->user()->name), 0, 1)) }}</span>
        <div>
            <strong>{{ auth()->user()->name }}</strong>
            <span>{{ $locale === 'en' ? 'My account' : 'Mon compte' }}</span>
        </div>
    </div>

    <div class="ra-sidebar-title">{{ $locale === 'en' ? 'Account menu' : 'Menu du compte' }}</div>
    <a class="ra-sidebar-link {{ request()->routeIs('account.index') ? 'is-active' : '' }}"
        href="{{ route('account.index') }}" @if (request()->routeIs('account.index')) aria-current="page" @endif>
        {{ $locale === 'en' ? 'Dashboard' : 'Tableau de bord' }}
    </a>
    <a class="ra-sidebar-link {{ request()->routeIs('account.profile') ? 'is-active' : '' }}"
        href="{{ route('account.profile') }}" @if (request()->routeIs('account.profile')) aria-current="page" @endif>
        {{ __('ui.nav.profile') }}
    </a>
    <a class="ra-sidebar-link {{ request()->routeIs('account.favorites*') ? 'is-active' : '' }}"
        href="{{ route('account.favorites') }}" @if (request()->routeIs('account.favorites*')) aria-current="page" @endif>
        {{ $locale === 'en' ? 'Favorites' : 'Mes favoris' }}
    </a>

    <a class="ra-sidebar-link {{ request()->routeIs('account.agent-representation.*') ? 'is-active' : '' }}"
        href="{{ route('account.agent-representation.index') }}">
        {{ $locale === 'en' ? 'Agent support' : 'Accompagnement agent' }}
    </a>

    @if (auth()->user()->isVerifiedAgent())
        <a class="ra-sidebar-link {{ request()->routeIs('account.properties.index', 'account.properties.edit') ? 'is-active' : '' }}"
            href="{{ route('account.properties.index') }}"
            @if (request()->routeIs('account.properties.index', 'account.properties.edit')) aria-current="page" @endif>
            {{ $locale === 'en' ? 'My properties' : 'Mes biens' }}
        </a>
        <a class="ra-sidebar-link {{ request()->routeIs('account.properties.create') ? 'is-active' : '' }}"
            href="{{ route('account.properties.create') }}"
            @if (request()->routeIs('account.properties.create')) aria-current="page" @endif>
            {{ $locale === 'en' ? 'Add a property' : 'Ajouter un bien' }}
        </a>
        <a class="ra-sidebar-link {{ request()->routeIs('account.viewing-requests*') ? 'is-active' : '' }}"
            href="{{ route('account.viewing-requests.index') }}"
            @if (request()->routeIs('account.viewing-requests*')) aria-current="page" @endif>
            {{ $locale === 'en' ? 'Viewing requests' : 'Demandes de visite' }}
        </a>
    @endif

    <a class="ra-sidebar-link" href="{{ route('home') }}">
        {{ $locale === 'en' ? 'Back to website' : 'Retour au site' }}
    </a>

    <form class="ra-sidebar-logout" method="POST" action="{{ route('logout') }}">
        @csrf
        <button class="ra-sidebar-link" type="submit">{{ __('ui.nav.logout') }}</button>
    </form>
</nav>

@php($locale = $locale ?? app()->getLocale())
@php($isFavorite = (bool) ($property->is_favorite ?? false))

@auth
    <form class="{{ $modifier }}-favorite-form" method="POST"
        action="{{ $isFavorite ? route('account.favorites.destroy', $property) : route('account.favorites.store', $property) }}">
        @csrf
        @if ($isFavorite)
            @method('DELETE')
        @endif
        <button class="{{ $modifier }}-favorite-button" type="submit"
            aria-label="{{ $isFavorite ? ($locale === 'en' ? 'Remove from favorites' : 'Retirer des favoris') : ($locale === 'en' ? 'Add to favorites' : 'Ajouter aux favoris') }}"
            aria-pressed="{{ $isFavorite ? 'true' : 'false' }}">
            @if ($isFavorite)
                <svg viewBox="0 0 24 24" fill="#dc3545" stroke="#dc3545" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8l1.1 1.1L12 21l7.8-7.5 1.1-1.1a5.5 5.5 0 0 0-.1-7.8z" />
                </svg>
            @else
                <svg class="icon icon-heart" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8l1.1 1.1L12 21l7.8-7.5 1.1-1.1a5.5 5.5 0 0 0-.1-7.8z" />
                </svg>
            @endif
        </button>
    </form>
@endauth

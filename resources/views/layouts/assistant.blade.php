<link rel="stylesheet" href="{{ asset('assets/css/assistant.css') }}">
<section class="br-assistant" data-endpoint="{{ route('assistant.message', ['locale' => app()->getLocale()]) }}" aria-label="{{ app()->getLocale() === 'en' ? 'AI assistant' : 'Assistant' }}">
    <div class="br-assistant__panel" id="br-assistant-panel" hidden>
        <header class="br-assistant__header">
            <div class="br-assistant__identity"><span class="br-assistant__avatar" aria-hidden="true">✦</span><div><strong>{{ app()->getLocale() === 'en' ? 'B-Realty assistant' : 'Assistant B-Realty' }}</strong><small>{{ app()->getLocale() === 'en' ? 'Here to help' : 'À votre écoute' }}</small></div></div>
            <button class="br-assistant__close" type="button" aria-label="{{ app()->getLocale() === 'en' ? 'Close assistant' : 'Fermer l’assistant' }}">×</button>
        </header>
        <div class="br-assistant__messages" aria-live="polite" aria-relevant="additions">
            <p class="br-assistant__bubble br-assistant__bubble--bot">{{ app()->getLocale() === 'en' ? 'Hello! How can I help you today?' : 'Bonjour ! Comment puis-je vous aider ?' }}</p>
            <div class="br-assistant__suggestions">
                @if (app()->getLocale() === 'en')
                    <button type="button">How do I find a property?</button><button type="button">How does financing work?</button>
                @else
                    <button type="button">Comment trouver un bien ?</button><button type="button">Comment fonctionne le financement ?</button>
                @endif
            </div>
        </div>
        <form class="br-assistant__form">
            <label class="sr-only" for="br-assistant-input">{{ app()->getLocale() === 'en' ? 'Your question' : 'Votre question' }}</label>
            <input id="br-assistant-input" name="message" maxlength="1000" autocomplete="off" placeholder="{{ app()->getLocale() === 'en' ? 'Ask a question…' : 'Posez votre question…' }}" required>
            <button type="submit" aria-label="{{ app()->getLocale() === 'en' ? 'Send' : 'Envoyer' }}"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 11.5 21 3l-6.5 18-3.2-7.3L3 11.5Zm8.3 2.2L21 3"/></svg></button>
        </form>
    </div>
    <button class="br-assistant__launcher" type="button" aria-controls="br-assistant-panel" aria-expanded="false" aria-label="{{ app()->getLocale() === 'en' ? 'Open AI assistant' : 'Ouvrir l’assistant' }}">
        <svg class="br-assistant__spark" viewBox="0 0 24 24" aria-hidden="true"><path d="m12 2 1.8 6.2L20 10l-6.2 1.8L12 18l-1.8-6.2L4 10l6.2-1.8L12 2Zm7 13 .9 2.1L22 18l-2.1.9L19 21l-.9-2.1L16 18l2.1-.9L19 15Z"/></svg>
        <span>{{ app()->getLocale() === 'en' ? 'Ask us' : 'Une question ?' }}</span>
    </button>
</section>
<script src="{{ asset('assets/js/assistant.js') }}" defer></script>

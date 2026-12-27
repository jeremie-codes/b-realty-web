(function () {
    var root = document.querySelector('.br-assistant');
    if (!root) return;
    var panel = root.querySelector('.br-assistant__panel');
    var launcher = root.querySelector('.br-assistant__launcher');
    var close = root.querySelector('.br-assistant__close');
    var messages = root.querySelector('.br-assistant__messages');
    var form = root.querySelector('.br-assistant__form');
    var input = form.querySelector('input');
    var submit = form.querySelector('button[type="submit"]');
    var locale = document.documentElement.lang === 'en' ? 'en' : 'fr';

    function setOpen(open) {
        panel.hidden = !open;
        launcher.setAttribute('aria-expanded', String(open));
        if (open) input.focus();
    }
    function addMessage(text, type) {
        var node = document.createElement('p');
        node.className = 'br-assistant__bubble br-assistant__bubble--' + type;
        node.textContent = text;
        messages.appendChild(node);
        messages.scrollTop = messages.scrollHeight;
        return node;
    }
    async function send(text) {
        text = text.trim();
        if (!text || submit.disabled) return;
        var suggestions = messages.querySelector('.br-assistant__suggestions');
        if (suggestions) suggestions.remove();
        addMessage(text, 'user');
        input.value = '';
        submit.disabled = true;
        var pending = addMessage(locale === 'en' ? 'Thinking…' : 'Je réfléchis…', 'bot');
        try {
            var response = await fetch(root.dataset.endpoint, {
                method: 'POST',
                headers: {'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content},
                body: JSON.stringify({message: text})
            });
            var data = await response.json();
            if (!response.ok) throw new Error(data.message || 'Request failed');
            pending.textContent = data.reply;
        } catch (error) {
            pending.textContent = locale === 'en' ? 'Sorry, I could not answer right now. Please try again.' : 'Désolé, je ne peux pas répondre pour le moment. Réessayez dans un instant.';
            pending.classList.add('br-assistant__bubble--error');
        } finally {
            submit.disabled = false;
            input.focus();
            messages.scrollTop = messages.scrollHeight;
        }
    }
    launcher.addEventListener('click', function () { setOpen(panel.hidden); });
    close.addEventListener('click', function () { setOpen(false); launcher.focus(); });
    form.addEventListener('submit', function (event) { event.preventDefault(); send(input.value); });
    messages.addEventListener('click', function (event) {
        if (event.target.matches('.br-assistant__suggestions button')) send(event.target.textContent);
    });
    document.addEventListener('keydown', function (event) { if (event.key === 'Escape' && !panel.hidden) setOpen(false); });
})();

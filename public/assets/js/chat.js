/**
 * Chatbot « Conseils IA » : envoie le message en AJAX (fetch) et affiche la réponse.
 * Tout le texte est inséré avec textContent (jamais innerHTML) pour éviter le XSS.
 */
(function () {
    var root = document.getElementById('chat');
    if (!root) return;

    var log = document.getElementById('chatLog');
    var chipsBox = document.getElementById('chatChips');
    var form = document.getElementById('chatForm');
    var input = document.getElementById('chatInput');
    var send = document.getElementById('chatSend');
    var errBox = document.getElementById('chatError');
    var categories = JSON.parse(root.dataset.categories || '[]');
    var history = JSON.parse(root.dataset.history || '[]');

    function el(tag, cls, text) {
        var n = document.createElement(tag);
        if (cls) n.className = cls;
        if (text !== undefined) n.textContent = text;
        return n;
    }

    function scrollDown() { log.scrollTop = log.scrollHeight; }

    function addUser(text) {
        var row = el('div', 'msg msg--user');
        row.appendChild(el('div', 'msg__bubble', text));
        log.appendChild(row);
    }

    function addBot(rep) {
        var row = el('div', 'msg msg--bot');
        var bubble = el('div', 'msg__bubble');
        bubble.appendChild(el('p', 'msg__text', rep.text));
        (rep.cards || []).forEach(function (c) {
            var card = el('div', 'msg__card');
            card.appendChild(el('span', 'badge badge--dark', c.categorie));
            card.appendChild(el('strong', '', c.titre));
            card.appendChild(el('p', '', c.texte));
            if (c.pourquoi) card.appendChild(el('small', 'msg__why', c.pourquoi));
            if (c.astuces && c.astuces.length) {
                var ul = el('ul', 'msg__tips');
                c.astuces.forEach(function (a) {
                    ul.appendChild(el('li', '', a.titre + ' : ' + a.description + (a.duree ? ' (' + a.duree + ' min)' : '')));
                });
                card.appendChild(ul);
            }
            bubble.appendChild(card);
        });
        row.appendChild(bubble);
        log.appendChild(row);
    }

    function setChips(list) {
        chipsBox.textContent = '';
        (list || []).forEach(function (label) {
            var b = el('button', 'chip', label);
            b.type = 'button';
            b.addEventListener('click', function () { envoyer(label); });
            chipsBox.appendChild(b);
        });
    }

    function setProfil(text) {
        var p = document.getElementById('chatProfil');
        p.textContent = text ? 'Mon profil → ' + text : '';
        p.hidden = !text;
    }

    function showError(text) {
        errBox.textContent = text;
        errBox.hidden = text === '';
    }

    function typing(on) {
        var t = document.getElementById('typing');
        if (on && !t) {
            t = el('div', 'msg msg--bot');
            t.id = 'typing';
            var b = el('div', 'msg__bubble typing');
            b.appendChild(el('span')); b.appendChild(el('span')); b.appendChild(el('span'));
            t.appendChild(b);
            log.appendChild(t);
            scrollDown();
        } else if (!on && t) {
            t.remove();
        }
    }

    function envoyer(texte) {
        texte = texte.trim();
        // Validation JS : obligatoire, 500 caractères max (le PHP revérifie).
        if (texte === '') { showError('Veuillez écrire un message.'); input.focus(); return; }
        if (texte.length > 500) { showError('Le message ne doit pas dépasser 500 caractères.'); return; }
        showError('');

        addUser(texte);
        input.value = '';
        setChips([]);
        send.disabled = true;
        typing(true);

        var body = new URLSearchParams();
        body.append('csrf', root.dataset.csrf);
        body.append('message', texte);

        fetch(root.dataset.url, { method: 'POST', body: body, headers: { 'Accept': 'application/json' } })
            .then(function (r) { return r.json().then(function (j) { return { ok: r.ok, data: j }; }); })
            .then(function (res) {
                setTimeout(function () {
                    typing(false);
                    if (!res.ok) { showError(res.data.erreur || 'Une erreur est survenue.'); return; }
                    addBot(res.data);
                    setProfil(res.data.profil);
                    setChips(res.data.chips);
                    scrollDown();
                }, 500);
            })
            .catch(function () { typing(false); showError('Impossible de joindre le serveur.'); })
            .then(function () { setTimeout(function () { send.disabled = false; input.focus(); }, 500); });
    }

    form.addEventListener('submit', function (e) { e.preventDefault(); envoyer(input.value); });

    // Affichage de l'historique gardé en session, sinon message d'accueil.
    if (history.length) {
        history.forEach(function (m) { m.role === 'user' ? addUser(m.text) : addBot(m); });
        var last = history[history.length - 1];
        setChips(last.role === 'bot' ? last.chips : categories);
        setProfil(last.role === 'bot' ? last.profil : '');
    } else {
        addBot({ text: "Bonjour ! Je suis l'assistant bien-être WELLUP. Sur quel sujet voulez-vous des conseils ?", cards: [] });
        setChips(categories);
    }
    scrollDown();
})();

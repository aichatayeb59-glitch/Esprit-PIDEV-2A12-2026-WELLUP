// WELLUP - validation côté client du formulaire d'inscription (Partie 2)
(function () {
    const form = document.getElementById('registerForm');
    if (!form) return;

    const rules = {
        nom:      v => /^[A-Za-zÀ-ÿ '\-]{2,60}$/.test(v.trim()) || 'Nom invalide (2 à 60 lettres).',
        prenom:   v => /^[A-Za-zÀ-ÿ '\-]{2,60}$/.test(v.trim()) || 'Prénom invalide (2 à 60 lettres).',
        username: v => /^[A-Za-z0-9_.]{3,30}$/.test(v.trim()) || "Nom d'utilisateur : 3 à 30 caractères (lettres, chiffres, _ .).",
        email:    v => /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(v.trim()) || 'Adresse e-mail invalide.',
        password: v => (v.length >= 8 && /[A-Z]/.test(v) && /[a-z]/.test(v) && /\d/.test(v))
                       || '8 caractères min., une majuscule, une minuscule et un chiffre.',
        confirm_password: v => v === form.elements.password.value || 'Les mots de passe ne correspondent pas.'
    };

    function check(input) {
        const rule = rules[input.name];
        if (!rule) return true;
        const res = rule(input.value);
        const msg = input.parentElement.querySelector('.error');
        if (res === true) {
            input.classList.remove('invalid');
            input.classList.add('valid');
            if (msg) msg.textContent = '';
            return true;
        }
        input.classList.remove('valid');
        input.classList.add('invalid');
        if (msg) msg.textContent = res;
        return false;
    }

    Object.keys(rules).forEach(name => {
        const input = form.elements[name];
        if (input) input.addEventListener('blur', () => check(input));
    });

    // Indicateur de force du mot de passe
    const bar = document.getElementById('strengthBar');
    const passwordInput = form.elements.password;\n    if (passwordInput) passwordInput.addEventListener('input', () => {
        const v = form.password.value;
        let score = 0;
        if (v.length >= 8) score++;
        if (/[A-Z]/.test(v) && /[a-z]/.test(v)) score++;
        if (/\d/.test(v)) score++;
        if (/[^A-Za-z0-9]/.test(v)) score++;
        const colors = ['#dc2626', '#f97316', '#eab308', '#16a34a'];
        bar.style.width = (score * 25) + '%';
        bar.style.background = colors[Math.max(score - 1, 0)];
    });

    form.addEventListener('submit', e => {
        let ok = true;
        Object.keys(rules).forEach(name => {
            const input = form.elements[name];
            if (input && !check(input)) ok = false;
        });
        if (!ok) e.preventDefault();
    });
})();

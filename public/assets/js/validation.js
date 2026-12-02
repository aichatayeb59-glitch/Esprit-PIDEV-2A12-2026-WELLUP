/**
 * Validation côté client (JavaScript) des formulaires du module.
 * La validation PHP côté serveur reste la référence (cf. ConseilController).
 * Les formulaires portent l'attribut data-validate.
 */
(function () {
    function msg(field) {
        var v = field.value.trim(), label = field.dataset.label || 'Ce champ';
        if (field.required && v === '') return label + ' est obligatoire.';
        if (field.tagName === 'SELECT') return '';
        if (v !== '' && field.minLength > 0 && v.length < field.minLength)
            return label + ' doit contenir au moins ' + field.minLength + ' caractères.';
        if (field.maxLength > 0 && v.length > field.maxLength)
            return label + ' ne doit pas dépasser ' + field.maxLength + ' caractères.';
        if (field.type === 'number' && v !== '') {
            var n = Number(v);
            if (!Number.isInteger(n) || (field.min && n < Number(field.min)) || (field.max && n > Number(field.max)))
                return label + ' doit être un entier entre ' + field.min + ' et ' + field.max + '.';
        }
        return '';
    }

    function show(field, text) {
        var box = field.closest('.field');
        var err = box.querySelector('.error.js');
        box.classList.toggle('has-error', text !== '' || !!box.querySelector('.error:not(.js)'));
        if (text === '') { if (err) err.remove(); return; }
        if (!err) {
            err = document.createElement('small');
            err.className = 'error js';
            box.appendChild(err);
        }
        err.textContent = text;
    }

    document.querySelectorAll('form[data-validate]').forEach(function (form) {
        var fields = form.querySelectorAll('input[type=text], input[type=number], select, textarea');
        fields.forEach(function (f) {
            f.addEventListener('blur', function () { show(f, msg(f)); });
            f.addEventListener('input', function () { if (f.closest('.field').querySelector('.error.js')) show(f, msg(f)); });
        });
        form.addEventListener('submit', function (e) {
            var ok = true, first = null;
            fields.forEach(function (f) {
                var m = msg(f);
                show(f, m);
                if (m !== '') { ok = false; first = first || f; }
            });
            if (!ok) { e.preventDefault(); first.focus(); }
        });
    });
})();

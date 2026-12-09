/* Validation côté navigateur (confort). Le serveur revérifie toujours tout. */
(function () {
  'use strict';

  function showErrors(form, errors) {
    var old = form.querySelector('.js-errors');
    if (old) { old.remove(); }
    var box = document.createElement('div');
    box.className = 'alert alert-error js-errors';
    box.setAttribute('role', 'alert');
    var ul = document.createElement('ul');
    ul.style.cssText = 'margin:0;padding-left:1.1em';
    errors.forEach(function (msg) {
      var li = document.createElement('li');
      li.textContent = msg;
      ul.appendChild(li);
    });
    box.appendChild(ul);
    form.insertBefore(box, form.firstChild);
    box.scrollIntoView({ behavior: 'smooth', block: 'center' });
  }

  var rules = {
    'form-declaration': function (f) {
      var e = [];
      var ref = f.elements['ref_d17'].value.trim();
      var exp = f.elements['expediteur'].value.replace(/\s+/g, '');
      if (!/^[A-Za-z0-9-]{6,40}$/.test(ref)) { e.push('Le numéro de transaction doit contenir 6 à 40 lettres, chiffres ou tirets.'); }
      if (!/^\d{8}$/.test(exp)) { e.push('Votre numéro D17 doit contenir exactement 8 chiffres.'); }
      return e;
    },
    'form-compte': function (f) {
      var e = [];
      if (f.elements['libelle'].value.trim() === '') { e.push('Le libellé est obligatoire.'); }
      if (f.elements['titulaire'].value.trim() === '') { e.push('Le titulaire est obligatoire.'); }
      if (!/^\d{8,20}$/.test(f.elements['numero_d17'].value.replace(/\s+/g, ''))) { e.push('Le numéro D17 doit contenir 8 à 20 chiffres.'); }
      return e;
    },
    'form-offre': function (f) {
      var e = [];
      var prix = parseFloat(f.elements['prix'].value.replace(',', '.'));
      var duree = parseInt(f.elements['duree_jours'].value, 10);
      if (f.elements['nom'].value.trim() === '') { e.push('Le nom de l’offre est obligatoire.'); }
      if (isNaN(prix) || prix < 0) { e.push('Le prix doit être un nombre positif ou nul.'); }
      if (isNaN(duree) || duree < 1) { e.push('La durée doit être d’au moins 1 jour.'); }
      return e;
    }
  };

  Object.keys(rules).forEach(function (id) {
    var form = document.getElementById(id);
    if (!form) { return; }
    form.setAttribute('novalidate', 'novalidate');
    form.addEventListener('submit', function (ev) {
      var errors = rules[id](form);
      if (errors.length) { ev.preventDefault(); showErrors(form, errors); }
    });
  });

  // Champs numériques : on retire tout caractère qui n'est pas un chiffre.
  ['expediteur', 'numero_d17'].forEach(function (name) {
    document.querySelectorAll('input[name="' + name + '"]').forEach(function (inp) {
      inp.addEventListener('input', function () { inp.value = inp.value.replace(/[^\d\s]/g, ''); });
    });
  });
  // Rejet d'un paiement : motif obligatoire (5 caractères minimum).
  document.querySelectorAll('form.form-rejet').forEach(function (f) {
    var m = f.elements['motif'];
    m.addEventListener('input', function () { m.setCustomValidity(''); });
    f.addEventListener('submit', function (ev) {
      if (m.value.trim().length < 5) {
        ev.preventDefault();
        m.setCustomValidity('Indiquez un motif d’au moins 5 caractères.');
        m.reportValidity();
      }
    });
  });
})();

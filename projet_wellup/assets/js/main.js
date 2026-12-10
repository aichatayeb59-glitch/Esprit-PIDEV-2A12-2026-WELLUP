// Scripts unifiés WELLUP (UI, Navigation, Validation formulaires & Filtres)
document.addEventListener('DOMContentLoaded', () => {
    // 1. Preloader
    const preloader = document.getElementById('preloader');
    if (preloader) {
        preloader.classList.add('hide');
    }

    // 2. Menu mobile (FrontOffice)
    const navBtn = document.querySelector('[data-nav-toggle]');
    const navLinks = document.getElementById('navLinks');
    if (navBtn && navLinks) {
        navBtn.addEventListener('click', () => {
            navLinks.classList.toggle('open');
        });
    }

    // 3. Sidebar (BackOffice)
    const sbBtn = document.querySelector('[data-sidebar-toggle]');
    const overlay = document.querySelector('[data-overlay]');
    if (sbBtn) {
        sbBtn.addEventListener('click', () => {
            if (window.innerWidth <= 900) {
                document.body.classList.toggle('sidebar-open');
            } else {
                document.body.classList.toggle('sidebar-collapsed');
            }
        });
    }
    if (overlay) {
        overlay.addEventListener('click', () => {
            document.body.classList.remove('sidebar-open');
        });
    }

    // 4. Confirmation avant suppression
    document.querySelectorAll('form[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (e) => {
            if (!window.confirm(form.getAttribute('data-confirm'))) {
                e.preventDefault();
            }
        });
    });

    // 5. Validation formulaire édition de profil
    const editProfileForm = document.getElementById('editProfileForm');
    if (editProfileForm) {
        editProfileForm.addEventListener('submit', (e) => {
            let isValid = true;
            const nom = document.getElementById('nom');
            const prenom = document.getElementById('prenom');
            const username = document.getElementById('username').value.trim();
            const email = document.getElementById('email').value.trim();

            if (document.getElementById('nomError')) document.getElementById('nomError').textContent = '';
            if (document.getElementById('prenomError')) document.getElementById('prenomError').textContent = '';
            document.getElementById('usernameError').textContent = '';
            document.getElementById('emailError').textContent = '';

            if (nom && nom.value.trim().length < 2) {
                document.getElementById('nomError').textContent = "Le nom doit contenir au moins 2 caractères.";
                isValid = false;
            }
            if (prenom && prenom.value.trim().length < 2) {
                document.getElementById('prenomError').textContent = "Le prénom doit contenir au moins 2 caractères.";
                isValid = false;
            }
            if (username.length < 3) {
                document.getElementById('usernameError').textContent = "Le nom d'utilisateur doit faire au moins 3 caractères.";
                isValid = false;
            }
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(email)) {
                document.getElementById('emailError').textContent = "Veuillez saisir une adresse email valide.";
                isValid = false;
            }

            if (!isValid) e.preventDefault();
        });
    }

    // 6. Validation changement de mot de passe
    const changePasswordForm = document.getElementById('changePasswordForm');
    if (changePasswordForm) {
        changePasswordForm.addEventListener('submit', (e) => {
            let isValid = true;
            const newPwd = document.getElementById('new_password').value;
            const confirmPwd = document.getElementById('confirm_password').value;

            document.getElementById('newPwdError').textContent = '';
            document.getElementById('confirmPwdError').textContent = '';

            if (newPwd.length < 8) {
                document.getElementById('newPwdError').textContent = "Le mot de passe doit contenir au moins 8 caractères.";
                isValid = false;
            }
            if (newPwd !== confirmPwd) {
                document.getElementById('confirmPwdError').textContent = "La confirmation ne correspond pas au nouveau mot de passe.";
                isValid = false;
            }

            if (!isValid) e.preventDefault();
        });
    }

    // 7. Validation formulaire Conseil (Ajout / Modification)
    const conseilForm = document.getElementById('form-conseil');
    if (conseilForm) {
        conseilForm.addEventListener('submit', (e) => {
            const rules = {
                titre: (v) => !v.trim() ? 'Le titre est obligatoire.' : v.length > 150 ? 'Le titre ne doit pas dépasser 150 caractères.' : '',
                categorie: (v) => !v ? 'Veuillez choisir une catégorie valide.' : '',
                contenu: (v) => !v.trim() ? 'Le contenu est obligatoire.' : v.trim().length < 10 ? 'Le contenu doit contenir au moins 10 caractères.' : ''
            };
            let ok = true;
            Object.keys(rules).forEach((name) => {
                const champ = document.getElementById(name);
                const box = document.getElementById('f-' + name);
                if (champ && box) {
                    const msg = rules[name](champ.value);
                    box.classList.toggle('has-error', !!msg);
                    const errEl = box.querySelector('.error');
                    if (errEl) errEl.textContent = msg;
                    if (msg) ok = false;
                }
            });
            if (!ok) e.preventDefault();
        });
    }

    // 8. Filtre & Conseils IA (FrontOffice)
    const filtreCat = document.getElementById('filtre-categorie');
    const cartes = document.querySelectorAll('#liste-conseils .card');
    const vide = document.getElementById('aucun-conseil');
    if (filtreCat && cartes.length > 0) {
        filtreCat.addEventListener('change', () => {
            let n = 0;
            cartes.forEach((c) => {
                const ok = !filtreCat.value || c.dataset.categorie === filtreCat.value;
                c.hidden = !ok;
                if (ok) n++;
            });
            if (vide) vide.hidden = n > 0;
        });
    }

    document.querySelectorAll('[data-objectif]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const cat = btn.dataset.objectif;
            const liste = document.getElementById('resultat-liste');
            const box = document.getElementById('resultat-ia');
            const titre = document.getElementById('resultat-titre');
            if (liste && box && titre) {
                liste.innerHTML = '';
                const trouves = Array.prototype.filter.call(cartes, (c) => c.dataset.categorie === cat).slice(0, 3);
                trouves.forEach((c) => liste.appendChild(c.cloneNode(true)));
                titre.textContent = 'Pour : ' + btn.textContent;
                box.hidden = false;
            }
        });
    });

    // 9. Validation formulaire Enregistrer une activité
    const activiteForm = document.getElementById('activiteForm');
    if (activiteForm) {
        activiteForm.addEventListener('submit', (e) => {
            const typeInput = document.getElementById('type_activite');
            const dureeInput = document.getElementById('duree_minutes');
            const errEl = document.getElementById('activiteError');
            if (errEl) errEl.textContent = '';

            if (!typeInput.value.trim() || parseInt(dureeInput.value || '0', 10) <= 0) {
                if (errEl) {
                    errEl.textContent = "Veuillez indiquer une activité et une durée supérieure à 0 minute.";
                }
                e.preventDefault();
            }
        });
    }
});

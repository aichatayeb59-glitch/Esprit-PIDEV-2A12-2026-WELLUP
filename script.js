// script.js : contrôles de saisie avant l'envoi des formulaires (attribut onsubmit dans les vues).
// Si une fonction renvoie false, le formulaire n'est pas envoyé. Les mêmes contrôles sont refaits en PHP.

// Renvoie la valeur (sans espaces autour) du champ qui a cet id
function valeur(id) {
    return document.getElementById(id).value.trim();
}

// Affiche les erreurs en haut de la page et renvoie true s'il n'y en a aucune
function afficherErreurs(erreurs) {
    const zone = document.getElementById('erreurs');
    zone.innerHTML = erreurs.join('<br>');
    zone.scrollIntoView();
    return erreurs.length == 0;
}

function verifierHumeur() {
    const erreurs = [];
    const stress = valeur('niveau_stress');
    if (valeur('emotion') == '') { erreurs.push("L'émotion est obligatoire."); }
    // PHP a écrit la date du jour dans l'attribut max du champ date ; les dates AAAA-MM-JJ se comparent directement
    if (valeur('date_humeur') == '') { erreurs.push("La date de l'humeur est obligatoire."); }
    else if (valeur('date_humeur') > document.getElementById('date_humeur').max) { erreurs.push("La date de l'humeur ne doit pas être dans le futur."); }
    if (stress == '' || !Number.isInteger(Number(stress)) || stress < 0 || stress > 10) { erreurs.push('Le niveau de stress doit être un entier entre 0 et 10.'); }
    return afficherErreurs(erreurs);
}

function verifierJournal() {
    const erreurs = [];
    if (valeur('id_humeur_journal') == '') { erreurs.push("L'humeur associée est obligatoire."); }
    if (valeur('titre') == '') { erreurs.push('Le titre est obligatoire.'); }
    if (valeur('commentaire') == '') { erreurs.push('Le commentaire est obligatoire.'); }
    if (valeur('date_journal') == '') { erreurs.push('La date du journal est obligatoire.'); }
    else if (valeur('date_journal') > document.getElementById('date_journal').max) { erreurs.push('La date du journal ne doit pas être dans le futur.'); }
    return afficherErreurs(erreurs);
}

function verifierConnexion() {
    const erreurs = [];
    if (valeur('identifiant') == '' || valeur('mot_de_passe') == '') { erreurs.push("L'identifiant et le mot de passe sont obligatoires."); }
    return afficherErreurs(erreurs);
}

// Demande une confirmation : confirm() renvoie true si l'utilisateur clique sur OK
function confirmerSuppression(element) {
    return confirm('Voulez-vous vraiment supprimer ' + element + ' ?');
}

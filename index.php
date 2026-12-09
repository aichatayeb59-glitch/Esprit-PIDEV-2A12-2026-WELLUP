<?php
// ===== Module 4 : Bien-être mental — index.php : tous les traitements PHP =====
// affichage.php = le HTML, style.css = le CSS, script.js = le JavaScript, database.sql = la base de données

// Session : retient la connexion de l'administrateur et le message de confirmation.
// httponly : cookie illisible par JavaScript ; samesite : cookie jamais envoyé depuis un autre site.
session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Strict']);


$serveur = 'localhost';
$nom_base = 'bien_etre_mental';
$utilisateur_bd = 'root';
$mot_de_passe_bd = '';   // par défaut, XAMPP n'a pas de mot de passe pour root
try {
    $bdd = new PDO("mysql:host=$serveur;dbname=$nom_base;charset=utf8mb4", $utilisateur_bd, $mot_de_passe_bd);
} catch (PDOException $exception) {
    die('Connexion impossible : démarrez MySQL dans XAMPP et importez database.sql.');
}
$bdd->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);   // lignes lues comme $ligne['emotion']

$liste_emotions = ['Joie', 'Calme', 'Tristesse', 'Anxiété', 'Colère', 'Fatigue'];


 
function executer($sql, $parametres = []) {
    global $bdd;
    $requete = $bdd->prepare($sql);
    $requete->execute($parametres);
    return $requete;
}


function valeur($tableau, $nom) {
    return isset($tableau[$nom]) && is_string($tableau[$nom]) ? trim($tableau[$nom]) : '';
}


function date_valide($date) {
    $objet_date = DateTime::createFromFormat('Y-m-d', $date);
    return $objet_date && $objet_date->format('Y-m-d') == $date;
}


function date_francaise($date) {
    return date('d/m/Y', strtotime($date));
}


function rediriger($message, $page) {
    $_SESSION['message'] = $message;
    header("Location: index.php?page=$page");
    exit;
}



if (isset($_GET['deconnexion'])) {
    unset($_SESSION['admin_connecte']);
    rediriger('Vous êtes déconnecté.', 'humeurs');
}


$page = valeur($_GET, 'page');
if (!in_array($page, ['humeurs', 'journaux', 'historique', 'admin'])) {
    $page = 'humeurs';
}
$action = valeur($_POST, 'action');
$admin_connecte = isset($_SESSION['admin_connecte']);
$erreurs = [];


if ($action == 'connexion') {
    if (valeur($_POST, 'identifiant') === 'anas' && valeur($_POST, 'mot_de_passe') === 'anas') {
        session_regenerate_id(true);   
        $_SESSION['admin_connecte'] = true;
        rediriger("Bienvenue dans l'espace administrateur.", 'admin');
    }
    $erreurs[] = 'Identifiant ou mot de passe incorrect.';
}


if ($page == 'admin' && !$admin_connecte) {
    $page = 'connexion';
    $action = '';
}




$humeur_formulaire = ['id_humeur' => 0, 'emotion' => '', 'date_humeur' => date('Y-m-d'), 'niveau_stress' => ''];
$journal_formulaire = ['id_journal' => 0, 'id_humeur' => 0, 'titre' => '', 'commentaire' => '', 'date_journal' => date('Y-m-d')];

if ($action == 'enregistrer_humeur') {
    $id_humeur = (int) valeur($_POST, 'id_humeur');
    $emotion = valeur($_POST, 'emotion');
    $date_humeur = valeur($_POST, 'date_humeur');
    $niveau_stress = valeur($_POST, 'niveau_stress');
    if (!in_array($emotion, $liste_emotions)) { $erreurs[] = "L'émotion est obligatoire."; }
    if (!date_valide($date_humeur)) { $erreurs[] = "La date de l'humeur est obligatoire et doit être valide."; }
    elseif ($date_humeur > date('Y-m-d')) { $erreurs[] = "La date de l'humeur ne doit pas être dans le futur."; }
    // ctype_digit : uniquement des chiffres, donc un entier positif et non vide
    if (!ctype_digit($niveau_stress) || $niveau_stress > 10) { $erreurs[] = 'Le niveau de stress doit être un entier entre 0 et 10.'; }
    if (count($erreurs) == 0) {
        if ($id_humeur == 0) {
            executer('INSERT INTO humeur (emotion, date_humeur, niveau_stress) VALUES (?, ?, ?)', [$emotion, $date_humeur, $niveau_stress]);
        } else {
            executer('UPDATE humeur SET emotion = ?, date_humeur = ?, niveau_stress = ? WHERE id_humeur = ?', [$emotion, $date_humeur, $niveau_stress, $id_humeur]);
        }
        rediriger("L'humeur a bien été enregistrée.", $page);
    }
    
    $humeur_formulaire = ['id_humeur' => $id_humeur, 'emotion' => $emotion, 'date_humeur' => $date_humeur, 'niveau_stress' => $niveau_stress];
}

if ($action == 'enregistrer_journal') {
    $id_journal = (int) valeur($_POST, 'id_journal');
    $id_humeur = (int) valeur($_POST, 'id_humeur');
    $titre = valeur($_POST, 'titre');
    $commentaire = valeur($_POST, 'commentaire');
    $date_journal = valeur($_POST, 'date_journal');
    
    $humeur_existe = executer('SELECT COUNT(*) FROM humeur WHERE id_humeur = ?', [$id_humeur])->fetchColumn();
    if ($humeur_existe == 0) { $erreurs[] = "L'humeur associée est obligatoire et doit exister."; }
    if ($titre == '' || mb_strlen($titre) > 100) { $erreurs[] = 'Le titre est obligatoire (100 caractères maximum).'; }
    if ($commentaire == '') { $erreurs[] = 'Le commentaire est obligatoire.'; }
    if (!date_valide($date_journal)) { $erreurs[] = 'La date du journal est obligatoire et doit être valide.'; }
    if (count($erreurs) == 0) {
        if ($id_journal == 0) {
            executer('INSERT INTO journal (id_humeur, titre, commentaire, date_journal) VALUES (?, ?, ?, ?)', [$id_humeur, $titre, $commentaire, $date_journal]);
        } else {
            executer('UPDATE journal SET id_humeur = ?, titre = ?, commentaire = ?, date_journal = ? WHERE id_journal = ?', [$id_humeur, $titre, $commentaire, $date_journal, $id_journal]);
        }
        rediriger('Le journal a bien été enregistré.', $page);
    }
    $journal_formulaire = ['id_journal' => $id_journal, 'id_humeur' => $id_humeur, 'titre' => $titre, 'commentaire' => $commentaire, 'date_journal' => $date_journal];
}


if ($action == 'supprimer_humeur') {
    executer('DELETE FROM humeur WHERE id_humeur = ?', [(int) valeur($_POST, 'id_humeur')]);
    rediriger("L'humeur et ses journaux ont bien été supprimés.", $page);
}
if ($action == 'supprimer_journal') {
    executer('DELETE FROM journal WHERE id_journal = ?', [(int) valeur($_POST, 'id_journal')]);
    rediriger('Le journal a bien été supprimé.', $page);
}


$humeur_trouvee = executer('SELECT * FROM humeur WHERE id_humeur = ?', [(int) valeur($_GET, 'modifier_humeur')])->fetch();
if ($humeur_trouvee) { $humeur_formulaire = $humeur_trouvee; }
$journal_trouve = executer('SELECT * FROM journal WHERE id_journal = ?', [(int) valeur($_GET, 'modifier_journal')])->fetch();
if ($journal_trouve) { $journal_formulaire = $journal_trouve; }



$liste_humeurs = executer('SELECT * FROM humeur ORDER BY date_humeur DESC, id_humeur DESC')->fetchAll();


$liste_journaux = executer('SELECT journal.*, emotion, date_humeur, niveau_stress FROM journal
    INNER JOIN humeur ON journal.id_humeur = humeur.id_humeur ORDER BY date_journal DESC, id_journal DESC')->fetchAll();



$filtre_emotion = valeur($_GET, 'emotion');
$historique = executer("SELECT humeur.*, titre FROM humeur LEFT JOIN journal ON journal.id_humeur = humeur.id_humeur
    WHERE ? = '' OR emotion = ? ORDER BY date_humeur DESC", [$filtre_emotion, $filtre_emotion])->fetchAll();
$stress_moyen = executer("SELECT AVG(niveau_stress) FROM humeur WHERE ? = '' OR emotion = ?", [$filtre_emotion, $filtre_emotion])->fetchColumn();


$message = $_SESSION['message'] ?? '';
unset($_SESSION['message']);

require 'affichage.php';

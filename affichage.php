<?php
/* affichage.php : le HTML de la page. Il est inclus par index.php, qui a déjà préparé toutes les variables.
   La balise courte "<?=" affiche une valeur (comme echo). htmlspecialchars() protège l'affichage
   des textes contre les failles XSS (les nombres et nos propres messages n'en ont pas besoin). */
if (!isset($page)) { header('Location: index.php'); exit; }   // fichier ouvert directement : retour à index.php
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WELLUP — Bien-être mental</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <h1 class="logo"><span class="well">WELL</span><span class="up">UP</span></h1>
    <nav>
        <b>Front Office :</b>
        <a href="index.php?page=humeurs" class="<?= $page == 'humeurs' ? 'actif' : '' ?>">Mes humeurs</a>
        <a href="index.php?page=journaux" class="<?= $page == 'journaux' ? 'actif' : '' ?>">Mon journal</a>
        <a href="index.php?page=historique" class="<?= $page == 'historique' ? 'actif' : '' ?>">Historique</a>
        <b>Back Office :</b>
        <a href="index.php?page=admin" class="<?= $page == 'admin' || $page == 'connexion' ? 'actif' : '' ?>">Administration</a>
        <?php if ($admin_connecte): ?><a href="index.php?deconnexion=1">Se déconnecter</a><?php endif; ?>
    </nav>
</header>
<main>
    <!-- Haut de page (comme la maquette) : pastille du module, titre et courte description -->
    <span class="pastille">Module 04</span>
    <h2 class="titre-page">Bien-être mental</h2>
    <p class="sous-titre">Suivi des humeurs, journal personnel et historique émotionnel — avec niveau de stress moyen.</p>

    <!-- Message de confirmation et erreurs (de PHP ou de JavaScript) : cachés par le CSS quand ils sont vides -->
    <div class="message"><?= htmlspecialchars($message) ?></div>
    <div class="erreurs" id="erreurs"><?= implode('<br>', $erreurs) ?></div>

    <?php if ($page == 'connexion'): ?>
        <!-- novalidate : le navigateur ne vérifie pas lui-même, ce sont nos fonctions JavaScript qui vérifient -->
        <form class="carte" method="post" action="index.php?page=admin" onsubmit="return verifierConnexion()" novalidate>
            <h3>Connexion administrateur</h3>
            <input type="hidden" name="action" value="connexion">
            <label>Identifiant * <input id="identifiant" name="identifiant"></label>
            <label>Mot de passe * <input type="password" id="mot_de_passe" name="mot_de_passe"></label>
            <button class="btn">Se connecter</button>
        </form>
    <?php endif; ?>

    <?php if ($page == 'admin'): ?>
        <p class="carte bandeau">Espace administrateur : <b><?= count($liste_humeurs) ?></b> humeurs et <b><?= count($liste_journaux) ?></b> journaux enregistrés.</p>
    <?php endif; ?>

    <?php if ($page == 'humeurs' || $page == 'admin'): ?>
        <form class="carte" method="post" action="index.php?page=<?= $page ?>" onsubmit="return verifierHumeur()" novalidate>
            <h3><?= $humeur_formulaire['id_humeur'] == 0 ? 'Ajouter' : 'Modifier' ?> une humeur</h3>
            <input type="hidden" name="action" value="enregistrer_humeur">
            <input type="hidden" name="id_humeur" value="<?= $humeur_formulaire['id_humeur'] ?>">
            <div class="grille">
                <label>Émotion * <select id="emotion" name="emotion"><option value="">-- Choisir --</option>
                    <?php foreach ($liste_emotions as $une_emotion): ?><option <?= $une_emotion == $humeur_formulaire['emotion'] ? 'selected' : '' ?>><?= $une_emotion ?></option><?php endforeach; ?>
                </select></label>
                <label>Date * <input type="date" id="date_humeur" name="date_humeur" max="<?= date('Y-m-d') ?>" value="<?= htmlspecialchars($humeur_formulaire['date_humeur']) ?>"></label>
                <label>Niveau de stress (0 à 10) * <input type="number" id="niveau_stress" name="niveau_stress" min="0" max="10" value="<?= htmlspecialchars($humeur_formulaire['niveau_stress']) ?>"></label>
            </div>
            <button class="btn">Enregistrer</button>
        </form>
        <div class="liste">
            <h3>Liste des humeurs</h3>
            <table>
                <tr><th>Date</th><th>Émotion</th><th>Stress</th><th>Actions</th></tr>
                <?php foreach ($liste_humeurs as $humeur): ?>
                    <tr><td><?= date_francaise($humeur['date_humeur']) ?></td><td><span class="badge"><?= htmlspecialchars($humeur['emotion']) ?></span></td><td><?= $humeur['niveau_stress'] ?> / 10</td>
                        <td><a class="btn btn-secondaire" href="index.php?page=<?= $page ?>&modifier_humeur=<?= $humeur['id_humeur'] ?>">Modifier</a>
                            <form method="post" action="index.php?page=<?= $page ?>" onsubmit="return confirmerSuppression('cette humeur et ses journaux')">
                                <input type="hidden" name="action" value="supprimer_humeur"><input type="hidden" name="id_humeur" value="<?= $humeur['id_humeur'] ?>">
                                <button class="btn btn-supprimer">Supprimer</button></form></td></tr>
                <?php endforeach; ?>
            </table>
        </div>
    <?php endif; ?>

    <?php if ($page == 'journaux' || $page == 'admin'): ?>
        <form class="carte" method="post" action="index.php?page=<?= $page ?>" onsubmit="return verifierJournal()" novalidate>
            <h3><?= $journal_formulaire['id_journal'] == 0 ? 'Ajouter' : 'Modifier' ?> un journal</h3>
            <input type="hidden" name="action" value="enregistrer_journal">
            <input type="hidden" name="id_journal" value="<?= $journal_formulaire['id_journal'] ?>">
            <div class="grille">
                <label>Humeur associée * <select id="id_humeur_journal" name="id_humeur"><option value="">-- Choisir --</option>
                    <?php foreach ($liste_humeurs as $humeur): ?><option value="<?= $humeur['id_humeur'] ?>" <?= $humeur['id_humeur'] == $journal_formulaire['id_humeur'] ? 'selected' : '' ?>><?= date_francaise($humeur['date_humeur']) ?> — <?= htmlspecialchars($humeur['emotion']) ?></option><?php endforeach; ?>
                </select></label>
                <label>Date * <input type="date" id="date_journal" name="date_journal" value="<?= htmlspecialchars($journal_formulaire['date_journal']) ?>"></label>
            </div>
            <label>Titre * <input id="titre" name="titre" maxlength="100" value="<?= htmlspecialchars($journal_formulaire['titre']) ?>"></label>
            <label>Commentaire * <textarea id="commentaire" name="commentaire"><?= htmlspecialchars($journal_formulaire['commentaire']) ?></textarea></label>
            <button class="btn">Enregistrer</button>
        </form>
        <div class="liste">
            <h3>Liste des journaux avec leur humeur</h3>
            <table>
                <tr><th>Date</th><th>Titre</th><th>Commentaire</th><th>Humeur associée</th><th>Actions</th></tr>
                <?php foreach ($liste_journaux as $journal): ?>
                    <tr><td><?= date_francaise($journal['date_journal']) ?></td><td><b><?= htmlspecialchars($journal['titre']) ?></b></td><td><?= htmlspecialchars($journal['commentaire']) ?></td>
                        <td><span class="badge"><?= htmlspecialchars($journal['emotion']) ?></span> du <?= date_francaise($journal['date_humeur']) ?>, stress <?= $journal['niveau_stress'] ?>/10</td>
                        <td><a class="btn btn-secondaire" href="index.php?page=<?= $page ?>&modifier_journal=<?= $journal['id_journal'] ?>">Modifier</a>
                            <form method="post" action="index.php?page=<?= $page ?>" onsubmit="return confirmerSuppression('ce journal')">
                                <input type="hidden" name="action" value="supprimer_journal"><input type="hidden" name="id_journal" value="<?= $journal['id_journal'] ?>">
                                <button class="btn btn-supprimer">Supprimer</button></form></td></tr>
                <?php endforeach; ?>
            </table>
        </div>
    <?php endif; ?>

    <?php if ($page == 'historique'): ?>
        <form class="carte filtre" method="get" action="index.php">
            <input type="hidden" name="page" value="historique">
            <select name="emotion"><option value="">Toutes les émotions</option>
                <?php foreach ($liste_emotions as $une_emotion): ?><option <?= $une_emotion == $filtre_emotion ? 'selected' : '' ?>><?= $une_emotion ?></option><?php endforeach; ?>
            </select>
            <button class="btn">Filtrer</button>
            <span>Niveau moyen de stress : <b><?= $stress_moyen === null ? 'aucune donnée' : number_format($stress_moyen, 1, ',', '') . ' / 10' ?></b></span>
        </form>
        <div class="liste">
            <h3>Historique émotionnel</h3>
            <table>
                <tr><th>Date</th><th>Émotion</th><th>Stress</th><th>Journal associé</th></tr>
                <?php foreach ($historique as $ligne): ?>
                    <tr><td><?= date_francaise($ligne['date_humeur']) ?></td><td><span class="badge"><?= htmlspecialchars($ligne['emotion']) ?></span></td>
                        <td><?= $ligne['niveau_stress'] ?> / 10</td><td><?= htmlspecialchars($ligne['titre'] ?? 'Aucun journal') ?></td></tr>
                <?php endforeach; ?>
            </table>
        </div>
    <?php endif; ?>
</main>
<script src="script.js"></script>
</body>
</html>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bien-être mental — WELLUP</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <h1 class="logo"><span class="well">WELL</span><span class="up">UP</span></h1>
    <nav>
        <b>Front Office :</b>
        <?php foreach (['humeurs' => 'Mes humeurs', 'journaux' => 'Mon journal', 'historique' => 'Historique', 'bilan' => 'Mon bilan'] as $cle => $libelle): ?>
            <a href="index.php?page=<?= $cle ?>"<?= $page === $cle ? ' class="actif"' : '' ?>><?= $libelle ?></a>
        <?php endforeach; ?>
        <b>Back Office :</b>
        <a href="index.php?page=admin"<?= in_array($page, ['admin', 'connexion'], true) ? ' class="actif"' : '' ?>>Administration</a>
        <?php if ($adminConnecte): ?>
            <form method="post" action="index.php"><?= $champCsrf ?><input type="hidden" name="action" value="deconnexion"><button class="btn btn-secondaire">Se déconnecter</button></form>
        <?php endif; ?>
    </nav>
</header>
<main>
    <span class="pastille">Module 04</span>
    <h2 class="titre-page">Bien-être mental</h2>
    <p class="sous-titre">Suivi des humeurs, journal personnel et historique émotionnel, avec niveau de stress moyen.</p>

    <?php if ($flash): ?>
        <div class="<?= in_array($flash['type'], ['erreur', 'error'], true) ? 'erreurs' : 'message' ?>" role="status"><?= $e($flash['message']) ?></div>
    <?php endif; ?>
    <!-- Erreurs de PHP ou de JavaScript : zone cachée par le CSS quand elle est vide -->
    <div class="erreurs" id="erreurs" role="alert"><?= implode('<br>', array_map($e, $erreurs)) ?></div>

    <!-- Métier avancé : alerte affichée toute seule après 3 humeurs de suite avec un stress élevé -->
    <?php if ($alerte): ?>
        <div class="alerte" role="alert"><b>⚠ Stress élevé :</b> vos <?= Bilan::HUMEURS_POUR_ALERTE ?> dernières humeurs ont un stress de <?= Bilan::STRESS_ELEVE ?>/10 ou plus.
            Accordez-vous une pause et parlez-en à un proche. Si cela continue, consultez un médecin ou un psychologue.</div>
    <?php endif; ?>

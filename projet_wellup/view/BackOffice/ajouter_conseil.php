<?php
require_once __DIR__ . '/../../controllers/account.php';
require_once __DIR__ . '/../../controllers/ConseilController.php';

if (($currentUser['role'] ?? 'user') !== 'admin') {
    header('Location: ../FrontOffice/user_space.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un conseil | WELLUP Admin</title>
    <link rel="stylesheet" href="../../assets/css/wellup.css">
</head>
<body class="back">
    <div id="preloader"><div class="spinner"></div></div>

    <aside class="sidebar" id="sidebar">
        <a class="brand" href="user_accounts.php"><span class="brand-dot"></span> WELL<span>UP</span></a>
        <nav>
            <p class="sidebar-title">Utilisateurs</p>
            <a href="user_accounts.php">Comptes utilisateurs</a>
            <p class="sidebar-title">Conseils bien-être</p>
            <a href="ajouter_conseil.php" class="active">Ajouter un conseil</a>
            <a href="modifier_conseil.php">Modifier un conseil</a>
            <p class="sidebar-title">Front Office</p>
            <a href="../FrontOffice/index.php">Accueil FrontOffice</a>
            <a href="../FrontOffice/conseils.php#conseils">Voir les conseils</a>
            <a href="../FrontOffice/conseils.php#conseils-ia">Conseils IA</a>
        </nav>
    </aside>
    <div class="overlay" data-overlay></div>

    <main class="main-wrapper">
        <header class="topbar">
            <button type="button" class="btn btn-primary btn-sm" data-sidebar-toggle>&#9776; Menu</button>
            <div class="topbar-right">
                <span class="badge">Administrateur</span>
                <a class="btn btn-outline btn-sm" href="../FrontOffice/index.php">Quitter l'admin</a>
                <a class="btn btn-danger btn-sm" href="../FrontOffice/logout.php">Déconnexion</a>
            </div>
        </header>

        <div class="admin-content">
            <div class="page-head">
                <h1>Ajouter un conseil</h1>
                <p class="muted">Tous les champs sont obligatoires.</p>
            </div>

            <?php if ($flashMessage): ?>
                <div class="alert alert-<?= htmlspecialchars($flashType) ?>"><?= htmlspecialchars($flashMessage) ?></div>
            <?php endif; ?>

            <form class="panel" method="post" action="ajouter_conseil.php" id="form-conseil" novalidate>
                <input type="hidden" name="action" value="create_conseil">

                <div class="field <?= isset($formErrors['titre']) ? 'has-error' : '' ?>" id="f-titre">
                    <label for="titre">Titre</label>
                    <input type="text" id="titre" name="titre" maxlength="150" value="<?= htmlspecialchars($_POST['titre'] ?? '') ?>">
                    <small class="error"><?= htmlspecialchars($formErrors['titre'] ?? '') ?></small>
                </div>

                <div class="field <?= isset($formErrors['categorie']) ? 'has-error' : '' ?>" id="f-categorie">
                    <label for="categorie">Catégorie</label>
                    <select id="categorie" name="categorie">
                        <option value="">-- Choisir --</option>
                        <?php foreach (Conseil::CATEGORIES as $cat): ?>
                            <option value="<?= htmlspecialchars($cat) ?>" <?= (($_POST['categorie'] ?? '') === $cat) ? 'selected' : '' ?>><?= htmlspecialchars($cat) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <small class="error"><?= htmlspecialchars($formErrors['categorie'] ?? '') ?></small>
                </div>

                <div class="field <?= isset($formErrors['contenu']) ? 'has-error' : '' ?>" id="f-contenu">
                    <label for="contenu">Contenu</label>
                    <textarea id="contenu" name="contenu" rows="6"><?= htmlspecialchars($_POST['contenu'] ?? '') ?></textarea>
                    <small class="error"><?= htmlspecialchars($formErrors['contenu'] ?? '') ?></small>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Enregistrer</button>
                    <a class="btn btn-outline" href="modifier_conseil.php">Liste / Modifier</a>
                </div>
            </form>
        </div>

        <footer class="admin-footer">
            <p class="muted">&copy; 2026 WELLUP — Administration Back Office</p>
        </footer>
    </main>

    <script src="../../assets/js/main.js"></script>
</body>
</html>

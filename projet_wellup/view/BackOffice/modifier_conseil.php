<?php
require_once __DIR__ . '/../../controllers/account.php';
require_once __DIR__ . '/../../controllers/ConseilController.php';

if (($currentUser['role'] ?? 'user') !== 'admin') {
    header('Location: ../FrontOffice/user_space.php');
    exit;
}

$conseils = $conseilModel->getAll();
$selectedId = isset($_GET['id']) ? (int)$_GET['id'] : (isset($_POST['id']) ? (int)$_POST['id'] : ($conseils[0]['id'] ?? 0));
$selectedConseil = $selectedId > 0 ? $conseilModel->findById($selectedId) : null;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier un conseil | WELLUP Admin</title>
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
            <a href="ajouter_conseil.php">Ajouter un conseil</a>
            <a href="modifier_conseil.php" class="active">Modifier un conseil</a>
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
                <h1>Gérer &amp; Modifier les conseils</h1>
                <p class="muted">Sélectionnez un conseil à modifier ou supprimer.</p>
            </div>

            <?php if ($flashMessage): ?>
                <div class="alert alert-<?= htmlspecialchars($flashType) ?>"><?= htmlspecialchars($flashMessage) ?></div>
            <?php endif; ?>

            <?php if (!empty($conseils)): ?>
                <div class="table-wrap" style="margin-bottom:24px;">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Titre</th>
                                <th>Catégorie</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($conseils as $c): ?>
                                <tr>
                                    <td><?= (int)$c['id'] ?></td>
                                    <td><?= htmlspecialchars($c['titre']) ?></td>
                                    <td><span class="tag"><?= htmlspecialchars($c['categorie']) ?></span></td>
                                    <td class="actions">
                                        <a class="btn btn-outline btn-sm" href="modifier_conseil.php?id=<?= (int)$c['id'] ?>">Éditer</a>
                                        <form class="inline" method="post" action="modifier_conseil.php" data-confirm="Supprimer ce conseil ?">
                                            <input type="hidden" name="action" value="delete_conseil">
                                            <input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
                                            <button type="submit" class="btn btn-danger btn-sm">Supprimer</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>

            <?php if ($selectedConseil): ?>
                <form class="panel" method="post" action="modifier_conseil.php?id=<?= (int)$selectedConseil['id'] ?>" id="form-conseil" novalidate>
                    <input type="hidden" name="action" value="update_conseil">
                    <input type="hidden" name="id" value="<?= (int)$selectedConseil['id'] ?>">

                    <div class="field <?= isset($formErrors['titre']) ? 'has-error' : '' ?>" id="f-titre">
                        <label for="titre">Titre</label>
                        <input type="text" id="titre" name="titre" maxlength="150" value="<?= htmlspecialchars($_POST['titre'] ?? $selectedConseil['titre']) ?>">
                        <small class="error"><?= htmlspecialchars($formErrors['titre'] ?? '') ?></small>
                    </div>

                    <div class="field <?= isset($formErrors['categorie']) ? 'has-error' : '' ?>" id="f-categorie">
                        <label for="categorie">Catégorie</label>
                        <?php $curCat = $_POST['categorie'] ?? $selectedConseil['categorie']; ?>
                        <select id="categorie" name="categorie">
                            <option value="">-- Choisir --</option>
                            <?php foreach (Conseil::CATEGORIES as $cat): ?>
                                <option value="<?= htmlspecialchars($cat) ?>" <?= ($curCat === $cat) ? 'selected' : '' ?>><?= htmlspecialchars($cat) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <small class="error"><?= htmlspecialchars($formErrors['categorie'] ?? '') ?></small>
                    </div>

                    <div class="field <?= isset($formErrors['contenu']) ? 'has-error' : '' ?>" id="f-contenu">
                        <label for="contenu">Contenu</label>
                        <textarea id="contenu" name="contenu" rows="6"><?= htmlspecialchars($_POST['contenu'] ?? $selectedConseil['contenu']) ?></textarea>
                        <small class="error"><?= htmlspecialchars($formErrors['contenu'] ?? '') ?></small>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Mettre à jour</button>
                        <a class="btn btn-outline" href="ajouter_conseil.php">Nouveau conseil</a>
                    </div>
                </form>
            <?php else: ?>
                <div class="empty">
                    <p>Aucun conseil enregistré. <a href="ajouter_conseil.php">Ajouter un premier conseil</a>.</p>
                </div>
            <?php endif; ?>
        </div>

        <footer class="admin-footer">
            <p class="muted">&copy; 2026 WELLUP — Administration Back Office</p>
        </footer>
    </main>

    <script src="../../assets/js/main.js"></script>
</body>
</html>

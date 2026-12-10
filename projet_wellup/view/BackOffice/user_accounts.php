<?php
require_once __DIR__ . '/../../controllers/account.php';

if (($currentUser['role'] ?? 'user') !== 'admin') {
    header('Location: ../FrontOffice/user_space.php');
    exit;
}

$users = $userModel->getAllUsers();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Comptes utilisateurs | WELLUP Admin</title>
    <link rel="stylesheet" href="../../assets/css/wellup.css">
</head>
<body class="back">
    <div id="preloader"><div class="spinner"></div></div>

    <aside class="sidebar" id="sidebar">
        <a class="brand" href="user_accounts.php"><span class="brand-dot"></span> WELL<span>UP</span></a>
        <nav>
            <p class="sidebar-title">Utilisateurs</p>
            <a href="user_accounts.php" class="active">Comptes utilisateurs</a>
            <p class="sidebar-title">Conseils bien-être</p>
            <a href="ajouter_conseil.php">Ajouter un conseil</a>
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
                <h1>Gestion des comptes utilisateurs</h1>
                <p class="muted">Consultation des profils enregistrés sur la plateforme WELLUP.</p>
            </div>

            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nom &amp; Prénom</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Rôle</th>
                            <th>Date d'inscription</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $u): ?>
                            <tr>
                                <td><?= (int)$u['id'] ?></td>
                                <td><?= htmlspecialchars($u['nom'] . ' ' . $u['prenom']) ?></td>
                                <td><?= htmlspecialchars($u['username']) ?></td>
                                <td><?= htmlspecialchars($u['email']) ?></td>
                                <td><span class="tag"><?= htmlspecialchars($u['role']) ?></span></td>
                                <td><?= htmlspecialchars($u['created_at'] ?? 'N/A') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <footer class="admin-footer">
            <p class="muted">&copy; 2026 WELLUP — Administration Back Office</p>
        </footer>
    </main>

    <script src="../../assets/js/main.js"></script>
</body>
</html>

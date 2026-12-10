<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!function_exists('frontHeader')) {
    function frontHeader(string $title = 'WELLUP', string $activePage = ''): void {
        $isLoggedIn = isset($_SESSION['user_id']);
        $isAdmin = ($_SESSION['role'] ?? '') === 'admin';
        ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title) ?></title>
    <link rel="stylesheet" href="../../assets/css/wellup.css">
</head>
<body class="front">
    <div id="preloader"><div class="spinner"></div></div>

    <header class="navbar">
        <div class="navbar-inner">
            <a href="index.php" class="brand"><span class="brand-dot"></span> WELL<span>UP</span></a>
            <button class="nav-toggle" type="button" aria-label="Menu" data-nav-toggle>&#9776;</button>
            <nav class="nav-links" id="navLinks">
                <a href="index.php" class="<?= $activePage === 'home' ? 'active' : '' ?>">Accueil</a>
                <a href="conseils.php" class="<?= $activePage === 'conseils' ? 'active' : '' ?>">Conseils</a>
                <?php if ($isLoggedIn): ?>
                    <a href="user_space.php" class="<?= $activePage === 'dashboard' ? 'active' : '' ?>">Tableau de bord</a>
                    <a href="activites.php" class="<?= $activePage === 'activites' ? 'active' : '' ?>">Activités &amp; Progrès</a>
                    <a href="profile.php" class="<?= $activePage === 'profile' ? 'active' : '' ?>">Mon Profil</a>
                    <?php if ($isAdmin): ?>
                        <a href="../BackOffice/user_accounts.php" class="nav-admin">BackOffice</a>
                    <?php endif; ?>
                    <a href="logout.php" class="btn-logout">Déconnexion</a>
                <?php else: ?>
                    <a href="login.php" class="<?= $activePage === 'login' ? 'active' : '' ?>">Connexion</a>
                    <a href="register.php" class="<?= $activePage === 'register' ? 'active' : '' ?>">Inscription</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>
        <?php
    }

    function frontFooter(): void {
        ?>
    <footer class="site-footer">
        <div class="container" style="margin:0 auto;">
            <p>&copy; <?= date('Y') ?> WELLUP — Suivi de l'activité physique &amp; Conseils bien-être</p>
            <p class="muted"><a href="conseils.php">Voir les conseils bien-être</a></p>
        </div>
    </footer>
    <script src="../../assets/js/main.js"></script>
</body>
</html>
        <?php
    }
}

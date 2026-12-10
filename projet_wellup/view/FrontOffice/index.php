<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/layout.php';

frontHeader('WELLUP - Accueil', 'home');
?>
<main class="hero">
    <h1>Prenez soin de vous avec <span class="brand">WELLUP</span></h1>
    <p>Enregistrez vos activités physiques, suivez votre durée, consultez nos conseils bien-être et visualisez vos progrès.</p>
    <div class="hero-actions">
        <?php if (isset($_SESSION['user_id'])): ?>
            <a class="btn btn-primary" href="user_space.php">Mon tableau de bord</a>
        <?php else: ?>
            <a class="btn btn-primary" href="register.php">Créer un compte</a>
        <?php endif; ?>
        <a class="btn btn-outline" href="conseils.php">Découvrir les conseils</a>
    </div>
</main>
<?php frontFooter(); ?>

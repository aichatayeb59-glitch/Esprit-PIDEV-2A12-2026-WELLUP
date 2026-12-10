<?php
require_once __DIR__ . '/../../controllers/account.php';
require_once __DIR__ . '/layout.php';

frontHeader('WELLUP - Espace Utilisateur', 'dashboard');
?>
<main class="container">
    <section class="welcome-card">
        <h1>Bienvenue, <?= htmlspecialchars($currentUser['prenom'] . ' ' . $currentUser['nom']) ?> (@<?= htmlspecialchars($currentUser['username']) ?>)</h1>
        <p>Gérez votre compte, suivez vos séances d'activité physique et explorez nos conseils bien-être.</p>
    </section>

    <section class="grid-cards">
        <div class="card">
            <h3>🏃 Enregistrer une activité</h3>
            <p>Ajoutez une nouvelle séance physique (type d'activité, durée, intensité et date) à votre journal.</p>
            <a href="activites.php#ajouter" class="btn btn-primary">Enregistrer une activité</a>
        </div>

        <div class="card">
            <h3>📈 Suivre les progrès</h3>
            <p>Consultez vos statistiques cumulées, vos calories brûlées et l'historique de vos séances.</p>
            <a href="activites.php#progres" class="btn btn-outline">Suivre les progrès</a>
        </div>

        <div class="card">
            <h3>💡 Conseils bien-être &amp; IA</h3>
            <p>Consultez nos recommandations personnalisées (Nutrition, Sport, Sommeil, Stress...).</p>
            <a href="conseils.php" class="btn btn-primary">Voir les conseils</a>
        </div>

        <div class="card">
            <h3>👤 Mon Profil</h3>
            <p>Consultez et mettez à jour vos informations personnelles et votre mot de passe.</p>
            <a href="profile.php" class="btn btn-outline">Gérer mon profil</a>
        </div>
    </section>
</main>
<?php frontFooter(); ?>

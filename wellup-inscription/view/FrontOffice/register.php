<?php
// WELLUP - register.php (Partie 2 : Inscription / Create) : page FrontOffice
require_once __DIR__ . '/../../controller/UserController.php';
require_once __DIR__ . '/layout.php';

$controller = new UserController();
$data    = $controller->register();
$errors  = $data['errors'];
$old     = $data['old'];
$success = $data['success'];
$csrf    = $data['csrf'];

frontHeader('WELLUP - Inscription', 'register');
?>
<main class="auth-card">
    <h1>Créer un compte <span class="brand">WELLUP</span></h1>
    <p class="subtitle">Rejoignez-nous pour suivre votre activité physique.</p>

    <?php if ($success): ?>
        <div class="alert alert-success">Compte créé avec succès ! Vous pouvez maintenant vous connecter.</div>
    <?php endif; ?>
    <?php if (!empty($errors['global'])): ?>
        <div class="alert alert-error"><?= e($errors['global']) ?></div>
    <?php endif; ?>

    <form id="registerForm" method="post" action="register.php" novalidate>
        <input type="hidden" name="csrf" value="<?= e($csrf) ?>">

        <div class="row">
            <div class="field">
                <label for="nom">Nom</label>
                <input type="text" id="nom" name="nom" value="<?= e($old['nom'] ?? '') ?>" required>
                <small class="error"><?= e($errors['nom'] ?? '') ?></small>
            </div>
            <div class="field">
                <label for="prenom">Prénom</label>
                <input type="text" id="prenom" name="prenom" value="<?= e($old['prenom'] ?? '') ?>" required>
                <small class="error"><?= e($errors['prenom'] ?? '') ?></small>
            </div>
        </div>

        <div class="field">
            <label for="username">Nom d'utilisateur</label>
            <input type="text" id="username" name="username" value="<?= e($old['username'] ?? '') ?>" required>
            <small class="error"><?= e($errors['username'] ?? '') ?></small>
        </div>

        <div class="field">
            <label for="email">E-mail</label>
            <input type="email" id="email" name="email" value="<?= e($old['email'] ?? '') ?>" required>
            <small class="error"><?= e($errors['email'] ?? '') ?></small>
        </div>

        <div class="field">
            <label for="password">Mot de passe</label>
            <input type="password" id="password" name="password" required>
            <div class="strength"><span id="strengthBar"></span></div>
            <small class="error"><?= e($errors['password'] ?? '') ?></small>
        </div>

        <div class="field">
            <label for="confirm_password">Confirmer le mot de passe</label>
            <input type="password" id="confirm_password" name="confirm_password" required>
            <small class="error"><?= e($errors['confirm_password'] ?? '') ?></small>
        </div>

        <button type="submit" class="btn">S'inscrire</button>
        <p class="alt">Déjà inscrit ? <a href="login.php">Se connecter</a></p>
    </form>
</main>
<?php frontFooter(['../../js/register.js']); ?>

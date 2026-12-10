<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../../config/config.php';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identity = trim($_POST['identity'] ?? '');
    $password = $_POST['password'] ?? '';
    $stmt = $pdo->prepare('SELECT id, role, password_hash FROM users WHERE email = :identity OR username = :identity LIMIT 1');
    $stmt->execute([':identity' => $identity]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int)$user['id'];
        $_SESSION['role'] = $user['role'];
        header('Location: user_space.php');
        exit;
    }
    $message = 'Identifiants incorrects. Vérifiez votre email/nom d’utilisateur et votre mot de passe.';
}

require_once __DIR__ . '/layout.php';
frontHeader('WELLUP - Connexion', 'login');
?>
<main class="container">
    <div class="form-box">
        <h2>Connexion</h2>
        <?php if ($message): ?>
            <div class="alert error"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>
        <form method="post" action="login.php">
            <div class="form-group">
                <label for="identity">Email ou nom d’utilisateur</label>
                <input id="identity" name="identity" type="text" value="<?= htmlspecialchars($_POST['identity'] ?? '') ?>" required>
            </div>
            <div class="form-group">
                <label for="password">Mot de passe</label>
                <input id="password" name="password" type="password" required>
            </div>
            <div class="actions">
                <button class="btn btn-primary" type="submit">Se connecter</button>
                <a class="btn btn-secondary" href="register.php">Créer un compte</a>
            </div>
        </form>
    </div>
</main>
<?php frontFooter(); ?>

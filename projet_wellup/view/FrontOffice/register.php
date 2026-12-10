<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../../config/config.php';
$message = '';
$type = 'error';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    $prenom = trim($_POST['prenom'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($nom === '' || $prenom === '' || $username === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 8) {
        $message = 'Veuillez remplir correctement tous les champs. Le mot de passe doit contenir au moins 8 caractères.';
    } else {
        $check = $pdo->prepare('SELECT id FROM users WHERE email = :email OR username = :username LIMIT 1');
        $check->execute([':email' => $email, ':username' => $username]);
        if ($check->fetch()) {
            $message = 'Cet email ou nom d’utilisateur est déjà utilisé.';
        } else {
            $stmt = $pdo->prepare("INSERT INTO users (nom, prenom, username, email, password_hash, role) VALUES (:nom, :prenom, :username, :email, :password_hash, 'user')");
            $stmt->execute([
                ':nom'           => $nom,
                ':prenom'        => $prenom,
                ':username'      => $username,
                ':email'         => $email,
                ':password_hash' => password_hash($password, PASSWORD_DEFAULT),
            ]);
            session_regenerate_id(true);
            $_SESSION['user_id'] = (int)$pdo->lastInsertId();
            $_SESSION['role'] = 'user';
            header('Location: user_space.php');
            exit;
        }
    }
}

require_once __DIR__ . '/layout.php';
frontHeader('WELLUP - Inscription', 'register');
?>
<main class="container">
    <div class="form-box">
        <h2>Créer un compte</h2>
        <?php if ($message): ?>
            <div class="alert <?= htmlspecialchars($type) ?>"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>
        <form method="post" action="register.php">
            <?php foreach (['nom' => 'Nom', 'prenom' => 'Prénom', 'username' => 'Nom d’utilisateur', 'email' => 'Adresse email'] as $name => $label): ?>
                <div class="form-group">
                    <label for="<?= $name ?>"><?= $label ?></label>
                    <input id="<?= $name ?>" name="<?= $name ?>" type="<?= $name === 'email' ? 'email' : 'text' ?>" value="<?= htmlspecialchars($_POST[$name] ?? '') ?>" required>
                </div>
            <?php endforeach; ?>
            <div class="form-group">
                <label for="password">Mot de passe (8 caractères minimum)</label>
                <input id="password" name="password" type="password" minlength="8" required>
            </div>
            <div class="actions">
                <button class="btn btn-primary" type="submit">Créer mon compte</button>
                <a class="btn btn-secondary" href="login.php">Déjà inscrit ? Connexion</a>
            </div>
        </form>
    </div>
</main>
<?php frontFooter(); ?>

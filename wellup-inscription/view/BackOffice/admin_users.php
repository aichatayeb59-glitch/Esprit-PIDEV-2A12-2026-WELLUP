<?php
// WELLUP - BackOffice : liste des utilisateurs inscrits (Partie 2)
// Le contrôle d'accès complet (requireRole) sera ajouté en Partie 5.
require_once __DIR__ . '/../../controller/UserController.php';
require_once __DIR__ . '/layout_admin.php';

$controller = new UserController();
$users = $controller->adminUsers()['users'];

adminHeader('WELLUP - Admin : utilisateurs', count($users) . ' utilisateur(s)');
?>
    <input type="search" id="searchUsers" placeholder="Rechercher (nom, e-mail, username)…">
    <table id="usersTable">
        <thead>
            <tr><th>#</th><th>Nom</th><th>Prénom</th><th>Username</th><th>E-mail</th><th>Rôle</th><th>Inscrit le</th></tr>
        </thead>
        <tbody>
        <?php foreach ($users as $u): ?>
            <tr>
                <td><?= (int) $u['id'] ?></td>
                <td><?= e($u['nom']) ?></td>
                <td><?= e($u['prenom']) ?></td>
                <td><?= e($u['username']) ?></td>
                <td><?= e($u['email']) ?></td>
                <td><span class="badge badge-<?= e($u['role']) ?>"><?= e($u['role']) ?></span></td>
                <td><?= e($u['created_at']) ?></td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$users): ?>
            <tr><td colspan="7" class="empty">Aucun utilisateur inscrit.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
<?php adminFooter(['../../js/admin.js']); ?>

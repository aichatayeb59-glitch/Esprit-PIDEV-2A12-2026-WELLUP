<?php
// WELLUP - Layout BackOffice : barre supérieure et navigation admin

function adminHeader(string $title, string $info = ''): void
{
    $t = htmlspecialchars($title, ENT_QUOTES, 'UTF-8');
    $i = htmlspecialchars($info, ENT_QUOTES, 'UTF-8');
    echo <<<HTML
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{$t}</title>
    <link rel="stylesheet" href="../../css/wellup-admin.css">
</head>
<body>
<header class="topbar">
    <h1>WELLUP <span>Admin</span></h1>
    <nav>
        <a href="admin_users.php" class="active">Utilisateurs</a>
        <a href="../FrontOffice/index.php">Voir le site</a>
    </nav>
    <span class="count">{$i}</span>
</header>
<main class="content">
HTML;
}

function adminFooter(array $scripts = []): void
{
    echo "</main>\n";
    foreach ($scripts as $s) {
        echo '<script src="' . htmlspecialchars($s, ENT_QUOTES, 'UTF-8') . "\"></script>\n";
    }
    echo "</body>\n</html>\n";
}

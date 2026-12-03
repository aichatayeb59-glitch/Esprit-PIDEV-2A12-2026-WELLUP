<?php
// WELLUP - Layout FrontOffice (Partie 1 : structure et interface) : en-tête, logo, pied de page

function frontHeader(string $title, string $active = ''): void
{
    $t = htmlspecialchars($title, ENT_QUOTES, 'UTF-8');
    $cls = fn(string $k) => $active === $k ? ' class="active"' : '';
    echo <<<HTML
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{$t}</title>
    <link rel="stylesheet" href="../../css/wellup.css">
</head>
<body>
<header class="navbar">
    <a class="logo" href="index.php">
        <svg width="28" height="28" viewBox="0 0 32 32" aria-hidden="true">
            <circle cx="16" cy="16" r="15" fill="#16a34a"/>
            <path d="M8 17l5 5 11-12" fill="none" stroke="#fff" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
        WELL<span>UP</span>
    </a>
    <nav>
        <a href="index.php"{$cls('home')}>Accueil</a>
        <a href="register.php"{$cls('register')}>Inscription</a>
        <a href="login.php"{$cls('login')}>Connexion</a>
    </nav>
</header>
<div class="page">
HTML;
}

function frontFooter(array $scripts = []): void
{
    echo "</div>\n<footer class=\"footer\">© " . date('Y') . " WELLUP - Santé et bien-être</footer>\n";
    foreach ($scripts as $s) {
        echo '<script src="' . htmlspecialchars($s, ENT_QUOTES, 'UTF-8') . "\"></script>\n";
    }
    echo "</body>\n</html>\n";
}

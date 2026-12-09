<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
    session_start();
}

if (!defined('AB_PATH')) { define('AB_PATH', __DIR__); }

// Autoloader limité aux classes de CE module : il n'interfère pas avec celui du module utilisateurs.
spl_autoload_register(function (string $class): void {
    $map = [
        'AbDb' => 'Core', 'AbAuth' => 'Core',
        'Offre' => 'Models', 'Abonnement' => 'Models', 'Paiement' => 'Models', 'Compte' => 'Models',
        'AbonnementController' => 'Controllers', 'PaiementController' => 'Controllers',
    ];
    if (!isset($map[$class])) { return; }
    $file = AB_PATH . '/' . $map[$class] . '/' . $class . '.php';
    if (!is_file($file)) {
        throw new RuntimeException('Fichier manquant du module abonnements : ' . $file);
    }
    require_once $file;
});

function ab_e($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }

function ab_money($v, string $devise = 'TND'): string {
    return number_format((float)$v, 2, ',', ' ') . ' ' . $devise;
}

function ab_dateFr(?string $d): string {
    return $d ? date('d/m/Y', strtotime($d)) : '—';
}

function ab_redirect(string $url): void { header('Location: ' . $url); exit; }

function ab_flash(?string $msg = null, string $type = 'info'): ?array {
    if ($msg !== null) { $_SESSION['flash'] = ['type' => $type, 'msg' => $msg]; return null; }
    $f = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $f;
}

function ab_statutLabel(string $s): string {
    return [
        'en_attente' => 'En attente', 'reussi' => 'Réussi', 'echoue' => 'Échoué',
        'actif' => 'Actif', 'annulation_demandee' => 'Annulation demandée', 'expire' => 'Expiré',
    ][$s] ?? $s;
}

/** Libellé d'un paiement : distingue "à payer" et "en vérification" tant qu'il est en attente. */
function ab_paiementEtat(array $p): string {
    if ($p['statut'] === 'en_attente') {
        return !empty($p['declared_at']) ? 'En vérification' : 'À payer';
    }
    return ab_statutLabel($p['statut']);
}

function ab_render(string $view, array $data = []): void {
    extract($data, EXTR_SKIP);
    $base = AB_PATH . '/Views/abonnements';
    require "$base/partials/header.php";
    require "$base/$view.php";
    require "$base/partials/footer.php";
}

<?php
// Lit l'identifiant et le rôle de la session ouverte par le module "Gestion des utilisateurs".
final class AbAuth
{
    // Adaptez ces deux constantes à votre module utilisateurs si besoin.
    public const LOGIN_PAGE = '../index.php?action=login';
    /** Clés de session testées dans l'ordre pour retrouver l'identifiant et le rôle. */
    private const ID_KEYS = ['user_id', 'id', 'userId', 'id_user'];
    private const ROLE_KEYS = ['role', 'user_role', 'type'];

    public static function id(): ?int
    {
        foreach (self::ID_KEYS as $k) {
            if (isset($_SESSION[$k]) && is_numeric($_SESSION[$k])) { return (int)$_SESSION[$k]; }
            if (isset($_SESSION['user'][$k]) && is_numeric($_SESSION['user'][$k])) { return (int)$_SESSION['user'][$k]; }
        }
        return null;
    }

    public static function isAdmin(): bool
    {
        foreach (self::ROLE_KEYS as $k) {
            $r = $_SESSION[$k] ?? ($_SESSION['user'][$k] ?? null);
            if (is_string($r) && in_array(strtolower($r), ['admin', 'administrateur'], true)) { return true; }
        }
        return false;
    }

    public static function requireLogin(): int
    {
        if (self::id() === null) {
            ab_flash('Connectez-vous pour accéder à cette page.', 'error');
            ab_redirect(self::LOGIN_PAGE);
        }
        return self::id();
    }

    public static function requireAdmin(): int
    {
        $id = self::requireLogin();
        if (!self::isAdmin()) {
            http_response_code(403);
            exit('Accès réservé à l’administrateur.');
        }
        return $id;
    }

    /** À mettre en tête de toute page réservée aux abonnés Premium (l'admin y a toujours accès). */
    public static function requirePremium(): int
    {
        $id = self::requireLogin();
        if (!self::isAdmin() && !Abonnement::hasPremium($id)) {
            ab_flash('Cette fonctionnalité est réservée aux abonnés Premium.', 'error');
            ab_redirect('abonnements.php');
        }
        return $id;
    }

    public static function csrfToken(): string
    {
        return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
    }

    public static function checkCsrf(): void
    {
        $ok = isset($_POST['csrf'], $_SESSION['csrf']) && hash_equals($_SESSION['csrf'], (string)$_POST['csrf']);
        if (!$ok) {
            http_response_code(400);
            exit('Requête invalide (jeton CSRF).');
        }
    }
}

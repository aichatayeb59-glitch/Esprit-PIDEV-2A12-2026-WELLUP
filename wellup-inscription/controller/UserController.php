<?php
// WELLUP - Contrôleur utilisateurs (Partie 2 : Inscription)
require_once __DIR__ . '/../models/database.php';
require_once __DIR__ . '/../models/UserModel.php';

class UserController
{
    private UserModel $model;

    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $this->model = new UserModel(getPDO());
    }

    /** Jeton CSRF minimal (sera remplacé par getCsrfToken()/verifyCsrfToken() en Partie 6). */
    public function csrfToken(): string
    {
        if (empty($_SESSION['csrf'])) {
            $_SESSION['csrf'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf'];
    }

    /** Action « register » : traite le formulaire et retourne les données pour la vue. */
    public function register(): array
    {
        $view = ['errors' => [], 'old' => [], 'success' => false, 'csrf' => $this->csrfToken()];

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return $view;
        }

        $view['old'] = [
            'nom'      => $_POST['nom'] ?? '',
            'prenom'   => $_POST['prenom'] ?? '',
            'username' => $_POST['username'] ?? '',
            'email'    => $_POST['email'] ?? '',
        ];

        if (!hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? '')) {
            $view['errors']['global'] = "Session expirée, rechargez la page.";
            return $view;
        }

        $result = $this->model->register($_POST);
        if ($result['success']) {
            $view['success'] = true;
            $view['old'] = [];
            unset($_SESSION['csrf']);
            $view['csrf'] = $this->csrfToken();
        } else {
            $view['errors'] = $result['errors'];
        }
        return $view;
    }

    /** Action « admin_users » : liste des inscrits (rôle admin requis). */
    public function adminUsers(): array
    {
        if (($_SESSION['role'] ?? '') !== 'admin') {
            http_response_code(403);
            exit('Accès réservé aux administrateurs.');
        }
        return ['users' => $this->model->getAllUsers()];
    }
}

function e(string $s): string
{
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}

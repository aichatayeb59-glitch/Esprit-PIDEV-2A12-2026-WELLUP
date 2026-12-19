<?php
/**
 * Contrôleur du module Gestion des conseils.
 * Reçoit les requêtes, valide les données, appelle le modèle, choisit la vue.
 */
require_once __DIR__ . '/../Models/Conseil.php';
require_once __DIR__ . '/../Models/Categorie.php';
require_once __DIR__ . '/../Models/Astuce.php';
require_once __DIR__ . '/../Models/AssistantIA.php';

class ConseilController
{
    private const VIEWS = __DIR__ . '/../Views/conseils/';

    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (empty($_SESSION['csrf'])) {
            $_SESSION['csrf'] = bin2hex(random_bytes(16));
        }
    }

    /* ---------- Utilitaires ---------- */

    private function isAdmin(): bool
    {
        return ($_SESSION['role'] ?? '') === 'admin';
    }

    private function requireAdmin(): void
    {
        if (!$this->isAdmin()) {
            http_response_code(403);
            $this->render('acces_refuse', ['title' => 'Accès refusé']);
            exit;
        }
    }

    private function checkCsrf(): void
    {
        if (!hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? '')) {
            http_response_code(400);
            exit('Requête invalide (jeton CSRF).');
        }
    }

    private function flash(string $type, string $message): void
    {
        $_SESSION['flash'] = ['type' => $type, 'message' => $message];
    }

    private function redirect(string $action): void
    {
        header('Location: index.php?action=' . $action);
        exit;
    }

    private function render(string $view, array $data = []): void
    {
        $data['isAdmin'] = $this->isAdmin();
        $data['csrf'] = $_SESSION['csrf'];
        $data['categories'] = Categorie::all();
        $data['flash'] = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);
        extract($data);
        require self::VIEWS . $view . '.php';
    }

    /** Valide les champs du formulaire ; retourne [valeurs, erreurs]. */
    private function validate(array $src, int $excludeId = 0): array
    {
        $v = [
            'titre'     => trim($src['titre'] ?? ''),
            'categorie_id' => (int)($src['categorie_id'] ?? 0),
            'contenu'   => trim($src['contenu'] ?? ''),
        ];
        $e = [];
        if ($v['titre'] === '') {
            $e['titre'] = 'Le titre est obligatoire.';
        } elseif (mb_strlen($v['titre']) < 3 || mb_strlen($v['titre']) > 150) {
            $e['titre'] = 'Le titre doit contenir entre 3 et 150 caractères.';
        }
        if ($v['categorie_id'] <= 0) {
            $e['categorie'] = 'Veuillez choisir une catégorie.';
        } elseif (!Categorie::find($v['categorie_id'])) {
            $e['categorie'] = 'Catégorie invalide.';
        }
        if ($v['contenu'] === '') {
            $e['contenu'] = 'Le contenu du conseil est obligatoire.';
        } elseif (mb_strlen($v['contenu']) < 10) {
            $e['contenu'] = 'Le contenu doit contenir au moins 10 caractères.';
        } elseif (mb_strlen($v['contenu']) > 1000) {
            $e['contenu'] = 'Le contenu ne doit pas dépasser 1000 caractères.';
        }
        // RÈGLE MÉTIER 1 : pas de doublon de titre dans une même catégorie.
        if (!isset($e['titre']) && !isset($e['categorie']) && Conseil::titreExiste($v['titre'], $v['categorie_id'], $excludeId)) {
            $e['titre'] = 'Un conseil portant ce titre existe déjà dans cette catégorie.';
        }
        return [$v, $e];
    }

    /* ---------- Espace utilisateur ---------- */

    public function index(): void
    {
        $this->render('conseils', ['title' => 'Conseils de bien-être', 'conseils' => Conseil::all(), 'astuces' => Astuce::groupedByConseil()]);
    }

    /** Page du chatbot « Conseils IA » (l'historique est gardé en session). */
    public function ia(): void
    {
        $this->render('conseil_ia', [
            'title' => 'Conseils IA',
            'historique' => $_SESSION['chat']['messages'] ?? [],
        ]);
    }

    /** Reçoit un message (POST, appelé en AJAX) et renvoie la réponse de l'assistant en JSON. */
    public function iaMessage(): void
    {
        header('Content-Type: application/json; charset=utf-8');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? '')) {
            http_response_code(400);
            echo json_encode(['erreur' => 'Requête invalide.']);
            return;
        }
        // Validation PHP du message : obligatoire, 1 à 500 caractères.
        $message = trim($_POST['message'] ?? '');
        if ($message === '') {
            http_response_code(422);
            echo json_encode(['erreur' => 'Veuillez écrire un message.']);
            return;
        }
        if (mb_strlen($message) > 500) {
            http_response_code(422);
            echo json_encode(['erreur' => 'Le message ne doit pas dépasser 500 caractères.']);
            return;
        }

        $chat = $_SESSION['chat'] ?? ['etat' => [], 'messages' => []];

        // RÈGLE MÉTIER 10 : 30 messages maximum par conversation (anti-abus).
        $nbUser = count(array_filter($chat['messages'], fn($x) => $x['role'] === 'user'));
        if ($nbUser >= 30) {
            http_response_code(429);
            echo json_encode(['erreur' => 'Limite de 30 messages atteinte. Cliquez sur « Nouvelle conversation ».']);
            return;
        }
        $res = AssistantIA::repondre($message, $chat['etat'], Categorie::all(), Conseil::all(), Astuce::groupedByConseil());

        $chat['etat'] = $res['etat'];
        $chat['messages'][] = ['role' => 'user', 'text' => $message];
        $chat['messages'][] = ['role' => 'bot'] + $res['reponse'];
        $chat['messages'] = array_slice($chat['messages'], -80); // on garde les 80 derniers (≈ 40 échanges)
        $_SESSION['chat'] = $chat;

        echo json_encode($res['reponse'], JSON_UNESCAPED_UNICODE);
    }

    /** Vide la conversation. */
    public function iaReset(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->checkCsrf();
            unset($_SESSION['chat']);
        }
        $this->redirect('ia');
    }

    /* ---------- Espace administrateur ---------- */

    public function admin(): void
    {
        $this->requireAdmin();
        $this->render('admin_conseils', ['title' => 'Gérer les conseils', 'conseils' => Conseil::all()]);
    }

    public function ajouter(): void
    {
        $this->requireAdmin();
        $values = ['titre' => '', 'categorie_id' => 0, 'contenu' => ''];
        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->checkCsrf();
            [$values, $errors] = $this->validate($_POST);
            if (!$errors) {
                Conseil::create($values['titre'], $values['categorie_id'], $values['contenu']);
                $this->flash('success', 'Le conseil a été ajouté avec succès.');
                $this->redirect('admin');
            }
        }
        $this->render('ajouter_conseil', ['title' => 'Ajouter un conseil', 'values' => $values, 'errors' => $errors]);
    }

    public function modifier(): void
    {
        $this->requireAdmin();
        $id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
        $conseil = $id > 0 ? Conseil::find($id) : null;
        if (!$conseil) {
            $this->flash('error', 'Conseil introuvable.');
            $this->redirect('admin');
        }

        $values = ['titre' => $conseil['titre'], 'categorie_id' => (int)$conseil['categorie_id'], 'contenu' => $conseil['contenu']];
        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->checkCsrf();
            [$values, $errors] = $this->validate($_POST, $id);
            if (!$errors) {
                Conseil::update($id, $values['titre'], $values['categorie_id'], $values['contenu']);
                $this->flash('success', 'Le conseil a été modifié avec succès.');
                $this->redirect('admin');
            }
        }
        $this->render('modifier_conseil', ['title' => 'Modifier un conseil', 'id' => $id, 'values' => $values, 'errors' => $errors]);
    }

    public function supprimer(): void
    {
        $this->requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('admin');
        }
        $this->checkCsrf();
        $id = (int)($_POST['id'] ?? 0);
        if ($id > 0 && Conseil::find($id)) {
            Conseil::delete($id);
            $this->flash('success', 'Le conseil a été supprimé.');
        } else {
            $this->flash('error', 'Conseil introuvable.');
        }
        $this->redirect('admin');
    }

    /* ---------- Astuces (2e table, liée à conseils) ---------- */

    private function validateAstuce(array $src, int $excludeId = 0): array
    {
        $duree = trim($src['duree_minutes'] ?? '');
        $v = [
            'conseil_id'    => (int)($src['conseil_id'] ?? 0),
            'titre'         => trim($src['titre'] ?? ''),
            'description'   => trim($src['description'] ?? ''),
            'duree_minutes' => $duree,
        ];
        $e = [];
        if ($v['conseil_id'] <= 0) {
            $e['conseil_id'] = 'Veuillez choisir un conseil.';
        } elseif (!Conseil::find($v['conseil_id'])) {
            $e['conseil_id'] = 'Conseil invalide.';
        }
        if ($v['titre'] === '') {
            $e['titre'] = "Le titre de l'astuce est obligatoire.";
        } elseif (mb_strlen($v['titre']) < 3 || mb_strlen($v['titre']) > 150) {
            $e['titre'] = 'Le titre doit contenir entre 3 et 150 caractères.';
        }
        if ($v['description'] === '') {
            $e['description'] = 'La description est obligatoire.';
        } elseif (mb_strlen($v['description']) < 5) {
            $e['description'] = 'La description doit contenir au moins 5 caractères.';
        }
        if ($duree !== '' && (!ctype_digit($duree) || (int)$duree < 1 || (int)$duree > 240)) {
            $e['duree_minutes'] = 'La durée doit être un nombre entre 1 et 240 minutes (ou vide).';
        }
        if (!isset($e['conseil_id'])) {
            // RÈGLE MÉTIER 2 : un conseil ne peut pas avoir plus de 5 astuces.
            if (Astuce::countByConseil($v['conseil_id'], $excludeId) >= 5) {
                $e['conseil_id'] = 'Ce conseil a déjà 5 astuces (maximum autorisé).';
            }
            // RÈGLE MÉTIER 3 : le titre d'une astuce est unique pour un conseil.
            if (!isset($e['titre']) && Astuce::titreExiste($v['titre'], $v['conseil_id'], $excludeId)) {
                $e['titre'] = 'Ce conseil possède déjà une astuce avec ce titre.';
            }
        }
        return [$v, $e];
    }

    private function dureeOuNull(array $v): ?int
    {
        return $v['duree_minutes'] === '' ? null : (int)$v['duree_minutes'];
    }

    public function astuces(): void
    {
        $this->requireAdmin();
        $this->render('admin_astuces', ['title' => 'Gérer les astuces', 'astuces' => Astuce::all()]);
    }

    public function ajouterAstuce(): void
    {
        $this->requireAdmin();
        $values = ['conseil_id' => (int)($_GET['conseil_id'] ?? 0), 'titre' => '', 'description' => '', 'duree_minutes' => ''];
        $errors = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->checkCsrf();
            [$values, $errors] = $this->validateAstuce($_POST);
            if (!$errors) {
                Astuce::create($values['conseil_id'], $values['titre'], $values['description'], $this->dureeOuNull($values));
                $this->flash('success', "L'astuce a été ajoutée avec succès.");
                $this->redirect('astuces');
            }
        }
        $this->render('ajouter_astuce', ['title' => 'Ajouter une astuce', 'values' => $values, 'errors' => $errors, 'conseils' => Conseil::all()]);
    }

    public function modifierAstuce(): void
    {
        $this->requireAdmin();
        $id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
        $astuce = $id > 0 ? Astuce::find($id) : null;
        if (!$astuce) {
            $this->flash('error', 'Astuce introuvable.');
            $this->redirect('astuces');
        }
        $values = [
            'conseil_id' => (int)$astuce['conseil_id'], 'titre' => $astuce['titre'],
            'description' => $astuce['description'], 'duree_minutes' => (string)($astuce['duree_minutes'] ?? ''),
        ];
        $errors = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->checkCsrf();
            [$values, $errors] = $this->validateAstuce($_POST, $id);
            if (!$errors) {
                Astuce::update($id, $values['conseil_id'], $values['titre'], $values['description'], $this->dureeOuNull($values));
                $this->flash('success', "L'astuce a été modifiée avec succès.");
                $this->redirect('astuces');
            }
        }
        $this->render('modifier_astuce', ['title' => 'Modifier une astuce', 'id' => $id, 'values' => $values, 'errors' => $errors, 'conseils' => Conseil::all()]);
    }

    public function supprimerAstuce(): void
    {
        $this->requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('astuces');
        }
        $this->checkCsrf();
        $id = (int)($_POST['id'] ?? 0);
        if ($id > 0 && Astuce::find($id)) {
            Astuce::delete($id);
            $this->flash('success', "L'astuce a été supprimée.");
        } else {
            $this->flash('error', 'Astuce introuvable.');
        }
        $this->redirect('astuces');
    }
}

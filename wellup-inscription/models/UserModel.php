<?php
// WELLUP - Partie 2 : Inscription (Create)
class UserModel
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /** Valide les champs d'identité. Retourne un tableau d'erreurs (vide = OK). */
    public function validateIdentity(array $data): array
    {
        $errors = [];
        $nom      = trim($data['nom'] ?? '');
        $prenom   = trim($data['prenom'] ?? '');
        $username = trim($data['username'] ?? '');
        $email    = trim($data['email'] ?? '');
        $password = $data['password'] ?? '';
        $confirm  = $data['confirm_password'] ?? '';

        if (!preg_match('/^[\p{L} \'-]{2,60}$/u', $nom)) {
            $errors['nom'] = "Nom invalide (2 à 60 lettres).";
        }
        if (!preg_match('/^[\p{L} \'-]{2,60}$/u', $prenom)) {
            $errors['prenom'] = "Prénom invalide (2 à 60 lettres).";
        }
        if (!preg_match('/^[A-Za-z0-9_.]{3,30}$/', $username)) {
            $errors['username'] = "Nom d'utilisateur : 3 à 30 caractères (lettres, chiffres, _ .).";
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 120) {
            $errors['email'] = "Adresse e-mail invalide.";
        }
        if (strlen($password) < 8
            || !preg_match('/[A-Z]/', $password)
            || !preg_match('/[a-z]/', $password)
            || !preg_match('/\d/', $password)) {
            $errors['password'] = "Mot de passe : 8 caractères min., une majuscule, une minuscule et un chiffre.";
        }
        if ($password !== $confirm) {
            $errors['confirm_password'] = "Les mots de passe ne correspondent pas.";
        }
        return $errors;
    }

    /** Vérifie si l'e-mail ou le nom d'utilisateur existe déjà. */
    public function existsByEmailOrUsername(string $email, string $username): bool
    {
        $stmt = $this->pdo->prepare(
            'SELECT COUNT(*) FROM users WHERE email = :email OR username = :username'
        );
        $stmt->execute(['email' => $email, 'username' => $username]);
        return (int) $stmt->fetchColumn() > 0;
    }

    /** Insère l'utilisateur (mot de passe haché). Retourne l'id créé. */
    public function insertUser(array $data): int
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO users (nom, prenom, username, email, password_hash, role)
             VALUES (:nom, :prenom, :username, :email, :password_hash, :role)'
        );
        $stmt->execute([
            'nom'           => trim($data['nom']),
            'prenom'        => trim($data['prenom']),
            'username'      => trim($data['username']),
            'email'         => strtolower(trim($data['email'])),
            'password_hash' => password_hash($data['password'], PASSWORD_DEFAULT),
            'role'          => 'user',
        ]);
        return (int) $this->pdo->lastInsertId();
    }

    /** Orchestration : validation -> unicité -> insertion. */
    public function register(array $data): array
    {
        $errors = $this->validateIdentity($data);
        if ($errors) {
            return ['success' => false, 'errors' => $errors];
        }

        $email    = strtolower(trim($data['email']));
        $username = trim($data['username']);

        if ($this->existsByEmailOrUsername($email, $username)) {
            return ['success' => false, 'errors' => [
                'email' => "Cet e-mail ou ce nom d'utilisateur est déjà utilisé."
            ]];
        }

        try {
            $id = $this->insertUser($data);
        } catch (PDOException $e) {
            return ['success' => false, 'errors' => ['global' => "Erreur serveur, réessayez plus tard."]];
        }
        return ['success' => true, 'id' => $id, 'errors' => []];
    }

    /** Liste des utilisateurs inscrits (BackOffice), du plus récent au plus ancien. */
    public function getAllUsers(): array
    {
        $stmt = $this->pdo->query(
            'SELECT id, nom, prenom, username, email, role, created_at
             FROM users ORDER BY created_at DESC'
        );
        return $stmt->fetchAll();
    }
}

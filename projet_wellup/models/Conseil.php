<?php
class Conseil {
    private PDO $pdo;
    public const CATEGORIES = ['Nutrition', 'Hydratation', 'Sommeil', 'Sport', 'Stress', 'Mental'];

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public static function validate(string $titre, string $categorie, string $contenu): array {
        $errors = [];
        $t = trim($titre);
        $c = trim($contenu);

        if ($t === '') {
            $errors['titre'] = 'Le titre est obligatoire.';
        } elseif (mb_strlen($t) > 150) {
            $errors['titre'] = 'Le titre ne doit pas dépasser 150 caractères.';
        }

        if (!in_array($categorie, self::CATEGORIES, true)) {
            $errors['categorie'] = 'Veuillez choisir une catégorie valide.';
        }

        if ($c === '') {
            $errors['contenu'] = 'Le contenu est obligatoire.';
        } elseif (mb_strlen($c) < 10) {
            $errors['contenu'] = 'Le contenu doit contenir au moins 10 caractères.';
        }

        return $errors;
    }

    public function getAll(?string $categorie = null, ?string $search = null): array {
        $sql = "SELECT * FROM conseils WHERE 1=1";
        $params = [];

        if ($categorie !== null && in_array($categorie, self::CATEGORIES, true)) {
            $sql .= " AND categorie = :cat";
            $params[':cat'] = $categorie;
        }

        if ($search !== null && trim($search) !== '') {
            $sql .= " AND (titre LIKE :q OR contenu LIKE :q)";
            $params[':q'] = '%' . trim($search) . '%';
        }

        $sql .= " ORDER BY created_at DESC, id DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findById(int $id): ?array {
        $stmt = $this->pdo->prepare("SELECT * FROM conseils WHERE id = :id LIMIT 1");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public function create(string $titre, string $categorie, string $contenu): bool {
        $stmt = $this->pdo->prepare(
            "INSERT INTO conseils (titre, categorie, contenu) VALUES (:titre, :categorie, :contenu)"
        );
        return $stmt->execute([
            ':titre'     => trim($titre),
            ':categorie' => $categorie,
            ':contenu'   => trim($contenu),
        ]);
    }

    public function update(int $id, string $titre, string $categorie, string $contenu): bool {
        $stmt = $this->pdo->prepare(
            "UPDATE conseils SET titre = :titre, categorie = :categorie, contenu = :contenu WHERE id = :id"
        );
        return $stmt->execute([
            ':titre'     => trim($titre),
            ':categorie' => $categorie,
            ':contenu'   => trim($contenu),
            ':id'        => $id,
        ]);
    }

    public function delete(int $id): bool {
        $stmt = $this->pdo->prepare("DELETE FROM conseils WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }

    public function countByCategorie(): array {
        $stmt = $this->pdo->query("SELECT categorie, COUNT(*) AS total FROM conseils GROUP BY categorie");
        return $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
    }
}

<?php
class ActiviteModel {
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function create(int $userId, string $type, int $duree, string $intensite, int $calories, string $dateSeance, string $notes = ''): bool {
        $stmt = $this->pdo->prepare(
            "INSERT INTO activites (user_id, type_activite, duree_minutes, intensite, calories, date_seance, notes)
             VALUES (:user_id, :type_activite, :duree_minutes, :intensite, :calories, :date_seance, :notes)"
        );
        return $stmt->execute([
            ':user_id'       => $userId,
            ':type_activite' => trim($type),
            ':duree_minutes' => $duree,
            ':intensite'     => $intensite,
            ':calories'      => $calories,
            ':date_seance'   => $dateSeance,
            ':notes'         => trim($notes),
        ]);
    }

    public function getByUser(int $userId): array {
        $stmt = $this->pdo->prepare(
            "SELECT * FROM activites WHERE user_id = :user_id ORDER BY date_seance DESC, id DESC"
        );
        $stmt->execute([':user_id' => $userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getStatsByUser(int $userId): array {
        $stmt = $this->pdo->prepare(
            "SELECT COUNT(*) AS total_seances,
                    COALESCE(SUM(duree_minutes), 0) AS total_minutes,
                    COALESCE(SUM(calories), 0) AS total_calories
             FROM activites WHERE user_id = :user_id"
        );
        $stmt->execute([':user_id' => $userId]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: ['total_seances' => 0, 'total_minutes' => 0, 'total_calories' => 0];
    }

    public function delete(int $id, int $userId): bool {
        $stmt = $this->pdo->prepare("DELETE FROM activites WHERE id = :id AND user_id = :user_id");
        return $stmt->execute([':id' => $id, ':user_id' => $userId]);
    }
}

<?php
final class Paiement
{
    private const SELECT =
        'SELECT p.*, o.nom AS offre_nom, o.duree_jours,
                c.libelle AS compte_libelle, c.titulaire AS compte_titulaire, c.numero_d17 AS compte_numero
         FROM paiements p
         JOIN offres o ON o.id = p.offre_id
         LEFT JOIN comptes_reception c ON c.id = p.compte_id';

    public static function create(int $userId, int $abonnementId, array $offre, string $reference, int $compteId): int
    {
        $pdo = AbDb::get();
        $pdo->prepare(
            "INSERT INTO paiements (user_id, abonnement_id, offre_id, compte_id, montant, devise, statut, reference)
             VALUES (?,?,?,?,?,?, 'en_attente', ?)"
        )->execute([$userId, $abonnementId, $offre['id'], $compteId, $offre['prix'], $offre['devise'], $reference]);
        return (int)$pdo->lastInsertId();
    }

    /** Filtre toujours par user_id : un utilisateur ne voit que ses paiements. */
    public static function findByReference(string $ref, int $userId): ?array
    {
        $st = AbDb::get()->prepare(self::SELECT . ' WHERE p.reference = ? AND p.user_id = ?');
        $st->execute([$ref, $userId]);
        return $st->fetch() ?: null;
    }

    public static function findById(int $id): ?array
    {
        $st = AbDb::get()->prepare(self::SELECT . ' WHERE p.id = ?');
        $st->execute([$id]);
        return $st->fetch() ?: null;
    }

    public static function pendingFor(int $userId, int $offreId): ?array
    {
        $st = AbDb::get()->prepare(self::SELECT . " WHERE p.user_id = ? AND p.offre_id = ? AND p.statut = 'en_attente' ORDER BY p.id DESC LIMIT 1");
        $st->execute([$userId, $offreId]);
        return $st->fetch() ?: null;
    }

    /** L'utilisateur déclare son transfert (n° de transaction D17 + numéro expéditeur). */
    public static function declare(int $id, int $userId, string $refD17, string $expediteur): bool
    {
        $st = AbDb::get()->prepare(
            "UPDATE paiements SET ref_d17 = ?, expediteur = ?, declared_at = NOW()
             WHERE id = ? AND user_id = ? AND statut = 'en_attente'"
        );
        $st->execute([$refD17, $expediteur, $id, $userId]);
        return $st->rowCount() > 0;
    }

    public static function historyFor(int $userId): array
    {
        $st = AbDb::get()->prepare(self::SELECT . ' WHERE p.user_id = ? ORDER BY p.id DESC');
        $st->execute([$userId]);
        return $st->fetchAll();
    }

    public static function search(?string $statut, ?string $q): array
    {
        $sql = self::SELECT . ' WHERE 1=1';
        $args = [];
        if ($statut && in_array($statut, ['en_attente', 'reussi', 'echoue'], true)) { $sql .= ' AND p.statut = ?'; $args[] = $statut; }
        if ($q) {
            $sql .= ' AND (p.reference LIKE ? OR p.ref_d17 LIKE ? OR p.user_id = ?)';
            $args[] = "%$q%"; $args[] = "%$q%"; $args[] = (int)$q;
        }
        $st = AbDb::get()->prepare($sql . " ORDER BY (p.statut = 'en_attente') DESC, p.id DESC LIMIT 300");
        $st->execute($args);
        return $st->fetchAll();
    }

    /** Confirmation par l'admin : paiement "réussi" puis activation de l'abonnement. */
    public static function confirm(int $id, int $adminId): bool
    {
        $pdo = AbDb::get();
        $st = $pdo->prepare(
            "UPDATE paiements SET statut = 'reussi', verified_at = NOW(), confirmed_by = ?
             WHERE id = ? AND statut = 'en_attente'"
        );
        $st->execute([$adminId, $id]);
        if ($st->rowCount() === 0) { return false; }

        $p = self::findById($id);
        try {
            Abonnement::activate((int)$p['abonnement_id']);
        } catch (Throwable $e) {
            $pdo->prepare("UPDATE paiements SET statut='en_attente', verified_at=NULL, confirmed_by=NULL WHERE id=?")->execute([$id]);
            throw $e;
        }
        return true;
    }

    public static function reject(int $id, int $adminId, string $motif): bool
    {
        $st = AbDb::get()->prepare(
            "UPDATE paiements SET statut = 'echoue', motif_rejet = ?, verified_at = NOW(), confirmed_by = ?
             WHERE id = ? AND statut = 'en_attente'"
        );
        $st->execute([$motif, $adminId, $id]);
        if ($st->rowCount() === 0) { return false; }
        $p = self::findById($id);
        Abonnement::markFailed((int)$p['abonnement_id']);
        return true;
    }
}

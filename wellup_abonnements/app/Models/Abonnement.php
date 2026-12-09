<?php
final class Abonnement
{
    /** Passe en "expire" les abonnements dont la date de fin est dépassée. */
    public static function expireOutdated(): void
    {
        AbDb::get()->exec(
            "UPDATE abonnements SET statut = 'expire'
             WHERE statut IN ('actif','annulation_demandee') AND date_fin < NOW()"
        );
    }

    public static function activeFor(int $userId): ?array
    {
        self::expireOutdated();
        $st = AbDb::get()->prepare(
            "SELECT a.*, o.nom AS offre_nom, o.prix, o.devise, o.avantages
             FROM abonnements a JOIN offres o ON o.id = a.offre_id
             WHERE a.user_id = ? AND a.statut IN ('actif','annulation_demandee')
             ORDER BY a.date_fin DESC LIMIT 1"
        );
        $st->execute([$userId]);
        return $st->fetch() ?: null;
    }

    /** Vrai si l'utilisateur a un abonnement payant en cours (actif, ou annulation demandée mais non expiré). */
    public static function hasPremium(int $userId): bool
    {
        self::expireOutdated();
        $st = AbDb::get()->prepare(
            "SELECT 1 FROM abonnements a JOIN offres o ON o.id = a.offre_id
             WHERE a.user_id = ? AND a.statut IN ('actif','annulation_demandee')
               AND o.prix > 0 AND a.date_fin >= NOW() LIMIT 1"
        );
        $st->execute([$userId]);
        return (bool)$st->fetchColumn();
    }

    public static function createPending(int $userId, int $offreId): int
    {
        $pdo = AbDb::get();
        $pdo->prepare("INSERT INTO abonnements (user_id, offre_id, statut) VALUES (?,?, 'en_attente')")
            ->execute([$userId, $offreId]);
        return (int)$pdo->lastInsertId();
    }

    public static function markFailed(int $id): void
    {
        AbDb::get()->prepare("UPDATE abonnements SET statut='echoue' WHERE id=? AND statut='en_attente'")->execute([$id]);
    }

    /**
     * Active l'abonnement. À n'appeler qu'après confirmation du paiement par l'admin
     * (ou pour une offre gratuite). Idempotent : sans effet si déjà traité.
     */
    public static function activate(int $id): bool
    {
        $pdo = AbDb::get();
        $pdo->beginTransaction();
        try {
            $st = $pdo->prepare('SELECT * FROM abonnements WHERE id = ? FOR UPDATE');
            $st->execute([$id]);
            $ab = $st->fetch();
            if (!$ab || $ab['statut'] !== 'en_attente') { $pdo->rollBack(); return false; }

            $offre = Offre::find((int)$ab['offre_id']);
            $now = new DateTimeImmutable('now');
            $base = $now;

            $st = $pdo->prepare("SELECT * FROM abonnements WHERE user_id = ? AND id <> ? AND statut IN ('actif','annulation_demandee') FOR UPDATE");
            $st->execute([$ab['user_id'], $id]);
            foreach ($st->fetchAll() as $prev) {
                // Renouvellement de la même offre : on prolonge à partir de la fin en cours.
                if ((int)$prev['offre_id'] === (int)$ab['offre_id'] && $prev['date_fin']) {
                    $fin = new DateTimeImmutable($prev['date_fin']);
                    if ($fin > $base) { $base = $fin; }
                }
                $pdo->prepare("UPDATE abonnements SET statut='expire' WHERE id=?")->execute([$prev['id']]);
            }

            $fin = $base->modify('+' . (int)$offre['duree_jours'] . ' days');
            $pdo->prepare("UPDATE abonnements SET statut='actif', date_debut=?, date_fin=? WHERE id=?")
                ->execute([$now->format('Y-m-d H:i:s'), $fin->format('Y-m-d H:i:s'), $id]);
            $pdo->commit();
            return true;
        } catch (Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    /** Annulation : l'abonnement reste actif jusqu'à sa date de fin, sans renouvellement. */
    public static function requestCancel(int $userId, int $id): bool
    {
        $st = AbDb::get()->prepare(
            "UPDATE abonnements SET statut='annulation_demandee' WHERE id=? AND user_id=? AND statut='actif'"
        );
        $st->execute([$id, $userId]);
        return $st->rowCount() > 0;
    }

    public static function listAll(): array
    {
        self::expireOutdated();
        return AbDb::get()->query(
            'SELECT a.*, o.nom AS offre_nom FROM abonnements a JOIN offres o ON o.id = a.offre_id ORDER BY a.id DESC LIMIT 200'
        )->fetchAll();
    }
    /** FO : l'utilisateur supprime sa demande tant qu'il n'a pas déclaré de transfert. */
    public static function deletePending(int $userId, int $id): bool
    {
        $pdo = AbDb::get();
        $pdo->beginTransaction();
        try {
            $st = $pdo->prepare("SELECT id FROM abonnements WHERE id = ? AND user_id = ? AND statut = 'en_attente' FOR UPDATE");
            $st->execute([$id, $userId]);
            if (!$st->fetch()) { $pdo->rollBack(); return false; }
            
            $st = $pdo->prepare('SELECT 1 FROM paiements WHERE abonnement_id = ? AND declared_at IS NOT NULL');
            $st->execute([$id]);
            if ($st->fetchColumn()) { $pdo->rollBack(); return false; }   // transfert déjà déclaré

            $pdo->prepare('DELETE FROM paiements WHERE abonnement_id = ?')->execute([$id]);
            $pdo->prepare('DELETE FROM abonnements WHERE id = ?')->execute([$id]);
            $pdo->commit();
            return true;
        } catch (Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }
    
    /** BO : modifier statut et date de fin d'un abonnement déjà activé (jamais d'activation sans paiement confirmé). */
    public static function adminUpdate(int $id, string $statut, string $dateFin): bool
    {
        if (!in_array($statut, ['actif', 'annulation_demandee', 'expire'], true)) { return false; }
        $st = AbDb::get()->prepare(
            "UPDATE abonnements SET statut = ?, date_fin = ?
            WHERE id = ? AND statut IN ('actif','annulation_demandee','expire')"
        );
        $st->execute([$statut, $dateFin, $id]);
        return true;
    }

    /** BO : suppression refusée si un paiement confirmé existe (trace comptable). */
    public static function adminDelete(int $id): bool
    {
        $pdo = AbDb::get();
        $st = $pdo->prepare("SELECT COUNT(*) FROM paiements WHERE abonnement_id = ? AND statut = 'reussi'");
        $st->execute([$id]);
        if ((int)$st->fetchColumn() > 0) { return false; }
        
        $pdo->beginTransaction();
        try {
            $pdo->prepare('DELETE FROM paiements WHERE abonnement_id = ?')->execute([$id]);
            $pdo->prepare('DELETE FROM abonnements WHERE id = ?')->execute([$id]);
            $pdo->commit();
            return true;
        } catch (Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }
}

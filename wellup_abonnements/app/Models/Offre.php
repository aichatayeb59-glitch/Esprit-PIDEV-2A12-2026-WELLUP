<?php
final class Offre
{
    public static function actives(): array
    {
        return AbDb::get()->query('SELECT * FROM offres WHERE actif = 1 ORDER BY prix ASC')->fetchAll();
    }

    public static function all(): array
    {
        return AbDb::get()->query('SELECT * FROM offres ORDER BY prix ASC')->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $st = AbDb::get()->prepare('SELECT * FROM offres WHERE id = ?');
        $st->execute([$id]);
        return $st->fetch() ?: null;
    }

    public static function findActive(int $id): ?array
    {
        $o = self::find($id);
        return ($o && (int)$o['actif'] === 1) ? $o : null;
    }

    public static function save(?int $id, array $d): void
    {
        $params = [$d['nom'], $d['description'], $d['prix'], $d['devise'], $d['duree_jours'], $d['avantages']];
        if ($id) {
            $sql = 'UPDATE offres SET nom=?, description=?, prix=?, devise=?, duree_jours=?, avantages=? WHERE id=?';
            $params[] = $id;
        } else {
            $sql = 'INSERT INTO offres (nom, description, prix, devise, duree_jours, avantages) VALUES (?,?,?,?,?,?)';
        }
        AbDb::get()->prepare($sql)->execute($params);
    }

    public static function toggle(int $id): void
    {
        AbDb::get()->prepare('UPDATE offres SET actif = 1 - actif WHERE id = ?')->execute([$id]);
    }

    /** @return string[] */
    public static function avantages(array $offre): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\R/', (string)$offre['avantages']))));
    }
    public static function countAbonnements(int $id): int
    {
        $st = AbDb::get()->prepare('SELECT COUNT(*) FROM abonnements WHERE offre_id = ?');
        $st->execute([$id]);
        return (int)$st->fetchColumn();
    }
    /** Suppression refusée si des abonnements utilisent encore l'offre. */
    public static function delete(int $id): bool
    {
        if (self::countAbonnements($id) > 0) { return false; }
        $st = AbDb::get()->prepare('DELETE FROM offres WHERE id = ?');
        $st->execute([$id]);
        return $st->rowCount() > 0;
    }
}

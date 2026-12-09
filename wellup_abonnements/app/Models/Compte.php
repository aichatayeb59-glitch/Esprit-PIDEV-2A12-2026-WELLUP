<?php
final class Compte
{
    public static function all(): array
    {
        return AbDb::get()->query('SELECT * FROM comptes_reception ORDER BY actif DESC, id DESC')->fetchAll();
    }

    public static function active(): ?array
    {
        return AbDb::get()->query('SELECT * FROM comptes_reception WHERE actif = 1 LIMIT 1')->fetch() ?: null;
    }

    public static function find(int $id): ?array
    {
        $st = AbDb::get()->prepare('SELECT * FROM comptes_reception WHERE id = ?');
        $st->execute([$id]);
        return $st->fetch() ?: null;
    }

    public static function save(?int $id, string $libelle, string $titulaire, string $numero): void
    {
        if ($id) {
            AbDb::get()->prepare('UPDATE comptes_reception SET libelle=?, titulaire=?, numero_d17=? WHERE id=?')
                ->execute([$libelle, $titulaire, $numero, $id]);
        } else {
            AbDb::get()->prepare('INSERT INTO comptes_reception (libelle, titulaire, numero_d17) VALUES (?,?,?)')
                ->execute([$libelle, $titulaire, $numero]);
        }
    }

    /** Un seul compte actif à la fois. */
    public static function activate(int $id): void
    {
        AbDb::get()->prepare('UPDATE comptes_reception SET actif = (id = ?)')->execute([$id]);
    }
}

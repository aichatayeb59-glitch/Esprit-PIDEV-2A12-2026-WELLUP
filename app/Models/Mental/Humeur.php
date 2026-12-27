<?php
require_once __DIR__ . '/Modele.php';

/** Table humeur. */
class Humeur extends Modele
{
    const EMOTIONS = ['Joie', 'Calme', 'Tristesse', 'Anxiété', 'Colère', 'Fatigue'];

    public function liste(): array
    {
        return $this->requete('SELECT * FROM humeur ORDER BY date_humeur DESC, id_humeur DESC')->fetchAll();
    }

    public function trouver(int $id): ?array
    {
        return $this->requete('SELECT * FROM humeur WHERE id_humeur = ?', [$id])->fetch() ?: null;
    }

    public function ajouter(string $emotion, string $date, int $stress): void
    {
        $this->requete('INSERT INTO humeur (emotion, date_humeur, niveau_stress) VALUES (?, ?, ?)', [$emotion, $date, $stress]);
    }

    public function modifier(int $id, string $emotion, string $date, int $stress): void
    {
        $this->requete('UPDATE humeur SET emotion = ?, date_humeur = ?, niveau_stress = ? WHERE id_humeur = ?',
            [$emotion, $date, $stress, $id]);
    }

    /** ON DELETE CASCADE (database.sql) : les journaux de l'humeur sont supprimés avec elle. Renvoie false si rien n'est supprimé. */
    public function supprimer(int $id): bool
    {
        return $this->requete('DELETE FROM humeur WHERE id_humeur = ?', [$id])->rowCount() > 0;
    }

    /** Historique, avec un filtre facultatif. LEFT JOIN : on garde aussi les humeurs sans journal. */
    public function historique(string $emotion): array
    {
        return $this->requete("SELECT h.*, j.titre FROM humeur h LEFT JOIN journal j ON j.id_humeur = h.id_humeur
            WHERE ? = '' OR h.emotion = ? ORDER BY h.date_humeur DESC, h.id_humeur DESC", [$emotion, $emotion])->fetchAll();
    }

    /** Stress moyen, ou null s'il n'y a aucune humeur. */
    public function stressMoyen(string $emotion = ''): ?float
    {
        $moyenne = $this->requete("SELECT AVG(niveau_stress) FROM humeur WHERE ? = '' OR emotion = ?",
            [$emotion, $emotion])->fetchColumn();
        return $moyenne === null ? null : (float) $moyenne;
    }
}

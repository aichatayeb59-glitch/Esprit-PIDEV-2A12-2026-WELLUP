<?php
require_once __DIR__ . '/Modele.php';

/** Table journal. Un journal est toujours lié à une humeur (clé étrangère id_humeur). */
class Journal extends Modele
{
    public function liste(): array
    {
        return $this->requete('SELECT j.*, h.emotion, h.date_humeur, h.niveau_stress FROM journal j
            INNER JOIN humeur h ON h.id_humeur = j.id_humeur ORDER BY j.date_journal DESC, j.id_journal DESC')->fetchAll();
    }

    public function trouver(int $id): ?array
    {
        return $this->requete('SELECT * FROM journal WHERE id_journal = ?', [$id])->fetch() ?: null;
    }

    public function ajouter(int $idHumeur, string $titre, string $commentaire, string $date): void
    {
        $this->requete('INSERT INTO journal (id_humeur, titre, commentaire, date_journal) VALUES (?, ?, ?, ?)', [$idHumeur, $titre, $commentaire, $date]);
    }

    public function modifier(int $id, int $idHumeur, string $titre, string $commentaire, string $date): void
    {
        $this->requete('UPDATE journal SET id_humeur = ?, titre = ?, commentaire = ?, date_journal = ? WHERE id_journal = ?',
            [$idHumeur, $titre, $commentaire, $date, $id]);
    }

    public function supprimer(int $id): void
    {
        $this->requete('DELETE FROM journal WHERE id_journal = ?', [$id]);
    }
}

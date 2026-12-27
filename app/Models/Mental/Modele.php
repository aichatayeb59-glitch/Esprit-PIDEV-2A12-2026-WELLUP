<?php
/** Classe mère des modèles du module : connexion PDO unique et requêtes préparées. */
abstract class Modele
{
    private static ?PDO $pdo = null;

    private static function connexion(): PDO
    {
        if (self::$pdo === null) {
            self::$pdo = new PDO('mysql:host=localhost;dbname=bien_etre_mental;charset=utf8mb4', 'root', '', [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        }
        return self::$pdo;
    }

    protected function requete(string $sql, array $parametres = []): PDOStatement
    {
        $requete = self::connexion()->prepare($sql);
        $requete->execute($parametres);
        return $requete;
    }
}

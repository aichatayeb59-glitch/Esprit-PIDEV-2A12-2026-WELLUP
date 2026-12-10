<?php
/** Configuration centrale WELLUP. Modifiez ces valeurs selon votre serveur MySQL. */
$host = getenv('DB_HOST') ?: 'localhost';
$dbname = getenv('DB_NAME') ?: 'wellup';
$dbuser = getenv('DB_USER') ?: 'root';
$dbpass = getenv('DB_PASS') !== false ? getenv('DB_PASS') : '';

try {
    $pdo = new PDO(
        "mysql:host={$host};dbname={$dbname};charset=utf8mb4",
        $dbuser,
        $dbpass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $e) {
    error_log('WELLUP database connection error: ' . $e->getMessage());
    http_response_code(500);
    exit('Connexion à la base de données impossible. Vérifiez config/config.php.');
}

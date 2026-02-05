<?php
declare(strict_types=1);

function db(): PDO
{
    static $pdo = null;
    
    if ($pdo instanceof PDO) {
        return $pdo;
    }
    
    // CONFIGURATION CORRECTE
    $host = 'localhost';
    $dbName = 'ecommerce_app';
    $user = 'root';
    $pass = 'root';  // Mot de passe = root
    $charset = 'utf8mb4';
    
    $dsn = "mysql:host={$host};dbname={$dbName};charset={$charset}";
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ];
    
    try {
        $pdo = new PDO($dsn, $user, $pass, $options);
        return $pdo;
    } catch (PDOException $e) {
        // Fallback avec 127.0.0.1
        try {
            $host = '127.0.0.1';
            $dsn = "mysql:host={$host};dbname={$dbName};charset={$charset}";
            $pdo = new PDO($dsn, $user, $pass, $options);
            return $pdo;
        } catch (PDOException $e2) {
            die("Erreur connexion MySQL: " . $e->getMessage() . 
                "<br>Vérifiez: Utilisateur: root, Mot de passe: root");
        }
    }
}
?>
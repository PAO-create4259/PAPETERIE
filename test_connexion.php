<?php

try {
    // Chemin vers la base de données
    $dbPath = __DIR__ . '/base SQLite/papeterie.db';

    // Connexion PDO
    $pdo = new PDO("sqlite:" . $dbPath);

    // Activation des erreurs PDO
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Activation des clés étrangères
    $pdo->exec("PRAGMA foreign_keys = ON");

    echo "Connexion à la base de données réussie !";

} catch (PDOException $e) {

    echo "Erreur de connexion : " . $e->getMessage();

}

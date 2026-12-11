<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

try {
    $pdo = Database::getConnection();

    echo "Connexion PHP / MySQL : REUSSIE" . PHP_EOL;

    $version = $pdo->query("SELECT VERSION()")->fetchColumn();

    echo "Version MySQL : " . $version . PHP_EOL;

    $database = $pdo->query("SELECT DATABASE()")->fetchColumn();

    echo "Base de donnees : " . $database . PHP_EOL;

    echo PHP_EOL;
    echo "=== TABLES DISPONIBLES ===" . PHP_EOL;

    $tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);

    foreach ($tables as $table) {
        echo "- " . $table . PHP_EOL;
    }

    echo PHP_EOL;
    echo "=== VERIFICATION DES DONNEES ===" . PHP_EOL;

    $sql = "
        SELECT 'roles' AS nom_table, COUNT(*) AS total FROM roles
        UNION ALL
        SELECT 'utilisateurs', COUNT(*) FROM utilisateurs
        UNION ALL
        SELECT 'prestations', COUNT(*) FROM prestations
        UNION ALL
        SELECT 'statuts', COUNT(*) FROM statuts
        UNION ALL
        SELECT 'demandes', COUNT(*) FROM demandes
        UNION ALL
        SELECT 'affectations', COUNT(*) FROM affectations
    ";

    $resultats = $pdo->query($sql)->fetchAll();

    foreach ($resultats as $ligne) {
        echo $ligne['nom_table'] . " : " . $ligne['total'] . PHP_EOL;
    }

    echo PHP_EOL;
    echo "TEST DE CONNEXION : REUSSI" . PHP_EOL;

} catch (Throwable $exception) {

    echo "TEST DE CONNEXION : ECHEC" . PHP_EOL;
    echo $exception->getMessage() . PHP_EOL;

    exit(1);
}

<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/mongodb.php';

echo "====================================" . PHP_EOL;
echo " TECHCARE - CONNEXION PHP / MONGODB" . PHP_EOL;
echo "====================================" . PHP_EOL;

try {

    $database = MongoDBConnection::getDatabase();

    $resultat = $database->command([
        'ping' => 1
    ])->toArray();

    if ((float) ($resultat[0]['ok'] ?? 0) !== 1.0) {
        throw new RuntimeException(
            'Ping MongoDB invalide.'
        );
    }

    echo "Connexion MongoDB : OK" . PHP_EOL;

    echo "Base utilisee : "
        . $database->getDatabaseName()
        . PHP_EOL;

    echo PHP_EOL;
    echo "Collections existantes :" . PHP_EOL;

    $total = 0;

    foreach ($database->listCollectionNames() as $collection) {

        echo "- " . $collection . PHP_EOL;

        $total++;
    }

    echo "Nombre de collections : "
        . $total
        . PHP_EOL;

    echo PHP_EOL;
    echo "RESULTAT : TEST REUSSI" . PHP_EOL;

} catch (Throwable $e) {

    echo "RESULTAT : ECHEC" . PHP_EOL;

    echo $e->getMessage() . PHP_EOL;

    exit(1);
}
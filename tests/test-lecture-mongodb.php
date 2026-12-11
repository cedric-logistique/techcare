<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/mongodb.php';
require_once __DIR__ . '/../app/Repositories/DemandeRepository.php';
require_once __DIR__ . '/../app/Repositories/UtilisateurRepository.php';
require_once __DIR__ . '/../app/Repositories/AffectationRepository.php';

use MongoDB\BSON\Int64;

$passed = 0;
$failed = 0;

function verifier(
    bool $condition,
    string $message
): void {
    global $passed, $failed;

    if ($condition) {
        $passed++;
        echo "[PASS] " . $message . PHP_EOL;
    } else {
        $failed++;
        echo "[FAIL] " . $message . PHP_EOL;
    }
}

try {

    $database = MongoDBConnection::getDatabase();

    $collection = $database->selectCollection(
        'notes_techniques'
    );

    $demandes = new DemandeRepository();
    $utilisateurs = new UtilisateurRepository();
    $affectations = new AffectationRepository();

    echo "====================================" . PHP_EOL;
    echo " TECHCARE - TESTS MYSQL / MONGODB" . PHP_EOL;
    echo "====================================" . PHP_EOL;

    verifier(
        $collection->countDocuments() === 6,
        'Six notes techniques enregistrees'
    );

    verifier(
        $collection->countDocuments([
            'demande_id' => new Int64('2')
        ]) === 2,
        'Deux notes associees a la demande 2'
    );

    verifier(
        $collection->countDocuments([
            'auteur_id' => new Int64('8')
        ]) === 2,
        'Deux notes redigees par le technicien 8'
    );

    verifier(
        $collection->countDocuments([
            'categorie' => 'Diagnostic matériel'
        ]) === 1,
        'Recherche par categorie'
    );

    echo PHP_EOL;
    echo "=== COHERENCE DES REFERENCES ===" . PHP_EOL;

    foreach ($collection->find() as $note) {

        $demandeId = (int) (string) $note['demande_id'];
        $auteurId = (int) (string) $note['auteur_id'];

        $demande = $demandes->findById($demandeId);

        $auteur = $utilisateurs->findById($auteurId);

        verifier(
            $demande !== null,
            'Demande MySQL existante : ' . $demandeId
        );

        verifier(
            $auteur !== null &&
            $auteur['role'] === 'technicien',
            'Auteur technicien valide : ' . $auteurId
        );

        verifier(
            $affectations->exists(
                $demandeId,
                $auteurId
            ),
            'Affectation valide : demande '
                . $demandeId
                . ' / technicien '
                . $auteurId
        );
    }

    echo PHP_EOL;
    echo "====================================" . PHP_EOL;
    echo " Total : " . ($passed + $failed) . PHP_EOL;
    echo " Reussis : " . $passed . PHP_EOL;
    echo " Echoues : " . $failed . PHP_EOL;
    echo "====================================" . PHP_EOL;

    exit($failed === 0 ? 0 : 1);

} catch (Throwable $e) {

    echo "ERREUR : " . $e->getMessage() . PHP_EOL;

    exit(1);
}
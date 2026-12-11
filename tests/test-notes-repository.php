<?php

declare(strict_types=1);

require_once __DIR__ . '/../app/Repositories/NoteTechniqueRepository.php';

$passed = 0;
$failed = 0;
$id = null;
$repository = null;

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

echo "====================================" . PHP_EOL;
echo " TECHCARE - REPOSITORY MONGODB" . PHP_EOL;
echo "====================================" . PHP_EOL;

try {

    $repository = new NoteTechniqueRepository();

    $totalInitial = $repository->count();

    verifier(
        $totalInitial === 6,
        'Six notes initiales'
    );

    verifier(
        count($repository->findAll()) === 6,
        'Lecture de toutes les notes'
    );

    verifier(
        count($repository->findByDemande(2)) === 2,
        'Recherche par intervention'
    );

    verifier(
        count($repository->findByAuteur(8)) === 2,
        'Recherche par auteur'
    );

    verifier(
        count($repository->search(
            '',
            'Diagnostic matériel'
        )) === 1,
        'Recherche par categorie'
    );

    verifier(
        count($repository->search('disque')) === 2,
        'Recherche textuelle'
    );

    // CREATE

    $id = $repository->create(
        2,
        8,
        'Test technique',
        'Note temporaire de test',
        'Cette note permet de tester les operations CRUD.',
        [
            'systeme' => 'Windows 11',
            'test' => true
        ]
    );

    verifier(
        strlen($id) === 24,
        'Creation avec ObjectId valide'
    );

    verifier(
        $repository->count() === $totalInitial + 1,
        'Nouvelle note enregistree'
    );

    // READ

    $note = $repository->findById($id);

    verifier(
        $note !== null,
        'Lecture par ObjectId'
    );

    verifier(
        ($note['titre'] ?? '') === 'Note temporaire de test',
        'Titre correctement enregistre'
    );

    verifier(
        (string) ($note['demande_id'] ?? '') === '2',
        'Reference intervention correcte'
    );

    verifier(
        (string) ($note['auteur_id'] ?? '') === '8',
        'Reference auteur correcte'
    );

    verifier(
        ($note['informations_complementaires']['test'] ?? false)
            === true,
        'Informations complementaires conservees'
    );

    // UPDATE

    $modification = $repository->update(
        $id,
        'Test modifie',
        'Note temporaire modifiee',
        'La modification de cette note a ete effectuee.',
        [
            'resultat' => 'OK'
        ]
    );

    verifier(
        $modification,
        'Modification de la note'
    );

    $noteModifiee = $repository->findById($id);

    verifier(
        ($noteModifiee['titre'] ?? '')
            === 'Note temporaire modifiee',
        'Nouveau titre enregistre'
    );

    verifier(
        isset($noteModifiee['date_modification']),
        'Date de modification enregistree'
    );

    verifier(
        ($noteModifiee['informations_complementaires']['resultat'] ?? '')
            === 'OK',
        'Informations complementaires modifiees'
    );

    verifier(
        (string) ($noteModifiee['auteur_id'] ?? '') === '8',
        'Auteur initial conserve'
    );

    verifier(
        (string) ($noteModifiee['demande_id'] ?? '') === '2',
        'Intervention initiale conservee'
    );

    // SEARCH

    verifier(
        count($repository->search(
            'Note temporaire modifiee',
            'Test modifie',
            2,
            8
        )) === 1,
        'Recherche multicritere'
    );

    // DELETE

    verifier(
        $repository->delete($id),
        'Suppression de la note temporaire'
    );

    verifier(
        $repository->findById($id) === null,
        'Note supprimee introuvable'
    );

    verifier(
        $repository->count() === $totalInitial,
        'Nombre initial de notes restaure'
    );

    // IDENTIFIANTS INVALIDES

    verifier(
        $repository->findById('invalide') === null,
        'Identifiant invalide refuse en lecture'
    );

    verifier(
        !$repository->delete('invalide'),
        'Identifiant invalide refuse en suppression'
    );

} catch (Throwable $e) {

    $failed++;

    echo "[ERREUR] "
        . $e->getMessage()
        . PHP_EOL;

} finally {

    if ($id !== null && $repository !== null) {

        try {

            if ($repository->findById($id) !== null) {
                $repository->delete($id);
            }

        } catch (Throwable $e) {

            $failed++;

            echo "[ERREUR NETTOYAGE] "
                . $e->getMessage()
                . PHP_EOL;
        }
    }
}

echo PHP_EOL;
echo "====================================" . PHP_EOL;
echo " Total : " . ($passed + $failed) . PHP_EOL;
echo " Reussis : " . $passed . PHP_EOL;
echo " Echoues : " . $failed . PHP_EOL;
echo "====================================" . PHP_EOL;

exit($failed === 0 ? 0 : 1);
<?php

declare(strict_types=1);

require_once __DIR__ . '/../app/Services/NoteTechniqueService.php';

$passed = 0;
$failed = 0;
$id = null;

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

function verifierRefus(
    callable $operation,
    string $message
): void {

    try {

        $operation();

        verifier(false, $message);

    } catch (InvalidArgumentException $e) {

        verifier(true, $message);
    }
}

echo "====================================" . PHP_EOL;
echo " TECHCARE - SERVICE METIER MONGODB" . PHP_EOL;
echo "====================================" . PHP_EOL;

$service = new NoteTechniqueService();
$repository = new NoteTechniqueRepository();
$utilisateurs = new UtilisateurRepository();

try {

    $admin = $utilisateurs->findById(6);
    $technicien = $utilisateurs->findById(8);
    $autreTechnicien = $utilisateurs->findById(9);
    $client = $utilisateurs->findById(1);

    $totalInitial = $repository->count();

    $data = [
        'categorie' => 'Test technique',
        'titre' => 'Note temporaire service',
        'description' => 'Verification des regles metier.',
        'informations_complementaires' => [
            'systeme' => 'Windows 11',
            'test' => true
        ]
    ];

    echo PHP_EOL;
    echo "=== CONSULTATION ET RECHERCHE ===" . PHP_EOL;

    verifier(
        count($service->search($admin)) === $totalInitial,
        'Administrateur : consultation de toutes les notes'
    );

    verifier(
        count($service->getByDemande($admin, 2)) === 2,
        'Administrateur : consultation par intervention'
    );

    verifier(
        count($service->getByDemande($technicien, 2)) === 2,
        'Technicien : consultation intervention affectee'
    );

    verifier(
        count($service->search($technicien)) === 3,
        'Technicien : recherche limitee aux affectations'
    );

    verifierRefus(
        fn() => $service->getByDemande($technicien, 3),
        'Technicien : intervention non affectee refusee'
    );

    verifierRefus(
        fn() => $service->search(
            $technicien, '', null, 3
        ),
        'Technicien : recherche non autorisee refusee'
    );

    verifierRefus(
        fn() => $service->getByDemande($client, 2),
        'Client : consultation interdite'
    );

    verifierRefus(
        fn() => $service->search($client),
        'Client : recherche interdite'
    );

    echo PHP_EOL;
    echo "=== CREATION ET AUTORISATIONS ===" . PHP_EOL;

    $id = $service->create(
        $technicien,
        2,
        $data
    );

    verifier(
        strlen($id) === 24,
        'Technicien : creation autorisee'
    );

    verifier(
        $repository->count() === $totalInitial + 1,
        'Note technique enregistree'
    );

    $note = $service->getDetail($technicien, $id);

    verifier(
        (string) $note['auteur_id'] === '8',
        'Auteur issu de utilisateur authentifie'
    );

    verifier(
        (string) $note['demande_id'] === '2',
        'Intervention correctement associee'
    );

    verifier(
        $service->getDetail($admin, $id)['titre']
            === $data['titre'],
        'Administrateur : lecture de la nouvelle note'
    );

    verifierRefus(
        fn() => $service->create($client, 2, $data),
        'Client : creation interdite'
    );

    verifierRefus(
        fn() => $service->create($admin, 2, $data),
        'Administrateur : creation interdite'
    );

    verifierRefus(
        fn() => $service->create(
            $technicien, 3, $data
        ),
        'Creation sur intervention non affectee refusee'
    );

    verifierRefus(
        fn() => $service->create(
            $technicien, 999999, $data
        ),
        'Intervention inexistante refusee'
    );

    $fauxUtilisateur = [
        'id' => 1,
        'role' => 'technicien'
    ];

    verifierRefus(
        fn() => $service->create(
            $fauxUtilisateur, 2, $data
        ),
        'Usurpation du role refusee'
    );

    echo PHP_EOL;
    echo "=== VALIDATION DES DONNEES ===" . PHP_EOL;

    verifierRefus(
        fn() => $service->create(
            $technicien,
            2,
            array_replace($data, ['titre' => ''])
        ),
        'Titre vide refuse'
    );

    verifierRefus(
        fn() => $service->create(
            $technicien,
            2,
            array_replace($data, ['categorie' => ''])
        ),
        'Categorie vide refusee'
    );

    verifierRefus(
        fn() => $service->create(
            $technicien,
            2,
            array_replace($data, ['description' => ''])
        ),
        'Description vide refusee'
    );

    verifierRefus(
        fn() => $service->create(
            $technicien,
            2,
            array_replace($data, [
                'titre' => str_repeat('A', 151)
            ])
        ),
        'Titre trop long refuse'
    );

    verifierRefus(
        fn() => $service->create(
            $technicien,
            2,
            array_replace($data, [
                'titre' => ['valeur invalide']
            ])
        ),
        'Type de donnees invalide refuse'
    );

    verifierRefus(
        fn() => $service->create(
            $technicien,
            2,
            array_replace($data, [
                'informations_complementaires' => '{invalide'
            ])
        ),
        'JSON invalide refuse'
    );

    verifierRefus(
        fn() => $service->create(
            $technicien,
            2,
            array_replace($data, [
                'informations_complementaires' => [
                    '$ne' => null
                ]
            ])
        ),
        'Cle MongoDB problematique refusee'
    );

    echo PHP_EOL;
    echo "=== MODIFICATION ===" . PHP_EOL;

    $dataModifiee = array_replace($data, [
        'titre' => 'Note modifiee par son auteur'
    ]);

    verifier(
        $service->update(
            $technicien,
            $id,
            $dataModifiee
        ),
        'Auteur : modification autorisee'
    );

    verifier(
        $service->getDetail($technicien, $id)['titre']
            === 'Note modifiee par son auteur',
        'Modification correctement enregistree'
    );

    verifierRefus(
        fn() => $service->update(
            $autreTechnicien, $id, $data
        ),
        'Autre technicien : modification interdite'
    );

    verifierRefus(
        fn() => $service->update(
            $admin, $id, $data
        ),
        'Administrateur : modification interdite'
    );

    verifierRefus(
        fn() => $service->update(
            $client, $id, $data
        ),
        'Client : modification interdite'
    );

    echo PHP_EOL;
    echo "=== SUPPRESSION ===" . PHP_EOL;

    verifierRefus(
        fn() => $service->delete(
            $autreTechnicien, $id
        ),
        'Autre technicien : suppression interdite'
    );

    verifierRefus(
        fn() => $service->delete($admin, $id),
        'Administrateur : suppression interdite'
    );

    verifierRefus(
        fn() => $service->delete($client, $id),
        'Client : suppression interdite'
    );

    verifier(
        $service->delete($technicien, $id),
        'Auteur : suppression autorisee'
    );

    verifier(
        $repository->findById($id) === null,
        'Note supprimee introuvable'
    );

    verifier(
        $repository->count() === $totalInitial,
        'Donnees initiales conservees'
    );

} catch (Throwable $e) {

    $failed++;

    echo "[ERREUR] "
        . $e->getMessage()
        . PHP_EOL;

} finally {

    if ($id !== null) {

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
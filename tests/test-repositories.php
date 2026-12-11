<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Repositories/UtilisateurRepository.php';
require_once __DIR__ . '/../app/Repositories/PrestationRepository.php';
require_once __DIR__ . '/../app/Repositories/DemandeRepository.php';
require_once __DIR__ . '/../app/Repositories/StatutRepository.php';

$pdo = Database::getConnection();

$utilisateurs = new UtilisateurRepository();
$prestations = new PrestationRepository();
$demandes = new DemandeRepository();
$statuts = new StatutRepository();

$reussis = 0;
$echoues = 0;

/**
 * Executer et comptabiliser un test.
 */
function verifier(string $nom, callable $test): void
{
    global $reussis, $echoues;

    try {
        if ($test() !== true) {
            throw new RuntimeException('Resultat inattendu.');
        }

        $reussis++;

        echo "[OK] " . $nom . PHP_EOL;
    } catch (Throwable $exception) {
        $echoues++;

        echo "[ECHEC] " . $nom . PHP_EOL;
        echo "        " . $exception->getMessage() . PHP_EOL;
    }
}

function compterDonnees(PDO $pdo): array
{
    $resultats = [];

    foreach ([
        'roles',
        'utilisateurs',
        'prestations',
        'statuts',
        'demandes',
        'affectations'
    ] as $table) {
        $resultats[$table] = (int) $pdo
            ->query("SELECT COUNT(*) FROM " . $table)
            ->fetchColumn();
    }

    return $resultats;
}

$donneesInitiales = compterDonnees($pdo);

$clientId = 0;
$prestationId = 0;
$demandeId = 0;

$suffixe = bin2hex(random_bytes(6));
$emailTest = 'test-' . $suffixe . '@example.com';
$referenceTest = 'TC-TEST-' . $suffixe;
$motDePasse = 'TechCareTest2026!';
$hash = password_hash($motDePasse, PASSWORD_DEFAULT);

echo "========================================" . PHP_EOL;
echo " TECHCARE - TESTS DES REPOSITORIES" . PHP_EOL;
echo "========================================" . PHP_EOL;

try {
    $pdo->beginTransaction();

    // ========================================
    // 1. UTILISATEURS
    // ========================================

    echo PHP_EOL . "=== UTILISATEURS ===" . PHP_EOL;

    verifier('01 - Recherche par email', function () use ($utilisateurs) {
        $client = $utilisateurs->findByEmail(
            'lucas.martin@example.com'
        );

        return $client !== null
            && $client['role'] === 'client';
    });

    verifier('02 - Recherche par identifiant', function () use ($utilisateurs) {
        $client = $utilisateurs->findById(1);

        return $client !== null
            && (int) $client['id'] === 1
            && !array_key_exists('mot_de_passe', $client);
    });

    verifier('03 - Liste des clients', function () use ($utilisateurs) {
        return count($utilisateurs->findAllClients()) === 5;
    });

    verifier('04 - Creation d un client', function () use (
        $utilisateurs,
        $emailTest,
        $hash,
        &$clientId
    ) {
        $clientId = $utilisateurs->createClient(
            'Test',
            'TechCare',
            $emailTest,
            '0600000099',
            $hash
        );

        $client = $utilisateurs->findById($clientId);

        return $clientId > 0
            && $client !== null
            && $client['role'] === 'client';
    });

    verifier('05 - Verification du mot de passe hache', function () use (
        $utilisateurs,
        $emailTest,
        $motDePasse
    ) {
        $client = $utilisateurs->findByEmail($emailTest);

        return $client !== null
            && $client['mot_de_passe'] !== $motDePasse
            && password_verify(
                $motDePasse,
                $client['mot_de_passe']
            );
    });

    // ========================================
    // 2. PRESTATIONS
    // ========================================

    echo PHP_EOL . "=== PRESTATIONS ===" . PHP_EOL;

    verifier('06 - Liste des prestations', function () use ($prestations) {
        return count($prestations->findAll()) === 4;
    });

    verifier('07 - Liste des prestations actives', function () use ($prestations) {
        return count($prestations->findAllActive()) === 4;
    });

    verifier('08 - Creation d une prestation', function () use (
        $prestations,
        $suffixe,
        &$prestationId
    ) {
        $prestationId = $prestations->create(
            'Prestation test ' . $suffixe,
            'Description de la prestation de test',
            '39.00'
        );

        return $prestationId > 0;
    });

    verifier('09 - Lecture d une prestation', function () use (
        $prestations,
        &$prestationId
    ) {
        $prestation = $prestations->findById($prestationId);

        return $prestation !== null
            && (string) $prestation['tarif'] === '39.00';
    });

    verifier('10 - Modification d une prestation', function () use (
        $prestations,
        $suffixe,
        &$prestationId
    ) {
        $modification = $prestations->update(
            $prestationId,
            'Prestation modifiee ' . $suffixe,
            'Description modifiee',
            '45.00',
            true
        );

        $prestation = $prestations->findById($prestationId);

        return $modification
            && $prestation !== null
            && (string) $prestation['tarif'] === '45.00';
    });

    verifier('11 - Suppression d une prestation libre', function () use (
        $prestations,
        &$prestationId
    ) {
        return $prestations->delete($prestationId)
            && $prestations->findById($prestationId) === null;
    });

    verifier('12 - Protection d une prestation utilisee', function () use (
        $prestations
    ) {
        return $prestations->isUsed(1)
            && !$prestations->delete(1)
            && $prestations->findById(1) !== null;
    });

    verifier('13 - Desactivation d une prestation', function () use (
        $prestations,
        $suffixe
    ) {
        $id = $prestations->create(
            'Desactivation test ' . $suffixe,
            'Prestation temporaire',
            '25.00'
        );

        $resultat = $prestations->deactivate($id);

        $prestation = $prestations->findById($id);

        return $resultat
            && $prestation !== null
            && (int) $prestation['actif'] === 0;
    });

    // ========================================
    // 3. DEMANDES
    // ========================================

    echo PHP_EOL . "=== DEMANDES ===" . PHP_EOL;

    verifier('14 - Creation d une demande', function () use (
        $demandes,
        $referenceTest,
        &$clientId,
        &$demandeId
    ) {
        $demandeId = $demandes->create(
            $referenceTest,
            $clientId,
            1,
            'Mon ordinateur rencontre un probleme de demarrage.'
        );

        return $demandeId > 0;
    });

    verifier('15 - Lecture du detail', function () use (
        $demandes,
        $referenceTest,
        &$demandeId
    ) {
        $demande = $demandes->findById($demandeId);

        return $demande !== null
            && $demande['reference'] === $referenceTest;
    });

    verifier('16 - Statut initial et tarif automatique', function () use (
        $demandes,
        &$demandeId
    ) {
        $demande = $demandes->findById($demandeId);

        return $demande !== null
            && $demande['statut'] === 'Nouvelle demande'
            && (string) $demande['tarif_applique'] === '29.00';
    });

    verifier('17 - Historique du client', function () use (
        $demandes,
        &$clientId,
        &$demandeId
    ) {
        $historique = $demandes->findByClient($clientId);

        return count($historique) === 1
            && (int) $historique[0]['id'] === $demandeId;
    });

    verifier('18 - Consultation par le proprietaire', function () use (
        $demandes,
        &$clientId,
        &$demandeId
    ) {
        return $demandes->findByIdAndClient(
            $demandeId,
            $clientId
        ) !== null;
    });

    verifier('19 - Exclusion des demandes d un autre client', function () use (
        $demandes,
        &$demandeId
    ) {
        return $demandes->findByIdAndClient(
            $demandeId,
            1
        ) === null;
    });

    verifier('20 - Liste generale des demandes', function () use ($demandes) {
        return count($demandes->findAll()) === 11;
    });

    verifier('21 - Recherche par reference', function () use (
        $demandes,
        $referenceTest,
        &$demandeId
    ) {
        $resultats = $demandes->search($referenceTest);

        return count($resultats) === 1
            && (int) $resultats[0]['id'] === $demandeId;
    });

    verifier('22 - Modification du statut', function () use (
        $demandes,
        &$demandeId
    ) {
        $resultat = $demandes->updateStatus($demandeId, 3);

        $demande = $demandes->findById($demandeId);

        return $resultat
            && $demande !== null
            && (int) $demande['statut_id'] === 3;
    });

    verifier('23 - Filtrage par statut', function () use ($demandes) {
        $resultats = $demandes->search('', 3);

        if (count($resultats) === 0) {
            return false;
        }

        foreach ($resultats as $demande) {
            if ((int) $demande['statut_id'] !== 3) {
                return false;
            }
        }

        return true;
    });

    verifier('24 - Statistiques par statut', function () use ($demandes) {
        $statistiques = $demandes->countByStatus();

        return count($statistiques) === 5
            && array_sum(array_column($statistiques, 'total')) === 11;
    });

    // ========================================
    // 4. STATUTS
    // ========================================

    echo PHP_EOL . "=== STATUTS ===" . PHP_EOL;

    verifier('25 - Liste des cinq statuts', function () use ($statuts) {
        return count($statuts->findAll()) === 5;
    });

    verifier('26 - Recherche par identifiant', function () use ($statuts) {
        $statut = $statuts->findById(1);

        return $statut !== null
            && $statut['libelle'] === 'Nouvelle demande';
    });

    verifier('27 - Recherche par libelle', function () use ($statuts) {
        $statut = $statuts->findByLibelle('Nouvelle demande');

        return $statut !== null
            && (int) $statut['id'] === 1;
    });

    verifier('28 - Verification des statuts', function () use ($statuts) {
        return $statuts->exists(1)
            && !$statuts->exists(99999);
    });

} catch (Throwable $exception) {
    $echoues++;

    echo "[ERREUR] " . $exception->getMessage() . PHP_EOL;

} finally {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();

        echo PHP_EOL . "Transaction annulee : ROLLBACK" . PHP_EOL;
    }
}

// ========================================
// 5. VERIFICATION FINALE
// ========================================

echo PHP_EOL . "=== INTEGRITE DES DONNEES ===" . PHP_EOL;

verifier('29 - Conservation des donnees initiales', function () use (
    $pdo,
    $donneesInitiales
) {
    return compterDonnees($pdo) === $donneesInitiales;
});

echo PHP_EOL . "========================================" . PHP_EOL;
echo "Total des tests : " . ($reussis + $echoues) . PHP_EOL;
echo "Tests reussis   : " . $reussis . PHP_EOL;
echo "Tests echoues   : " . $echoues . PHP_EOL;
echo "========================================" . PHP_EOL;

if ($echoues === 0 && $reussis === 29) {
    echo "RESULTAT GLOBAL : REUSSI" . PHP_EOL;
    exit(0);
}

echo "RESULTAT GLOBAL : ECHEC" . PHP_EOL;
exit(1);

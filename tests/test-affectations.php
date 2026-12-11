<?php

declare(strict_types=1);

require_once __DIR__ . '/../app/Repositories/AffectationRepository.php';

$repository = new AffectationRepository();

$passed = 0;
$failed = 0;

function check(string $name, bool $condition): void
{
    global $passed, $failed;

    if ($condition) {
        $passed++;
        echo "[OK] " . $name . PHP_EOL;
    } else {
        $failed++;
        echo "[ECHEC] " . $name . PHP_EOL;
    }
}

echo "=== TESTS DES AFFECTATIONS ===" . PHP_EOL;

$techniciens = $repository->findAllTechniciens();

check(
    'Trois techniciens disponibles',
    count($techniciens) === 3
);

$affectations = $repository->findByDemande(2);

check(
    'Deux techniciens affectes a la demande 2',
    count($affectations) === 2
);

$demandes = $repository->findByTechnicien(8);

check(
    'Trois interventions affectees au technicien 8',
    count($demandes) === 3
);

$references = array_column($demandes, 'reference');

sort($references);

check(
    'References des interventions conformes',
    $references === [
        'TC-2026-0002',
        'TC-2026-0004',
        'TC-2026-0009'
    ]
);

echo PHP_EOL;
echo "Total : " . ($passed + $failed) . PHP_EOL;
echo "Reussis : " . $passed . PHP_EOL;
echo "Echoues : " . $failed . PHP_EOL;

exit($failed === 0 ? 0 : 1);
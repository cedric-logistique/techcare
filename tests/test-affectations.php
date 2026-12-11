<?php

declare(strict_types=1);

require_once __DIR__ . '/../app/Repositories/AffectationRepository.php';

$repository = new AffectationRepository();

$techniciens = $repository->findAllTechniciens();

echo "=== TECHNICIENS ===" . PHP_EOL;

foreach ($techniciens as $technicien) {
    echo $technicien['id'] . ' - '
        . $technicien['prenom'] . ' '
        . $technicien['nom'] . PHP_EOL;
}

echo PHP_EOL;
echo "Total : " . count($techniciens) . PHP_EOL;

echo PHP_EOL;
echo "=== AFFECTATIONS DE LA DEMANDE 2 ===" . PHP_EOL;

$affectations = $repository->findByDemande(2);

foreach ($affectations as $affectation) {
    echo $affectation['prenom'] . ' '
        . $affectation['nom'] . PHP_EOL;
}

echo "Total : " . count($affectations) . PHP_EOL;

echo PHP_EOL;
echo "=== INTERVENTIONS DU TECHNICIEN 8 ===" . PHP_EOL;

$demandes = $repository->findByTechnicien(8);

foreach ($demandes as $demande) {
    echo $demande['reference'] . ' - '
        . $demande['statut'] . PHP_EOL;
}

echo "Total : " . count($demandes) . PHP_EOL;
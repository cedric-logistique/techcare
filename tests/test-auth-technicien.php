<?php

declare(strict_types=1);

require_once __DIR__ . '/../app/Repositories/UtilisateurRepository.php';

$repository = new UtilisateurRepository();

$user = $repository->findByEmail(
    'alexandre.tech@example.com'
);

if ($user === null) {
    echo "Compte introuvable." . PHP_EOL;
    exit(1);
}

echo "====================================" . PHP_EOL;
echo " TECHCARE - VERIFICATION DU COMPTE" . PHP_EOL;
echo "====================================" . PHP_EOL;

echo "ID : " . $user['id'] . PHP_EOL;
echo "Nom : " . $user['nom'] . PHP_EOL;
echo "Prenom : " . $user['prenom'] . PHP_EOL;
echo "Email : " . $user['email'] . PHP_EOL;
echo "Role : " . $user['role'] . PHP_EOL;

echo "Longueur du hash : "
    . strlen($user['mot_de_passe'])
    . PHP_EOL;

echo "Verification du mot de passe : "
    . (
        password_verify('password', $user['mot_de_passe'])
        ? 'OK'
        : 'ECHEC'
    )
    . PHP_EOL;

echo "====================================" . PHP_EOL;
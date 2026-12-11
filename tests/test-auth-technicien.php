<?php

declare(strict_types=1);

require_once __DIR__ . '/../app/Repositories/UtilisateurRepository.php';

$repository = new UtilisateurRepository();

$user = $repository->findByEmail(
    'alexandre.tech@example.com'
);

if ($user === null) {
    echo "[ECHEC] Compte introuvable." . PHP_EOL;
    exit(1);
}

$passwordValid = password_verify(
    'password',
    $user['mot_de_passe']
);

$roleValid = $user['role'] === 'technicien';

echo "=== VERIFICATION DU COMPTE TECHNICIEN ===" . PHP_EOL;

echo "ID : " . $user['id'] . PHP_EOL;
echo "Nom : " . $user['nom'] . PHP_EOL;
echo "Email : " . $user['email'] . PHP_EOL;
echo "Role : " . $user['role'] . PHP_EOL;

echo "Verification du role : "
    . ($roleValid ? 'OK' : 'ECHEC')
    . PHP_EOL;

echo "Verification du mot de passe : "
    . ($passwordValid ? 'OK' : 'ECHEC')
    . PHP_EOL;

$success = $passwordValid && $roleValid;

echo "RESULTAT : "
    . ($success ? 'SUCCES' : 'ECHEC')
    . PHP_EOL;

exit($success ? 0 : 1);
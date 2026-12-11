<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/mongodb.php';

use MongoDB\Driver\Exception\CommandException;

$database = MongoDBConnection::getDatabase();

$passed = 0;
$failed = 0;

function verifier(bool $condition, string $message): void
{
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
echo " TECHCARE - PERMISSIONS MONGODB" . PHP_EOL;
echo "====================================" . PHP_EOL;

$resultat = $database->command([
    'connectionStatus' => 1
])->toArray()[0];

$compteValide = false;
$roleValide = false;
$nombreRoles = 0;

foreach ($resultat->authInfo->authenticatedUsers as $user) {

    echo "Compte : " . $user->user . PHP_EOL;
    echo "Base : " . $user->db . PHP_EOL;

    if (
        $user->user === 'techcare_app' &&
        $user->db === 'techcare'
    ) {
        $compteValide = true;
    }
}

foreach ($resultat->authInfo->authenticatedUserRoles as $role) {

    $nombreRoles++;

    echo "Role : " . $role->role . PHP_EOL;

    if (
        $role->role === 'readWrite' &&
        $role->db === 'techcare'
    ) {
        $roleValide = true;
    }
}

verifier(
    $compteValide,
    'Compte applicatif utilise'
);

verifier(
    $roleValide && $nombreRoles === 1,
    'Role readWrite limite a TechCare'
);

verifier(
    $database->selectCollection('notes_techniques')
        ->countDocuments() === 6,
    'Six notes initiales conservees'
);

try {

    $database->command([
        'usersInfo' => 1
    ])->toArray();

    verifier(
        false,
        'Administration des utilisateurs interdite'
    );

} catch (CommandException $e) {

    verifier(
        $e->getCode() === 13,
        'Administration des utilisateurs interdite'
    );
}

echo PHP_EOL;
echo "====================================" . PHP_EOL;
echo " Total : " . ($passed + $failed) . PHP_EOL;
echo " Reussis : " . $passed . PHP_EOL;
echo " Echoues : " . $failed . PHP_EOL;
echo "====================================" . PHP_EOL;

exit($failed === 0 ? 0 : 1);
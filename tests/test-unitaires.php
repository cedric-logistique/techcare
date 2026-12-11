<?php

declare(strict_types=1);

require_once __DIR__ . '/../app/Services/PrestationService.php';

$reflection = new ReflectionClass(PrestationService::class);

$service = $reflection->newInstanceWithoutConstructor();

$validate = $reflection->getMethod('validate');

$passed = 0;
$failed = 0;

function test(string $name, callable $callback): void
{
    global $passed, $failed;

    try {
        if ($callback() !== true) {
            throw new RuntimeException('Resultat incorrect');
        }

        $passed++;
        echo "[PASS] $name" . PHP_EOL;

    } catch (Throwable $e) {
        $failed++;
        echo "[FAIL] $name : " . $e->getMessage() . PHP_EOL;
    }
}

$data = [
    'nom' => 'Diagnostic informatique',
    'description' => 'Analyse du fonctionnement du poste.',
    'tarif' => '29.00',
    'actif' => true
];

test('TU01.1 - Prestation valide', function () use ($validate, $service, $data) {
    $result = $validate->invoke($service, $data);
    return $result === $data;
});

test('TU01.2 - Conversion du tarif avec virgule', function () use ($validate, $service, $data) {
    $data['tarif'] = '29,50';
    $result = $validate->invoke($service, $data);
    return $result['tarif'] === '29.50';
});

test('TU01.3 - Tarif a zero', function () use ($validate, $service, $data) {
    $data['tarif'] = '0';
    $result = $validate->invoke($service, $data);
    return $result['tarif'] === '0';
});

$invalidCases = [
    ['TU02.1 - Nom vide', 'nom', '', 'Nom de prestation invalide.'],
    ['TU02.2 - Description vide', 'description', '', 'Description invalide.'],
    ['TU02.3 - Tarif negatif', 'tarif', '-10', 'Tarif invalide.'],
    ['TU02.4 - Tarif non numerique', 'tarif', 'abc', 'Tarif invalide.'],
    ['TU02.5 - Etat invalide', 'actif', 'inconnu', 'Etat de la prestation invalide.']
];

foreach ($invalidCases as [$name, $field, $value, $expected]) {
    test($name, function () use ($validate, $service, $data, $field, $value, $expected) {
        $data[$field] = $value;

        try {
            $validate->invoke($service, $data);
            return false;
        } catch (InvalidArgumentException $e) {
            return $e->getMessage() === $expected;
        }
    });
}

echo PHP_EOL;
echo "Total : " . ($passed + $failed) . PHP_EOL;
echo "Reussis : $passed" . PHP_EOL;
echo "Echoues : $failed" . PHP_EOL;

exit($failed === 0 ? 0 : 1);
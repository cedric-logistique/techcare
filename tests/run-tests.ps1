$ErrorActionPreference = "Stop"

$tests = @(
    "test-unitaires.php",
    "test-connexion.php",
    "test-connexion-mongodb.php",
    "test-repositories.php",
    "test-affectations.php",
    "test-auth-technicien.php",
    "test-lecture-mongodb.php",
    "test-notes-repository.php",
    "test-notes-service.php",
    "test-permissions-mongodb.php"
)

$passed = 0
$failed = 0

Write-Output "========================================"
Write-Output " TECHCARE - CAMPAGNE DE TESTS BLOC 3"
Write-Output "========================================"
Write-Output "Date : $(Get-Date -Format 'yyyy-MM-dd HH:mm:ss')"
Write-Output "Environnement : techcare-test"

foreach ($test in $tests) {

    Write-Output ""
    Write-Output "========================================"
    Write-Output "Execution : $test"
    Write-Output "========================================"

    docker compose --env-file .env.test -f docker-compose.test.yml exec -T app php "tests/$test"

    if ($LASTEXITCODE -eq 0) {
        $passed++
        Write-Output "[SUCCES] $test"
    }
    else {
        $failed++
        Write-Output "[ECHEC] $test"
    }
}

Write-Output ""
Write-Output "========================================"
Write-Output " BILAN DE LA CAMPAGNE"
Write-Output "========================================"
Write-Output "Scripts executes : $($tests.Count)"
Write-Output "Scripts reussis : $passed"
Write-Output "Scripts echoues : $failed"

if ($failed -gt 0) {
    exit 1
}

exit 0

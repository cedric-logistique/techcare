<?php
require_once __DIR__ . '/../../Middlewares/AuthMiddleware.php';
require_once __DIR__ . '/../../Middlewares/CsrfMiddleware.php';

if (!function_exists('e')) {
    function e(mixed $value): string
    {
        return htmlspecialchars(
            is_scalar($value) ? (string) $value : '',
            ENT_QUOTES | ENT_SUBSTITUTE,
            'UTF-8'
        );
    }
}

$user = $user ?? AuthMiddleware::user();
$pageTitle = $pageTitle ?? 'TechCare';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> | TechCare</title>
    <link rel="stylesheet" href="/assets/css/style.css">
    <link rel="stylesheet" href="/assets/css/application.css">
</head>
<body class="tc-app">

<header class="tc-header">
    <div class="tc-container tc-navigation">
        <a class="tc-logo" href="/">Tech<span>Care</span></a>

        <nav class="tc-nav">
            <a href="/">Accueil</a>
            <a href="/prestations">Prestations</a>

            <?php if ($user): ?>
                <a href="/tableau-de-bord">Tableau de bord</a>

                <?php if ($user['role'] === 'client'): ?>
                    <a href="/client/demandes">Mes demandes</a>
                <?php endif; ?>

                <?php if ($user['role'] === 'administrateur'): ?>
                    <a href="/admin/clients">Clients</a>
                    <a href="/admin/demandes">Interventions</a>
                    <a href="/admin/prestations">Gestion des prestations</a>
                <?php endif; ?>

                <form method="POST" action="/deconnexion">
                    <input type="hidden" name="csrf_token"
                           value="<?= e(CsrfMiddleware::token()) ?>">
                    <button class="tc-button tc-secondary" type="submit">
                        Déconnexion
                    </button>
                </form>
            <?php else: ?>
                <a href="/connexion">Connexion</a>
                <a class="tc-button" href="/inscription">Inscription</a>
            <?php endif; ?>
        <?php if (
    !empty($user) &&
    in_array(
        $user['role'],
        ['administrateur', 'technicien'],
        true
    )
): ?>

    <a href="/notes">Notes techniques</a>

<?php endif; ?>

</nav>
    </div>
</header>

<main class="tc-container tc-main">
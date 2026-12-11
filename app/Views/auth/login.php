<?php
$pageTitle = 'Connexion';
require __DIR__ . '/../layouts/header.php';
?>

<section class="tc-card tc-auth">

    <h1>Connexion</h1>

    <p>Connectez-vous à votre espace TechCare.</p>

    <?php if (!empty($error)): ?>
        <div class="tc-alert tc-error" role="alert">
            <?= e($error) ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($success)): ?>
        <div class="tc-alert tc-success" role="status">
            <?= e($success) ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="/connexion">

        <input type="hidden" name="csrf_token"
               value="<?= e($csrfToken) ?>">

        <div class="tc-field">
            <label for="email">Adresse email</label>
            <input type="email" id="email" name="email"
                   value="<?= e($email ?? '') ?>"
                   maxlength="255"
                   autocomplete="email" required>
        </div>

        <div class="tc-field">
            <label for="password">Mot de passe</label>
            <input type="password" id="password"
                   name="password"
                   autocomplete="current-password" required>
        </div>

        <button class="tc-button" type="submit">
            Se connecter
        </button>

    </form>

    <p>
        Pas encore de compte ?
        <a href="/inscription">Inscrivez-vous</a>
    </p>

</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
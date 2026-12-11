<?php
$pageTitle = 'Inscription';
require __DIR__ . '/../layouts/header.php';
?>

<section class="tc-card tc-auth">

    <h1>Créer un compte</h1>

    <p>Inscrivez-vous pour demander une intervention.</p>

    <?php if (!empty($error)): ?>
        <div class="tc-alert tc-error" role="alert">
            <?= e($error) ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="/inscription">

        <input type="hidden" name="csrf_token"
               value="<?= e($csrfToken) ?>">

        <div class="tc-field">
            <label for="nom">Nom</label>
            <input type="text" id="nom" name="nom"
                   value="<?= e($old['nom'] ?? '') ?>"
                   maxlength="100"
                   autocomplete="family-name" required>
        </div>

        <div class="tc-field">
            <label for="prenom">Prénom</label>
            <input type="text" id="prenom" name="prenom"
                   value="<?= e($old['prenom'] ?? '') ?>"
                   maxlength="100"
                   autocomplete="given-name" required>
        </div>

        <div class="tc-field">
            <label for="email">Adresse email</label>
            <input type="email" id="email" name="email"
                   value="<?= e($old['email'] ?? '') ?>"
                   maxlength="255"
                   autocomplete="email" required>
        </div>

        <div class="tc-field">
            <label for="telephone">Téléphone</label>
            <input type="tel" id="telephone" name="telephone"
                   value="<?= e($old['telephone'] ?? '') ?>"
                   maxlength="20"
                   autocomplete="tel" required>
        </div>

        <div class="tc-field">
            <label for="password">Mot de passe</label>
            <input type="password" id="password"
                   name="password" minlength="8"
                   autocomplete="new-password" required>
            <small>Au moins 8 caractères.</small>
        </div>

        <div class="tc-field">
            <label for="password_confirmation">
                Confirmer le mot de passe
            </label>
            <input type="password" id="password_confirmation"
                   name="password_confirmation"
                   minlength="8"
                   autocomplete="new-password" required>
        </div>

        <button class="tc-button" type="submit">
            Créer mon compte
        </button>

    </form>

    <p>
        Déjà inscrit ?
        <a href="/connexion">Connectez-vous</a>
    </p>

</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
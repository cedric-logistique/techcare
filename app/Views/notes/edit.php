<?php

$pageTitle = 'Modifier une note technique';

require __DIR__ . '/../layouts/header.php';

$informations = json_encode(
    (object) ($note['informations_complementaires'] ?? []),
    JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE
);

?>

<section class="tc-card">

    <h1>Modifier une note technique</h1>

    <p>
        Intervention #<?= e((string) $note['demande_id']) ?>
    </p>

    <?php if (!empty($error)): ?>

        <div class="tc-alert tc-error">
            <?= e($error) ?>
        </div>

    <?php endif; ?>

    <form method="POST" action="/notes/modifier">

        <input
            type="hidden"
            name="csrf_token"
            value="<?= e($csrfToken) ?>"
        >

        <input
            type="hidden"
            name="id"
            value="<?= e((string) $note['_id']) ?>"
        >

        <div class="tc-field">

            <label for="categorie">Categorie *</label>

            <input
                type="text"
                id="categorie"
                name="categorie"
                maxlength="100"
                value="<?= e($old['categorie'] ?? $note['categorie']) ?>"
                required
            >

        </div>

        <div class="tc-field">

            <label for="titre">Titre *</label>

            <input
                type="text"
                id="titre"
                name="titre"
                maxlength="150"
                value="<?= e($old['titre'] ?? $note['titre']) ?>"
                required
            >

        </div>

        <div class="tc-field">

            <label for="description">Description *</label>

            <textarea
                id="description"
                name="description"
                rows="6"
                maxlength="10000"
                required
            ><?= e($old['description'] ?? $note['description']) ?></textarea>

        </div>

        <div class="tc-field">

            <label for="informations_complementaires">
                Informations complementaires (JSON)
            </label>

            <textarea
                id="informations_complementaires"
                name="informations_complementaires"
                rows="8"
            ><?= e($old['informations_complementaires'] ?? $informations) ?></textarea>

        </div>

        <div class="tc-actions">

            <button class="tc-button" type="submit">
                Enregistrer les modifications
            </button>

            <a
                class="tc-button tc-secondary"
                href="/notes/detail?id=<?= e((string) $note['_id']) ?>"
            >
                Annuler
            </a>

        </div>

    </form>

</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
<?php

$pageTitle = 'Ajouter une note technique';

require __DIR__ . '/../layouts/header.php';

$selectedId = $old['demande_id'] ?? $demandeId ?? '';

?>

<section class="tc-card">

    <h1>Ajouter une note technique</h1>

    <p>
        Renseignez les informations techniques de votre intervention.
    </p>

    <?php if (!empty($error)): ?>

        <div class="tc-alert tc-error">
            <?= e($error) ?>
        </div>

    <?php endif; ?>

    <?php if (empty($interventions)): ?>

        <p>Aucune intervention ne vous est affectee.</p>

        <a class="tc-button tc-secondary" href="/notes">
            Retour aux notes
        </a>

    <?php else: ?>

        <form method="POST" action="/notes/ajouter">

            <input
                type="hidden"
                name="csrf_token"
                value="<?= e($csrfToken) ?>"
            >

            <div class="tc-field">

                <label for="demande_id">Intervention *</label>

                <select
                    id="demande_id"
                    name="demande_id"
                    required
                >

                    <option value="">
                        Selectionner une intervention
                    </option>

                    <?php foreach ($interventions as $intervention): ?>

                        <option
                            value="<?= e($intervention['id']) ?>"
                            <?= is_scalar($selectedId) &&
                                (string) $selectedId ===
                                (string) $intervention['id']
                                    ? 'selected'
                                    : '' ?>
                        >
                            <?= e($intervention['reference']) ?>
                            -
                            <?= e($intervention['prestation']) ?>
                        </option>

                    <?php endforeach; ?>

                </select>

            </div>

            <div class="tc-field">

                <label for="categorie">Categorie *</label>

                <input
                    type="text"
                    id="categorie"
                    name="categorie"
                    maxlength="100"
                    value="<?= e($old['categorie'] ?? '') ?>"
                    placeholder="Diagnostic, reparation..."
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
                    value="<?= e($old['titre'] ?? '') ?>"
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
                ><?= e($old['description'] ?? '') ?></textarea>

            </div>

            <div class="tc-field">

                <label for="informations_complementaires">
                    Informations complementaires (JSON)
                </label>

                <textarea
                    id="informations_complementaires"
                    name="informations_complementaires"
                    rows="7"
                    placeholder='{"marque":"Dell","systeme":"Windows 11"}'
                ><?= e($old['informations_complementaires'] ?? '') ?></textarea>

                <small>
                    Champ facultatif : marque, materiel, logiciels,
                    diagnostic ou autres informations techniques.
                </small>

            </div>

            <div class="tc-actions">

                <button class="tc-button" type="submit">
                    Enregistrer la note
                </button>

                <a class="tc-button tc-secondary" href="/notes">
                    Annuler
                </a>

            </div>

        </form>

    <?php endif; ?>

</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
<?php
$pageTitle = 'Gestion des prestations';
require __DIR__ . '/../layouts/header.php';
?>

<h1>Gestion des prestations</h1>

<p>Ajoutez, modifiez, désactivez ou supprimez les prestations.</p>

<?php if (!empty($success)): ?>
    <div class="tc-alert tc-success" role="status">
        <?= e($success) ?>
    </div>
<?php endif; ?>

<?php if (!empty($error)): ?>
    <div class="tc-alert tc-error" role="alert">
        <?= e($error) ?>
    </div>
<?php endif; ?>

<section class="tc-card">

    <h2>Ajouter une prestation</h2>

    <form method="POST" action="/admin/prestations/ajouter">

        <input type="hidden" name="csrf_token"
               value="<?= e($csrfToken) ?>">

        <div class="tc-field">

            <label for="nom">Nom de la prestation</label>

            <input type="text" id="nom" name="nom"
                   maxlength="150" required>

        </div>

        <div class="tc-field">

            <label for="description">Description</label>

            <textarea id="description" name="description"
                      maxlength="5000" required></textarea>

        </div>

        <div class="tc-field">

            <label for="tarif">Tarif en euros</label>

            <input type="number" id="tarif" name="tarif"
                   min="0" max="99999999.99"
                   step="0.01" required>

        </div>

        <p>
            <label>
                <input type="checkbox" name="actif"
                       value="1" checked>
                Prestation active
            </label>
        </p>

        <button class="tc-button" type="submit">
            Ajouter la prestation
        </button>

    </form>

</section>

<h2>Prestations enregistrées (<?= count($prestations) ?>)</h2>

<div class="tc-grid">

    <?php foreach ($prestations as $prestation): ?>

        <article class="tc-card">

            <h3><?= e($prestation['nom']) ?></h3>

            <p class="tc-price">
                <?= number_format((float) $prestation['tarif'], 2, ',', ' ') ?> €
            </p>

            <p>
                <span class="tc-badge">
                    <?= (int) $prestation['actif'] === 1 ? 'Active' : 'Inactive' ?>
                </span>
            </p>

            <details>

                <summary>Modifier la prestation</summary>

                <form method="POST" action="/admin/prestations/modifier">

                    <input type="hidden" name="csrf_token"
                           value="<?= e($csrfToken) ?>">

                    <input type="hidden" name="id"
                           value="<?= (int) $prestation['id'] ?>">

                    <div class="tc-field">

                        <label for="nom-<?= (int) $prestation['id'] ?>">
                            Nom
                        </label>

                        <input type="text"
                               id="nom-<?= (int) $prestation['id'] ?>"
                               name="nom"
                               maxlength="150"
                               value="<?= e($prestation['nom']) ?>"
                               required>

                    </div>

                    <div class="tc-field">

                        <label for="description-<?= (int) $prestation['id'] ?>">
                            Description
                        </label>

                        <textarea
                            id="description-<?= (int) $prestation['id'] ?>"
                            name="description"
                            maxlength="5000"
                            required><?= e($prestation['description']) ?></textarea>

                    </div>

                    <div class="tc-field">

                        <label for="tarif-<?= (int) $prestation['id'] ?>">
                            Tarif
                        </label>

                        <input type="number"
                               id="tarif-<?= (int) $prestation['id'] ?>"
                               name="tarif"
                               min="0"
                               max="99999999.99"
                               step="0.01"
                               value="<?= e($prestation['tarif']) ?>"
                               required>

                    </div>

                    <p>
                        <label>
                            <input type="checkbox"
                                   name="actif"
                                   value="1"
                                <?= (int) $prestation['actif'] === 1 ? 'checked' : '' ?>>
                            Prestation active
                        </label>
                    </p>

                    <button class="tc-button" type="submit">
                        Enregistrer
                    </button>

                </form>

            </details>

            <div class="tc-actions">

                <?php if ((int) $prestation['actif'] === 1): ?>

                    <form method="POST"
                          action="/admin/prestations/desactiver">

                        <input type="hidden" name="csrf_token"
                               value="<?= e($csrfToken) ?>">

                        <input type="hidden" name="id"
                               value="<?= (int) $prestation['id'] ?>">

                        <button class="tc-button tc-secondary"
                                type="submit">
                            Désactiver
                        </button>

                    </form>

                <?php endif; ?>

                <form method="POST"
                      action="/admin/prestations/supprimer"
                      class="tc-delete-form">

                    <input type="hidden" name="csrf_token"
                           value="<?= e($csrfToken) ?>">

                    <input type="hidden" name="id"
                           value="<?= (int) $prestation['id'] ?>">

                    <button class="tc-button tc-danger"
                            type="submit">
                        Supprimer
                    </button>

                </form>

            </div>

        </article>

    <?php endforeach; ?>

</div>

<script src="/assets/js/prestations.js" defer></script>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
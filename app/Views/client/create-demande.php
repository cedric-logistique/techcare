<?php
$pageTitle = 'Nouvelle demande';
require __DIR__ . '/../layouts/header.php';

$selectedId = filter_var(
    $old['prestation_id'] ?? $_GET['prestation_id'] ?? 0,
    FILTER_VALIDATE_INT
);
?>

<h1>Nouvelle demande d'intervention</h1>

<p>Sélectionnez une prestation et décrivez votre problème informatique.</p>

<section class="tc-card tc-auth">

    <?php if (!empty($error)): ?>
        <div class="tc-alert tc-error" role="alert">
            <?= e($error) ?>
        </div>
    <?php endif; ?>

    <?php if (!$prestations): ?>

        <p>Aucune prestation disponible actuellement.</p>

    <?php else: ?>

        <form method="POST" action="/client/demandes/nouvelle">

            <input type="hidden" name="csrf_token"
                   value="<?= e($csrfToken) ?>">

            <div class="tc-field">
                <label for="prestation_id">
                    Prestation souhaitée
                </label>

                <select id="prestation_id"
                        name="prestation_id" required>

                    <option value="">
                        Sélectionnez une prestation
                    </option>

                    <?php foreach ($prestations as $prestation): ?>

                        <option
                            value="<?= (int) $prestation['id'] ?>"
                            data-tarif="<?= e($prestation['tarif']) ?>"
                            <?= $selectedId === (int) $prestation['id'] ? 'selected' : '' ?>>

                            <?= e($prestation['nom']) ?>
                            -
                            <?= number_format((float) $prestation['tarif'], 2, ',', ' ') ?> €

                        </option>

                    <?php endforeach; ?>

                </select>
            </div>

            <div class="tc-field">
                <label>Tarif de la prestation</label>
                <p class="tc-price" id="tarif-affiche"
                   aria-live="polite">-- €</p>
            </div>

            <div class="tc-field">
                <label for="description">
                    Description du problème
                </label>

                <textarea id="description"
                          name="description"
                          minlength="20"
                          maxlength="5000"
                          required
                          placeholder="Décrivez précisément votre problème informatique..."><?= e($old['description'] ?? '') ?></textarea>

                <small>Entre 20 et 5 000 caractères.</small>
            </div>

            <div class="tc-actions">
                <button class="tc-button" type="submit">
                    Envoyer ma demande
                </button>

                <a class="tc-button tc-secondary"
                   href="/tableau-de-bord">
                    Annuler
                </a>
            </div>

        </form>

    <?php endif; ?>

</section>

<script src="/assets/js/demande.js" defer></script>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
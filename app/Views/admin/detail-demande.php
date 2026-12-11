<?php
$pageTitle = 'Traitement de la demande';
require __DIR__ . '/../layouts/header.php';
?>

<h1>Intervention <?= e($demande['reference']) ?></h1>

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

<div class="tc-actions">
    <a class="tc-button tc-secondary" href="/admin/demandes">
        Retour aux interventions
    </a>
</div>

<div class="tc-grid">

    <section class="tc-card">

        <h2>Informations du client</h2>

        <p>
            <strong>Nom :</strong>
            <?= e($demande['nom_client']) ?>
        </p>

        <p>
            <strong>Prénom :</strong>
            <?= e($demande['prenom_client']) ?>
        </p>

        <p>
            <strong>Email :</strong>
            <?= e($demande['email_client']) ?>
        </p>

    </section>

    <section class="tc-card">

        <h2>Informations de l'intervention</h2>

        <p>
            <strong>Prestation :</strong>
            <?= e($demande['prestation']) ?>
        </p>

        <p>
            <strong>Tarif appliqué :</strong>
            <?= number_format((float) $demande['tarif_applique'], 2, ',', ' ') ?> €
        </p>

        <p>
            <strong>Date de création :</strong>
            <?= e(date('d/m/Y H:i', strtotime($demande['date_creation']))) ?>
        </p>

        <p>
            <strong>Statut actuel :</strong>
            <span class="tc-badge">
                <?= e($demande['statut']) ?>
            </span>
        </p>

    </section>

</div>

<section class="tc-card">

    <h2>Description du problème</h2>

    <p><?= nl2br(e($demande['description'])) ?></p>

</section>

<section class="tc-card">

    <h2>Modifier le statut</h2>

    <form method="POST" action="/admin/demandes/statut">

        <input type="hidden" name="csrf_token"
               value="<?= e($csrfToken) ?>">

        <input type="hidden" name="id"
               value="<?= (int) $demande['id'] ?>">

        <div class="tc-field">

            <label for="statut_id">Nouveau statut</label>

            <select id="statut_id" name="statut_id" required>

                <?php foreach ($statuts as $statut): ?>

                    <option value="<?= (int) $statut['id'] ?>"
                        <?= (int) $demande['statut_id'] === (int) $statut['id'] ? 'selected' : '' ?>>

                        <?= e($statut['libelle']) ?>

                    </option>

                <?php endforeach; ?>

            </select>

        </div>

        <button class="tc-button" type="submit">
            Enregistrer le statut
        </button>

    </form>

</section>

<?php require __DIR__ . '/affectations.php'; ?>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
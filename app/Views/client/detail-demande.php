<?php
$pageTitle = 'Détail de la demande';
require __DIR__ . '/../layouts/header.php';
?>

<h1>Détail de mon intervention</h1>

<?php if (!empty($success)): ?>
    <div class="tc-alert tc-success" role="status">
        <?= e($success) ?>
    </div>
<?php endif; ?>

<div class="tc-actions">
    <a class="tc-button tc-secondary" href="/client/demandes">
        Retour à mes demandes
    </a>
</div>

<div class="tc-grid">

    <section class="tc-card">

        <h2>Informations générales</h2>

        <p>
            <strong>Référence :</strong>
            <?= e($demande['reference']) ?>
        </p>

        <p>
            <strong>Prestation :</strong>
            <?= e($demande['prestation']) ?>
        </p>

        <p>
            <strong>Tarif :</strong>
            <?= number_format((float) $demande['tarif_applique'], 2, ',', ' ') ?> €
        </p>

        <p>
            <strong>Date de création :</strong>
            <?= e(date('d/m/Y H:i', strtotime($demande['date_creation']))) ?>
        </p>

    </section>

    <section class="tc-card">

        <h2>Suivi de l'intervention</h2>

        <p>
            <strong>Statut actuel :</strong>
        </p>

        <p>
            <span class="tc-badge">
                <?= e($demande['statut']) ?>
            </span>
        </p>

        <p>
            <strong>Dernière modification :</strong>
            <?= e(date('d/m/Y H:i', strtotime($demande['date_modification']))) ?>
        </p>

        <p>
            Vous pouvez consulter cette page pour suivre
            l'avancement de votre intervention.
        </p>

    </section>

</div>

<section class="tc-card">

    <h2>Description du problème</h2>

    <p><?= nl2br(e($demande['description'])) ?></p>

</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
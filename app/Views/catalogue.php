<?php
$pageTitle = 'Nos prestations';
require __DIR__ . '/layouts/header.php';
?>

<h1>Nos prestations</h1>
<p>Découvrez les services actuellement proposés par TechCare.</p>

<div class="tc-grid">

    <?php foreach ($prestations as $prestation): ?>

        <article class="tc-card">
            <h2><?= e($prestation['nom']) ?></h2>

            <p><?= e($prestation['description']) ?></p>

            <p class="tc-price">
                <?= number_format((float) $prestation['tarif'], 2, ',', ' ') ?> €
            </p>

            <?php if (!$user): ?>

                <a class="tc-button" href="/connexion">
                    Se connecter
                </a>

            <?php elseif ($user['role'] === 'client'): ?>

                <a class="tc-button"
                   href="/client/demandes/nouvelle?prestation_id=<?= (int) $prestation['id'] ?>">
                    Demander une intervention
                </a>

            <?php endif; ?>
        </article>

    <?php endforeach; ?>

</div>

<?php if (!$prestations): ?>
    <p>Aucune prestation disponible actuellement.</p>
<?php endif; ?>

<?php require __DIR__ . '/layouts/footer.php'; ?>
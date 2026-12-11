<?php
$pageTitle = 'Espace technicien';
require __DIR__ . '/../layouts/header.php';

$total = count($demandes);
$enCours = 0;
$terminees = 0;

foreach ($demandes as $demande) {

    if ($demande['statut'] === "En cours d'intervention") {
        $enCours++;
    }

    if ($demande['statut'] === 'Terminée') {
        $terminees++;
    }
}
?>

<h1>Espace technicien</h1>

<p>
    Bienvenue, <?= e($user['prenom']) ?>
    <?= e($user['nom']) ?>.
</p>

<p>Retrouvez les interventions qui vous sont confiées.</p>

<div class="tc-grid">

    <article class="tc-card">
        <h3>Interventions affectées</h3>
        <div class="tc-stat"><?= $total ?></div>
    </article>

    <article class="tc-card">
        <h3>En cours</h3>
        <div class="tc-stat"><?= $enCours ?></div>
    </article>

    <article class="tc-card">
        <h3>Terminées</h3>
        <div class="tc-stat"><?= $terminees ?></div>
    </article>

</div>

<section class="tc-card">

    <h2>Mes interventions</h2>

    <?php if (!$demandes): ?>

        <p>Aucune intervention ne vous est actuellement affectée.</p>

    <?php else: ?>

        <div class="tc-table-wrapper">

            <table class="tc-table">

                <thead>
                    <tr>
                        <th>Référence</th>
                        <th>Prestation</th>
                        <th>Description</th>
                        <th>Statut</th>
                        <th>Date d'affectation</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($demandes as $demande): ?>

                        <tr>

                            <td><?= e($demande['reference']) ?></td>

                            <td><?= e($demande['prestation']) ?></td>

                            <td><?= e($demande['description']) ?></td>

                            <td>
                                <span class="tc-badge">
                                    <?= e($demande['statut']) ?>
                                </span>
                            </td>

                            <td>
                                <?= e(date(
                                    'd/m/Y H:i',
                                    strtotime($demande['date_affectation'])
                                )) ?>
                            </td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    <?php endif; ?>

</section>

<section class="tc-card">

    <h2>Gestion des notes techniques</h2>

    <p>
        Documentez vos interventions et consultez les
        informations techniques associees.
    </p>

    <div class="tc-actions">

        <a class="tc-button" href="/notes/nouvelle">
            Ajouter une note technique
        </a>

        <a class="tc-button tc-secondary" href="/notes">
            Consulter les notes
        </a>

    </div>

</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
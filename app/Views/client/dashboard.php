<?php
$pageTitle = 'Espace client';
require __DIR__ . '/../layouts/header.php';

$total = count($demandes);
$enCours = 0;
$terminees = 0;
$enAttente = 0;

foreach ($demandes as $demande) {
    switch ($demande['statut']) {
        case 'Nouvelle demande':
        case 'En attente de traitement':
            $enAttente++;
            break;

        case "En cours d'intervention":
            $enCours++;
            break;

        case 'Terminée':
            $terminees++;
            break;
    }
}
?>

<h1>Bonjour, <?= e($user['prenom']) ?> !</h1>

<p>Bienvenue dans votre espace personnel TechCare.</p>

<div class="tc-actions">
    <a class="tc-button" href="/client/demandes/nouvelle">
        + Nouvelle demande
    </a>

    <a class="tc-button tc-secondary" href="/prestations">
        Voir les prestations
    </a>
</div>

<div class="tc-grid">

    <article class="tc-card">
        <h3>Total des demandes</h3>
        <div class="tc-stat"><?= $total ?></div>
    </article>

    <article class="tc-card">
        <h3>En attente</h3>
        <div class="tc-stat"><?= $enAttente ?></div>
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

    <h2>Mes dernières demandes</h2>

    <?php if (!$demandes): ?>

        <p>Vous n'avez encore effectué aucune demande.</p>

    <?php else: ?>

        <div class="tc-table-wrapper">
            <table class="tc-table">
                <thead>
                    <tr>
                        <th>Référence</th>
                        <th>Prestation</th>
                        <th>Statut</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach (array_slice($demandes, 0, 5) as $demande): ?>
                        <tr>
                            <td><?= e($demande['reference']) ?></td>
                            <td><?= e($demande['prestation']) ?></td>
                            <td>
                                <span class="tc-badge">
                                    <?= e($demande['statut']) ?>
                                </span>
                            </td>
                            <td>
                                <?= e(date('d/m/Y', strtotime($demande['date_creation']))) ?>
                            </td>
                            <td>
                                <a href="/client/demandes/detail?id=<?= (int) $demande['id'] ?>">
                                    Consulter
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <a class="tc-button" href="/client/demandes">
            Voir toutes mes demandes
        </a>

    <?php endif; ?>

</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
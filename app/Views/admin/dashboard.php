<?php
$pageTitle = 'Administration';
require __DIR__ . '/../layouts/header.php';
?>

<h1>Tableau de bord administrateur</h1>

<p>Bienvenue, <?= e($user['prenom']) ?>. Gérez les activités de TechCare.</p>

<div class="tc-grid">

    <article class="tc-card">
        <h3>Total des clients</h3>
        <div class="tc-stat"><?= count($clients) ?></div>
    </article>

    <article class="tc-card">
        <h3>Total des demandes</h3>
        <div class="tc-stat"><?= count($demandes) ?></div>
    </article>

    <?php foreach ($statistiques as $statistique): ?>

        <article class="tc-card">
            <h3><?= e($statistique['statut']) ?></h3>
            <div class="tc-stat">
                <?= (int) $statistique['total'] ?>
            </div>
        </article>

    <?php endforeach; ?>

</div>

<div class="tc-actions">

    <a class="tc-button" href="/admin/demandes">
        Gérer les interventions
    </a>

    <a class="tc-button" href="/admin/clients">
        Consulter les clients
    </a>

    <a class="tc-button" href="/admin/prestations">
        Gérer les prestations
    </a>

</div>

<section class="tc-card">

    <h2>Dernières demandes</h2>

    <div class="tc-table-wrapper">
        <table class="tc-table">

            <thead>
                <tr>
                    <th>Référence</th>
                    <th>Client</th>
                    <th>Prestation</th>
                    <th>Statut</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach (array_slice($demandes, 0, 5) as $demande): ?>

                    <tr>
                        <td><?= e($demande['reference']) ?></td>

                        <td>
                            <?= e($demande['prenom_client']) ?>
                            <?= e($demande['nom_client']) ?>
                        </td>

                        <td><?= e($demande['prestation']) ?></td>

                        <td>
                            <span class="tc-badge">
                                <?= e($demande['statut']) ?>
                            </span>
                        </td>

                        <td>
                            <a href="/admin/demandes/detail?id=<?= (int) $demande['id'] ?>">
                                Consulter
                            </a>
                        </td>
                    </tr>

                <?php endforeach; ?>
            </tbody>

        </table>
    </div>

</section>

<section class="tc-card">

    <h2>Notes techniques</h2>

    <p>
        Consultez et recherchez les informations techniques
        enregistrees par les techniciens.
    </p>

    <a class="tc-button" href="/notes">
        Consulter les notes techniques
    </a>

</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
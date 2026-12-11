<?php
$pageTitle = 'Mes demandes';
require __DIR__ . '/../layouts/header.php';
?>

<h1>Mes demandes d'intervention</h1>

<p>Retrouvez l'ensemble de vos demandes et suivez leur avancement.</p>

<div class="tc-actions">
    <a class="tc-button" href="/client/demandes/nouvelle">
        + Nouvelle demande
    </a>

    <a class="tc-button tc-secondary" href="/tableau-de-bord">
        Tableau de bord
    </a>
</div>

<section class="tc-card">

    <h2>Historique (<?= count($demandes) ?>)</h2>

    <?php if (!$demandes): ?>

        <p>Aucune demande enregistrée.</p>

    <?php else: ?>

        <div class="tc-table-wrapper">
            <table class="tc-table">
                <thead>
                    <tr>
                        <th>Référence</th>
                        <th>Prestation</th>
                        <th>Tarif</th>
                        <th>Date</th>
                        <th>Statut</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($demandes as $demande): ?>
                        <tr>
                            <td><?= e($demande['reference']) ?></td>

                            <td><?= e($demande['prestation']) ?></td>

                            <td>
                                <?= number_format((float) $demande['tarif_applique'], 2, ',', ' ') ?> €
                            </td>

                            <td>
                                <?= e(date('d/m/Y', strtotime($demande['date_creation']))) ?>
                            </td>

                            <td>
                                <span class="tc-badge">
                                    <?= e($demande['statut']) ?>
                                </span>
                            </td>

                            <td>
                                <a class="tc-button"
                                   href="/client/demandes/detail?id=<?= (int) $demande['id'] ?>">
                                    Détails
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

    <?php endif; ?>

</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
<?php
$pageTitle = 'Gestion des interventions';
require __DIR__ . '/../layouts/header.php';
?>

<h1>Gestion des interventions</h1>

<p>Consultez, recherchez et filtrez les demandes des clients.</p>

<?php if (!empty($error)): ?>
    <div class="tc-alert tc-error" role="alert">
        <?= e($error) ?>
    </div>
<?php endif; ?>

<section class="tc-card">

    <h2>Rechercher une intervention</h2>

    <form method="GET" action="/admin/demandes">

        <div class="tc-grid">

            <div class="tc-field">
                <label for="recherche">Recherche</label>

                <input type="search"
                       id="recherche"
                       name="recherche"
                       maxlength="255"
                       value="<?= e($recherche) ?>"
                       placeholder="Référence, client, prestation...">
            </div>

            <div class="tc-field">

                <label for="statut_id">Statut</label>

                <select id="statut_id" name="statut_id">

                    <option value="">Tous les statuts</option>

                    <?php foreach ($statuts as $statut): ?>

                        <option value="<?= (int) $statut['id'] ?>"
                            <?= (string) $statutId === (string) $statut['id'] ? 'selected' : '' ?>>

                            <?= e($statut['libelle']) ?>

                        </option>

                    <?php endforeach; ?>

                </select>

            </div>

        </div>

        <div class="tc-actions">

            <button class="tc-button" type="submit">
                Rechercher
            </button>

            <a class="tc-button tc-secondary" href="/admin/demandes">
                Réinitialiser
            </a>

        </div>

    </form>

</section>

<section class="tc-card">

    <h2>Demandes trouvées (<?= count($demandes) ?>)</h2>

    <?php if (!$demandes): ?>

        <p>Aucune demande ne correspond à votre recherche.</p>

    <?php else: ?>

        <div class="tc-table-wrapper">

            <table class="tc-table">

                <thead>
                    <tr>
                        <th>Référence</th>
                        <th>Client</th>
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

                            <td>
                                <?= e($demande['prenom_client']) ?>
                                <?= e($demande['nom_client']) ?>
                            </td>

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
                                   href="/admin/demandes/detail?id=<?= (int) $demande['id'] ?>">
                                    Traiter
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
<?php
$techniciensAffectes = array_map(
    static fn(array $affectation): int =>
        (int) $affectation['technicien_id'],
    $affectations
);

$techniciensDisponibles = array_filter(
    $techniciens,
    static fn(array $technicien): bool =>
        !in_array(
            (int) $technicien['id'],
            $techniciensAffectes,
            true
        )
);
?>

<section class="tc-card">

    <h2>Techniciens affectés</h2>

    <?php if (!$affectations): ?>

        <p>Aucun technicien affecté à cette intervention.</p>

    <?php else: ?>

        <div class="tc-table-wrapper">

            <table class="tc-table">

                <thead>
                    <tr>
                        <th>Technicien</th>
                        <th>Email</th>
                        <th>Date d'affectation</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($affectations as $affectation): ?>

                        <tr>

                            <td>
                                <?= e($affectation['prenom']) ?>
                                <?= e($affectation['nom']) ?>
                            </td>

                            <td><?= e($affectation['email']) ?></td>

                            <td>
                                <?= e(date(
                                    'd/m/Y H:i',
                                    strtotime($affectation['date_affectation'])
                                )) ?>
                            </td>

                            <td>

                                <form method="POST"
                                      action="/admin/affectations/retirer">

                                    <input type="hidden"
                                           name="csrf_token"
                                           value="<?= e($csrfToken) ?>">

                                    <input type="hidden"
                                           name="demande_id"
                                           value="<?= (int) $demande['id'] ?>">

                                    <input type="hidden"
                                           name="technicien_id"
                                           value="<?= (int) $affectation['technicien_id'] ?>">

                                    <button type="submit"
                                            class="tc-button tc-danger">
                                        Retirer
                                    </button>

                                </form>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    <?php endif; ?>

    <h3>Affecter un technicien</h3>

    <?php if (!$techniciensDisponibles): ?>

        <p>Aucun autre technicien disponible pour cette affectation.</p>

    <?php else: ?>

        <form method="POST"
              action="/admin/affectations/ajouter">

            <input type="hidden"
                   name="csrf_token"
                   value="<?= e($csrfToken) ?>">

            <input type="hidden"
                   name="demande_id"
                   value="<?= (int) $demande['id'] ?>">

            <div class="tc-field">

                <label for="technicien_id">
                    Sélectionner un technicien
                </label>

                <select id="technicien_id"
                        name="technicien_id" required>

                    <option value="">
                        Choisir un technicien
                    </option>

                    <?php foreach ($techniciensDisponibles as $technicien): ?>

                        <option value="<?= (int) $technicien['id'] ?>">

                            <?= e($technicien['prenom']) ?>
                            <?= e($technicien['nom']) ?>

                        </option>

                    <?php endforeach; ?>

                </select>

            </div>

            <button type="submit" class="tc-button">
                Affecter le technicien
            </button>

        </form>

    <?php endif; ?>

</section>
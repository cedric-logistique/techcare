<?php

$pageTitle = 'Detail de la note technique';

require __DIR__ . '/../layouts/header.php';

$success = $_SESSION['success'] ?? null;

unset($_SESSION['success']);

$estAuteur =
    $user['role'] === 'technicien' &&
    (int) $user['id'] ===
        (int) (string) $note['auteur_id'];

?>

<section class="tc-card">

    <a class="tc-button tc-secondary" href="/notes">
        Retour aux notes
    </a>

    <h1><?= e($note['titre']) ?></h1>

    <?php if ($success): ?>

        <div class="tc-alert tc-success">
            <?= e($success) ?>
        </div>

    <?php endif; ?>

    <div class="tc-grid">

        <div>
            <strong>Intervention</strong>

            <p>
                #<?= e((string) $note['demande_id']) ?>
            </p>
        </div>

        <div>
            <strong>Categorie</strong>

            <p><?= e($note['categorie']) ?></p>
        </div>

        <div>
            <strong>Auteur</strong>

            <p>
                Technicien #<?= e((string) $note['auteur_id']) ?>
            </p>
        </div>

        <div>
            <strong>Date de creation (UTC)</strong>

            <p>
                <?= e(
                    $note['date_creation']
                        ->toDateTime()
                        ->format('d/m/Y H:i')
                ) ?>
            </p>
        </div>

        <?php if (isset($note['date_modification'])): ?>

            <div>
                <strong>Derniere modification (UTC)</strong>

                <p>
                    <?= e(
                        $note['date_modification']
                            ->toDateTime()
                            ->format('d/m/Y H:i')
                    ) ?>
                </p>
            </div>

        <?php endif; ?>

    </div>

</section>

<section class="tc-card">

    <h2>Description technique</h2>

    <p><?= nl2br(e($note['description'])) ?></p>

</section>

<section class="tc-card">

    <h2>Informations complementaires</h2>

    <?php if (!empty($note['informations_complementaires'])): ?>

        <div class="tc-table-wrapper">

            <table class="tc-table">

                <thead>
                    <tr>
                        <th>Information</th>
                        <th>Valeur</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach (
                        $note['informations_complementaires']
                        as $cle => $valeur
                    ): ?>

                        <tr>

                            <td>
                                <?= e(
                                    ucfirst(
                                        str_replace('_', ' ', $cle)
                                    )
                                ) ?>
                            </td>

                            <td>

                                <?php if (is_bool($valeur)): ?>

                                    <?= $valeur ? 'Oui' : 'Non' ?>

                                <?php elseif (is_scalar($valeur)): ?>

                                    <?= e($valeur) ?>

                                <?php else: ?>

                                    <?= e(json_encode(
                                        $valeur,
                                        JSON_UNESCAPED_UNICODE |
                                        JSON_PRETTY_PRINT
                                    )) ?>

                                <?php endif; ?>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    <?php else: ?>

        <p>Aucune information complementaire.</p>

    <?php endif; ?>

</section>

<?php if ($estAuteur): ?>

    <section class="tc-card">

        <h2>Gestion de la note</h2>

        <div class="tc-actions">

            <a
                class="tc-button"
                href="/notes/modifier?id=<?= e((string) $note['_id']) ?>"
            >
                Modifier
            </a>

            <form
                method="POST"
                action="/notes/supprimer"
                class="tc-confirm-delete"
            >

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= e($csrfToken) ?>"
                >

                <input
                    type="hidden"
                    name="id"
                    value="<?= e((string) $note['_id']) ?>"
                >

                <button class="tc-button tc-danger" type="submit">
                    Supprimer
                </button>

            </form>

        </div>

    </section>

<?php endif; ?>

<script src="/assets/js/notes.js" defer></script>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
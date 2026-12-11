<?php
$pageTitle = 'Notes techniques';
require __DIR__ . '/../layouts/header.php';
?>

<section class="tc-card">

    <h1>Notes techniques</h1>

    <p>Consultez les informations techniques des interventions.</p>

    <?php if ($user['role'] === 'technicien'): ?>

        <a class="tc-button" href="/notes/nouvelle">
            Ajouter une note
        </a>

    <?php endif; ?>

    <?php if (!empty($success)): ?>
        <div class="tc-alert tc-success">
            <?= e($success) ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($error)): ?>
        <div class="tc-alert tc-error">
            <?= e($error) ?>
        </div>
    <?php endif; ?>

</section>

<section class="tc-card">

    <h2>Rechercher une note</h2>

    <form method="GET" action="/notes">

        <div class="tc-grid">

            <div class="tc-field">
                <label for="recherche">Mot-cle</label>

                <input
                    type="search"
                    id="recherche"
                    name="recherche"
                    maxlength="255"
                    value="<?= e($recherche) ?>"
                    placeholder="Titre, description..."
                >
            </div>

            <div class="tc-field">
                <label for="categorie">Categorie</label>

                <input
                    type="text"
                    id="categorie"
                    name="categorie"
                    maxlength="100"
                    value="<?= e($categorie) ?>"
                >
            </div>

            <div class="tc-field">
                <label for="demande_id">ID intervention</label>

                <input
                    type="number"
                    id="demande_id"
                    name="demande_id"
                    min="1"
                    value="<?= e($demandeId ?? '') ?>"
                >
            </div>

        </div>

        <div class="tc-actions">

            <button class="tc-button" type="submit">
                Rechercher
            </button>

            <a class="tc-button tc-secondary" href="/notes">
                Reinitialiser
            </a>

        </div>

    </form>

</section>

<section class="tc-card">

    <h2>Resultats (<?= count($notes) ?>)</h2>

    <?php if (empty($notes)): ?>

        <p>Aucune note technique trouvee.</p>

    <?php else: ?>

        <div class="tc-table-wrapper">

            <table class="tc-table">

                <thead>
                    <tr>
                        <th>Intervention</th>
                        <th>Categorie</th>
                        <th>Titre</th>
                        <th>Auteur</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($notes as $note): ?>

                        <tr>

                            <td>
                                #<?= e((string) $note['demande_id']) ?>
                            </td>

                            <td>
                                <?= e($note['categorie']) ?>
                            </td>

                            <td>
                                <?= e($note['titre']) ?>
                            </td>

                            <td>
                                #<?= e((string) $note['auteur_id']) ?>
                            </td>

                            <td>
                                <?= e(
                                    $note['date_creation']
                                        ->toDateTime()
                                        ->format('d/m/Y H:i')
                                ) ?>
                            </td>

                            <td>

                                <a
                                    class="tc-button tc-secondary"
                                    href="/notes/detail?id=<?= e((string) $note['_id']) ?>"
                                >
                                    Consulter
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
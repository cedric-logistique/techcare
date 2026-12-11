<?php
$pageTitle = 'Gestion des clients';
require __DIR__ . '/../layouts/header.php';
?>

<h1>Gestion des clients</h1>

<p>Consultez les comptes clients enregistrés sur TechCare.</p>

<section class="tc-card">

    <h2>Liste des clients (<?= count($clients) ?>)</h2>

    <div class="tc-field">
        <label for="recherche-client">Rechercher un client</label>

        <input type="search" id="recherche-client"
               placeholder="Nom, prénom, email ou téléphone">
    </div>

    <div class="tc-table-wrapper">

        <table class="tc-table" id="table-clients">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Email</th>
                    <th>Téléphone</th>
                    <th>Inscription</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($clients as $client): ?>

                    <tr>
                        <td><?= (int) $client['id'] ?></td>
                        <td><?= e($client['nom']) ?></td>
                        <td><?= e($client['prenom']) ?></td>
                        <td><?= e($client['email']) ?></td>
                        <td><?= e($client['telephone']) ?></td>
                        <td>
                            <?= e(date('d/m/Y', strtotime($client['date_creation']))) ?>
                        </td>
                    </tr>

                <?php endforeach; ?>

            </tbody>

        </table>

    </div>

    <?php if (!$clients): ?>
        <p>Aucun client enregistré.</p>
    <?php endif; ?>

</section>

<script src="/assets/js/clients.js" defer></script>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
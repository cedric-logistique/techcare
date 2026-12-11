<?php
$pageTitle = 'Accueil';
require __DIR__ . '/layouts/header.php';
?>

<section class="tc-hero">
    <h1>Votre informatique entre de bonnes mains.</h1>

    <p>
        TechCare vous accompagne dans le diagnostic,
        la réparation et la maintenance de vos équipements
        informatiques.
    </p>

    <a class="tc-button" href="/prestations">
        Découvrir nos prestations
    </a>

    <?php if (!$user): ?>
        <a class="tc-button tc-secondary" href="/inscription">
            Créer un compte
        </a>
    <?php elseif ($user['role'] === 'client'): ?>
        <a class="tc-button tc-secondary"
           href="/client/demandes/nouvelle">
            Demander une intervention
        </a>
    <?php endif; ?>
</section>

<h2>Nos domaines d'intervention</h2>

<div class="tc-grid">
    <article class="tc-card">
        <h3>Diagnostic informatique</h3>
        <p>Identification des pannes et dysfonctionnements.</p>
    </article>

    <article class="tc-card">
        <h3>Réparation ordinateur</h3>
        <p>Résolution des problèmes matériels et logiciels.</p>
    </article>

    <article class="tc-card">
        <h3>Sécurité informatique</h3>
        <p>Suppression des logiciels indésirables.</p>
    </article>

    <article class="tc-card">
        <h3>Installation et configuration</h3>
        <p>Installation de logiciels et configuration des équipements.</p>
    </article>
</div>

<h2>Comment ça fonctionne ?</h2>

<div class="tc-grid">
    <article class="tc-card">
        <h3>1. Créez votre compte</h3>
        <p>Accédez à votre espace personnel.</p>
    </article>

    <article class="tc-card">
        <h3>2. Déposez votre demande</h3>
        <p>Sélectionnez une prestation et décrivez votre problème.</p>
    </article>

    <article class="tc-card">
        <h3>3. Suivez votre intervention</h3>
        <p>Consultez son avancement depuis votre tableau de bord.</p>
    </article>
</div>

<?php require __DIR__ . '/layouts/footer.php'; ?>
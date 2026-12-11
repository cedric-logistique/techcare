<?php

declare(strict_types=1);

require_once __DIR__ . '/../Services/NoteTechniqueService.php';
require_once __DIR__ . '/../Services/AffectationService.php';
require_once __DIR__ . '/../Middlewares/AuthMiddleware.php';
require_once __DIR__ . '/../Middlewares/CsrfMiddleware.php';

final class NoteTechniqueController
{
    private NoteTechniqueService $service;

    public function __construct()
    {
        $this->service = new NoteTechniqueService();
    }

    // Consulter et rechercher les notes

    public function index(): void
    {
        $user = AuthMiddleware::requireRole(
            'administrateur',
            'technicien'
        );

        $error = $_SESSION['error'] ?? null;
        $success = $_SESSION['success'] ?? null;

        unset(
            $_SESSION['error'],
            $_SESSION['success']
        );

        $recherche = is_string($_GET['recherche'] ?? null)
            ? trim($_GET['recherche'])
            : '';

        $categorie = is_string($_GET['categorie'] ?? null)
            ? trim($_GET['categorie'])
            : '';

        $demandeId = null;

        try {

            if (
                isset($_GET['demande_id']) &&
                $_GET['demande_id'] !== ''
            ) {
                $demandeId = $this->getDemandeId($_GET);
            }

            $notes = $this->service->search(
                $user,
                $recherche,
                $categorie !== '' ? $categorie : null,
                $demandeId
            );

        } catch (InvalidArgumentException $e) {

            $notes = [];
            $error = $e->getMessage();

            http_response_code(400);
        }

        $csrfToken = CsrfMiddleware::token();

        require __DIR__ . '/../Views/notes/index.php';
    }

    // Consulter une note precise

    public function detail(): void
    {
        $user = AuthMiddleware::requireRole(
            'administrateur',
            'technicien'
        );

        try {

            $id = $this->getNoteId($_GET);

            $note = $this->service->getDetail(
                $user,
                $id
            );

        } catch (InvalidArgumentException $e) {

            http_response_code(404);

            echo 'Note introuvable ou inaccessible.';

            return;
        }

        $csrfToken = CsrfMiddleware::token();

        require __DIR__ . '/../Views/notes/detail.php';
    }

    // Afficher le formulaire de creation

    public function showCreate(): void
    {
        $user = AuthMiddleware::requireRole(
            'technicien'
        );

        $affectationService = new AffectationService();

        $interventions = $affectationService
            ->getMesInterventions($user);

        $demandeId = null;

        if (
            isset($_GET['demande_id']) &&
            $_GET['demande_id'] !== ''
        ) {

            try {

                $demandeId = $this->getDemandeId($_GET);

                $this->service->getByDemande(
                    $user,
                    $demandeId
                );

            } catch (InvalidArgumentException $e) {

                http_response_code(403);

                echo 'Intervention inaccessible.';

                return;
            }
        }

        $error = null;
        $old = [];
        $csrfToken = CsrfMiddleware::token();

        require __DIR__ . '/../Views/notes/create.php';
    }

    // Enregistrer une nouvelle note

    public function store(): void
    {
        $user = AuthMiddleware::requireRole(
            'technicien'
        );

        CsrfMiddleware::verify();

        try {

            $demandeId = $this->getDemandeId($_POST);

            $id = $this->service->create(
                $user,
                $demandeId,
                $_POST
            );

            $_SESSION['success'] =
                'Note technique ajoutee avec succes.';

            $this->redirect(
                '/notes/detail?id=' . rawurlencode($id)
            );

        } catch (InvalidArgumentException $e) {

            $error = $e->getMessage();
            $old = $_POST;
            $demandeId = null;

            $affectationService = new AffectationService();

            $interventions = $affectationService
                ->getMesInterventions($user);

            $csrfToken = CsrfMiddleware::token();

            http_response_code(422);

            require __DIR__ . '/../Views/notes/create.php';
        }
    }

    // Afficher le formulaire de modification

    public function showEdit(): void
    {
        $user = AuthMiddleware::requireRole(
            'technicien'
        );

        try {

            $id = $this->getNoteId($_GET);

            $note = $this->service->getDetail(
                $user,
                $id
            );

            if (
                (int) (string) $note['auteur_id']
                    !== (int) $user['id']
            ) {

                throw new InvalidArgumentException(
                    'Modification interdite.'
                );
            }

        } catch (InvalidArgumentException $e) {

            http_response_code(403);

            echo 'Modification interdite.';

            return;
        }

        $error = null;
        $old = [];
        $csrfToken = CsrfMiddleware::token();

        require __DIR__ . '/../Views/notes/edit.php';
    }

    // Modifier une note

    public function update(): void
    {
        $user = AuthMiddleware::requireRole(
            'technicien'
        );

        CsrfMiddleware::verify();

        try {

            $id = $this->getNoteId($_POST);

            $resultat = $this->service->update(
                $user,
                $id,
                $_POST
            );

            if (!$resultat) {

                throw new InvalidArgumentException(
                    'Modification impossible.'
                );
            }

            $_SESSION['success'] =
                'Note technique modifiee avec succes.';

            $this->redirect(
                '/notes/detail?id=' . rawurlencode($id)
            );

        } catch (InvalidArgumentException $e) {

            $_SESSION['error'] = $e->getMessage();

            $this->redirect('/notes');
        }
    }

    // Supprimer une note

    public function delete(): void
    {
        $user = AuthMiddleware::requireRole(
            'technicien'
        );

        CsrfMiddleware::verify();

        try {

            $id = $this->getNoteId($_POST);

            if (!$this->service->delete($user, $id)) {

                throw new InvalidArgumentException(
                    'Suppression impossible.'
                );
            }

            $_SESSION['success'] =
                'Note technique supprimee avec succes.';

        } catch (InvalidArgumentException $e) {

            $_SESSION['error'] = $e->getMessage();
        }

        $this->redirect('/notes');
    }

    // Validation de l'identifiant MySQL

    private function getDemandeId(array $data): int
    {
        $id = filter_var(
            $data['demande_id'] ?? null,
            FILTER_VALIDATE_INT
        );

        if ($id === false || $id < 1) {

            throw new InvalidArgumentException(
                'Identifiant intervention invalide.'
            );
        }

        return $id;
    }

    // Validation de l'identifiant MongoDB

    private function getNoteId(array $data): string
    {
        $id = $data['id'] ?? null;

        if (
            !is_string($id) ||
            preg_match('/^[a-fA-F0-9]{24}$/D', $id) !== 1
        ) {

            throw new InvalidArgumentException(
                'Identifiant note invalide.'
            );
        }

        return $id;
    }

    // Redirection apres traitement

    private function redirect(string $url): never
    {
        header('Location: ' . $url, true, 303);

        exit;
    }
}
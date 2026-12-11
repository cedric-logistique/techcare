<?php

declare(strict_types=1);

require_once __DIR__ . '/../Services/DemandeService.php';
require_once __DIR__ . '/../Services/PrestationService.php';
require_once __DIR__ . '/../Middlewares/AuthMiddleware.php';
require_once __DIR__ . '/../Middlewares/CsrfMiddleware.php';

require_once __DIR__ . '/../Services/AffectationService.php';

final class DemandeController
{
    private DemandeService $demandes;
    private PrestationService $prestations;
    private StatutRepository $statuts;

    public function __construct()
    {
        $this->demandes = new DemandeService();
        $this->prestations = new PrestationService();
        $this->statuts = new StatutRepository();
    }

    public function showCreate(): void
    {
        $user = AuthMiddleware::requireRole('client');

        $prestations = $this->prestations->getCatalogue();
        $csrfToken = CsrfMiddleware::token();
        $error = null;
        $old = [];

        require __DIR__ . '/../Views/client/create-demande.php';
    }

    public function store(): void
    {
        $user = AuthMiddleware::requireRole('client');

        CsrfMiddleware::verify();

        try {
            $id = $this->demandes->create(
                $user,
                $_POST
            );

            $_SESSION['success'] = 'Demande enregistree.';

            header(
                'Location: /client/demandes/detail?id=' . $id,
                true,
                303
            );

            exit;

        } catch (InvalidArgumentException $exception) {
            $error = $exception->getMessage();
            $old = $_POST;
            $prestations = $this->prestations->getCatalogue();
            $csrfToken = CsrfMiddleware::token();

            http_response_code(422);

            require __DIR__ . '/../Views/client/create-demande.php';
        }
    }

    public function historique(): void
    {
        $user = AuthMiddleware::requireRole('client');

        $demandes = $this->demandes->getHistorique($user);

        require __DIR__ . '/../Views/client/demandes.php';
    }

    public function detailClient(): void
    {
        $user = AuthMiddleware::requireRole('client');

        $id = $this->getId($_GET['id'] ?? null);

        $demande = $this->demandes->getDetailClient(
            $user,
            $id
        );

        if ($demande === null) {
            http_response_code(404);
            exit('Demande introuvable.');
        }

        $success = $_SESSION['success'] ?? null;

        unset($_SESSION['success']);

        require __DIR__ . '/../Views/client/detail-demande.php';
    }

    public function indexAdmin(): void
    {
        $user = AuthMiddleware::requireRole(
            'administrateur'
        );

        $recherche = $_GET['recherche'] ?? '';
        $statutId = $_GET['statut_id'] ?? '';

        try {
            if (
                !is_string($recherche) ||
                !is_string($statutId)
            ) {
                throw new InvalidArgumentException(
                    'Filtres invalides.'
                );
            }

            $filtre = null;

            if ($statutId !== '') {
                $filtre = filter_var(
                    $statutId,
                    FILTER_VALIDATE_INT
                );

                if ($filtre === false || $filtre < 1) {
                    throw new InvalidArgumentException(
                        'Statut invalide.'
                    );
                }
            }

            $demandes = $this->demandes->search(
                $user,
                $recherche,
                $filtre
            );

            $error = null;

        } catch (InvalidArgumentException $exception) {
            $error = $exception->getMessage();
            $demandes = [];
            $recherche = '';
            $statutId = '';
        }

        $statuts = $this->statuts->findAll();

        require __DIR__ . '/../Views/admin/demandes.php';
    }

    public function detailAdmin(): void
    {
        $user = AuthMiddleware::requireRole(
            'administrateur'
        );

        $id = $this->getId($_GET['id'] ?? null);

        $demande = $this->demandes->getDetailAdmin(
            $user,
            $id
        );

        if ($demande === null) {
            http_response_code(404);
            exit('Demande introuvable.');
        }

        $statuts = $this->statuts->findAll();
        $csrfToken = CsrfMiddleware::token();

        $success = $_SESSION['success'] ?? null;
        $error = $_SESSION['error'] ?? null;

        unset($_SESSION['success'], $_SESSION['error']);

        $affectationService = new AffectationService();

        $techniciens = $affectationService->getTechniciens($user);

        $affectations = $affectationService->getByDemande(
            $user,
            (int) $demande['id']
        );

        require __DIR__ . '/../Views/admin/detail-demande.php';
    }

    public function updateStatus(): void
    {
        $user = AuthMiddleware::requireRole(
            'administrateur'
        );

        CsrfMiddleware::verify();

        $id = $this->getId($_POST['id'] ?? null);

        $statutId = $this->getId(
            $_POST['statut_id'] ?? null
        );

        try {
            $resultat = $this->demandes->updateStatus(
                $user,
                $id,
                $statutId
            );

            if (!$resultat) {
                throw new InvalidArgumentException(
                    'Modification impossible.'
                );
            }

            $_SESSION['success'] = 'Statut modifie.';

        } catch (InvalidArgumentException $exception) {
            $_SESSION['error'] = $exception->getMessage();
        }

        header(
            'Location: /admin/demandes/detail?id=' . $id,
            true,
            303
        );

        exit;
    }

    private function getId(mixed $value): int
    {
        $id = filter_var(
            $value,
            FILTER_VALIDATE_INT
        );

        if ($id === false || $id < 1) {
            http_response_code(400);
            exit('Identifiant invalide.');
        }

        return $id;
    }
}
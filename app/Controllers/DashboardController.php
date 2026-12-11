<?php

declare(strict_types=1);

require_once __DIR__ . '/../Services/DemandeService.php';
require_once __DIR__ . '/../Repositories/UtilisateurRepository.php';
require_once __DIR__ . '/../Middlewares/AuthMiddleware.php';
require_once __DIR__ . '/../Middlewares/CsrfMiddleware.php';

final class DashboardController
{
    private DemandeService $demandes;
    private UtilisateurRepository $utilisateurs;

    public function __construct()
    {
        $this->demandes = new DemandeService();
        $this->utilisateurs = new UtilisateurRepository();
    }

    public function index(): void
    {
        $user = AuthMiddleware::requireAuth();

        $csrfToken = CsrfMiddleware::token();

        switch ($user['role']) {
            case 'client':

                $demandes = $this->demandes
                    ->getHistorique($user);

                require __DIR__
                    . '/../Views/client/dashboard.php';

                break;

            case 'administrateur':

                $statistiques = $this->demandes
                    ->getStatistiques($user);

                $clients = $this->utilisateurs
                    ->findAllClients();

                $demandes = $this->demandes
                    ->getAll($user);

                require __DIR__
                    . '/../Views/admin/dashboard.php';

                break;

            case 'technicien':

                require __DIR__
                    . '/../Views/technicien/dashboard.php';

                break;

            default:

                http_response_code(403);

                exit('Acces interdit.');
        }
    }

    public function clients(): void
    {
        $user = AuthMiddleware::requireRole(
            'administrateur'
        );

        $clients = $this->utilisateurs->findAllClients();

        require __DIR__ . '/../Views/admin/clients.php';
    }
}
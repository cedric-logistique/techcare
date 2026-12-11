<?php

declare(strict_types=1);

require_once __DIR__ . '/../Services/AffectationService.php';
require_once __DIR__ . '/../Middlewares/AuthMiddleware.php';
require_once __DIR__ . '/../Middlewares/CsrfMiddleware.php';

final class AffectationController
{
    private AffectationService $service;

    public function __construct()
    {
        $this->service = new AffectationService();
    }

    public function assigner(): void
    {
        $admin = AuthMiddleware::requireRole(
            'administrateur'
        );

        CsrfMiddleware::verify();

        $demandeId = $this->getId('demande_id');
        $technicienId = $this->getId('technicien_id');

        try {
            $this->service->assigner(
                $admin,
                $demandeId,
                $technicienId
            );

            $_SESSION['success'] =
                'Technicien affecté avec succès.';

        } catch (InvalidArgumentException $e) {

            $_SESSION['error'] = $e->getMessage();
        }

        header(
            'Location: /admin/demandes/detail?id=' . $demandeId,
            true,
            303
        );

        exit;
    }

    public function retirer(): void
    {
        $admin = AuthMiddleware::requireRole(
            'administrateur'
        );

        CsrfMiddleware::verify();

        $demandeId = $this->getId('demande_id');
        $technicienId = $this->getId('technicien_id');

        try {
            $this->service->retirer(
                $admin,
                $demandeId,
                $technicienId
            );

            $_SESSION['success'] =
                'Affectation retirée avec succès.';

        } catch (InvalidArgumentException $e) {

            $_SESSION['error'] = $e->getMessage();
        }

        header(
            'Location: /admin/demandes/detail?id=' . $demandeId,
            true,
            303
        );

        exit;
    }

    private function getId(string $field): int
    {
        $id = filter_var(
            $_POST[$field] ?? null,
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]]
        );

        if ($id === false) {
            http_response_code(400);
            exit('Identifiant invalide.');
        }

        return $id;
    }
}
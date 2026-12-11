<?php

declare(strict_types=1);

require_once __DIR__ . '/../Services/PrestationService.php';
require_once __DIR__ . '/../Middlewares/AuthMiddleware.php';
require_once __DIR__ . '/../Middlewares/CsrfMiddleware.php';

final class PrestationController
{
    private PrestationService $prestations;

    public function __construct()
    {
        $this->prestations = new PrestationService();
    }

    public function catalogue(): void
    {
        $user = AuthMiddleware::user();

        $prestations = $this->prestations->getCatalogue();

        require __DIR__ . '/../Views/catalogue.php';
    }

    public function index(): void
    {
        $user = AuthMiddleware::requireRole(
            'administrateur'
        );

        $prestations = $this->prestations->getAll($user);
        $csrfToken = CsrfMiddleware::token();

        $success = $_SESSION['success'] ?? null;
        $error = $_SESSION['error'] ?? null;

        unset($_SESSION['success'], $_SESSION['error']);

        require __DIR__ . '/../Views/admin/prestations.php';
    }

    public function store(): void
    {
        $user = AuthMiddleware::requireRole(
            'administrateur'
        );

        CsrfMiddleware::verify();

        try {
            $data = $_POST;
            $data['actif'] = $_POST['actif'] ?? false;

            $this->prestations->create($user, $data);

            $_SESSION['success'] = 'Prestation ajoutee.';

        } catch (InvalidArgumentException $exception) {
            $_SESSION['error'] = $exception->getMessage();
        }

        $this->redirect();
    }

    public function update(): void
    {
        $user = AuthMiddleware::requireRole(
            'administrateur'
        );

        CsrfMiddleware::verify();

        $id = $this->getId();

        try {
            $data = $_POST;
            $data['actif'] = $_POST['actif'] ?? false;

            $this->prestations->update(
                $user,
                $id,
                $data
            );

            $_SESSION['success'] = 'Prestation modifiee.';

        } catch (InvalidArgumentException $exception) {
            $_SESSION['error'] = $exception->getMessage();
        }

        $this->redirect();
    }

    public function delete(): void
    {
        $user = AuthMiddleware::requireRole(
            'administrateur'
        );

        CsrfMiddleware::verify();

        $id = $this->getId();

        try {
            if (!$this->prestations->delete($user, $id)) {
                throw new InvalidArgumentException(
                    'Suppression impossible.'
                );
            }

            $_SESSION['success'] = 'Prestation supprimee.';

        } catch (InvalidArgumentException $exception) {
            $_SESSION['error'] = $exception->getMessage();
        }

        $this->redirect();
    }

    public function deactivate(): void
    {
        $user = AuthMiddleware::requireRole(
            'administrateur'
        );

        CsrfMiddleware::verify();

        $id = $this->getId();

        try {
            if (!$this->prestations->deactivate($user, $id)) {
                throw new InvalidArgumentException(
                    'Desactivation impossible.'
                );
            }

            $_SESSION['success'] = 'Prestation desactivee.';

        } catch (InvalidArgumentException $exception) {
            $_SESSION['error'] = $exception->getMessage();
        }

        $this->redirect();
    }

    private function getId(): int
    {
        $id = filter_var(
            $_POST['id'] ?? null,
            FILTER_VALIDATE_INT
        );

        if ($id === false || $id < 1) {
            http_response_code(400);
            exit('Identifiant invalide.');
        }

        return $id;
    }

    private function redirect(): void
    {
        header(
            'Location: /admin/prestations',
            true,
            303
        );

        exit;
    }
}
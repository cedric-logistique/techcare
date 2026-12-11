<?php

declare(strict_types=1);

require_once __DIR__ . '/../Services/AuthService.php';
require_once __DIR__ . '/../Middlewares/AuthMiddleware.php';
require_once __DIR__ . '/../Middlewares/CsrfMiddleware.php';

final class AuthController
{
    private AuthService $auth;

    public function __construct()
    {
        $this->auth = new AuthService();
    }

    public function showRegister(): void
    {
        $error = null;
        $old = [];
        $csrfToken = CsrfMiddleware::token();

        require __DIR__ . '/../Views/auth/register.php';
    }

    public function register(): void
    {
        CsrfMiddleware::verify();

        $old = array_intersect_key(
            $_POST,
            array_flip(['nom', 'prenom', 'email', 'telephone'])
        );

        try {
            foreach ([
                'nom',
                'prenom',
                'email',
                'telephone',
                'password',
                'password_confirmation'
            ] as $champ) {
                if (!is_string($_POST[$champ] ?? null)) {
                    throw new InvalidArgumentException(
                        'Donnees invalides.'
                    );
                }
            }

            $this->auth->register($_POST);

            $_SESSION['success'] = 'Compte cree avec succes.';

            header('Location: /connexion', true, 303);
            exit;

        } catch (InvalidArgumentException $exception) {
            $error = $exception->getMessage();
            $csrfToken = CsrfMiddleware::token();

            http_response_code(422);

            require __DIR__ . '/../Views/auth/register.php';
        }
    }

    public function showLogin(): void
    {
        $error = null;
        $email = '';
        $success = $_SESSION['success'] ?? null;

        unset($_SESSION['success']);

        $csrfToken = CsrfMiddleware::token();

        require __DIR__ . '/../Views/auth/login.php';
    }

    public function login(): void
    {
        CsrfMiddleware::verify();

        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        $success = null;

        try {
            if (
                !is_string($email) ||
                !is_string($password)
            ) {
                throw new InvalidArgumentException(
                    'Identifiants incorrects.'
                );
            }

            $utilisateur = $this->auth->login(
                $email,
                $password
            );

            AuthMiddleware::login($utilisateur);

            header('Location: /tableau-de-bord', true, 303);
            exit;

        } catch (InvalidArgumentException $exception) {
            $error = $exception->getMessage();
            $email = is_string($email) ? $email : '';
            $csrfToken = CsrfMiddleware::token();

            http_response_code(422);

            require __DIR__ . '/../Views/auth/login.php';
        }
    }

    public function logout(): void
    {
        AuthMiddleware::requireAuth();
        CsrfMiddleware::verify();

        AuthMiddleware::logout();

        header('Location: /connexion', true, 303);
        exit;
    }
}
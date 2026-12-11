<?php

declare(strict_types=1);

require_once __DIR__ . '/../Repositories/UtilisateurRepository.php';

final class AuthMiddleware
{
    /**
     * Demarrer une session securisee.
     */
    public static function start(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            return;
        }

        ini_set('session.use_strict_mode', '1');
        ini_set('session.use_only_cookies', '1');

        session_name('TECHCARE_SESSION');

        session_set_cookie_params([
            'lifetime' => 0,
            'path' => '/',
            'secure' => !empty($_SERVER['HTTPS'])
                && $_SERVER['HTTPS'] !== 'off',
            'httponly' => true,
            'samesite' => 'Lax'
        ]);

        session_start();
    }

    /**
     * Enregistrer un utilisateur dans la session.
     */
    public static function login(array $utilisateur): void
    {
        self::start();

        session_regenerate_id(true);

        $_SESSION = [];

        $_SESSION['user'] = [
            'id' => (int) $utilisateur['id'],
            'nom' => $utilisateur['nom'],
            'prenom' => $utilisateur['prenom'],
            'email' => $utilisateur['email'],
            'role' => $utilisateur['role']
        ];

        $_SESSION['login_time'] = time();
    }

    /**
     * Recuperer l'utilisateur connecte.
     */
    public static function user(): ?array
    {
        self::start();

        if (!isset($_SESSION['user']['id'])) {
            return null;
        }

        $repository = new UtilisateurRepository();

        $utilisateur = $repository->findById(
            (int) $_SESSION['user']['id']
        );

        if ($utilisateur === null) {
            self::logout();

            return null;
        }

        return $utilisateur;
    }

    /**
     * Verifier si un utilisateur est connecte.
     */
    public static function check(): bool
    {
        return self::user() !== null;
    }

    /**
     * Exiger une authentification.
     */
    public static function requireAuth(): array
    {
        $utilisateur = self::user();

        if ($utilisateur === null) {
            header('Location: /connexion');
            exit;
        }

        return $utilisateur;
    }

    /**
     * Verifier les roles autorises.
     */
    public static function requireRole(
        string ...$roles
    ): array {
        $utilisateur = self::requireAuth();

        if (!in_array(
            $utilisateur['role'],
            $roles,
            true
        )) {
            http_response_code(403);

            exit('Acces interdit.');
        }

        return $utilisateur;
    }

    /**
     * Deconnecter un utilisateur.
     */
    public static function logout(): void
    {
        self::start();

        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();

            setcookie(session_name(), '', [
                'expires' => time() - 42000,
                'path' => $params['path'],
                'domain' => $params['domain'],
                'secure' => $params['secure'],
                'httponly' => $params['httponly'],
                'samesite' => $params['samesite']
            ]);
        }

        session_destroy();
    }
}
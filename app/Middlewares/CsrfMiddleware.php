<?php

declare(strict_types=1);

require_once __DIR__ . '/AuthMiddleware.php';

final class CsrfMiddleware
{
    /**
     * Generer un jeton CSRF.
     */
    public static function token(): string
    {
        AuthMiddleware::start();

        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(
                random_bytes(32)
            );
        }

        return $_SESSION['csrf_token'];
    }

    /**
     * Verifier la validite du jeton.
     */
    public static function validate(mixed $token): bool
    {
        AuthMiddleware::start();

        return is_string($token)
            && isset($_SESSION['csrf_token'])
            && hash_equals(
                $_SESSION['csrf_token'],
                $token
            );
    }

    /**
     * Refuser une requete non autorisee.
     */
    public static function verify(): void
    {
        if (!self::validate($_POST['csrf_token'] ?? null)) {
            http_response_code(403);

            exit('Jeton CSRF invalide.');
        }
    }
}
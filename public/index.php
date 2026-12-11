<?php

declare(strict_types=1);

error_reporting(E_ALL);

ini_set('display_errors', '0');
ini_set('log_errors', '1');

require_once __DIR__ . '/../app/Middlewares/AuthMiddleware.php';

try {

    // En-tetes de securite.
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: DENY');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Cache-Control: no-store');
    header('Content-Type: text/html; charset=UTF-8');

    // Demarrage de la session.
    AuthMiddleware::start();

    // Chargement des routes.
    $routes = require __DIR__ . '/../routes/web.php';

    // Recuperation de la methode HTTP.
    $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

    // Recuperation du chemin demande.
    $path = parse_url(
        $_SERVER['REQUEST_URI'] ?? '/',
        PHP_URL_PATH
    );

    if (!is_string($path)) {
        http_response_code(400);

        exit('Requete invalide.');
    }

    $path = rtrim($path, '/');

    if ($path === '') {
        $path = '/';
    }

    // Recherche de la route.
    $route = $routes[$method][$path] ?? null;

    if ($route === null) {

        $allowedMethods = [];

        foreach ($routes as $httpMethod => $definitions) {
            if (isset($definitions[$path])) {
                $allowedMethods[] = $httpMethod;
            }
        }

        if ($allowedMethods !== []) {
            header(
                'Allow: ' . implode(', ', $allowedMethods)
            );

            http_response_code(405);

            exit('Methode HTTP non autorisee.');
        }

        http_response_code(404);

        exit('Page introuvable.');
    }

    // Execution d'une fonction directe.
    if ($route instanceof Closure) {
        $route();

        exit;
    }

    // Recuperation du controleur et de sa methode.
    [$controllerClass, $action] = $route;

    $controller = new $controllerClass();

    // Execution de l'action.
    $controller->$action();

} catch (Throwable $exception) {

    // Enregistrement technique de l'erreur.
    error_log((string) $exception);

    // Message generique pour l'utilisateur.
    http_response_code(500);

    echo 'Une erreur interne est survenue.';
}
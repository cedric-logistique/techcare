<?php

declare(strict_types=1);

require_once __DIR__ . '/../app/Controllers/AuthController.php';
require_once __DIR__ . '/../app/Controllers/DemandeController.php';
require_once __DIR__ . '/../app/Controllers/PrestationController.php';
require_once __DIR__ . '/../app/Controllers/DashboardController.php';

require_once __DIR__ . '/../app/Controllers/AffectationController.php';

require_once __DIR__ . '/../app/Controllers/NoteTechniqueController.php';

return [

    'GET' => [

        '/notes' => [NoteTechniqueController::class, 'index'],

        '/notes/detail' => [NoteTechniqueController::class, 'detail'],

        '/notes/nouvelle' => [NoteTechniqueController::class, 'showCreate'],

        '/notes/modifier' => [NoteTechniqueController::class, 'showEdit'],


        // Pages publiques.
        '/' => function (): void {
            $user = AuthMiddleware::user();

            require __DIR__ . '/../app/Views/home.php';
        },

        '/connexion' => [
            AuthController::class,
            'showLogin'
        ],

        '/inscription' => [
            AuthController::class,
            'showRegister'
        ],

        '/prestations' => [
            PrestationController::class,
            'catalogue'
        ],

        // Tableau de bord.
        '/tableau-de-bord' => [
            DashboardController::class,
            'index'
        ],

        // Espace client.
        '/client/demandes' => [
            DemandeController::class,
            'historique'
        ],

        '/client/demandes/nouvelle' => [
            DemandeController::class,
            'showCreate'
        ],

        '/client/demandes/detail' => [
            DemandeController::class,
            'detailClient'
        ],

        // Espace administrateur.
        '/admin/clients' => [
            DashboardController::class,
            'clients'
        ],

        '/admin/demandes' => [
            DemandeController::class,
            'indexAdmin'
        ],

        '/admin/demandes/detail' => [
            DemandeController::class,
            'detailAdmin'
        ],

        '/admin/prestations' => [
            PrestationController::class,
            'index'
        ]
    ],

    'POST' => [

        '/notes/ajouter' => [NoteTechniqueController::class, 'store'],

        '/notes/modifier' => [NoteTechniqueController::class, 'update'],

        '/notes/supprimer' => [NoteTechniqueController::class, 'delete'],

        '/admin/affectations/ajouter' => [AffectationController::class, 'assigner'],
        '/admin/affectations/retirer' => [AffectationController::class, 'retirer'],

        // Authentification.
        '/inscription' => [
            AuthController::class,
            'register'
        ],

        '/connexion' => [
            AuthController::class,
            'login'
        ],

        '/deconnexion' => [
            AuthController::class,
            'logout'
        ],

        // Creation d'une demande.
        '/client/demandes/nouvelle' => [
            DemandeController::class,
            'store'
        ],

        // Modification du statut.
        '/admin/demandes/statut' => [
            DemandeController::class,
            'updateStatus'
        ],

        // Gestion des prestations.
        '/admin/prestations/ajouter' => [
            PrestationController::class,
            'store'
        ],

        '/admin/prestations/modifier' => [
            PrestationController::class,
            'update'
        ],

        '/admin/prestations/supprimer' => [
            PrestationController::class,
            'delete'
        ],

        '/admin/prestations/desactiver' => [
            PrestationController::class,
            'deactivate'
        ]
    ]
];
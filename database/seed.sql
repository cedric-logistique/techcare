
-- =====================================================
-- TECHCARE - BLOC 2 - MISSION 5
-- Insertion des donnees fictives de demonstration
-- =====================================================

USE techcare;

START TRANSACTION;

-- =====================================================
-- 1. INSERTION DES ROLES
-- =====================================================

INSERT INTO roles (id, libelle)
VALUES
    (1, 'client'),
    (2, 'administrateur'),
    (3, 'technicien');

-- =====================================================
-- 2. INSERTION DES STATUTS
-- =====================================================

INSERT INTO statuts (id, libelle)
VALUES
    (1, 'Nouvelle demande'),
    (2, 'En attente de traitement'),
    (3, 'En cours d''intervention'),
    (4, 'Terminée'),
    (5, 'Annulée');

-- =====================================================
-- 3. INSERTION DES PRESTATIONS
-- =====================================================

INSERT INTO prestations
    (id, nom, description, tarif, actif)
VALUES
    (
        1,
        'Diagnostic',
        'Analyse du matériel et identification des problèmes informatiques.',
        29.00,
        TRUE
    ),
    (
        2,
        'Réparation ordinateur',
        'Réparation des problèmes matériels et logiciels.',
        69.00,
        TRUE
    ),
    (
        3,
        'Suppression de logiciels indésirables',
        'Détection et suppression des logiciels malveillants et indésirables.',
        49.00,
        TRUE
    ),
    (
        4,
        'Installation et configuration',
        'Installation et configuration des logiciels et équipements informatiques.',
        59.00,
        TRUE
    );

-- =====================================================
-- 4. MOT DE PASSE DE DEMONSTRATION
-- =====================================================

-- Hash bcrypt de demonstration.
-- Mot de passe : password
-- Uniquement pour les comptes fictifs locaux.
-- A remplacer avant toute utilisation reelle.

SET @password_hash =
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.';

-- =====================================================
-- 5. INSERTION DES CLIENTS
-- =====================================================

INSERT INTO utilisateurs
    (id, role_id, nom, prenom, email, telephone, mot_de_passe)
VALUES
    (
        1, 1, 'Martin', 'Lucas',
        'lucas.martin@example.com',
        '0600000001', @password_hash
    ),
    (
        2, 1, 'Bernard', 'Emma',
        'emma.bernard@example.com',
        '0600000002', @password_hash
    ),
    (
        3, 1, 'Dubois', 'Thomas',
        'thomas.dubois@example.com',
        '0600000003', @password_hash
    ),
    (
        4, 1, 'Robert', 'Sarah',
        'sarah.robert@example.com',
        '0600000004', @password_hash
    ),
    (
        5, 1, 'Richard', 'David',
        'david.richard@example.com',
        '0600000005', @password_hash
    );

-- =====================================================
-- 6. INSERTION DES ADMINISTRATEURS
-- =====================================================

INSERT INTO utilisateurs
    (id, role_id, nom, prenom, email, telephone, mot_de_passe)
VALUES
    (
        6, 2, 'Administrateur', 'Principal',
        'admin@techcare.fr',
        NULL, @password_hash
    ),
    (
        7, 2, 'Petit', 'Julie',
        'julie.admin@example.com',
        NULL, @password_hash
    );

-- =====================================================
-- 7. INSERTION DES TECHNICIENS
-- =====================================================

INSERT INTO utilisateurs
    (id, role_id, nom, prenom, email, telephone, mot_de_passe)
VALUES
    (
        8, 3, 'Durand', 'Alexandre',
        'alexandre.tech@example.com',
        NULL, @password_hash
    ),
    (
        9, 3, 'Moreau', 'Nicolas',
        'nicolas.tech@example.com',
        NULL, @password_hash
    ),
    (
        10, 3, 'Laurent', 'Sophie',
        'sophie.tech@example.com',
        NULL, @password_hash
    );

-- =====================================================
-- 8. INSERTION DES DEMANDES
-- =====================================================

INSERT INTO demandes
    (
        id,
        reference,
        client_id,
        prestation_id,
        statut_id,
        description,
        tarif_applique,
        date_creation,
        date_modification
    )
VALUES
    (
        1, 'TC-2026-0001', 1, 1, 1,
        'Mon ordinateur est très lent au démarrage.',
        29.00,
        '2026-12-01 09:00:00',
        '2026-12-01 09:00:00'
    ),
    (
        2, 'TC-2026-0002', 2, 2, 3,
        'Mon ordinateur portable ne démarre plus.',
        69.00,
        '2026-12-01 10:30:00',
        '2026-12-02 14:00:00'
    ),
    (
        3, 'TC-2026-0003', 3, 3, 4,
        'Des fenêtres publicitaires apparaissent régulièrement.',
        49.00,
        '2026-12-02 11:00:00',
        '2026-12-04 15:00:00'
    ),
    (
        4, 'TC-2026-0004', 4, 4, 2,
        'Installation et configuration d''une nouvelle imprimante.',
        59.00,
        '2026-12-03 08:45:00',
        '2026-12-03 14:00:00'
    ),
    (
        5, 'TC-2026-0005', 5, 1, 5,
        'Diagnostic suite à des arrêts inattendus.',
        29.00,
        '2026-12-03 13:00:00',
        '2026-12-04 09:00:00'
    ),
    (
        6, 'TC-2026-0006', 1, 4, 4,
        'Configuration de Windows et installation de logiciels.',
        59.00,
        '2026-12-04 09:15:00',
        '2026-12-05 11:30:00'
    ),
    (
        7, 'TC-2026-0007', 2, 3, 1,
        'Présence suspectée de logiciels malveillants.',
        49.00,
        '2026-12-05 14:30:00',
        '2026-12-05 14:30:00'
    ),
    (
        8, 'TC-2026-0008', 3, 2, 3,
        'Le clavier de mon ordinateur ne fonctionne plus.',
        69.00,
        '2026-12-06 10:00:00',
        '2026-12-07 09:00:00'
    ),
    (
        9, 'TC-2026-0009', 4, 1, 2,
        'Mon ordinateur chauffe anormalement.',
        29.00,
        '2026-12-07 11:00:00',
        '2026-12-08 10:00:00'
    ),
    (
        10, 'TC-2026-0010', 5, 4, 1,
        'Configuration de la connexion Wi-Fi et des périphériques.',
        59.00,
        '2026-12-09 15:00:00',
        '2026-12-09 15:00:00'
    );

-- =====================================================
-- 9. INSERTION DES AFFECTATIONS
-- =====================================================

INSERT INTO affectations
    (demande_id, technicien_id, date_affectation)
VALUES
    (2, 8, '2026-12-02 09:00:00'),
    (2, 9, '2026-12-02 10:00:00'),
    (3, 10, '2026-12-02 14:00:00'),
    (4, 8, '2026-12-03 14:00:00'),
    (6, 9, '2026-12-04 10:00:00'),
    (8, 10, '2026-12-07 09:00:00'),
    (9, 8, '2026-12-08 10:00:00');

COMMIT;

-- =====================================================
-- FIN DU SCRIPT D'INITIALISATION
-- =====================================================

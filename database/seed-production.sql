USE techcare;
START TRANSACTION;
INSERT INTO roles (id, libelle)
VALUES
    (1, 'client'),
    (2, 'administrateur'),
    (3, 'technicien');

INSERT INTO statuts (id, libelle)
VALUES
    (1, 'Nouvelle demande'),
    (2, 'En attente de traitement'),
    (3, 'En cours d''intervention'),
    (4, 'Terminée'),
    (5, 'Annulée');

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
COMMIT;

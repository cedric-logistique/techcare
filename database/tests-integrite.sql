
-- =====================================================
-- TECHCARE - BLOC 2 - MISSION 5
-- Tests des contraintes d'integrite et des transactions
-- SGBD : MySQL 8.4
-- =====================================================

USE techcare;

-- =====================================================
-- PARTIE 1 : TESTS DES CONTRAINTES D'INTEGRITE
-- =====================================================

-- Les erreurs attendues sont volontaires.
-- Executer les tests individuellement.
-- ROLLBACK permet de proteger les donnees initiales.

START TRANSACTION;


-- TEST 1 : PRIMARY KEY
-- Empecher un identifiant en double.
-- Resultat attendu : ERROR 1062.

INSERT INTO roles (id, libelle)
VALUES (1, 'role_test');


-- TEST 2 : UNIQUE
-- Empecher un libelle de role en double.
-- Resultat attendu : ERROR 1062.

INSERT INTO roles (libelle)
VALUES ('client');


-- TEST 3 : NOT NULL
-- Rendre le nom d'une prestation obligatoire.
-- Resultat attendu : ERROR 1048.

INSERT INTO prestations (
    nom,
    description,
    tarif
)
VALUES (
    NULL,
    'Prestation de test',
    30.00
);


-- TEST 4 : CHECK
-- Interdire les tarifs negatifs.
-- Resultat attendu : ERROR 3819.

INSERT INTO prestations (
    nom,
    description,
    tarif
)
VALUES (
    'Test tarif negatif',
    'Test de contrainte',
    -50.00
);


-- TEST 5 : FOREIGN KEY
-- Empecher une demande associee
-- a un utilisateur inexistant.
-- Resultat attendu : ERROR 1452.

INSERT INTO demandes (
    reference,
    client_id,
    prestation_id,
    statut_id,
    description,
    tarif_applique
)
VALUES (
    'TC-TEST-FK',
    99999,
    1,
    1,
    'Test de la contrainte de cle etrangere',
    29.00
);


-- TEST 6 : ON DELETE RESTRICT
-- Empecher la suppression d'une prestation
-- associee a des demandes existantes.
-- Resultat attendu : ERROR 1451.

DELETE FROM prestations
WHERE id = 1;

ROLLBACK;


-- =====================================================
-- PARTIE 2 : TEST DE LA TRANSACTION ROLLBACK
-- =====================================================

START TRANSACTION;

INSERT INTO prestations (
    nom,
    description,
    tarif,
    actif
)
VALUES (
    'Test transaction ROLLBACK',
    'Prestation temporaire pour verifier une annulation',
    20.00,
    TRUE
);

-- Verification avant annulation.
-- Resultat attendu : 1.

SELECT COUNT(*) AS avant_rollback
FROM prestations
WHERE nom = 'Test transaction ROLLBACK';

ROLLBACK;

-- Verification apres annulation.
-- Resultat attendu : 0.

SELECT COUNT(*) AS apres_rollback
FROM prestations
WHERE nom = 'Test transaction ROLLBACK';


-- =====================================================
-- PARTIE 3 : TEST DE LA TRANSACTION COMMIT
-- =====================================================

START TRANSACTION;

INSERT INTO prestations (
    nom,
    description,
    tarif,
    actif
)
VALUES (
    'Test transaction COMMIT',
    'Prestation temporaire pour verifier la transaction',
    25.00,
    TRUE
);

COMMIT;

-- Verification de la prestation enregistree.

SELECT id, nom, tarif
FROM prestations
WHERE nom = 'Test transaction COMMIT';

-- Resultat attendu : 5 prestations.

SELECT COUNT(*) AS total_apres_commit
FROM prestations;


-- =====================================================
-- PARTIE 4 : NETTOYAGE DES DONNEES DE TEST
-- =====================================================

START TRANSACTION;

DELETE FROM prestations
WHERE nom = 'Test transaction COMMIT';

COMMIT;


-- =====================================================
-- PARTIE 5 : VERIFICATION FINALE
-- =====================================================

-- Resultat attendu : 4 prestations.

SELECT COUNT(*) AS total_prestations
FROM prestations;

-- Resultat attendu : 10 demandes.

SELECT COUNT(*) AS total_demandes
FROM demandes;

-- Resultat attendu : 10 utilisateurs.

SELECT COUNT(*) AS total_utilisateurs
FROM utilisateurs;


-- =====================================================
-- FIN DES TESTS
-- =====================================================

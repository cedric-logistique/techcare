
-- =====================================================
-- TECHCARE - BLOC 2 - MISSION 5
-- Requetes SQL - MySQL 8.4
-- =====================================================

USE techcare;

-- REQUETE 1 : Afficher tous les clients

SELECT
    u.id,
    u.nom,
    u.prenom,
    u.email,
    u.telephone,
    u.date_creation
FROM utilisateurs u
INNER JOIN roles r ON u.role_id = r.id
WHERE r.libelle = 'client'
ORDER BY u.nom, u.prenom;

-- REQUETE 2 : Afficher toutes les prestations

SELECT
    id,
    nom,
    description,
    tarif,
    actif
FROM prestations
ORDER BY nom;

-- REQUETE 3 : Afficher les demandes

SELECT
    id,
    reference,
    client_id,
    prestation_id,
    statut_id,
    description,
    tarif_applique,
    date_creation
FROM demandes
ORDER BY date_creation DESC;

-- REQUETE 4 : Afficher les demandes d'un client

SELECT
    d.reference,
    p.nom AS prestation,
    s.libelle AS statut,
    d.description,
    d.tarif_applique,
    d.date_creation
FROM demandes d
INNER JOIN utilisateurs u ON d.client_id = u.id
INNER JOIN prestations p ON d.prestation_id = p.id
INNER JOIN statuts s ON d.statut_id = s.id
WHERE u.email = 'lucas.martin@example.com'
ORDER BY d.date_creation DESC;

-- REQUETE 5 : Afficher les demandes avec jointures

SELECT
    d.reference,
    u.nom AS nom_client,
    u.prenom AS prenom_client,
    p.nom AS prestation,
    s.libelle AS statut,
    d.tarif_applique,
    d.date_creation
FROM demandes d
INNER JOIN utilisateurs u ON d.client_id = u.id
INNER JOIN prestations p ON d.prestation_id = p.id
INNER JOIN statuts s ON d.statut_id = s.id
ORDER BY d.date_creation DESC;

-- REQUETE 6 : Compter les demandes par statut

SELECT
    s.libelle AS statut,
    COUNT(d.id) AS nombre_demandes
FROM statuts s
LEFT JOIN demandes d ON s.id = d.statut_id
GROUP BY s.id, s.libelle
ORDER BY s.id;

-- =====================================================
-- DEBUT DE LA TRANSACTION
-- =====================================================

START TRANSACTION;

-- REQUETE 7 : Modifier le statut d'une demande

UPDATE demandes
SET statut_id = (
    SELECT id
    FROM statuts
    WHERE libelle = 'En cours d''intervention'
)
WHERE reference = 'TC-2026-0001';

SELECT
    d.reference,
    s.libelle AS nouveau_statut
FROM demandes d
INNER JOIN statuts s ON d.statut_id = s.id
WHERE d.reference = 'TC-2026-0001';

-- REQUETE 8 : Ajouter une prestation

INSERT INTO prestations (
    nom,
    description,
    tarif,
    actif
)
VALUES (
    'Assistance et maintenance informatique',
    'Entretien, assistance et optimisation des equipements informatiques.',
    39.00,
    TRUE
);

SET @nouvelle_prestation_id = LAST_INSERT_ID();

SELECT
    id,
    nom,
    description,
    tarif,
    actif
FROM prestations
WHERE id = @nouvelle_prestation_id;

-- REQUETE 9 : Modifier le tarif d'une prestation

UPDATE prestations
SET tarif = 45.00
WHERE id = @nouvelle_prestation_id;

SELECT
    id,
    nom,
    tarif
FROM prestations
WHERE id = @nouvelle_prestation_id;

-- REQUETE 10 : Supprimer une prestation
-- uniquement si aucune demande ne la reference

-- Comptage avant suppression

SELECT COUNT(*) INTO @avant_suppression
FROM prestations
WHERE id = @nouvelle_prestation_id;

-- Suppression

DELETE FROM prestations
WHERE id = @nouvelle_prestation_id
AND NOT EXISTS (
    SELECT 1
    FROM demandes
    WHERE prestation_id = @nouvelle_prestation_id
);

-- Comptage apres suppression

SELECT COUNT(*) INTO @apres_suppression
FROM prestations
WHERE id = @nouvelle_prestation_id;

-- Verification de la suppression

SELECT
    @avant_suppression AS avant_suppression,
    @apres_suppression AS apres_suppression,
    @avant_suppression - @apres_suppression
        AS prestations_supprimees;

-- =====================================================
-- ANNULATION DES MODIFICATIONS DE DEMONSTRATION
-- =====================================================

ROLLBACK;

-- Verification du nombre de prestations

SELECT COUNT(*) AS total_prestations
FROM prestations;

-- Verification du statut initial

SELECT
    d.reference,
    s.libelle AS statut_initial
FROM demandes d
INNER JOIN statuts s ON d.statut_id = s.id
WHERE d.reference = 'TC-2026-0001';

-- Verification du nombre de demandes

SELECT COUNT(*) AS total_demandes
FROM demandes;

-- =====================================================
-- FIN DES REQUETES SQL
-- =====================================================


-- =====================================================
-- TECHCARE - BLOC 2 - MISSION 5
-- Creation de la base de donnees relationnelle
-- SGBD : MySQL 8.4
-- =====================================================

CREATE DATABASE IF NOT EXISTS techcare
CHARACTER SET utf8mb4
COLLATE utf8mb4_0900_ai_ci;

USE techcare;

-- =====================================================
-- 1. TABLE ROLES
-- =====================================================

CREATE TABLE IF NOT EXISTS roles (
    id INT UNSIGNED AUTO_INCREMENT,
    libelle VARCHAR(30) NOT NULL,

    PRIMARY KEY (id),

    CONSTRAINT uq_roles_libelle
        UNIQUE (libelle)

) ENGINE=InnoDB;

-- =====================================================
-- 2. TABLE UTILISATEURS
-- =====================================================

CREATE TABLE IF NOT EXISTS utilisateurs (
    id INT UNSIGNED AUTO_INCREMENT,
    role_id INT UNSIGNED NOT NULL,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL,
    telephone VARCHAR(20) NULL,
    mot_de_passe VARCHAR(255) NOT NULL,
    date_creation DATETIME NOT NULL
        DEFAULT CURRENT_TIMESTAMP,

    PRIMARY KEY (id),

    CONSTRAINT uq_utilisateurs_email
        UNIQUE (email),

    CONSTRAINT fk_utilisateurs_roles
        FOREIGN KEY (role_id)
        REFERENCES roles(id)
        ON DELETE RESTRICT
        ON UPDATE RESTRICT,

    INDEX idx_utilisateurs_role (role_id)

) ENGINE=InnoDB;

-- =====================================================
-- 3. TABLE PRESTATIONS
-- =====================================================

CREATE TABLE IF NOT EXISTS prestations (
    id INT UNSIGNED AUTO_INCREMENT,
    nom VARCHAR(150) NOT NULL,
    description TEXT NOT NULL,
    tarif DECIMAL(10,2) NOT NULL,
    actif BOOLEAN NOT NULL DEFAULT TRUE,
    date_creation DATETIME NOT NULL
        DEFAULT CURRENT_TIMESTAMP,

    PRIMARY KEY (id),

    CONSTRAINT uq_prestations_nom
        UNIQUE (nom),

    CONSTRAINT chk_prestations_tarif
        CHECK (tarif >= 0)

) ENGINE=InnoDB;

-- =====================================================
-- 4. TABLE STATUTS
-- =====================================================

CREATE TABLE IF NOT EXISTS statuts (
    id INT UNSIGNED AUTO_INCREMENT,
    libelle VARCHAR(50) NOT NULL,

    PRIMARY KEY (id),

    CONSTRAINT uq_statuts_libelle
        UNIQUE (libelle)

) ENGINE=InnoDB;

-- =====================================================
-- 5. TABLE DEMANDES
-- =====================================================

CREATE TABLE IF NOT EXISTS demandes (
    id INT UNSIGNED AUTO_INCREMENT,
    reference VARCHAR(30) NOT NULL,
    client_id INT UNSIGNED NOT NULL,
    prestation_id INT UNSIGNED NOT NULL,
    statut_id INT UNSIGNED NOT NULL,
    description TEXT NOT NULL,
    tarif_applique DECIMAL(10,2) NOT NULL,
    date_creation DATETIME NOT NULL
        DEFAULT CURRENT_TIMESTAMP,
    date_modification DATETIME NOT NULL
        DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    PRIMARY KEY (id),

    CONSTRAINT uq_demandes_reference
        UNIQUE (reference),

    CONSTRAINT chk_demandes_tarif
        CHECK (tarif_applique >= 0),

    CONSTRAINT fk_demandes_clients
        FOREIGN KEY (client_id)
        REFERENCES utilisateurs(id)
        ON DELETE RESTRICT
        ON UPDATE RESTRICT,

    CONSTRAINT fk_demandes_prestations
        FOREIGN KEY (prestation_id)
        REFERENCES prestations(id)
        ON DELETE RESTRICT
        ON UPDATE RESTRICT,

    CONSTRAINT fk_demandes_statuts
        FOREIGN KEY (statut_id)
        REFERENCES statuts(id)
        ON DELETE RESTRICT
        ON UPDATE RESTRICT,

    INDEX idx_demandes_client (client_id),
    INDEX idx_demandes_prestation (prestation_id),
    INDEX idx_demandes_statut (statut_id),
    INDEX idx_demandes_date (date_creation)

) ENGINE=InnoDB;

-- =====================================================
-- 6. TABLE AFFECTATIONS
-- =====================================================

CREATE TABLE IF NOT EXISTS affectations (
    demande_id INT UNSIGNED NOT NULL,
    technicien_id INT UNSIGNED NOT NULL,
    date_affectation DATETIME NOT NULL
        DEFAULT CURRENT_TIMESTAMP,

    PRIMARY KEY (demande_id, technicien_id),

    CONSTRAINT fk_affectations_demandes
        FOREIGN KEY (demande_id)
        REFERENCES demandes(id)
        ON DELETE RESTRICT
        ON UPDATE RESTRICT,

    CONSTRAINT fk_affectations_techniciens
        FOREIGN KEY (technicien_id)
        REFERENCES utilisateurs(id)
        ON DELETE RESTRICT
        ON UPDATE RESTRICT,

    INDEX idx_affectations_technicien (technicien_id)

) ENGINE=InnoDB;

-- =====================================================
-- FIN DU SCRIPT DE CREATION
-- =====================================================

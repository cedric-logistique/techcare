# TechCare - Bloc 2 CDA

**Candidat :** Cédric Junior ABOGHE NGUEMA

**Formation :** Concepteur Développeur d'Applications (CDA)

**Bloc 2 :** Concevoir et développer une application sécurisée organisée en couches.

## 1. Présentation du projet

TechCare est une application web de gestion des demandes d'intervention informatique destinée aux particuliers et aux petites entreprises.

Elle permet de centraliser les informations clients, les prestations, les demandes d'intervention et les notes techniques.

## 2. Objectifs fonctionnels

- Centraliser les informations clients.
- Faciliter la création et le suivi des interventions.
- Administrer les prestations et leurs tarifs.
- Améliorer le suivi des interventions par les collaborateurs.
- Centraliser les notes techniques.
- Sécuriser les accès et les données.

## 3. Technologies utilisées

| Technologie | Utilisation |
|---|---|
| HTML5 | Structure des interfaces |
| CSS3 | Mise en forme et responsive design |
| JavaScript | Interactions côté client |
| PHP 8.3 | Traitements côté serveur |
| Apache | Serveur web |
| PDO | Communication entre PHP et MySQL |
| MySQL 8.4 | Stockage des données relationnelles |
| MongoDB 8.0 | Stockage des notes techniques |
| Composer | Gestion des dépendances PHP |
| Docker | Conteneurisation |
| Docker Compose | Organisation des services |
| phpMyAdmin | Administration de MySQL |
| Figma | Conception des maquettes |
| PlantUML | Réalisation des diagrammes |
| Git et GitHub | Gestion des versions |
| PowerShell | Exécution des commandes et des tests |

## 4. Architecture logicielle

L'application repose sur quatre couches distinctes :

- Présentation : interfaces et affichage des données.
- Contrôleurs : réception des requêtes HTTP.
- Métier : validation et application des règles de gestion.
- Accès aux données : communication avec MySQL et MongoDB.

Cette séparation facilite la maintenance, les tests et l'évolution de l'application.

Parcours d'une demande :

Client > Route > Contrôleur > Service métier > Repository > MySQL

Le résultat est retourné à l'application puis affiché dans les espaces concernés.

![Architecture logicielle](docs/bloc2/diagrammes/architecture-logicielle.png)

[Documentation de l'architecture](docs/bloc2/architecture-logicielle.md)

## 5. Organisation des dossiers

| Dossier ou fichier | Responsabilité |
|---|---|
| public/ | Point d'entrée et ressources publiques |
| app/Controllers/ | Contrôleurs |
| app/Services/ | Règles et traitements métier |
| app/Repositories/ | Accès aux bases de données |
| app/Middlewares/ | Authentification et sécurité |
| app/Views/ | Interfaces PHP |
| config/ | Configuration des connexions |
| routes/ | Définition des routes |
| database/ | Scripts SQL et MongoDB |
| tests/ | Scripts de test |
| docs/bloc2/ | Documentation technique et fonctionnelle |
| Dockerfile | Construction de l'environnement PHP |
| docker-compose.yml | Configuration des services |
| composer.json | Dépendances PHP |
| .env.example | Exemple de configuration |

## 6. Modèles Merise

La conception du système d'information repose sur la méthode Merise.

Les modèles réalisés sont :

- MCD : modèle conceptuel de données.
- MLD : modèle logique de données.
- MPD : modèle physique de données.

### MCD

![MCD](docs/bloc2/diagrammes/mcd.png)

### MLD

![MLD](docs/bloc2/diagrammes/mld.png)

### MPD

![MPD](docs/bloc2/diagrammes/mpd.png)

[Conception Merise](docs/bloc2/conception-merise.md)

[Dictionnaire de données](docs/bloc2/dictionnaire-donnees.md)

## 7. Structure de la base MySQL

La base relationnelle techcare contient six tables.

| Table | Responsabilité |
|---|---|
| roles | Définition des profils utilisateurs |
| utilisateurs | Comptes clients, administrateurs et techniciens |
| prestations | Services proposés et tarifs |
| statuts | États des demandes |
| demandes | Demandes d'intervention |
| affectations | Association des techniciens aux interventions |

L'intégrité des données repose sur les clés primaires, les clés étrangères, les contraintes UNIQUE, NOT NULL et CHECK ainsi que les index.

Les scripts schema.sql et seed.sql permettent de créer et d'alimenter la base.

[Documentation MySQL](docs/bloc2/base-donnees-mysql.md)

## 8. Structure de la base MongoDB

La base techcare contient la collection notes_techniques.

| Champ | Type |
|---|---|
| _id | ObjectId |
| demande_id | Int64 |
| auteur_id | Int64 |
| categorie | String |
| titre | String |
| description | String |
| date_creation | Date |
| date_modification | Date facultative |
| informations_complementaires | Document facultatif |

MongoDB permet de conserver des informations techniques variables selon les interventions.

Les données principales restent dans MySQL afin de garantir leur cohérence relationnelle.

Les notes sont associées aux interventions par leur identifiant MySQL.

La collection dispose de règles de validation et d'index.

## 9. Instructions d'installation

### Prérequis

- Git.
- Docker Desktop.
- Docker Compose.
- PowerShell.

### Récupération du projet

    git clone --branch bloc2 https://github.com/cedric-logistique/techcare.git
    cd techcare

### Configuration initiale

    Copy-Item .env.example .env

Modifier le fichier .env et remplacer les valeurs CHANGE_ME par des mots de passe distincts et sécurisés.

### Construction des conteneurs

    docker compose up -d --build

### Installation des dépendances PHP

    docker compose exec -T app composer install

MySQL initialise automatiquement ses tables et ses données de démonstration lors de la première création du volume.

### Initialisation de MongoDB

Copier les scripts dans le conteneur :

    docker compose cp .\database\mongodb-schema.js mongodb:/tmp/mongodb-schema.js
    docker compose cp .\database\mongodb-seed.js mongodb:/tmp/mongodb-seed.js
    docker compose cp .\database\mongodb-user.js mongodb:/tmp/mongodb-user.js

Créer la collection, ses contraintes et ses index :

    docker compose exec mongodb sh -c 'mongosh --quiet --username "$MONGO_INITDB_ROOT_USERNAME" --password "$MONGO_INITDB_ROOT_PASSWORD" --authenticationDatabase admin /tmp/mongodb-schema.js'

Insérer les données de démonstration :

    docker compose exec mongodb sh -c 'mongosh --quiet --username "$MONGO_INITDB_ROOT_USERNAME" --password "$MONGO_INITDB_ROOT_PASSWORD" --authenticationDatabase admin /tmp/mongodb-seed.js'

Créer le compte MongoDB utilisé par l'application :

    $mongoAppUser = (Get-Content .env | Where-Object { $_ -match "^MONGO_APP_USERNAME=" }) -replace "^MONGO_APP_USERNAME=", ""
    $mongoAppPassword = (Get-Content .env | Where-Object { $_ -match "^MONGO_APP_PASSWORD=" }) -replace "^MONGO_APP_PASSWORD=", ""
    docker compose exec -e "MONGO_APP_USERNAME=$mongoAppUser" -e "MONGO_APP_PASSWORD=$mongoAppPassword" mongodb sh -c 'mongosh --quiet --username "$MONGO_INITDB_ROOT_USERNAME" --password "$MONGO_INITDB_ROOT_PASSWORD" --authenticationDatabase admin /tmp/mongodb-user.js'
    Remove-Variable mongoAppPassword

## 10. Configuration des connexions

Les paramètres de connexion sont centralisés dans le fichier .env, exclu du dépôt Git.

### MySQL

| Paramètre | Valeur |
|---|---|
| Hôte interne | mysql |
| Port interne | 3306 |
| Port externe | 3308 |
| Base | techcare |
| Utilisateur | techcare_user |

La connexion PDO est définie dans config/database.php.

### MongoDB

| Paramètre | Valeur |
|---|---|
| Hôte interne | mongodb |
| Port interne | 27017 |
| Port externe | 27018 |
| Base | techcare |
| Utilisateur applicatif | techcare_app |
| Base d'authentification | techcare |

La connexion est définie dans config/mongodb.php.

Le compte applicatif MongoDB possède uniquement le rôle readWrite sur la base techcare.

## 11. Procédure de lancement

Démarrer les services :

    docker compose up -d

Vérifier leur état :

    docker compose ps

### Adresses locales

- Application : http://localhost:8081
- phpMyAdmin : http://localhost:8082

### Comptes de démonstration

| Profil | Identifiant | Mot de passe |
|---|---|---|
| Client | lucas.martin@example.com | password |
| Administrateur | admin@techcare.fr | password |
| Technicien | alexandre.tech@example.com | password |

Ces comptes sont exclusivement destinés à la démonstration locale.

Arrêter les services sans supprimer les données :

    docker compose down

## 12. Fonctionnalités développées

### Espace client

- Inscription, connexion et déconnexion.
- Consultation du catalogue et des tarifs.
- Création d'une demande d'intervention.
- Consultation de l'historique personnel.
- Consultation du détail et du statut des demandes.

### Espace administrateur

- Authentification sécurisée.
- Consultation des clients.
- Consultation des demandes.
- Recherche et filtrage des interventions.
- Modification des statuts.
- Création, consultation, modification et suppression des prestations.
- Affectation des techniciens.
- Consultation des notes techniques.

### Espace technicien

- Consultation des interventions affectées.
- Création et consultation des notes techniques.
- Recherche des notes autorisées.
- Modification et suppression de ses propres notes sur les interventions affectées.

## 13. Mesures de sécurité

| Risque | Protection appliquée |
|---|---|
| Vol de mots de passe | Hachage bcrypt |
| Usurpation de session | Régénération de l'identifiant de session |
| Accès non autorisé | Contrôle des rôles côté serveur |
| Accès aux demandes d'autres clients | Vérification du propriétaire |
| Injection SQL | Requêtes préparées PDO |
| Données invalides | Validation côté serveur |
| Attaques XSS | Échappement htmlspecialchars |
| Attaques CSRF | Jetons CSRF |
| Exposition des secrets | Fichier .env non versionné |
| Privilèges MongoDB excessifs | Compte applicatif limité |

[Documentation de sécurité](docs/bloc2/securite.md)

## 14. Résultats des tests

Les tests ont été réalisés depuis PowerShell avec curl, PHP et les conteneurs Docker.

| Test obligatoire | Résultat |
|---|---|
| Création d'un compte client | Réussi |
| Connexion valide | Réussi |
| Connexion incorrecte | Réussi |
| Création d'une demande | Réussi |
| Consultation de l'historique | Réussi |
| Modification d'un statut | Réussi |
| Gestion d'une prestation | Réussi |
| Refus d'accès non autorisé | Réussi |
| Enregistrement et consultation MongoDB | Réussi |

Bilan final :

- Tests obligatoires : 9.
- Tests réussis après correction : 9.
- Échecs restants : 0.
- Taux de réussite final : 100 %.

### Scripts de test disponibles

    docker compose exec -T app php tests/test-connexion.php
    docker compose exec -T app php tests/test-repositories.php
    docker compose exec -T app php tests/test-connexion-mongodb.php
    docker compose exec -T app php tests/test-lecture-mongodb.php
    docker compose exec -T app php tests/test-notes-repository.php
    docker compose exec -T app php tests/test-notes-service.php
    docker compose exec -T app php tests/test-permissions-mongodb.php

Certains scripts utilisent les données initiales de démonstration et nécessitent un environnement de test dédié.

### Difficultés et limites

Une incompatibilité entre l'extension PHP MongoDB et la bibliothèque Composer a été corrigée par la mise à jour de l'extension.

Les mots de passe de démonstration ont également nécessité une correction de leur hash initial.

Les tests fonctionnels ont été effectués depuis le terminal. Le rendu visuel et les interactions JavaScript dans un navigateur n'ont pas été vérifiés durant cette campagne.

La procédure complète de réinstallation sur un environnement vierge n'a pas été rejouée après la rédaction de ce README.

[Rapport des tests](docs/bloc2/rapport-tests.md)

[Spécifications fonctionnelles](docs/bloc2/specifications-fonctionnelles.md)

[Conception des maquettes](docs/bloc2/conception-maquettes.md)

![Diagramme de cas d'utilisation](docs/bloc2/diagrammes/cas-utilisation.png)

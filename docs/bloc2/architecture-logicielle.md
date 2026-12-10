
# Mission 3 – Définition de l'architecture logicielle

## 1. Présentation de l'architecture

L'application TechCare repose sur une architecture logicielle organisée en quatre couches. Cette organisation permet de séparer les interfaces utilisateurs, la réception des requêtes, les traitements métier et l'accès aux données.

L'objectif est de construire une application sécurisée, maintenable et évolutive, tout en conservant une séparation claire des responsabilités.

## 2. Description des couches

### 2.1 Couche présentation

Cette couche assure l'affichage des interfaces destinées aux clients, aux administrateurs et aux techniciens.

Elle utilise HTML, CSS, JavaScript et les vues PHP pour afficher les formulaires, les tableaux de bord, les prestations et les informations relatives aux interventions.

Elle transmet les actions des utilisateurs aux contrôleurs et affiche les résultats retournés.

### 2.2 Couche contrôleur

Cette couche reçoit les requêtes HTTP provenant des interfaces et coordonne les traitements.

Les contrôleurs PHP récupèrent les paramètres transmis, vérifient les conditions d'accès, sollicitent les services métier et retournent les réponses appropriées.

Le routage permet d'associer chaque requête au contrôleur correspondant.

### 2.3 Couche métier

Cette couche regroupe les règles de gestion et les traitements fonctionnels de l'application.

Elle assure notamment la gestion des comptes, la validation des demandes d'intervention, la gestion des prestations, les changements de statut et le traitement des notes techniques.

Les services métier sollicitent les composants d'accès aux données lorsque des informations doivent être consultées ou enregistrées.

### 2.4 Couche accès aux données

Cette couche assure la communication avec les systèmes de stockage à travers des composants appelés repositories.

PDO est utilisé pour communiquer avec MySQL et exécuter des requêtes préparées.

Un composant indépendant utilisant le pilote et la bibliothèque PHP MongoDB permet de gérer les notes techniques.

Cette séparation évite de placer directement les requêtes SQL et NoSQL dans les interfaces ou les contrôleurs.

## 3. Technologies retenues

| Technologie | Utilisation et justification |
|---|---|
| HTML5 | Structure des interfaces utilisateurs. |
| CSS3 | Mise en forme et adaptation aux écrans. |
| JavaScript | Interactions et validations côté navigateur. |
| PHP 8.3 | Développement des traitements côté serveur. |
| Apache | Serveur web chargé de traiter les requêtes HTTP. |
| PDO | Communication avec MySQL et requêtes préparées. |
| MySQL 8.4 | Stockage structuré des données relationnelles. |
| MongoDB 8.0 | Stockage flexible des notes techniques. |
| Composer | Gestion des dépendances PHP. |
| Docker | Isolation et reproductibilité des environnements. |
| Docker Compose | Configuration et coordination des conteneurs. |
| Git et GitHub | Versionnement et traçabilité du développement. |
| Figma | Conception des interfaces et des parcours utilisateurs. |

## 4. Organisation prévisionnelle des dossiers

    techcare/
    ├── public/
    │   ├── index.php
    │   └── assets/
    │       ├── css/
    │       ├── js/
    │       └── images/
    ├── app/
    │   ├── Controllers/
    │   ├── Models/
    │   ├── Services/
    │   ├── Repositories/
    │   ├── Middlewares/
    │   └── Views/
    ├── config/
    │   ├── database.php
    │   └── mongodb.php
    ├── routes/
    │   └── web.php
    ├── database/
    │   ├── schema.sql
    │   └── seed.sql
    ├── tests/
    ├── docs/
    │   └── bloc2/
    ├── Dockerfile
    ├── docker-compose.yml
    ├── composer.json
    ├── .env.example
    ├── .gitignore
    └── README.md

Cette organisation représente la structure cible du Bloc 2. Les fichiers du Bloc 1 seront conservés dans l'historique Git et dans la branche bloc1.

## 5. Responsabilités des composants

| Composant | Responsabilité |
|---|---|
| public/index.php | Point d'entrée principal de l'application. |
| Controllers | Réception des requêtes et coordination des traitements. |
| Models | Représentation des entités métier. |
| Services | Application des règles de gestion. |
| Repositories | Lecture et écriture des données SQL et NoSQL. |
| Middlewares | Contrôle de l'authentification et des autorisations. |
| Views | Affichage des interfaces et des résultats. |
| config | Configuration des connexions aux bases de données. |
| routes | Association des URL aux contrôleurs. |
| database | Scripts de création et de peuplement de MySQL. |
| tests | Vérification du fonctionnement de l'application. |
| docs | Documentation et preuves de réalisation. |

## 6. Échanges entre les couches

Le parcours d'une demande d'intervention se déroule de la manière suivante :

1. Le client remplit le formulaire de demande.
2. Le navigateur transmet les informations au serveur par une requête HTTP POST.
3. Le routeur dirige la requête vers le contrôleur concerné.
4. Le contrôleur vérifie les conditions d'accès et transmet les données au service métier.
5. Le service métier vérifie les règles de gestion, notamment la validité de la prestation et des informations transmises.
6. Le repository enregistre la demande dans MySQL à l'aide de PDO et d'une requête préparée.
7. Le résultat est retourné au service puis au contrôleur.
8. Le client reçoit une confirmation de l'enregistrement.
9. L'administrateur peut consulter la nouvelle demande depuis son espace.

Les notes techniques suivent un parcours similaire, mais leur stockage est assuré par MongoDB.

## 7. Organisation du stockage

### 7.1 Base de données relationnelle MySQL

MySQL est utilisé pour conserver les comptes utilisateurs, les prestations, les demandes d'intervention et les statuts.

Le modèle relationnel permet de structurer les informations, de garantir leur cohérence et de définir des relations entre les entités.

### 7.2 Base de données NoSQL MongoDB

MongoDB est utilisé pour conserver les notes techniques associées aux interventions.

Le modèle documentaire permet de stocker des informations complémentaires dont la structure peut varier selon le problème informatique rencontré.

Chaque note contient un identifiant permettant de retrouver la demande d'intervention correspondante dans MySQL. La cohérence de cette association doit être vérifiée par la couche métier.

## 8. Sécurité transversale

La sécurité est prise en compte dans l'ensemble de l'architecture.

Les mesures prévues comprennent :

- Le hachage des mots de passe.
- La gestion sécurisée des sessions PHP.
- Le contrôle des rôles et des autorisations.
- La validation des données côté serveur.
- L'utilisation de requêtes préparées.
- La protection contre les injections SQL.
- L'échappement des données affichées.
- La protection CSRF des formulaires sensibles.
- L'utilisation de variables d'environnement pour les informations confidentielles.
- La limitation de l'accès direct aux fichiers internes de l'application.

## 9. Diagramme d'architecture logicielle

Le diagramme suivant représente les quatre couches de l'application, leurs responsabilités et leurs échanges avec les bases de données MySQL et MongoDB.

![Architecture logicielle de TechCare](diagrammes/architecture-logicielle.png)

## 10. Justification des choix d'architecture

La séparation en couches facilite la maintenance en permettant de modifier une partie de l'application sans devoir réorganiser l'ensemble du code.

Elle favorise également la réutilisation des composants, la réalisation des tests et l'évolution des fonctionnalités.

L'utilisation de MySQL et de MongoDB permet d'adapter le stockage à la nature des informations traitées.

Docker facilite la reproduction de l'environnement technique et limite les différences de configuration entre les postes de développement.

Cette architecture constitue la base technique retenue pour le développement de TechCare.

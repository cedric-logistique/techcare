# Mission 9 - Développement des composants d'accès aux données NoSQL

## 1. Présentation

TechCare utilise une architecture hybride associant MySQL et MongoDB.

MySQL assure la gestion des utilisateurs, des rôles, des prestations, des demandes, des statuts et des affectations.

MongoDB assure le stockage des notes techniques rédigées par les techniciens.

## 2. Comparaison SQL et NoSQL

| Critère | MySQL | MongoDB |
|---|---|---|
| Modèle | Relationnel | Documentaire |
| Organisation | Tables | Collections |
| Structure | Schéma défini | Structure flexible |
| Relations | Clés étrangères | Références |
| Avantage | Intégrité relationnelle | Flexibilité documentaire |
| Limite | Évolution du schéma | Cohérence interbases à contrôler |

## 3. Justification du choix de MongoDB

Les informations techniques varient selon les interventions : mémoire RAM, stockage, température, système d'exploitation ou logiciels installés.

MongoDB permet de stocker ces informations variables sans modifier la structure des tables MySQL.

MySQL reste la base principale pour les données relationnelles.

## 4. Environnement technique

| Composant | Technologie |
|---|---|
| Base documentaire | MongoDB 8.0 |
| Langage serveur | PHP 8.3 |
| Extension PHP | mongodb 2.5.0 |
| Bibliothèque PHP | mongodb/mongodb 2.5.2 |
| Gestionnaire de dépendances | Composer |
| Environnement | Docker Compose |
| Base de données | techcare |
| Collection | notes_techniques |
| Port interne | 27017 |
| Port local | 27018 |

Les dépendances PHP sont déclarées dans composer.json.
Le fichier composer.lock conserve les versions résolues des bibliothèques.

## 5. Structure de la collection

| Champ | Type BSON | Obligatoire | Description |
|---|---|---|---|
| _id | ObjectId | Oui | Identifiant unique |
| demande_id | Int64 | Oui | Identifiant de la demande MySQL |
| auteur_id | Int64 | Oui | Identifiant du technicien |
| categorie | String | Oui | Catégorie technique |
| titre | String | Oui | Titre de la note |
| description | String | Oui | Description technique |
| date_creation | Date | Oui | Date de création |
| date_modification | Date | Non | Date de modification |
| informations_complementaires | Document | Non | Données techniques variables |

## 6. Exemple de document

Une note technique peut contenir les informations suivantes :

- Demande associée : 2.
- Auteur : technicien 8.
- Catégorie : diagnostic matériel.
- Titre : diagnostic du disque SSD.
- Marque : Dell.
- Système : Windows 11.
- Stockage : SSD 512 Go.
- Mémoire RAM : 16 Go.
- Température : 35 degrés.
- Sauvegarde : true.

Les informations complémentaires peuvent varier selon les interventions, sans modification du schéma relationnel MySQL.

## 7. Validation documentaire

Le fichier database/mongodb-schema.js définit les règles de validation de la collection avec $jsonSchema.

Les champs principaux sont obligatoires et leurs types BSON sont contrôlés.

Les identifiants des demandes et des auteurs doivent être positifs.

La catégorie, le titre et la description respectent des contraintes de longueur.

Le mode strict et l'action error permettent de refuser les documents non conformes.

Les informations complémentaires conservent une structure flexible.

## 8. Indexation

| Index | Champ | Objectif |
|---|---|---|
| _id_ | _id | Identification unique |
| idx_notes_demande | demande_id | Recherche par intervention |
| idx_notes_auteur | auteur_id | Recherche par auteur |
| idx_notes_categorie | categorie | Recherche par catégorie |
| idx_notes_date | date_creation | Classement chronologique |

Ces index facilitent les recherches et les consultations fréquentes des notes techniques.

## 9. Organisation des composants

| Fichier | Responsabilité |
|---|---|
| config/mongodb.php | Connexion MongoDB |
| app/Repositories/NoteTechniqueRepository.php | Accès aux documents |
| app/Services/NoteTechniqueService.php | Validation et logique métier |
| app/Controllers/NoteTechniqueController.php | Traitement des requêtes HTTP |
| app/Views/notes/index.php | Liste et recherche |
| app/Views/notes/detail.php | Consultation détaillée |
| app/Views/notes/create.php | Formulaire de création |
| app/Views/notes/edit.php | Formulaire de modification |
| public/assets/js/notes.js | Confirmation de suppression |
| routes/web.php | Déclaration des routes |

Cette organisation respecte la séparation entre présentation, contrôle, logique métier et accès aux données.

## 10. Opérations CRUD

| Opération | Méthode MongoDB |
|---|---|
| Création | insertOne() |
| Consultation | find() et findOne() |
| Recherche | find() avec filtres |
| Modification | updateOne() |
| Suppression | deleteOne() |

Le composant NoteTechniqueRepository centralise les accès à MongoDB indépendamment des contrôleurs et des vues.

## 11. Cohérence entre MySQL et MongoDB

Les identifiants demande_id et auteur_id correspondent aux données MySQL.

Le service métier vérifie l'existence des références, les rôles et les affectations avant les opérations.

MySQL conserve les données relationnelles principales et MongoDB stocke les informations techniques variables.

## 12. Résultats des tests

| Catégorie | Réussis | Échoués |
|---|---:|---:|
| Tests automatisés PHP | 87 | 0 |
| Vérifications HTTP | 33 | 0 |
| Total après correction | 120 | 0 |

Les opérations CRUD, la recherche, les autorisations et la cohérence des références ont été vérifiées depuis le terminal.

Les six notes initiales ont été conservées.
Les tests visuels et JavaScript dans le navigateur n'ont pas été réalisés.

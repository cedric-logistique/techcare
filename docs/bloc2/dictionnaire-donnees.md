
# Mission 4 – Dictionnaire des données de TechCare

## 1. Présentation

Le dictionnaire des données recense les informations nécessaires au fonctionnement de l'application TechCare.

Il précise le nom des données, leur description, leur type, leurs contraintes et leur caractère obligatoire ou facultatif.

Les données relationnelles sont destinées à MySQL, tandis que les notes techniques sont destinées à MongoDB.

## 2. Signification des contraintes

- PK : clé primaire.
- FK : clé étrangère.
- UNIQUE : valeur unique.
- NOT NULL : valeur obligatoire.
- NULL : valeur facultative.
- AUTO_INCREMENT : génération automatique de l'identifiant.
- DEFAULT : valeur attribuée par défaut.
- CHECK : contrainte de validation.

## 3. Données relationnelles – MySQL

### 3.1 Table roles

Cette table définit les différents profils utilisateurs de l'application.

| Donnée | Description | Type | Contraintes | Obligatoire |
|---|---|---|---|---|
| id | Identifiant du rôle | INT UNSIGNED | PK, AUTO_INCREMENT | Oui |
| libelle | Nom du rôle | VARCHAR(30) | UNIQUE, NOT NULL | Oui |

Valeurs prévues : client, administrateur, technicien.

### 3.2 Table utilisateurs

Cette table centralise les informations des clients, administrateurs et techniciens.

| Donnée | Description | Type | Contraintes | Obligatoire |
|---|---|---|---|---|
| id | Identifiant utilisateur | INT UNSIGNED | PK, AUTO_INCREMENT | Oui |
| role_id | Rôle de l'utilisateur | INT UNSIGNED | FK, NOT NULL | Oui |
| nom | Nom de famille | VARCHAR(100) | NOT NULL | Oui |
| prenom | Prénom | VARCHAR(100) | NOT NULL | Oui |
| email | Adresse électronique | VARCHAR(255) | UNIQUE, NOT NULL | Oui |
| telephone | Numéro de téléphone | VARCHAR(20) | NULL | Non |
| mot_de_passe | Empreinte du mot de passe | VARCHAR(255) | NOT NULL | Oui |
| date_creation | Date de création du compte | DATETIME | DEFAULT CURRENT_TIMESTAMP | Oui |

Le mot de passe est enregistré sous forme hachée et jamais en clair.

### 3.3 Table prestations

Cette table contient les services proposés par TechCare.

| Donnée | Description | Type | Contraintes | Obligatoire |
|---|---|---|---|---|
| id | Identifiant de la prestation | INT UNSIGNED | PK, AUTO_INCREMENT | Oui |
| nom | Nom de la prestation | VARCHAR(150) | UNIQUE, NOT NULL | Oui |
| description | Description de la prestation | TEXT | NOT NULL | Oui |
| tarif | Prix de la prestation | DECIMAL(10,2) | NOT NULL, CHECK tarif >= 0 | Oui |
| actif | Disponibilité de la prestation | BOOLEAN | DEFAULT TRUE, NOT NULL | Oui |
| date_creation | Date de création | DATETIME | DEFAULT CURRENT_TIMESTAMP | Oui |

Le champ actif permet de désactiver une prestation sans supprimer les informations historiques.

### 3.4 Table statuts

Cette table définit les différents états d'une demande d'intervention.

| Donnée | Description | Type | Contraintes | Obligatoire |
|---|---|---|---|---|
| id | Identifiant du statut | INT UNSIGNED | PK, AUTO_INCREMENT | Oui |
| libelle | Nom du statut | VARCHAR(50) | UNIQUE, NOT NULL | Oui |

Valeurs prévues :

- Nouvelle demande.
- En attente de traitement.
- En cours d'intervention.
- Terminée.
- Annulée.

### 3.5 Table demandes

Cette table contient les demandes d'intervention effectuées par les clients.

| Donnée | Description | Type | Contraintes | Obligatoire |
|---|---|---|---|---|
| id | Identifiant de la demande | INT UNSIGNED | PK, AUTO_INCREMENT | Oui |
| reference | Référence unique de la demande | VARCHAR(30) | UNIQUE, NOT NULL | Oui |
| client_id | Identifiant du client | INT UNSIGNED | FK, NOT NULL | Oui |
| prestation_id | Identifiant de la prestation | INT UNSIGNED | FK, NOT NULL | Oui |
| statut_id | Identifiant du statut | INT UNSIGNED | FK, NOT NULL | Oui |
| description | Description du problème | TEXT | NOT NULL | Oui |
| tarif_applique | Tarif au moment de la demande | DECIMAL(10,2) | NOT NULL, CHECK tarif_applique >= 0 | Oui |
| date_creation | Date de dépôt de la demande | DATETIME | DEFAULT CURRENT_TIMESTAMP | Oui |
| date_modification | Date de dernière modification | DATETIME | DEFAULT CURRENT_TIMESTAMP, ON UPDATE CURRENT_TIMESTAMP | Oui |

La référence permet au client d'identifier facilement sa demande.

Le tarif appliqué est conservé afin de préserver l'historique, même lorsque le tarif de la prestation est modifié ultérieurement.

### 3.6 Table affectations

Cette table associe les techniciens aux demandes d'intervention.

| Donnée | Description | Type | Contraintes | Obligatoire |
|---|---|---|---|---|
| demande_id | Identifiant de la demande | INT UNSIGNED | PK composée, FK | Oui |
| technicien_id | Identifiant du technicien | INT UNSIGNED | PK composée, FK | Oui |
| date_affectation | Date d'affectation | DATETIME | DEFAULT CURRENT_TIMESTAMP | Oui |

La clé primaire composée de demande_id et technicien_id empêche l'affectation répétée du même technicien à une même demande.

## 4. Données documentaires – MongoDB

### 4.1 Collection notes_techniques

Cette collection contient les informations techniques complémentaires associées aux interventions.

| Donnée | Description | Type BSON | Contraintes | Obligatoire |
|---|---|---|---|---|
| _id | Identifiant de la note | ObjectId | Unique, automatique | Oui |
| demande_id | Identifiant de la demande MySQL | Int64 | Demande existante | Oui |
| auteur_id | Identifiant de l'auteur MySQL | Int64 | Utilisateur autorisé | Oui |
| categorie | Catégorie du problème | String | Non vide | Oui |
| titre | Titre de la note | String | Non vide | Oui |
| description | Description technique | String | Non vide | Oui |
| date_creation | Date de création | Date | Date BSON | Oui |
| date_modification | Date de modification | Date | Date BSON | Non |
| informations_complementaires | Informations techniques variables | Document | Structure flexible | Non |

Les informations complémentaires peuvent contenir, selon l'intervention :

- Le système d'exploitation.
- La marque de l'ordinateur.
- Le modèle du matériel.
- Le diagnostic effectué.
- Les composants concernés.
- Les logiciels détectés.
- Les solutions appliquées.

Les champs demande_id et auteur_id constituent des références logiques vers MySQL. Leur cohérence est contrôlée par l'application et non par des clés étrangères MongoDB.

## 5. Contraintes générales d'intégrité

- Chaque utilisateur possède un seul rôle.
- Chaque adresse électronique est unique.
- Chaque demande appartient à un seul client.
- Chaque demande concerne une seule prestation.
- Chaque demande possède un seul statut.
- Une prestation peut être associée à plusieurs demandes.
- Un technicien peut être affecté à plusieurs demandes.
- Une demande peut être affectée à plusieurs techniciens.
- Une demande peut posséder plusieurs notes techniques.
- Les tarifs doivent être positifs ou nuls.
- Les mots de passe doivent être hachés.
- Les rôles client et technicien doivent être vérifiés par la couche métier.
- Une prestation associée à une demande ne peut pas être supprimée physiquement.
- Une note technique doit être associée à une demande existante.

## 6. Conclusion

Le dictionnaire des données constitue la référence utilisée pour la réalisation des modèles conceptuel, logique et physique.

Il permet de définir les informations nécessaires, leurs contraintes et les règles d'intégrité avant la création des bases de données.

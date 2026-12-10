
# Mission 4 – Analyse et conception du système d'information avec Merise

## 1. Présentation

La conception du système d'information de TechCare repose sur la méthode Merise. Cette méthode permet de structurer les données, d'identifier les relations entre les entités et de définir les contraintes nécessaires à leur cohérence.

La modélisation est réalisée en trois étapes :

- Le modèle conceptuel de données (MCD).
- Le modèle logique de données (MLD).
- Le modèle physique de données (MPD).

Les données structurées sont destinées à MySQL, tandis que les notes techniques sont destinées à MongoDB.

## 2. Identification des entités

L'analyse des besoins fonctionnels a permis d'identifier cinq entités principales.

| Entité | Description | Identifiant |
|---|---|---|
| ROLE | Définit les profils et les droits des utilisateurs | id_role |
| UTILISATEUR | Représente les clients, administrateurs et techniciens | id_utilisateur |
| PRESTATION | Représente les services proposés par TechCare | id_prestation |
| DEMANDE | Représente une demande d'intervention | id_demande |
| STATUT | Représente l'état d'une demande | id_statut |

L'association ETRE AFFECTE permet de représenter les affectations des techniciens aux demandes d'intervention.

Les notes techniques font l'objet d'une modélisation documentaire distincte dans MongoDB.

## 3. Dictionnaire des données

Le dictionnaire des données recense les attributs nécessaires au fonctionnement de l'application.

Pour chaque donnée, il précise :

- Le nom de l'attribut.
- Sa description.
- Son type.
- Ses contraintes.
- Son caractère obligatoire ou facultatif.

Le dictionnaire complet est disponible dans le document suivant :

[Dictionnaire des données de TechCare](dictionnaire-donnees.md)

## 4. Règles de gestion

| Référence | Règle de gestion |
|---|---|
| RG-M01 | Chaque utilisateur possède un seul rôle. |
| RG-M02 | Un rôle peut être associé à plusieurs utilisateurs. |
| RG-M03 | Chaque utilisateur possède une adresse électronique unique. |
| RG-M04 | Seul un utilisateur ayant le rôle client peut effectuer une demande. |
| RG-M05 | Un client peut effectuer plusieurs demandes. |
| RG-M06 | Chaque demande appartient à un seul client. |
| RG-M07 | Chaque demande concerne une seule prestation. |
| RG-M08 | Une prestation peut être associée à plusieurs demandes. |
| RG-M09 | Chaque demande possède un seul statut. |
| RG-M10 | Un statut peut être associé à plusieurs demandes. |
| RG-M11 | Une nouvelle demande reçoit le statut Nouvelle demande. |
| RG-M12 | Un technicien peut être affecté à plusieurs demandes. |
| RG-M13 | Une demande peut être affectée à plusieurs techniciens. |
| RG-M14 | Un technicien ne peut pas être affecté deux fois à la même demande. |
| RG-M15 | L'administrateur est responsable de l'affectation des techniciens. |
| RG-M16 | Une prestation utilisée par une demande ne peut pas être supprimée physiquement. |
| RG-M17 | Le tarif d'une prestation doit être positif ou nul. |
| RG-M18 | Le tarif appliqué lors du dépôt est conservé dans la demande. |
| RG-M19 | Une demande peut posséder plusieurs notes techniques. |
| RG-M20 | Chaque note technique possède un auteur et une date de création. |
| RG-M21 | Une note technique doit être associée à une demande existante. |
| RG-M22 | Chaque demande possède une référence unique. |
| RG-M23 | Les mots de passe sont conservés sous forme hachée. |
| RG-M24 | Seul un technicien affecté à une demande peut y ajouter des notes techniques. |
| RG-M25 | Un technicien peut modifier ou supprimer ses propres notes sur les demandes auxquelles il est affecté. |
| RG-M26 | L'administrateur peut consulter et rechercher les notes techniques. |
| RG-M27 | Le numéro de téléphone est obligatoire pour un client et facultatif pour les autres profils. |

## 5. Modèle conceptuel de données (MCD)

### 5.1 Présentation

Le modèle conceptuel de données représente les entités, leurs propriétés et les associations qui existent entre elles.

Il décrit les besoins métier indépendamment des technologies utilisées pour le stockage des données.

### 5.2 Diagramme

![Modèle conceptuel de données de TechCare](diagrammes/mcd.png)

*Figure 1 – Modèle conceptuel de données de TechCare.*

### 5.3 Relations et cardinalités

| Entité A | Cardinalité A | Association | Cardinalité B | Entité B |
|---|---|---|---|---|
| ROLE | 0,N | POSSEDER | 1,1 | UTILISATEUR |
| UTILISATEUR | 0,N | EFFECTUER | 1,1 | DEMANDE |
| PRESTATION | 0,N | CONCERNER | 1,1 | DEMANDE |
| STATUT | 0,N | CARACTERISER | 1,1 | DEMANDE |
| UTILISATEUR | 0,N | ETRE AFFECTE | 0,N | DEMANDE |

### 5.4 Justification des cardinalités

#### Relation entre ROLE et UTILISATEUR

Un rôle peut être associé à zéro, un ou plusieurs utilisateurs. Chaque utilisateur possède obligatoirement un seul rôle.

#### Relation entre UTILISATEUR et DEMANDE

Un utilisateur ayant le rôle client peut effectuer zéro, une ou plusieurs demandes. Chaque demande appartient obligatoirement à un seul client.

#### Relation entre PRESTATION et DEMANDE

Une prestation peut être proposée sans avoir encore été sélectionnée. Elle peut également être associée à plusieurs demandes. Chaque demande concerne obligatoirement une seule prestation.

#### Relation entre STATUT et DEMANDE

Un statut peut être utilisé par zéro, une ou plusieurs demandes. Chaque demande possède obligatoirement un seul statut.

#### Relation d'affectation

Un utilisateur ayant le rôle technicien peut être affecté à zéro, une ou plusieurs demandes. Une demande peut être en attente d'affectation ou être prise en charge par plusieurs techniciens.

L'association contient également la date d'affectation.

Les restrictions relatives aux rôles client et technicien sont contrôlées par la couche métier.

## 6. Modèle logique de données (MLD)

### 6.1 Présentation

Le modèle logique de données traduit les entités et les associations du MCD en relations.

Les identifiants deviennent des clés primaires et les associations sont représentées par des clés étrangères ou des tables intermédiaires.

### 6.2 Diagramme

![Modèle logique de données de TechCare](diagrammes/mld.png)

*Figure 2 – Modèle logique de données de TechCare.*

### 6.3 Représentation textuelle

- ROLES (id, libelle)
- UTILISATEURS (id, #role_id, nom, prenom, email, telephone, mot_de_passe, date_creation)
- PRESTATIONS (id, nom, description, tarif, actif, date_creation)
- STATUTS (id, libelle)
- DEMANDES (id, reference, #client_id, #prestation_id, #statut_id, description, tarif_applique, date_creation, date_modification)
- AFFECTATIONS (#demande_id, #technicien_id, date_affectation)

Le symbole # désigne une clé étrangère.

La clé primaire de chacune des cinq premières tables est id.

La clé primaire de la table AFFECTATIONS est composée des attributs demande_id et technicien_id.

### 6.4 Passage du MCD au MLD

Les associations de type un-à-plusieurs sont représentées par une clé étrangère dans la table située du côté plusieurs.

L'association ETRE AFFECTE, de type plusieurs-à-plusieurs, donne naissance à la table intermédiaire AFFECTATIONS.

Cette table permet de représenter plusieurs affectations sans dupliquer les informations des utilisateurs et des demandes.

Le modèle logique obtenu comporte six tables relationnelles.

## 7. Modèle physique de données (MPD)

### 7.1 Présentation

Le modèle physique de données adapte le modèle logique aux caractéristiques techniques de MySQL.

Il précise les types de données, les clés primaires, les clés étrangères, les contraintes d'unicité, les valeurs par défaut et les index.

### 7.2 Diagramme

![Modèle physique de données de TechCare](diagrammes/mpd.png)

*Figure 3 – Modèle physique de données de TechCare.*

### 7.3 Choix techniques

| Élément | Choix | Justification |
|---|---|---|
| SGBD relationnel | MySQL 8.4 | Gestion des données structurées et des relations |
| Moteur de stockage | InnoDB | Transactions et intégrité référentielle |
| Encodage | utf8mb4 | Prise en charge des caractères Unicode |
| Identifiants | INT UNSIGNED | Identifiants numériques non négatifs |
| Génération des identifiants | AUTO_INCREMENT | Génération automatique |
| Chaînes de caractères | VARCHAR | Stockage des données textuelles courtes |
| Descriptions | TEXT | Stockage des descriptions détaillées |
| Tarifs | DECIMAL(10,2) | Précision des montants financiers |
| Dates | DATETIME | Conservation des dates et heures |
| Disponibilité | BOOLEAN | Identification des prestations actives |

## 8. Contraintes d'intégrité

### 8.1 Clés primaires

Les clés primaires permettent d'identifier chaque enregistrement de manière unique.

La table affectations possède une clé primaire composée afin d'empêcher la duplication d'une affectation entre une demande et un technicien.

### 8.2 Clés étrangères

| Table | Clé étrangère | Table référencée | Champ référencé |
|---|---|---|---|
| utilisateurs | role_id | roles | id |
| demandes | client_id | utilisateurs | id |
| demandes | prestation_id | prestations | id |
| demandes | statut_id | statuts | id |
| affectations | demande_id | demandes | id |
| affectations | technicien_id | utilisateurs | id |

Ces six clés étrangères assurent l'intégrité référentielle entre les tables.

### 8.3 Comportements des clés étrangères

Toutes les clés étrangères sont définies avec les comportements suivants :

- ON DELETE RESTRICT.
- ON UPDATE RESTRICT.

Le comportement ON DELETE RESTRICT empêche la suppression d'un enregistrement encore référencé par une autre table.

Le comportement ON UPDATE RESTRICT empêche la modification d'un identifiant encore référencé.

Ces choix permettent de préserver les relations et l'historique des interventions.

### 8.4 Autres contraintes

- UNIQUE : empêche les doublons sur les emails, références et autres données uniques.
- NOT NULL : impose la présence d'une valeur obligatoire.
- CHECK : vérifie notamment que les tarifs sont positifs ou nuls.
- DEFAULT : attribue une valeur par défaut.
- AUTO_INCREMENT : génère automatiquement les identifiants concernés.

Les règles métier qui ne sont pas directement garanties par ces contraintes sont contrôlées par les services PHP.

## 9. Indexation des données

Des index sont prévus sur les colonnes utilisées pour les relations, les recherches et les filtres.

| Table | Colonne indexée | Utilisation |
|---|---|---|
| utilisateurs | role_id | Recherche des utilisateurs par rôle |
| demandes | client_id | Consultation de l'historique client |
| demandes | prestation_id | Recherche des demandes par prestation |
| demandes | statut_id | Filtrage des demandes par statut |
| demandes | date_creation | Recherche et tri chronologique |
| affectations | technicien_id | Consultation des interventions affectées |

Les clés primaires et les contraintes UNIQUE disposent également d'index.

L'indexation facilite la recherche des données. Elle doit toutefois rester adaptée aux besoins afin de limiter le coût des opérations d'écriture.

## 10. Normalisation de la base de données

### 10.1 Première forme normale (1FN)

Les attributs relationnels contiennent des valeurs individuelles et ne comportent pas de groupes répétitifs.

Chaque enregistrement est identifié par une clé primaire.

### 10.2 Deuxième forme normale (2FN)

Les attributs non identifiants dépendent de la totalité de la clé primaire.

Dans la table affectations, la date d'affectation dépend de l'association entre une demande et un technicien.

### 10.3 Troisième forme normale (3FN)

Les attributs non identifiants ne dépendent pas indirectement de la clé primaire par l'intermédiaire d'un autre attribut non identifiant.

Les rôles, prestations et statuts sont séparés dans des tables spécifiques afin de limiter la redondance des données.

Le tarif_applique est conservé dans la demande pour représenter le prix historique au moment du dépôt. Il ne correspond pas nécessairement au tarif actuel de la prestation.

## 11. Modélisation documentaire MongoDB

### 11.1 Présentation

MongoDB est destiné au stockage des notes techniques associées aux interventions.

Contrairement aux données relationnelles, certaines informations techniques peuvent varier selon le type de problème rencontré.

Une collection documentaire permet de conserver ces informations dans une structure flexible.

### 11.2 Structure de la collection

Nom de la base : techcare

Nom de la collection : notes_techniques

| Champ | Type BSON | Description |
|---|---|---|
| _id | ObjectId | Identifiant unique de la note |
| demande_id | Int64 | Référence vers une demande MySQL |
| auteur_id | Int64 | Référence vers un utilisateur MySQL |
| categorie | String | Catégorie du problème |
| titre | String | Titre de la note |
| description | String | Description technique |
| date_creation | Date | Date de création |
| date_modification | Date | Date de dernière modification |
| informations_complementaires | Document | Informations techniques variables |

### 11.3 Exemple de document

Exemple fictif au format JSON étendu MongoDB :

```json
{
  "_id": {
    "$oid": "67582c0a1234567890abcdef"
  },
  "demande_id": {
    "$numberLong": "15"
  },
  "auteur_id": {
    "$numberLong": "4"
  },
  "categorie": "Diagnostic materiel",
  "titre": "Ordinateur lent au demarrage",
  "description": "Diagnostic du disque et des programmes de demarrage.",
  "date_creation": {
    "$date": "2026-12-10T10:30:00Z"
  },
  "informations_complementaires": {
    "systeme_exploitation": "Windows 11",
    "marque": "Dell",
    "memoire_ram": "8 Go",
    "type_stockage": "SSD",
    "solution": "Optimisation des programmes de demarrage"
  }
}
```

### 11.4 Relations entre MySQL et MongoDB

Les champs demande_id et auteur_id permettent d'associer une note technique à une demande et à son auteur.

Ces références ne constituent pas des clés étrangères physiques entre les deux bases.

Avant la création d'une note, la couche métier doit vérifier :

- L'existence de la demande dans MySQL.
- L'existence de l'utilisateur.
- Le rôle du technicien.
- Son affectation à la demande.
- La validité des données transmises.

La suppression des demandes et des comptes liés aux notes doit également être contrôlée par l'application afin d'éviter les références orphelines.

### 11.5 Index MongoDB

Les index suivants sont prévus :

- demande_id : recherche des notes d'une intervention.
- auteur_id : recherche des notes d'un technicien.
- categorie : filtrage des notes par catégorie.
- date_creation : tri chronologique des notes.

## 12. Justification des choix de conception

### 12.1 Centralisation des utilisateurs

Les clients, administrateurs et techniciens sont regroupés dans une table utilisateurs.

Cette organisation évite la duplication des informations communes et facilite la mise en place d'un système d'authentification centralisé.

### 12.2 Séparation des rôles et des statuts

Les rôles et les statuts sont enregistrés dans des tables indépendantes.

Cette séparation améliore la cohérence des valeurs et facilite leur gestion.

### 12.3 Conservation de l'historique

Le tarif appliqué lors de la création d'une demande est enregistré indépendamment du tarif actuel de la prestation.

La désactivation d'une prestation permet également de préserver les demandes existantes sans proposer cette prestation aux nouveaux clients.

### 12.4 Gestion des affectations

La table affectations permet d'associer plusieurs techniciens à une demande.

Cette organisation facilite la répartition des interventions et le contrôle des autorisations d'accès aux notes techniques.

### 12.5 Utilisation complémentaire de MySQL et MongoDB

MySQL est utilisé pour les données structurées nécessitant des relations, des contraintes et une intégrité référentielle.

MongoDB est utilisé pour les notes techniques dont les informations complémentaires peuvent varier selon les interventions.

Les deux systèmes répondent ainsi à des besoins différents et complémentaires.

## 13. Conclusion

La modélisation réalisée avec Merise permet de définir une structure cohérente pour le système d'information de TechCare.

Le modèle relationnel comporte six tables, complétées par une collection documentaire MongoDB.

Les modèles conceptuel, logique et physique constituent la référence pour la création des bases de données, le développement des composants d'accès aux données et l'application des règles de gestion.

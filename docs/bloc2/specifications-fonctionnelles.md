
# TechCare – Spécifications fonctionnelles

**Candidat :** Cédric Junior ABOGHE NGUEMA  
**Formation :** Concepteur Développeur d'Applications (CDA)  
**Évaluation :** Bloc 2 – Concevoir et développer une application sécurisée organisée en couches  
**Année :** 2026

## 1. Présentation du projet

TechCare est une entreprise spécialisée dans l'assistance, la réparation et la maintenance informatique auprès des particuliers et des petites entreprises.

Actuellement, les informations relatives aux clients, aux prestations et aux interventions sont réparties entre différents fichiers et outils. Cette organisation entraîne des difficultés de suivi, de centralisation et d'exploitation des données.

Le projet consiste à faire évoluer l'application frontend réalisée dans le cadre du Bloc 1 vers une application web dynamique, sécurisée et organisée en couches.

## 2. Objectifs de l'application

L'application doit permettre de :

- Centraliser les informations relatives aux clients.
- Faciliter les demandes d'intervention.
- Assurer le suivi des interventions.
- Gérer les prestations et leurs tarifs.
- Permettre aux administrateurs de superviser les activités.
- Centraliser les informations techniques des interventions.
- Garantir la confidentialité et l'intégrité des données.
- Faciliter la maintenance et l'évolution de l'application.

## 3. Identification des acteurs

### 3.1 Visiteur

Le visiteur est un utilisateur non authentifié. Il peut consulter la présentation de l'entreprise, découvrir les prestations, consulter les tarifs, créer un compte et accéder à la page de connexion.

### 3.2 Client

Le client est un utilisateur disposant d'un compte personnel. Il peut se connecter, consulter les prestations, effectuer des demandes d'intervention et suivre leur évolution.

Il peut uniquement accéder aux informations et aux demandes qui lui appartiennent.

### 3.3 Administrateur

L'administrateur dispose d'un espace sécurisé permettant de consulter les clients, de gérer les demandes d'intervention, de modifier leurs statuts et de gérer les prestations.

Il peut également consulter les notes techniques associées aux interventions.

### 3.4 Technicien

Le technicien intervient dans le traitement technique des demandes. Il peut ajouter et consulter les notes techniques associées aux interventions auxquelles il est autorisé à accéder.

Dans cette première version, les fonctionnalités techniques seront intégrées à l'espace de gestion interne avec des autorisations adaptées.

## 4. Besoins fonctionnels

### 4.1 Espace visiteur

- Consulter la présentation de TechCare.
- Consulter les prestations et leurs tarifs.
- Créer un compte client.
- Accéder à la page de connexion.

### 4.2 Espace client

- Se connecter et se déconnecter.
- Accéder à un tableau de bord personnel.
- Consulter le catalogue des prestations.
- Sélectionner une prestation.
- Effectuer une demande d'intervention.
- Consulter l'historique de ses demandes.
- Consulter le statut de ses interventions.
- Consulter les détails de chaque demande.

### 4.3 Espace administrateur

- Se connecter et se déconnecter.
- Accéder à un tableau de bord administratif.
- Consulter les clients enregistrés.
- Consulter l'ensemble des demandes.
- Rechercher une intervention.
- Filtrer les demandes par statut.
- Consulter le détail d'une intervention.
- Modifier le statut d'une intervention.
- Ajouter une prestation.
- Modifier une prestation.
- Supprimer une prestation lorsque cela est autorisé.
- Consulter les notes techniques.

### 4.4 Gestion des notes techniques

- Ajouter une note technique.
- Consulter les notes d'une intervention.
- Rechercher des notes selon différents critères.
- Modifier une note technique.
- Supprimer une note technique selon les autorisations.

Les notes techniques seront stockées dans MongoDB.

## 5. Règles de gestion

| Référence | Règle de gestion |
|---|---|
| RG01 | Chaque utilisateur possède un identifiant unique. |
| RG02 | Chaque adresse électronique doit être unique. |
| RG03 | Un client doit être authentifié pour effectuer une demande. |
| RG04 | Un client peut effectuer plusieurs demandes d'intervention. |
| RG05 | Une demande appartient à un seul client. |
| RG06 | Une demande concerne une seule prestation. |
| RG07 | Une prestation peut être associée à plusieurs demandes. |
| RG08 | Une demande possède un seul statut à un instant donné. |
| RG09 | Toute nouvelle demande reçoit automatiquement le statut Nouvelle demande. |
| RG10 | Un client ne peut consulter que ses propres demandes. |
| RG11 | Seul un administrateur autorisé peut modifier le statut d'une demande. |
| RG12 | Seul un administrateur autorisé peut gérer les prestations. |
| RG13 | Une prestation associée à une demande ne peut pas être supprimée physiquement. |
| RG14 | Le tarif d'une prestation doit être positif ou nul. |
| RG15 | Les mots de passe doivent être hachés avant leur stockage. |
| RG16 | Une intervention peut posséder plusieurs notes techniques. |
| RG17 | Chaque note technique doit être associée à une intervention existante. |
| RG18 | Chaque note technique doit identifier son auteur et sa date de création. |
| RG19 | Les opérations sensibles doivent faire l'objet d'un contrôle des autorisations côté serveur. |
| RG20 | Les données saisies doivent être validées avant leur enregistrement. |

## 6. Statuts des interventions

Les statuts disponibles sont :

- Nouvelle demande.
- En attente de traitement.
- En cours d'intervention.
- Terminée.
- Annulée.

La modification des statuts est réservée aux administrateurs autorisés.

## 7. Identification des données nécessaires

| Entité | Principales données |
|---|---|
| Client | Identifiant, nom, prénom, email, téléphone, mot de passe haché, date de création |
| Administrateur | Identifiant, nom, prénom, email, mot de passe haché |
| Technicien | Identifiant, nom, prénom, email, mot de passe haché |
| Prestation | Identifiant, nom, description, tarif |
| Demande | Identifiant, client, prestation, description, date de création, statut |
| Statut | Identifiant, libellé |
| Note technique | Identifiant, intervention, catégorie, titre, description, auteur, date, informations complémentaires |

Les clients, administrateurs, techniciens, prestations, demandes et statuts seront gérés dans MySQL.

Les notes techniques et leurs informations complémentaires variables seront stockées dans MongoDB.

## 8. Contraintes techniques

| Technologie | Utilisation |
|---|---|
| HTML5 | Structure des interfaces |
| CSS3 | Présentation et responsive design |
| JavaScript | Interactions côté navigateur |
| PHP | Traitements côté serveur |
| Apache | Serveur web |
| PDO | Communication entre PHP et MySQL |
| MySQL | Stockage des données relationnelles |
| MongoDB | Stockage des notes techniques |
| Composer | Gestion des dépendances PHP |
| Docker | Conteneurisation des services |
| Docker Compose | Organisation de l'environnement |
| Figma | Conception des interfaces |
| UML | Modélisation des interactions |
| Merise | Modélisation des données |
| Git et GitHub | Gestion du code source |

## 9. Contraintes de sécurité

L'application devra respecter les mesures suivantes :

- Hachage sécurisé des mots de passe.
- Authentification et gestion des sessions.
- Contrôle des rôles et des autorisations.
- Protection des pages privées.
- Validation des données côté serveur.
- Utilisation de requêtes SQL préparées.
- Protection contre les injections SQL.
- Échappement des données affichées.
- Protection contre les attaques CSRF.
- Protection des informations de connexion aux bases de données.
- Respect de la confidentialité des données personnelles.

## 10. Contraintes d'architecture

L'application sera organisée en quatre couches :

1. Couche présentation.
2. Couche contrôleur.
3. Couche métier.
4. Couche accès aux données.

Cette séparation permettra de répartir les responsabilités, de faciliter la maintenance du code et de favoriser l'évolution de l'application.

## 11. Besoins non fonctionnels

- Ergonomie et simplicité d'utilisation.
- Adaptation aux différents supports de consultation.
- Maintenabilité du code source.
- Cohérence et intégrité des données.
- Sécurité des traitements.
- Évolutivité de l'application.
- Traçabilité des modifications du code source.
- Documentation technique de l'installation et du fonctionnement.

## 12. Périmètre du projet

Cette version couvre la gestion des comptes, des prestations, des demandes d'intervention, des statuts et des notes techniques.

Le paiement en ligne, la facturation, les notifications automatiques et la planification avancée des interventions ne font pas partie du périmètre initial.

Ces fonctionnalités pourront être envisagées dans une version ultérieure.


## 13. Diagramme UML de cas d'utilisation

Le diagramme de cas d'utilisation représente les interactions entre les différents acteurs et les fonctionnalités de l'application TechCare.

Il permet de visualiser le périmètre fonctionnel du système, la répartition des responsabilités et les droits associés à chaque acteur.

![Diagramme UML de cas d'utilisation de TechCare](diagrammes/cas-utilisation.png)

Les fonctionnalités techniques sont intégrées à l'espace de gestion interne. Le technicien peut consulter les interventions autorisées, ajouter des notes techniques et modifier ou supprimer ses propres notes. L'administrateur peut consulter et rechercher les notes techniques.

Ces autorisations seront contrôlées côté serveur.

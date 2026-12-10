
# Mission 5 – Création et exploitation de la base de données MySQL

## 1. Présentation

La base de données relationnelle TechCare permet de centraliser les informations relatives aux utilisateurs, aux prestations, aux demandes d'intervention, aux statuts et aux affectations des techniciens.

Elle a été réalisée à partir des modèles MCD, MLD et MPD définis lors de la mission 4.

## 2. Environnement technique

| Outil | Utilisation |
|---|---|
| MySQL 8.4.13 | Système de gestion de base de données relationnelle |
| Docker | Exécution de MySQL dans un conteneur isolé |
| Docker Compose | Configuration et orchestration des services |
| phpMyAdmin | Administration graphique de la base de données |
| Visual Studio Code | Rédaction des scripts SQL |
| PowerShell | Exécution des commandes et vérifications |
| Git et GitHub | Versionnement et conservation des scripts |

La base de données est nommée `techcare`. MySQL utilise le port 3306 dans le conteneur et le port 3308 sur la machine locale.

Les tables utilisent le moteur InnoDB et l'encodage utf8mb4.

## 3. Organisation des scripts SQL

| Fichier | Responsabilité |
|---|---|
| schema.sql | Création de la base, des tables, des contraintes et des index |
| seed.sql | Insertion des données de démonstration |
| queries.sql | Exécution des dix requêtes SQL demandées |
| tests-integrite.sql | Conservation des scénarios de tests d'intégrité et de transactions |

Cette séparation facilite la maintenance, la reproduction de l'environnement et la vérification des traitements.

## 4. Structure de la base de données

La base relationnelle est composée de six tables.

| Table | Responsabilité | Nombre d'enregistrements |
|---|---|---:|
| roles | Gestion des rôles utilisateurs | 3 |
| utilisateurs | Gestion des clients, administrateurs et techniciens | 10 |
| prestations | Catalogue des services et des tarifs | 4 |
| statuts | Gestion des états des demandes | 5 |
| demandes | Enregistrement des demandes d'intervention | 10 |
| affectations | Association des techniciens aux demandes | 7 |
| Total | | 39 |

Les relations entre les tables sont assurées par six clés étrangères.

La table affectations possède une clé primaire composée permettant d'éviter l'affectation répétée d'un même technicien à une même demande.

![Structure de la base MySQL](captures/01-structure-base-mysql.png)

*Figure 1 – Structure de la base de données TechCare dans phpMyAdmin.*

## 5. Données de démonstration

Le script seed.sql permet d'initialiser la base avec des données fictives nécessaires aux tests.

### Répartition des utilisateurs

| Rôle | Nombre |
|---|---:|
| Client | 5 |
| Administrateur | 2 |
| Technicien | 3 |
| Total | 10 |

### Catalogue des prestations

| Prestation | Tarif |
|---|---:|
| Diagnostic | 29,00 € |
| Réparation ordinateur | 69,00 € |
| Suppression de logiciels indésirables | 49,00 € |
| Installation et configuration | 59,00 € |

### Répartition des demandes par statut

| Statut | Nombre |
|---|---:|
| Nouvelle demande | 3 |
| En attente de traitement | 2 |
| En cours d'intervention | 2 |
| Terminée | 2 |
| Annulée | 1 |
| Total | 10 |

## 6. Exploitation de la base de données

Les dix requêtes SQL demandées ont été réalisées dans le fichier queries.sql.

| N° | Objectif | Instructions principales | Résultat |
|---|---|---|---|
| 1 | Afficher tous les clients | SELECT, JOIN, WHERE, ORDER BY | 5 clients |
| 2 | Afficher toutes les prestations | SELECT, ORDER BY | 4 prestations |
| 3 | Afficher toutes les demandes | SELECT, ORDER BY | 10 demandes |
| 4 | Afficher les demandes d'un client | SELECT, JOIN, WHERE | 2 demandes |
| 5 | Afficher les demandes avec les clients et les prestations | INNER JOIN | 10 résultats |
| 6 | Compter les demandes par statut | COUNT, LEFT JOIN, GROUP BY | 5 statuts |
| 7 | Modifier le statut d'une demande | UPDATE, WHERE | Réussi |
| 8 | Ajouter une prestation | INSERT INTO | Réussi |
| 9 | Modifier le tarif d'une prestation | UPDATE, WHERE | Réussi |
| 10 | Supprimer une prestation non référencée | DELETE, WHERE, NOT EXISTS | Réussi |

Les jointures permettent de récupérer les informations provenant de plusieurs tables sans dupliquer inutilement les données.

Les fonctions d'agrégation permettent notamment de produire des statistiques destinées au tableau de bord administratif.

Les dix opérations ont été exécutées avec succès.

## 7. Contraintes d'intégrité

Plusieurs contraintes ont été définies afin de garantir la cohérence des données.

| Contrainte | Utilisation |
|---|---|
| PRIMARY KEY | Identification unique des enregistrements |
| FOREIGN KEY | Maintien des relations entre les tables |
| UNIQUE | Prévention des doublons |
| NOT NULL | Présence obligatoire de certaines informations |
| CHECK | Vérification des règles portant sur les valeurs |
| DEFAULT | Attribution automatique de valeurs initiales |
| ON DELETE RESTRICT | Protection des données référencées |
| ON UPDATE RESTRICT | Protection des identifiants référencés |

Les tarifs utilisent le type DECIMAL(10,2) afin de conserver une précision adaptée aux montants financiers.

Des contraintes CHECK empêchent l'enregistrement de tarifs négatifs.

## 8. Gestion des transactions

Les transactions permettent de regrouper plusieurs opérations SQL et de contrôler leur validation.

Trois instructions principales ont été utilisées :

- START TRANSACTION : démarrage d'une transaction.
- COMMIT : validation définitive des modifications.
- ROLLBACK : annulation des modifications non validées.

Le script seed.sql utilise une transaction pour regrouper les insertions des données de démonstration.

Le script queries.sql utilise également une transaction afin de tester les opérations de modification, d'insertion et de suppression sans altérer durablement les données initiales.

### Test de ROLLBACK

Une demande a été modifiée et une prestation temporaire a été ajoutée, modifiée puis supprimée.

Après ROLLBACK, le statut initial de la demande a été restauré.

La base contenait toujours quatre prestations et dix demandes.

### Test de COMMIT

Une prestation temporaire a été ajoutée au tarif de 25 euros.

Après COMMIT, la prestation était présente dans la base, portant le nombre total de prestations à cinq.

Une seconde transaction a permis de supprimer cette prestation temporaire et de retrouver les données initiales.

![Validation des transactions](captures/03-transactions-mysql.png)

*Figure 3 – Validation d'une transaction SQL avec COMMIT et vérification des données initiales après nettoyage.*

## 9. Tests des contraintes d'intégrité

Six tests ont été réalisés afin de vérifier le comportement de MySQL face à des opérations incohérentes.

| Test | Opération effectuée | Erreur obtenue | Résultat |
|---|---|---|---|
| T01 | Insertion d'une clé primaire existante | ERROR 1062 | Réussi |
| T02 | Insertion d'une valeur unique existante | ERROR 1062 | Réussi |
| T03 | Insertion d'une valeur NULL interdite | ERROR 1048 | Réussi |
| T04 | Insertion d'un tarif négatif | ERROR 3819 | Réussi |
| T05 | Référence vers un utilisateur inexistant | ERROR 1452 | Réussi |
| T06 | Suppression d'une prestation référencée | ERROR 1451 | Réussi |

Les six opérations invalides ont été rejetées par MySQL conformément aux résultats attendus.

![Tests des contraintes d'intégrité](captures/02-tests-integrite-mysql.png)

*Figure 2 – Vérification des contraintes d'intégrité et de l'intégrité référentielle.*

## 10. Sécurité de la base de données

Plusieurs mesures ont été mises en place :

- Utilisation d'un compte MySQL dédié à l'application.
- Séparation du compte applicatif et du compte root.
- Configuration des identifiants dans un fichier .env.
- Exclusion du fichier .env du dépôt Git.
- Mise à disposition d'un fichier .env.example sans identifiants réels.
- Restriction des ports publiés à la machine locale.
- Stockage de mots de passe de démonstration sous forme de hachages bcrypt.
- Protection de la cohérence des données par les contraintes SQL.

Les requêtes préparées avec PDO et les contrôles d'accès applicatifs seront mis en œuvre lors des missions suivantes.

## 11. Optimisation des accès aux données

Des index ont été définis sur les colonnes utilisées pour les relations, les recherches et les opérations de filtrage.

Ils concernent notamment les rôles, les clients, les prestations, les statuts, les dates de création des demandes et les affectations des techniciens.

Ces index permettent de faciliter les recherches et les jointures lorsque le volume de données augmente.

## 12. Bilan des vérifications

| Vérification | Résultat |
|---|---|
| Création des six tables | Réussie |
| Insertion des données initiales | Réussie |
| Dix requêtes SQL | 10/10 |
| Tests des contraintes d'intégrité | 6/6 |
| Transaction COMMIT | Réussie |
| Transaction ROLLBACK | Réussie |
| Conservation des données initiales | Vérifiée |

Les tests ont été réalisés dans l'environnement local de développement.

Le fichier tests-integrite.sql conserve les scénarios exécutés manuellement et propose également un scénario isolé de ROLLBACK. Ce fichier n'a pas encore été exécuté intégralement sous cette forme.

## 13. Conclusion

La réalisation de la base de données MySQL a permis de mettre en application les modèles de conception définis précédemment.

Les requêtes SQL, les contraintes d'intégrité, les relations et les transactions ont été vérifiées dans un environnement Docker.

La base de données constitue désormais le support relationnel nécessaire au développement des composants d'accès aux données et des fonctionnalités de l'application TechCare avec PHP et PDO.

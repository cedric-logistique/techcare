# Mission 1 - Plan de tests TechCare

## 1. Objectif

La stratégie de tests vise à vérifier la fiabilité, la sécurité et la compatibilité de l'application TechCare avant son déploiement.

Les scripts et résultats du bloc 2 sont réutilisés afin d'éviter la duplication du travail.

## 2. Environnement technique

| Outil | Version |
|---|---|
| Système hôte | Windows |
| Git | 2.56.0.windows.4 |
| Docker | 29.9.3 |
| Docker Compose | 5.7.0 |
| PHP | 8.3.37 |
| Composer | 2.11.3 |
| MySQL | 8.4 |
| MongoDB | 8.0 |
| phpMyAdmin | 5.2 |

## 3. Types de tests

- Tests unitaires : vérifier isolément une fonction ou une règle métier.
- Tests d'intégration : vérifier les échanges entre PHP, MySQL et MongoDB.
- Tests fonctionnels : vérifier les fonctionnalités attendues par les utilisateurs.
- Tests de sécurité : vérifier les protections et les autorisations.
- Tests de compatibilité : vérifier le fonctionnement dans l'environnement cible.

## 4. Composants à vérifier

- Authentification et gestion des sessions.
- Gestion des comptes et des autorisations.
- Gestion des demandes et des statuts.
- Gestion des prestations.
- Affectation des techniciens.
- Accès aux données MySQL.
- Gestion des notes MongoDB.
- Configuration Docker et dépendances PHP.

## 5. Plan de tests

| ID | Objectif | Conditions nécessaires | Étapes | Résultat attendu | Résultat obtenu | Statut |
|---|---|---|---|---|---|---|
| TU01 | Vérifier la validation des prestations | PHP disponible | Exécuter test-unitaires.php | Données valides acceptées | 3/3 vérifications réussies | Réussi |
| TU02 | Vérifier le rejet de données invalides | PHP disponible | Exécuter test-unitaires.php | Données invalides refusées | 5/5 vérifications réussies | Réussi |
| TI01 | Connexion MySQL | MySQL démarré | Exécuter test-connexion.php | Connexion réussie | Connexion MySQL revalidee en environnement de test | Réussi |
| TI02 | Accès aux données MySQL | Base initialisée | Exécuter test-repositories.php | Opérations correctes | 29/29 verifications reussies | Réussi |
| TI03 | Connexion MongoDB | MongoDB démarré | Exécuter test-connexion-mongodb.php | Connexion réussie | Connexion MongoDB revalidee | Réussi |
| TI04 | Lecture MongoDB | Collection initialisée | Exécuter test-lecture-mongodb.php | Notes accessibles | 22/22 verifications reussies | Réussi |
| TI05 | CRUD MongoDB | Collection accessible | Exécuter test-notes-repository.php | CRUD fonctionnel | 25/25 verifications reussies | Réussi |
| TI06 | Règles métier des notes | MySQL et MongoDB disponibles | Exécuter test-notes-service.php | Règles respectées | 36/36 verifications reussies | Réussi |
| TI07 | Affectations | Techniciens et demandes existants | Exécuter test-affectations.php | Affectations accessibles | 3 techniciens et affectations conformes | Réussi |
| TF01 | Inscription client | Application démarrée | Envoyer le formulaire | Compte créé | HTTP 303 au bloc 2 | Réussi |
| TF02 | Connexion valide | Compte existant | Envoyer les bons identifiants | Session ouverte | HTTP 303 pour les trois roles | Réussi |
| TF03 | Connexion incorrecte | Compte existant | Envoyer un mauvais mot de passe | Connexion refusée | HTTP 422 | Réussi |
| TF04 | Création de demande | Client connecté | Envoyer une demande valide | Demande enregistrée | HTTP 303 au bloc 2 | Réussi |
| TF05 | Historique client | Demande existante | Consulter les demandes | Historique accessible | HTTP 200 | Réussi |
| TF06 | Modification du statut | Administrateur connecté | Modifier un statut | Statut enregistré | Modification confirmée au bloc 2 | Réussi |
| TF07 | Gestion des prestations | Administrateur connecté | Ajouter, modifier et supprimer | CRUD fonctionnel | CRUD confirmé au bloc 2 | Réussi |
| TF08 | Gestion des notes | Technicien autorisé | Créer et consulter une note | Note enregistrée | CRUD confirmé au bloc 2 | Réussi |
| TS01 | Protection administration | Client connecté | Accéder à une page administrateur | Accès refusé | HTTP 403 pour le client | Réussi |
| TS02 | Protection CSRF | Session ouverte | Envoyer un jeton invalide | Requête refusée | HTTP 403 pour un jeton invalide | Réussi |
| TS03 | Permissions MongoDB | Compte applicatif configuré | Exécuter test-permissions-mongodb.php | Privilèges limités | 4/4 verifications reussies | Réussi |
| TS04 | Intégrité SQL | Base initialisée | Tester les contraintes | Données incohérentes refusées | 6 contrôles réussis au bloc 2 | Réussi |
| TC01 | Compatibilité PHP | Conteneur démarré | Vérifier les extensions | Extensions disponibles | Extensions PHP requises disponibles | Réussi |
| TC02 | Compatibilité Composer | Dépendances installées | Vérifier les prérequis | Aucune incompatibilité | 5/5 exigences Composer satisfaites | Réussi |
| TC03 | Déploiement reproductible | Environnement de test isolé | Installer et démarrer les services | Application opérationnelle | 3 conteneurs demarres et HTTP 200 | Réussi |

Les résultats issus du bloc 2 constituent les résultats de référence. Ils ne correspondent pas encore à une nouvelle campagne d'exécution dans l'environnement de test du bloc 3.

## 6. Risques liés à une absence de tests

| Risque | Conséquence |
|---|---|
| Erreur fonctionnelle | Impossibilité d'utiliser certaines fonctionnalités |
| Défaut d'intégrité | Données incohérentes ou perdues |
| Défaut d'autorisation | Accès à des informations confidentielles |
| Incompatibilité technique | Échec du démarrage de l'application |
| Régression | Dysfonctionnement après une modification |
| Erreur de configuration | Indisponibilité des services |
| Déploiement non vérifié | Interruption de service en production |

## 7. Justification de la stratégie

Les tests prioritaires concernent l'authentification, les autorisations, les demandes d'intervention et la persistance des données.

Les tests existants sont conservés et seront réutilisés dans l'environnement de test et dans le pipeline automatisé.

Les nouveaux tests portent uniquement sur les vérifications manquantes, notamment les tests unitaires isolés et la compatibilité avec l'environnement cible.

## 8. Rapport de référence

[Rapport des tests du bloc 2](../bloc2/rapport-tests.md)



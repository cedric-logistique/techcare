# Mission 11 - Tests fonctionnels

Candidat : Cédric Junior ABOGHE NGUEMA
Projet : TechCare
Date de validation finale : 11 décembre 2026

## 1. Environnement de test

Les tests ont été réalisés depuis PowerShell avec curl, PHP, Docker, MySQL et MongoDB.

Les réponses HTTP et les données enregistrées dans les bases ont permis de vérifier le fonctionnement de l'application.

## 2. Résultats des tests obligatoires

| N° | Fonctionnalité | Résultat obtenu | Validation |
|---|---|---|---|
| 1 | Création du compte client | HTTP 303 et connexion réussie | OK |
| 2 | Connexion valide | HTTP 303 et tableau de bord HTTP 200 | OK |
| 3 | Connexion incorrecte | HTTP 422 | OK |
| 4 | Création d'une demande | HTTP 303 et enregistrement MySQL | OK |
| 5 | Consultation de l'historique | HTTP 200 et référence affichée | OK |
| 6 | Modification du statut | Nouveau statut enregistré dans MySQL | OK |
| 7 | Gestion des prestations | Création, lecture, modification et suppression | OK |
| 8 | Accès non autorisé à l'administration | HTTP 403 | OK |
| 9 | Enregistrement et consultation MongoDB | Création HTTP 303 et consultation HTTP 200 | OK |

## 3. Vérification de la persistance

La demande TC-2026-3DD7D975E300AE1E a été enregistrée dans MySQL avec l'identifiant 13.

Son statut est passé de Nouvelle demande à En cours d'intervention.

La prestation temporaire numéro 14 a été créée au tarif de 25 euros, modifiée à 35 euros puis supprimée.

Les quatre prestations initiales ont été conservées.

Les opérations de création, consultation, modification et suppression des notes MongoDB ont également été vérifiées.

## 4. Difficultés rencontrées

Une incompatibilité entre l'extension PHP MongoDB et la bibliothèque Composer a nécessité une mise à jour de l'extension.

Le hash initial des mots de passe de démonstration a été corrigé puis vérifié.

Les tests ont été réalisés depuis le terminal. Le rendu visuel et les interactions JavaScript dans un navigateur n'ont pas fait l'objet de cette campagne.

## 5. Bilan

Tests obligatoires : 9
Tests réussis après correction : 9
Tests en échec restant : 0
Taux de réussite final : 100 %

Les neuf scénarios fonctionnels demandés ont été validés.

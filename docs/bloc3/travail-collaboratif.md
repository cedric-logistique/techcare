# Travail collaboratif et gestion du code

## 1. Gestion du code source

Le projet TechCare utilise Git pour le versionnement
du code et GitHub pour son hebergement distant.

Depot :
https://github.com/cedric-logistique/techcare

Branche de livraison :
https://github.com/cedric-logistique/techcare/tree/bloc3

Git permet de suivre les modifications, de conserver
un historique et de faciliter le travail collaboratif.

## 2. Organisation des branches

| Branche | Utilisation |
|---|---|
| main | Branche principale |
| bloc1 | Developpement des interfaces |
| bloc2 | Developpement de l'application en couches |
| bloc3 | Preparation du deploiement |
| correction/fiabilisation-tests | Correction isolee des tests |

Cette organisation permet de separer les travaux
et de conserver les versions des differents blocs.

## 3. Gestion des commits

Les commits sont realises progressivement avec des
messages explicites correspondant aux travaux effectues.

| Commit | Description |
|---|---|
| 91290de | Strategie de tests |
| 52e79af | Campagne de tests et anomalies |
| 3137c83 | Deploiement et sauvegardes |
| 9240efb | Securisation systeme et reseau |
| 2751b8a | Automatisation CI/CD |
| edfb85a | Documentation CI/CD |
| 6771672 | Correction des tests |
| a91b7fb | Integration de la correction |

## 4. Branche de correction

Une branche correction/fiabilisation-tests a ete
creee a partir de bloc3.

Deux anomalies ont ete identifiees :

- Le test d'authentification pouvait afficher un echec
  sans retourner un code de sortie non nul.
- Le test des affectations affichait les resultats
  sans verifier leur conformite.

Les deux scripts ont ete corriges.

Les verifications syntaxiques ont reussi.
Le role et le mot de passe du technicien sont valides.
Les quatre tests des affectations ont reussi.
Les deux scripts retournent un code de sortie egal a 0.

La correction a ete publiee puis fusionnee dans bloc3
avec git merge --no-ff.

La fusion a ete realisee sans conflit.

## 5. Fonctionnement d'une pull request

Une pull request est une demande d'integration des
modifications d'une branche dans une autre branche.

Dans une equipe, elle permet aux developpeurs de
consulter les modifications, de proposer des corrections
et de valider le code avant son integration.

Les principales etapes sont :

1. Creer une branche de travail.
2. Effectuer les modifications.
3. Executer les tests locaux.
4. Enregistrer et publier les commits.
5. Ouvrir une pull request vers la branche cible.
6. Examiner les differences entre les branches.
7. Verifier les resultats du pipeline CI/CD.
8. Obtenir une validation du code.
9. Fusionner les modifications.

Avant validation, il faut verifier :

- La conformite aux besoins fonctionnels.
- La qualite et la lisibilite du code.
- La reussite des tests.
- L'absence de secrets dans les fichiers.
- L'absence de conflits.
- La mise a jour de la documentation.

Dans ce projet individuel, la fusion a ete realisee
directement avec Git depuis PowerShell.
Aucune pull request effective ni revue par un autre
developpeur n'a ete realisee.

## 6. Retour a une version stable

Git permet de consulter les versions precedentes
avec git log et git show.

Une modification incorrecte peut etre annulee avec
git revert, qui cree un nouveau commit d'annulation
sans supprimer l'historique partage.

Pour annuler le commit de fusion a91b7fb, si necessaire :

git revert -m 1 a91b7fb

Cette commande est presentee a titre documentaire.
Elle n'a pas ete executee.

Le retour a une version applicative stable peut aussi
necessiter la restauration des donnees et de l'image
Docker correspondante.

## 7. Principales decisions techniques

| Decision | Justification |
|---|---|
| Git et GitHub | Tracabilite et collaboration |
| Architecture en couches | Separation des responsabilites |
| MySQL | Integrite des donnees relationnelles |
| MongoDB | Souplesse des notes techniques |
| Docker Compose | Reproductibilite des environnements |
| Environnement de test isole | Protection des donnees existantes |
| Image Docker de production | Livraison autonome |
| Variables d'environnement | Separation des secrets et du code |
| GitHub Actions | Automatisation des controles |
| Codes de sortie des tests | Detection des echecs |

## 8. Preuves de realisation

L'historique des commits et les branches sont
conserves dans rapports/historique-git.txt.

La premiere execution du pipeline CI/CD a reussi.
Les preuves sont disponibles dans
rapports/pipeline-ci-cd.txt.

## 9. Conclusion

L'organisation du depot permet de suivre les
modifications, d'isoler les corrections et de
preparer le travail de plusieurs developpeurs.

Elle facilite la maintenance et la livraison
de nouvelles versions de TechCare.

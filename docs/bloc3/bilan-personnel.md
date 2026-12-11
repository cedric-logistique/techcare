# Bilan personnel - Bloc 3

Candidat : Cedric Junior ABOGHE NGUEMA

Formation : Concepteur Developpeur d'Applications

Projet : TechCare

## 1. Travail realise

Ce bloc m'a permis de preparer le deploiement
de l'application TechCare developpee lors du bloc 2.

J'ai mis en place une strategie de tests, un
environnement de test isole, une configuration
de production et une chaine CI/CD avec GitHub Actions.

J'ai egalement realise des verifications de securite,
des sauvegardes et une documentation technique.

## 2. Choix techniques

J'ai choisi Docker et Docker Compose pour separer
les environnements et faciliter leur reproduction.

GitHub Actions permet d'automatiser les tests et
la construction de l'image de production.

Git permet de conserver un historique des travaux
et d'isoler les corrections dans des branches dediees.

## 3. Difficultes rencontrees et solutions

| Difficulte | Solution apportee |
|---|---|
| Incompatibilite de l'extension MongoDB avec Composer | Mise a jour de l'extension PHP MongoDB |
| Hash incorrect des comptes de demonstration | Regeneration et verification du hash |
| Risque de modification des donnees existantes pendant les tests | Creation d'un environnement isole |
| Risque de faux positifs dans les tests | Ajout de verifications et de codes de sortie adaptes |
| GitHub CLI non disponible | Utilisation de l'API GitHub avec PowerShell |

## 4. Resultats obtenus

La campagne initiale du bloc 3 a permis de valider
145 verifications comptabilisees, comprenant
124 verifications PHP et 21 controles HTTP.

Les dix scripts de tests ont termine avec succes.

Un environnement de production a ete demarre
localement avec une image Docker autonome.

Les sauvegardes MySQL et MongoDB ont ete generees.

Les controles reseau ont confirme que les ports
des bases de donnees de production ne sont pas
accessibles directement depuis le poste hote.

Le premier pipeline GitHub Actions a termine
avec succes et genere un rapport de tests ainsi
qu'une image Docker de production.

Les deux scripts corriges lors de la mission 6
ont egalement ete valides localement.

## 5. Limites du travail realise

Le deploiement a ete teste localement et non
sur un serveur public.

La configuration HTTPS et les regles du pare-feu
cible sont documentees mais non appliquees sur
un serveur distant.

Les procedures de restauration et de retour
a une version precedente sont documentees
mais n'ont pas ete executees.

Les tests visuels et JavaScript dans un navigateur
n'ont pas ete realises pendant cette campagne.

La creation du premier compte administrateur
de production reste a effectuer avant exploitation.

## 6. Ameliorations envisageables

- Mettre en place un serveur Linux de production.
- Configurer HTTPS et le pare-feu.
- Automatiser les sauvegardes.
- Tester la restauration des donnees.
- Ajouter des tests de bout en bout.
- Ajouter une analyse des vulnerabilites.
- Tester volontairement les echecs du pipeline.
- Automatiser le deploiement apres validation.

## 7. Conclusion

Ce travail m'a permis de comprendre que la livraison
d'une application ne se limite pas a son developpement.

La qualite des tests, la securisation des services,
la gestion des versions et la documentation sont
essentielles pour preparer une mise en production.

Les travaux realises constituent une base pour
le deploiement et la maintenance de TechCare.

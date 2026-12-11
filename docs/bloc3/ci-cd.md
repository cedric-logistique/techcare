# Automatisation et chaine CI/CD

## 1. Objectif

Automatiser les verifications, les tests et la construction
de TechCare afin de preparer une livraison fiable et
reproductible de l'application.

## 2. Principes CI/CD

L'integration continue (CI) consiste a verifier automatiquement
les modifications du code source a chaque integration.

La livraison continue (Continuous Delivery) consiste a
preparer automatiquement une version de l'application
pouvant etre deployee apres validation.

Le deploiement continu (Continuous Deployment) consiste
a deployer automatiquement les versions validees.

TechCare utilise l'integration continue et la livraison
continue. Le deploiement public reste manuel.

## 3. Technologies utilisees

| Outil | Utilisation |
|---|---|
| Git | Gestion des versions |
| GitHub | Hebergement du code source |
| GitHub Actions | Automatisation du pipeline |
| Docker | Construction des images |
| Docker Compose | Orchestration des services |
| Composer | Installation des dependances PHP |
| PowerShell | Execution des scripts de tests |
| PHP CLI | Verification syntaxique et tests |
| curl | Verification des reponses HTTP |

GitHub Actions a ete retenu pour son integration directe
avec le depot GitHub et sa capacite a executer les tests
dans un environnement Linux independant du poste local.

## 4. Configuration du workflow

Fichier : .github/workflows/ci-cd.yml

Nom : TechCare - CI/CD

Environnement d'execution : ubuntu-latest.

Le workflow est declenche :

- Lors d'un push sur bloc3 ou main.
- Lors d'une pull request vers bloc3 ou main.
- Manuellement avec workflow_dispatch.

Les permissions du workflow sont limitees a la lecture
du contenu du depot.

## 5. Organisation du pipeline

### Job 1 : Verification et tests

1. Recuperation du code source.
2. Verification des outils.
3. Generation des identifiants temporaires de test.
4. Validation de Docker Compose.
5. Demarrage des services de test.
6. Installation des dependances PHP.
7. Verification de leur compatibilite.
8. Initialisation de MongoDB.
9. Verification syntaxique PHP.
10. Execution des scripts de tests.
11. Verification HTTP des pages publiques.
12. Conservation du rapport de tests.
13. Suppression de l'environnement temporaire.

### Job 2 : Construction de production

1. Recuperation du code source.
2. Construction de l'image Docker de production.
3. Verification des dependances et fichiers applicatifs.
4. Verification de l'absence des fichiers sensibles controles.
5. Exportation et compression de l'image Docker.
6. Publication du livrable dans GitHub Actions.

## 6. Gestion des echecs

Le job de construction depend du job de tests
grace a l'instruction :

needs: tests

Si le job de tests echoue, la construction de
production ne doit pas etre executee.

Le script run-tests.ps1 transmet un code de sortie
non nul lorsqu'un script de test signale un echec.

Le rapport de tests est conserve meme en cas d'echec,
lorsqu'il a pu etre genere.

L'environnement temporaire est nettoye a la fin
de l'execution, meme en cas d'erreur.

La verification volontaire d'un echec du pipeline
reste a realiser.

## 7. Securisation du pipeline

Les identifiants de test sont generes pendant l'execution.

Les identifiants reels de production ne sont pas
necessaires au fonctionnement du pipeline.

Les bases de test utilisent des volumes temporaires
independants des environnements locaux.

Les fichiers sensibles controles sont exclus
de l'image de production.

La suppression des volumes concerne uniquement
l'environnement temporaire de GitHub Actions.

## 8. Resultats obtenus

Date : 11 decembre 2026.

| Information | Resultat |
|---|---|
| Workflow | TechCare - CI/CD |
| Identifiant | 48701078620 |
| Branche | bloc3 |
| Commit | 2751b8a |
| Declenchement | push |
| Statut | completed |
| Conclusion | success |
| Duree | 6 minutes et 26 secondes |
| Job verification et tests | 16/16 etapes reussies |
| Job construction de production | 9/9 etapes reussies |

Lien vers l'execution :

https://github.com/cedric-logistique/techcare/actions/runs/48701078620

La premiere execution du workflow a reussi sans
correction de sa configuration.

## 9. Livrables generes

| Livrable | Taille en octets |
|---|---|
| techcare-rapport-tests | 2459 |
| techcare-image-production | 214856872 |

L'image Docker est exportee au format tar.gz.

Elle peut etre importee apres telechargement et
extraction du livrable GitHub Actions :

```powershell
docker load -i techcare-production.tar.gz
```

L'image importee porte le nom techcare:ci.

Pour l'utiliser, il faut adapter APP_IMAGE dans
le fichier .env.prod, puis suivre la procedure
de deploiement documentee.

L'importation du livrable genere par GitHub Actions
n'a pas encore ete testee.

## 10. Preuves techniques

Le fichier rapports/pipeline-ci-cd.txt contient :

- Les informations de l'execution.
- Le statut de chaque etape.
- La conclusion du pipeline.
- Les livrables generes et leurs tailles.

Les informations ont ete recuperees directement
depuis l'API GitHub avec PowerShell.

## 11. Limites et ameliorations

Le pipeline prepare une version deployable mais
ne realise pas de deploiement sur un serveur public.

Les ameliorations envisagees sont :

- Verification volontaire du comportement en cas d'echec.
- Verification des codes de sortie de tous les tests.
- Analyse automatisee des vulnerabilites.
- Publication des images dans un registre Docker.
- Automatisation du deploiement apres validation.

## 12. Conclusion

La chaine CI/CD automatise les principales operations
de verification, de test et de construction de TechCare.

Elle contribue a ameliorer la qualite du code,
la reproductibilite des livraisons et la detection
des erreurs avant le deploiement.

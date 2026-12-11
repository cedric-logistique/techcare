# Mission 2 - Rapport d'execution des tests

## 1. Contexte

Date de la campagne : 11 decembre 2026.

Les tests ont ete executes dans un environnement Docker independant nomme techcare-test, accessible localement sur le port 8083.

Les bases MySQL et MongoDB de developpement ont ete preservees.

## 2. Resultats des tests automatises

| Composant | Reussis | Echoues |
|---|---:|---:|
| Tests unitaires | 8 | 0 |
| Repositories MySQL | 29 | 0 |
| Coherence MySQL et MongoDB | 22 | 0 |
| Repository MongoDB | 25 | 0 |
| Service metier MongoDB | 36 | 0 |
| Permissions MongoDB | 4 | 0 |
| Total | 124 | 0 |

Les dix scripts PHP ont ete executes avec succes.

Les quatre scripts sans compteur individuel concernant les connexions, les affectations et l'authentification ont egalement fourni des resultats conformes.

Code de sortie de la campagne : 0.

## 3. Tests HTTP

| Categorie | Reussis | Echoues |
|---|---:|---:|
| Pages publiques et restrictions anonymes | 9 | 0 |
| Authentification et autorisations | 12 | 0 |
| Total | 21 | 0 |

Les codes HTTP obtenus correspondent aux resultats attendus.

Les trois roles ont ete verifies : client, administrateur et technicien.

Les acces interdits et les jetons CSRF invalides sont refuses.

## 4. Compatibilite technique

- Construction de l'image Docker : reussie.
- Demarrage des trois conteneurs : reussi.
- Connexion MySQL : reussie.
- Connexion MongoDB : reussie.
- Verification des exigences Composer : 5/5.
- Accessibilite HTTP sur le port 8083 : HTTP 200.

## 5. Anomalies et corrections

Deux anomalies historiques ont ete analysees :

- Incompatibilite de l'extension PHP MongoDB.
- Hash bcrypt incorrect des comptes de demonstration.

Les corrections apportees au bloc 2 ont ete revalidees dans le nouvel environnement.

Aucune nouvelle anomalie n'a ete detectee pendant cette campagne.

## 6. Bilan general

- Scripts PHP executes : 10.
- Scripts PHP reussis : 10.
- Verifications PHP comptabilisees : 124.
- Controles HTTP reussis : 21.
- Total des verifications comptabilisees : 145.
- Echecs constates : 0.

## 7. Perimetre et limites

Les tests ont ete realises depuis le terminal.

Les operations CRUD sont couvertes par les tests des repositories et des services. Les parcours HTTP complets du bloc 2 sont conserves comme resultats historiques.

Les anomalies historiques n'ont pas ete reproduites volontairement : leurs corrections ont ete revalidees.

Les tests visuels et l'execution JavaScript dans un navigateur ne font pas partie de cette campagne.

L'environnement de test utilise encore un montage du code source. La preparation d'une image autonome sera traitee lors de la mission 3.

## 8. Preuves d'execution

- [Tests unitaires](rapports/tests-unitaires.txt)
- [Environnement de test](rapports/environnement-test.txt)
- [Campagne automatisee](rapports/campagne-tests.txt)
- [Controles HTTP](rapports/tests-http.txt)
- [Authentification et autorisations](rapports/tests-authentification.txt)
- [Analyse des anomalies](anomalies.md)
- [Rapport historique du bloc 2](../bloc2/rapport-tests.md)

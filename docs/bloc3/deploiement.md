# Preparation et deploiement de TechCare

## 1. Objectif

Preparer la livraison de TechCare dans un environnement de
production distinct des environnements de developpement et de test.

Le deploiement repose sur Docker et Docker Compose afin de
garantir la portabilite et la reproductibilite de l'installation.

## 2. Environnement cible

| Composant | Configuration |
|---|---|
| Systeme cible | Ubuntu Server 24.04 LTS |
| Processeur recommande | 2 vCPU |
| Memoire recommandee | 4 Go |
| Stockage recommande | 40 Go SSD |
| Serveur web | Apache 2.4 |
| PHP | 8.3.37 |
| MySQL | 8.4 |
| MongoDB | 8.0 |
| Extension PHP MongoDB | 2.5.0 |
| Composer | 2 |
| Docker utilise | 29.9.3 |
| Docker Compose utilise | 5.7.0 |

Les ressources recommandees constituent une estimation initiale.
Aucun test de charge n'a ete realise.

Le deploiement de validation a ete effectue sous Windows
avec Docker Desktop et des conteneurs Linux.

## 3. Separation des environnements

| Environnement | Configuration | Fichier de secrets | Port |
|---|---|---|---|
| Developpement | docker-compose.yml | .env | 8081 |
| Test | docker-compose.test.yml | .env.test | 8083 |
| Production | docker-compose.prod.yml | .env.prod | 8084 |

Chaque environnement dispose de ses propres volumes et de
son propre reseau Docker.

Les donnees de test et de developpement ne sont pas importees
dans la base de production.

## 4. Architecture de production

L'application repose sur trois conteneurs :

- Application PHP et Apache.
- Base de donnees relationnelle MySQL.
- Base de donnees documentaire MongoDB.

MySQL et MongoDB communiquent avec l'application via le reseau
Docker prod_network.

Les ports des bases de donnees ne sont pas publies sur l'hote.

L'application est accessible localement sur le port 8084.

Les volumes mysql_prod_data et mongodb_prod_data assurent
la persistance des donnees.

## 5. Gestion des ports

| Port | Service | Exposition prevue |
|---|---|---|
| 8084 | Application locale | Interface locale uniquement |
| 3306 | MySQL | Reseau Docker interne |
| 27017 | MongoDB | Reseau Docker interne |
| 80 | HTTP | Redirection HTTPS en production publique |
| 443 | HTTPS | Acces public securise |
| 22 | SSH | Acces administratif restreint |

Les ports 80, 443 et 22 correspondent a la configuration
cible envisagee pour un serveur distant.

HTTPS et SSH ne sont pas deployes dans la simulation locale.

## 6. Gestion des secrets

Les identifiants sont stockes dans le fichier .env.prod.

Les mots de passe de production sont generes aleatoirement
et sont distincts des mots de passe de test.

Le fichier .env.prod.example contient uniquement des valeurs
de remplacement CHANGE_ME.

Les fichiers contenant les secrets sont exclus de Git et
du contexte de construction Docker.

MongoDB utilise un compte applicatif limite au role readWrite
sur la base techcare.

## 7. Construction de l'image de production

```powershell
docker build -f Dockerfile.prod -t techcare:1.0.0 .
```

Le Dockerfile de production integre le code source et les
dependances Composer necessaires a l'execution.

Les dependances de developpement, les tests, les documents,
les sauvegardes et les fichiers sensibles sont exclus.

La configuration PHP desactive l'affichage des erreurs
et active leur journalisation.

## 8. Procedure de deploiement

Cloner le depot :

```powershell
git clone --branch bloc3 https://github.com/cedric-logistique/techcare.git
cd techcare
```

Creer le fichier de configuration :

```powershell
Copy-Item .env.prod.example .env.prod
```

Remplacer chaque valeur CHANGE_ME par un secret robuste
et distinct avant le demarrage.

Construire l'image :

```powershell
docker build -f Dockerfile.prod -t techcare:1.0.0 .
```

Verifier la configuration :

```powershell
docker compose --env-file .env.prod -f docker-compose.prod.yml config --quiet
```

Demarrer les services :

```powershell
docker compose --env-file .env.prod -f docker-compose.prod.yml up -d
```

Verifier leur etat :

```powershell
docker compose --env-file .env.prod -f docker-compose.prod.yml ps
```

Lors de la premiere initialisation des volumes MySQL,
schema.sql cree les tables et seed-production.sql insere
uniquement les roles, les statuts et les prestations.

## 9. Initialisation MongoDB

```powershell
docker compose --env-file .env.prod -f docker-compose.prod.yml cp ./database/mongodb-schema.js mongodb:/tmp/mongodb-schema.js

docker compose --env-file .env.prod -f docker-compose.prod.yml cp ./database/mongodb-user.js mongodb:/tmp/mongodb-user.js

docker compose --env-file .env.prod -f docker-compose.prod.yml exec -T mongodb sh -c 'mongosh --quiet --username "$MONGO_INITDB_ROOT_USERNAME" --password "$MONGO_INITDB_ROOT_PASSWORD" --authenticationDatabase admin /tmp/mongodb-schema.js'

docker compose --env-file .env.prod -f docker-compose.prod.yml exec -T mongodb sh -c 'mongosh --quiet --username "$MONGO_INITDB_ROOT_USERNAME" --password "$MONGO_INITDB_ROOT_PASSWORD" --authenticationDatabase admin /tmp/mongodb-user.js'
```

Aucune note technique fictive n'est importee.

## 10. Verification du deploiement

```powershell
curl.exe -s -o NUL -w "HTTP %{http_code}" http://localhost:8084/
```

```powershell
docker compose --env-file .env.prod -f docker-compose.prod.yml logs --tail=50 app
```

## 11. Resultats obtenus

Date du deploiement : 11 decembre 2026.

| Verification | Resultat |
|---|---|
| Construction de l'image techcare:1.0.0 | Reussie |
| Verification Composer | 5/5 |
| Absence des fichiers sensibles controles | 8/8 |
| Configuration PHP de production | Conforme |
| Demarrage des trois conteneurs | Reussi |
| Connexion MySQL depuis PHP | Reussie |
| Connexion MongoDB depuis PHP | Reussie |
| Roles | 3 |
| Statuts | 5 |
| Prestations | 4 |
| Utilisateurs fictifs | 0 |
| Demandes fictives | 0 |
| Notes techniques fictives | 0 |
| Page accueil | HTTP 200 |
| Page connexion | HTTP 200 |
| Page inscription | HTTP 200 |
| Page prestations | HTTP 200 |

Les preuves sont disponibles dans le dossier rapports.

## 12. Sauvegarde et retour arriere

Les sauvegardes MySQL et MongoDB ont ete realisees avec
mysqldump et mongodump.

Les empreintes SHA-256 ont ete calculees.

La procedure de restauration et de retour arriere est
documentee dans sauvegarde-restauration.md.

## 13. Limites et conditions de mise en production publique

Le deploiement realise est une validation locale de
l'environnement de production.

Avant une ouverture publique, il reste necessaire de :

- Configurer un serveur distant et un nom de domaine.
- Mettre en place HTTPS et un pare-feu.
- Configurer correctement les cookies de session avec HTTPS.
- Provisionner le premier administrateur avec un mot de passe
  unique hache avec bcrypt, sans compte de demonstration.
- Tester la restauration sur un environnement isole.
- Planifier et proteger les sauvegardes.
- Valider les performances sous charge.

La procedure de retour arriere est documentee mais non executee.

L'initialisation automatique MySQL a ete ajoutee apres
le premier deploiement. Sa configuration a ete validee,
mais une nouvelle installation complete reste a verifier.

## 14. Justification des choix

Docker permet de standardiser les environnements et de
limiter les differences de configuration.

Docker Compose facilite l'orchestration des trois services.

Le versionnement de l'image permet d'identifier une version
applicative stable et de preparer un retour arriere.

La separation des environnements protege les donnees de
production contre les manipulations realisees pendant les tests.

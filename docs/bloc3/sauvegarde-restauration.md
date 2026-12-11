# Procedure de sauvegarde, restauration et retour arriere

## 1. Objectif

Garantir la conservation des donnees et permettre le retablissement
du service en cas d'incident ou d'echec d'un deploiement.

## 2. Sauvegarde MySQL

La sauvegarde est realisee avec mysqldump.

```powershell
docker compose --env-file .env.prod -f docker-compose.prod.yml exec -T mysql sh -c 'mysqldump -u root -p"$MYSQL_ROOT_PASSWORD" --single-transaction --no-tablespaces --databases techcare > /tmp/techcare-production.sql'

docker compose --env-file .env.prod -f docker-compose.prod.yml cp mysql:/tmp/techcare-production.sql ./backups/techcare-production.sql
```

## 3. Sauvegarde MongoDB

La sauvegarde est realisee avec mongodump au format archive compresse.

```powershell
docker compose --env-file .env.prod -f docker-compose.prod.yml exec -T mongodb sh -c 'mongodump --username "$MONGO_INITDB_ROOT_USERNAME" --password "$MONGO_INITDB_ROOT_PASSWORD" --authenticationDatabase admin --db techcare --archive=/tmp/techcare-production.archive --gzip'

docker compose --env-file .env.prod -f docker-compose.prod.yml cp mongodb:/tmp/techcare-production.archive ./backups/techcare-production.archive
```

## 4. Verification des sauvegardes

```powershell
Get-ChildItem ./backups
Get-FileHash ./backups/* -Algorithm SHA256
```

Les empreintes doivent etre conservees et comparees avant restauration.

Les sauvegardes sont exclues de Git et du contexte Docker.

En production reelle, elles doivent etre datees, chiffrees,
conservees sur un support distinct et realisees regulierement.

Pour garantir la coherence entre MySQL et MongoDB, les ecritures
applicatives doivent etre suspendues pendant la sauvegarde.

## 5. Restauration MySQL

ATTENTION : cette operation peut remplacer les donnees existantes.
Elle doit etre effectuee apres validation de la sauvegarde,
arret de l'application et sauvegarde preventive de l'etat actuel.

```powershell
docker compose --env-file .env.prod -f docker-compose.prod.yml stop app

docker compose --env-file .env.prod -f docker-compose.prod.yml cp ./backups/techcare-production.sql mysql:/tmp/restore.sql

docker compose --env-file .env.prod -f docker-compose.prod.yml exec -T mysql sh -c 'mysql -u root -p"$MYSQL_ROOT_PASSWORD" < /tmp/restore.sql'
```

## 6. Restauration MongoDB

```powershell
docker compose --env-file .env.prod -f docker-compose.prod.yml cp ./backups/techcare-production.archive mongodb:/tmp/restore.archive

docker compose --env-file .env.prod -f docker-compose.prod.yml exec -T mongodb sh -c 'mongorestore --username "$MONGO_INITDB_ROOT_USERNAME" --password "$MONGO_INITDB_ROOT_PASSWORD" --authenticationDatabase admin --archive=/tmp/restore.archive --gzip --drop --nsInclude=techcare.*'
```

L'option --drop remplace les collections restaurees.
Le compte applicatif doit rester configure ou etre recree
avec le script mongodb-user.js si necessaire.

Verifier les codes de sortie, les collections, les index,
les tables et la coherence des donnees avant redemarrage.

```powershell
docker compose --env-file .env.prod -f docker-compose.prod.yml start app

curl.exe -s -o NUL -w "HTTP %{http_code}" http://localhost:8084/
```

## 7. Retour arriere applicatif

En cas d'echec d'une nouvelle version :

1. Identifier la derniere version stable.
2. Sauvegarder les bases avant toute intervention.
3. Verifier la compatibilite du schema avec la version precedente.
4. Modifier APP_IMAGE dans le fichier .env.prod.
5. Recreer uniquement le conteneur applicatif.
6. Verifier les journaux et les fonctionnalites essentielles.

La premiere version stable est techcare:1.0.0.

```powershell
docker compose --env-file .env.prod -f docker-compose.prod.yml up -d --no-deps --force-recreate app

docker compose --env-file .env.prod -f docker-compose.prod.yml logs --tail=50 app
```

Si le schema est incompatible, restaurer les sauvegardes
correspondant a la version stable apres evaluation des pertes
de donnees potentielles.

Ne jamais utiliser docker compose down -v pour un simple
retour arriere applicatif.

## 8. Resultats obtenus

Date : 11 decembre 2026.

- Sauvegarde MySQL : reussie, 8426 octets.
- Sauvegarde MongoDB : reussie, 592 octets.
- Empreintes SHA-256 : calculees.
- Exclusion des sauvegardes de Git : confirmee.

Les sauvegardes ont ete effectivement realisees.

La restauration et le retour arriere sont documentes mais
n'ont pas ete executes. Aucune seconde version applicative
n'est encore disponible pour tester un retour de version.

Une restauration sur un environnement isole devra etre
realisee avant une mise en production publique.

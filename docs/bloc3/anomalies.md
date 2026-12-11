# Mission 2 - Analyse et traitement des anomalies

## Anomalie A01 - Incompatibilite MongoDB

- Type : erreur de configuration et de dependances.
- Origine : incompatibilite entre l'extension PHP MongoDB 2.1.1 et la bibliotheque MongoDB installee avec Composer.
- Impact : installation des dependances impossible.
- Correction : mise a niveau de l'extension MongoDB vers la version 2.5.0 dans le Dockerfile, puis reconstruction de l'image Docker.
- Verification : execution de composer check-platform-reqs et des scripts de connexion et de manipulation MongoDB.
- Resultat : toutes les exigences Composer sont satisfaites et les tests MongoDB sont reussis.
- Statut : corrigee et correction revalidee.

## Anomalie A02 - Authentification des comptes de demonstration

- Type : erreur de developpement dans les donnees initiales.
- Origine : le hash bcrypt initial ne correspondait pas au mot de passe de demonstration attendu.
- Impact : impossibilite de se connecter avec les identifiants de demonstration.
- Correction : generation d'un hash bcrypt valide et mise a jour des comptes de demonstration ainsi que du fichier seed.sql.
- Verification : initialisation d'une nouvelle base MySQL et execution de test-auth-technicien.php.
- Resultat : verification du mot de passe reussie.
- Statut : corrigee et correction revalidee.

## Distinction des categories

| Categorie | Exemple |
|---|---|
| Erreur de developpement | Hash incorrect dans les donnees initiales |
| Erreur de configuration | Extension MongoDB incompatible |
| Probleme d'environnement | Service Docker indisponible |
| Risque de securite | Acces non autorise ou absence de protection CSRF |

## Conclusion

Les deux anomalies ont ete identifiees et corrigees pendant le bloc 2.

La campagne du 11 decembre 2026 confirme que leurs corrections restent fonctionnelles dans un environnement de test independant.

Aucune nouvelle anomalie n'a ete detectee pendant l'execution des dix scripts automatises.

## Preuves

- [Campagne de tests](rapports/campagne-tests.txt)
- [Environnement de test](rapports/environnement-test.txt)
- [Tests unitaires](rapports/tests-unitaires.txt)

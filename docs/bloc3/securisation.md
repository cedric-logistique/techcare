# Securisation de l'environnement systeme et reseau

## 1. Objectif

Proteger l'application TechCare, les donnees utilisateurs,
les bases de donnees et les services contre les acces
non autorises et les risques lies au deploiement.

La securite repose sur plusieurs niveaux : application,
authentification, configuration systeme, reseau et sauvegardes.

## 2. Identification des risques et mesures appliquees

| Risque | Mesure de protection | Etat |
|---|---|---|
| Vol de mots de passe | Hachage bcrypt | Applique |
| Injection SQL | Requetes preparees PDO | Applique |
| Attaque XSS | Echappement htmlspecialchars | Applique |
| Attaque CSRF | Jeton de securite controle cote serveur | Applique |
| Acces non autorise | Authentification et controle des roles | Applique |
| Vol de session | HttpOnly, SameSite et regeneration de session | Applique |
| Exposition des secrets | Variables d'environnement et exclusions Git | Applique |
| Exposition des bases | Absence de publication des ports | Verifie |
| Permissions excessives | Compte MongoDB applicatif limite | Verifie |
| Fuite des erreurs PHP | Affichage des erreurs desactive | Verifie |
| Clickjacking | X-Frame-Options DENY | Verifie |
| Perte de donnees | Sauvegardes MySQL et MongoDB | Realise |
| Interception des communications | HTTPS et certificat TLS | A mettre en place |
| Divulgation des versions techniques | Reduction des informations serveur | A ameliorer |

## 3. Gestion des utilisateurs et des permissions

L'application distingue trois roles :

- Client : gestion de ses propres demandes.
- Administrateur : gestion des demandes et des prestations.
- Technicien : consultation des interventions affectees
  et gestion de ses notes techniques.

Les autorisations sont controlees cote serveur.

MySQL utilise un compte applicatif distinct du compte root.

MongoDB utilise le compte techcare_app disposant uniquement
du role readWrite sur la base techcare.

Les comptes administratifs des bases sont reserves aux
operations d'administration et de maintenance.

## 4. Protection des secrets

Les identifiants sont stockes dans des fichiers distincts :

- .env pour le developpement.
- .env.test pour les tests.
- .env.prod pour la production.

Les mots de passe de production sont generes aleatoirement.

Les fichiers contenant les secrets sont exclus de Git
et du contexte de construction Docker.

Les fichiers exemples contiennent uniquement des valeurs
de remplacement.

Les sauvegardes sont egalement exclues de Git.

En production reelle, les fichiers de secrets doivent
etre accessibles uniquement aux comptes autorises.

## 5. Securisation de l'environnement systeme

L'image de production techcare:1.0.0 contient le code
applicatif et les dependances necessaires a son execution.

Les fichiers de test, les documents et les fichiers
sensibles controles sont absents de l'image.

La configuration PHP applique les parametres suivants :

- display_errors = Off
- log_errors = On

Les erreurs sont journalisees sans afficher les details
techniques aux utilisateurs.

Les environnements de developpement, de test et de
production disposent de reseaux et de volumes distincts.

Les composants doivent etre regulierement mis a jour
afin de corriger les vulnerabilites connues.

## 6. Architecture et configuration reseau

Le reseau Docker de production est :

techcare-prod_prod_network

| Service | Adresse IP observee | Port interne | Port publie |
|---|---|---|---|
| Application | 172.21.0.4 | 80 | 127.0.0.1:8084 |
| MySQL | 172.21.0.3 | 3306 et 33060 | Aucun |
| MongoDB | 172.21.0.2 | 27017 | Aucun |

Les adresses IP internes sont attribuees par Docker
et peuvent changer lors de la recreation des conteneurs.

L'application communique avec les bases en utilisant
leurs noms de services mysql et mongodb.

Seul le service web dispose d'un port publie sur l'hote,
limite a l'interface locale 127.0.0.1.

Les bases de donnees ne necessitent aucune exposition
directe sur Internet.

## 7. Configuration cible du pare-feu

Le serveur distant envisage repose sur Ubuntu Server.

Le principe retenu consiste a refuser les connexions
entrantes non necessaires et a autoriser uniquement
les services indispensables.

| Port TCP | Regle cible | Justification |
|---|---|---|
| 22 | Restreindre aux adresses administratives | SSH |
| 80 | Autoriser | Redirection vers HTTPS |
| 443 | Autoriser | Acces web securise |
| 3306 | Ne pas exposer | MySQL |
| 33060 | Ne pas exposer | MySQL X Protocol |
| 27017 | Ne pas exposer | MongoDB |
| 8084 | Interface locale uniquement | Application derriere le reverse proxy |

UFW peut etre utilise pour configurer le pare-feu Ubuntu.

Exemple de configuration cible, non executee :

```bash
sudo ufw default deny incoming
sudo ufw default allow outgoing
sudo ufw allow from IP_ADMINISTRATEUR to any port 22 proto tcp
sudo ufw allow 80/tcp
sudo ufw allow 443/tcp
sudo ufw enable
sudo ufw status verbose
```

IP_ADMINISTRATEUR doit etre remplacee par une adresse
administrative autorisee avant execution.

L'acces SSH doit etre verifie avant activation du pare-feu.

Docker pouvant contourner certaines regles UFW lors
de la publication des ports, il est essentiel de ne pas
publier les ports des bases de donnees.

Ces regles constituent une configuration cible.
Elles n'ont pas ete appliquees sur le poste Windows.

## 8. HTTPS et certificats TLS

HTTPS permet de chiffrer les communications entre
le navigateur et le serveur.

Il protege notamment les identifiants, les cookies
de session et les donnees transmises.

La configuration cible prevoit :

- Un nom de domaine.
- Un reverse proxy Nginx.
- Un certificat TLS delivre par Let's Encrypt.
- Une redirection automatique de HTTP vers HTTPS.
- Le renouvellement automatique du certificat.
- L'activation de l'attribut Secure des cookies.
- La verification de la validite du certificat.

Le reverse proxy transmet les requetes a l'application
accessible localement sur le port 8084.

La detection de HTTPS par l'application devra etre
adaptee et verifiee derriere le reverse proxy.

L'environnement local utilise actuellement HTTP.
Aucun certificat TLS n'a ete installe.

## 9. Verifications techniques realisees

Date : 11 decembre 2026.

### 9.1 Connectivite depuis Windows

| Port | Resultat obtenu | Statut |
|---|---|---|
| 8084 | Accessible | Reussi |
| 3306 | Inaccessible | Reussi |
| 33060 | Inaccessible | Reussi |
| 27017 | Inaccessible | Reussi |

Les connexions PHP vers MySQL et MongoDB ont deja
ete validees pendant la mission 3.

### 9.2 En-tetes HTTP

La requete GET vers http://localhost:8084/
retourne HTTP 200 OK.

| Protection | Valeur obtenue | Statut |
|---|---|---|
| X-Content-Type-Options | nosniff | Conforme |
| X-Frame-Options | DENY | Conforme |
| Referrer-Policy | strict-origin-when-cross-origin | Conforme |
| Cache-Control | no-store | Conforme |
| Cookie HttpOnly | Present | Conforme |
| Cookie SameSite | Lax | Conforme |
| Cookie Secure | Absent | HTTPS necessaire |

Une premiere requete HEAD a retourne HTTP 405 car
la route accepte uniquement GET.

La verification a ensuite ete realisee avec GET
et a retourne HTTP 200.

L'identifiant de session est masque dans le rapport.

### 9.3 Autres controles deja realises

- Exclusion des fichiers sensibles de l'image : 8/8.
- Compatibilite des dependances Composer : 5/5.
- Permissions MongoDB : 4/4 dans l'environnement de test.
- Refus des acces non autorises.
- Refus des jetons CSRF invalides.
- Sauvegardes MySQL et MongoDB realisees.

## 10. Preuves techniques

Les preuves sont disponibles dans les fichiers :

- rapports/securite-reseau.txt
- rapports/securite-connectivite.txt
- rapports/securite-http.txt
- rapports/deploiement-production.txt
- rapports/tests-authentification.txt
- rapports/campagne-tests.txt
- rapports/sauvegardes.txt

Les protections applicatives sont egalement documentees
dans le dossier docs/bloc2/securite.md.

## 11. Limites et ameliorations

Les verifications ont ete realisees dans un environnement
local de production et non sur un serveur public.

Les ameliorations restantes sont :

- Installer HTTPS et configurer le reverse proxy.
- Activer les cookies Secure.
- Configurer le pare-feu du serveur distant.
- Masquer la version PHP avec expose_php = Off.
- Reduire les informations de version Apache.
- Renforcer la protection contre les tentatives
  repetitives de connexion.
- Tester la restauration des sauvegardes.
- Organiser une veille sur les vulnerabilites.

Aucun audit de penetration complet n'a ete realise.

## 12. Conclusion

Les verifications confirment que les bases de donnees
ne disposent pas de ports publies sur l'hote et que
l'application est accessible localement.

Les protections applicatives, la gestion des permissions,
la separation des environnements et la protection des
secrets contribuent a reduire les risques de securite.

La mise en production publique necessitera toutefois
la configuration effective de HTTPS et du pare-feu.

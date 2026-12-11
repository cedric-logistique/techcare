# Mission 10 - Sécurisation et validation de l'application

## 1. Mesures de sécurité

| Risque | Protection mise en place |
|---|---|
| Vol de mots de passe | Hachage bcrypt avec password_hash() |
| Authentification incorrecte | Vérification avec password_verify() |
| Fixation de session | Régénération de l'identifiant de session |
| Vol de cookie par JavaScript | Cookie HttpOnly |
| Accès non autorisé | AuthMiddleware et contrôle des rôles |
| Accès aux données d'un autre client | Vérification du propriétaire de la demande |
| Injection SQL | Requêtes préparées PDO |
| Données invalides | Validation côté serveur |
| Attaque XSS | Échappement avec htmlspecialchars() |
| Attaque CSRF | Jeton aléatoire et vérification avec hash_equals() |
| Divulgation des identifiants | Variables d'environnement et fichier .env ignoré par Git |
| Privilèges MongoDB excessifs | Compte applicatif limité à la base techcare |

## 2. Gestion des autorisations

Le client accède uniquement à ses propres demandes.

L'administrateur dispose des fonctionnalités de gestion des clients, des interventions et des prestations.

Le technicien accède aux interventions qui lui sont affectées et peut gérer ses propres notes techniques.

Les autorisations sont contrôlées côté serveur.

## 3. Vérifications

La présence des mécanismes de sécurité a été vérifiée dans le code source.

Les tests HTTP précédents ont confirmé le refus des accès non autorisés aux notes techniques et le rejet des requêtes contenant un jeton CSRF invalide.

Les vérifications fonctionnelles et de sécurité restantes seront réalisées dans la mission 11.

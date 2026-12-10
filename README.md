
# TechCare

## Présentation du projet

TechCare est une application web destinée à une entreprise
spécialisée dans l'assistance et le dépannage informatique.

## Objectifs

- Présenter l'entreprise et ses prestations.
- Consulter les tarifs.
- Sélectionner une prestation.
- Remplir une demande d'intervention.
- Vérifier les informations saisies.
- Afficher un récapitulatif de la demande.

## Technologies utilisées

- HTML5
- CSS3
- JavaScript
- Git et GitHub
- Figma
- Visual Studio Code

## Lancement de l'application

Ouvrir le fichier index.html dans un navigateur
ou utiliser l'extension Live Server de Visual Studio Code.

## Auteur

Cédric Junior ABOGHE NGUEMA

Formation : Concepteur Développeur d'Applications (CDA)

Évaluation professionnelle - Bloc 1

## Sécurité de l'application

### Validation des données côté navigateur

L'application contrôle les données saisies à l'aide de JavaScript et d'expressions régulières. Cependant, cette validation ne suffit pas à sécuriser une application, car le code exécuté côté navigateur peut être modifié, désactivé ou contourné. Une validation supplémentaire côté serveur serait donc indispensable.

### Protection contre les injections XSS

L'affichage direct des données utilisateur dans le HTML peut permettre l'injection et l'exécution de scripts malveillants. Pour limiter ce risque, TechCare utilise les méthodes `createElement()` et `textContent` plutôt que `innerHTML`.

Un test d'injection XSS a été réalisé dans le champ description. Le contenu injecté est affiché comme du texte dans le récapitulatif, sans être interprété comme une balise HTML.

### Mesures de sécurité pour une future connexion à un serveur

Dans le cadre d'une évolution vers une application connectée à un serveur, les mesures suivantes seraient nécessaires :

- Validation systématique des données côté serveur.
- Utilisation de requêtes SQL paramétrées en cas d'utilisation d'une base de données.
- Sécurisation des échanges avec HTTPS.
- Limitation de la taille des données saisies.
- Limitation du nombre de requêtes.
- Mise en place d'en-têtes de sécurité, notamment Content Security Policy (CSP).
- Protection des données personnelles des utilisateurs.

Dans sa version actuelle, TechCare fonctionne uniquement côté navigateur. La confirmation d'une demande est simulée et aucune donnée n'est volontairement transmise à un serveur par le formulaire.
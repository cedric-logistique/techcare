
# TechCare – Assistance informatique

**Candidat :** Cédric Junior ABOGHE NGUEMA  
**Formation :** Concepteur Développeur d'Applications (CDA)  
**Évaluation :** Bloc 1 – Développer une application sécurisée  
**Année :** 2026

## 1. Présentation du projet

TechCare est une application web destinée à une entreprise spécialisée dans l'assistance, le dépannage et la maintenance informatique auprès des particuliers et des petites entreprises.

Ce projet a été réalisé dans le cadre d'une mise en situation professionnelle du Bloc 1 de la formation Concepteur Développeur d'Applications.

## 2. Objectif de l'application

L'objectif de TechCare est de faciliter l'accès aux prestations informatiques et de simplifier les demandes d'intervention des clients.

L'application permet de découvrir l'entreprise, de consulter les prestations et leurs tarifs, de sélectionner un service et de remplir un formulaire de demande d'intervention.

Cette première version fonctionne exclusivement côté navigateur. La transmission des demandes vers un serveur n'est pas prévue dans le périmètre actuel.

## 3. Technologies et outils utilisés

| Technologie / Outil | Utilisation |
|---|---|
| HTML5 | Structure sémantique de l'application |
| CSS3 | Mise en forme et identité graphique |
| JavaScript | Interactions et logique métier |
| Flexbox | Organisation des composants |
| CSS Grid | Organisation des grilles et formulaires |
| Media queries | Adaptation aux différents écrans |
| Figma | Conception des maquettes graphiques |
| Visual Studio Code | Développement du code source |
| PowerShell | Exécution des commandes |
| Live Server | Lancement local de l'application |
| Git | Gestion des versions du code source |
| GitHub | Hébergement du dépôt distant |
| DevTools | Vérification du fonctionnement et du responsive design |

## 4. Organisation des fichiers

```text
techcare/
├── index.html
├── css/
│   └── style.css
├── js/
│   └── app.js
├── assets/
│   ├── images/
│   └── icons/
├── docs/
│   ├── captures/
│   ├── maquettes/
│   └── bilan.md
├── .gitignore
└── README.md
```

### Rôle des fichiers et dossiers

- index.html : structure de l'interface utilisateur.
- css/style.css : présentation graphique et responsive design.
- js/app.js : logique métier, interactions et validation des données.
- assets/ : emplacement prévu pour les ressources graphiques.
- docs/captures/ : preuves de réalisation et captures d'écran.
- docs/maquettes/ : captures des maquettes Figma.
- docs/bilan.md : bilan personnel du projet.
- .gitignore : exclusion des fichiers non nécessaires au versionnement.
- README.md : documentation technique du projet.

## 5. Installation et lancement

### Prérequis

- Un navigateur web récent.
- Git pour récupérer le code source.
- Visual Studio Code.
- Extension Live Server pour le lancement local.

### Récupération du projet

```bash
git clone https://github.com/cedric-logistique/techcare.git
cd techcare
code .
```

### Lancement de l'application

1. Ouvrir le projet dans Visual Studio Code.
2. Effectuer un clic droit sur le fichier index.html.
3. Sélectionner Open with Live Server.
4. Consulter l'application dans le navigateur.

Adresse locale habituelle :

http://127.0.0.1:5500/index.html

L'application peut également être ouverte directement à partir du fichier index.html.

Aucune installation de dépendances JavaScript ni configuration de base de données n'est nécessaire.

## 6. Présentation des fonctionnalités

### 6.1 Catalogue des prestations

| Prestation | Tarif |
|---|---:|
| Diagnostic informatique | 29 € |
| Réparation ordinateur | 69 € |
| Suppression de logiciels indésirables | 49 € |
| Installation et configuration | 59 € |

Les prestations sont organisées dans un tableau d'objets JavaScript contenant un identifiant, un nom, un tarif, une description et une icône.

### 6.2 Fonctionnalités principales

- Présentation de l'entreprise.
- Affichage dynamique du catalogue.
- Consultation du tableau des tarifs.
- Recherche dynamique des prestations.
- Sélection d'une prestation.
- Affichage automatique du tarif correspondant.
- Formulaire de demande d'intervention.
- Validation des données saisies.
- Affichage des messages d'erreur.
- Récapitulatif avant confirmation.
- Modification de la demande.
- Confirmation simulée de la demande.

### 6.3 Responsive design

L'interface s'adapte aux ordinateurs, tablettes et smartphones grâce à Flexbox, CSS Grid et aux media queries.

Des effets de survol et de focus permettent également d'améliorer les interactions avec les composants.

## 7. Précautions de sécurité

### 7.1 Validation des données côté navigateur

Les données saisies sont contrôlées à l'aide de JavaScript et d'expressions régulières.

Les vérifications concernent :

- La présence des champs obligatoires.
- Le format du nom et du prénom.
- Le format de l'adresse électronique.
- Le format du numéro de téléphone.
- L'existence de la prestation sélectionnée.
- Une description contenant au minimum 20 caractères.

La validation côté navigateur ne suffit pas à sécuriser une application, car le code JavaScript peut être modifié, désactivé ou contourné par un utilisateur.

Une validation supplémentaire côté serveur serait donc indispensable dans une version connectée.

### 7.2 Protection contre les injections XSS

L'affichage direct des données utilisateur dans le HTML peut permettre l'injection et l'exécution de scripts malveillants.

Ces attaques peuvent notamment entraîner le vol de données, la modification de l'interface ou l'exécution d'actions non autorisées.

TechCare utilise document.createElement() et textContent pour construire les éléments et afficher les données saisies sous forme de texte.

La méthode innerHTML n'est pas utilisée pour afficher les informations du formulaire.

Un test d'injection XSS a été réalisé dans le champ description. Le contenu saisi apparaît comme du texte dans le récapitulatif, sans être interprété comme une balise HTML.

### 7.3 Traitement local du formulaire

La méthode event.preventDefault() empêche la soumission classique du formulaire.

Les informations sont traitées localement par JavaScript. La confirmation est simulée et aucune transmission réelle des demandes vers un serveur n'est implémentée.

### 7.4 Sécurité d'une future version serveur

Dans le cadre d'une évolution vers une application connectée à un serveur, les mesures suivantes seraient nécessaires :

- Validation systématique des données côté serveur.
- Vérification des prestations et des tarifs côté serveur.
- Utilisation de requêtes SQL paramétrées en cas d'utilisation d'une base de données.
- Sécurisation des communications avec HTTPS.
- Limitation de la taille des données saisies.
- Limitation du nombre de requêtes.
- Mise en place d'en-têtes de sécurité, notamment Content Security Policy (CSP).
- Authentification et contrôle des accès aux espaces privés.
- Protection des données personnelles des clients.

## 8. Difficultés rencontrées et solutions apportées

| Difficulté rencontrée | Solution apportée |
|---|---|
| Configuration initiale de Git | Configuration du nom et de l'adresse électronique |
| Connexion au dépôt distant | Création et configuration du dépôt GitHub |
| Erreur de chargement du favicon | Ajout d'une déclaration dans le HTML |
| Adaptation aux différents écrans | Utilisation de Flexbox, CSS Grid et media queries |
| Synchronisation des prestations et des tarifs | Centralisation des données dans un tableau JavaScript |
| Contrôle des informations saisies | Expressions régulières et messages d'erreur contextualisés |
| Risque d'injection XSS | Utilisation de textContent et réalisation d'un test |
| Répétition de règles CSS | Suppression des déclarations redondantes |

## 9. Améliorations envisageables

Les évolutions suivantes pourraient être proposées au client :

- Développement d'une API backend sécurisée.
- Mise en place d'une base de données.
- Enregistrement réel des demandes d'intervention.
- Création d'un espace client.
- Création d'un espace administrateur.
- Suivi de l'état des interventions.
- Notifications par courrier électronique.
- Mise en place de tests automatisés.
- Amélioration continue de l'accessibilité.
- Déploiement de l'application en production.

## Liens du projet

- GitHub : https://github.com/cedric-logistique/techcare
- Figma : https://www.figma.com/design/mrd3T75K2G13WrSkkbpm9n/Sans-titre?node-id=0-1&t=YKBzz2ukKImrCzQf-1

## Auteur

Cédric Junior ABOGHE NGUEMA

Projet pédagogique – CDA Bloc 1 – 2026.

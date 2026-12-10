
# Bilan personnel – Projet TechCare

**Candidat :** Cédric Junior ABOGHE NGUEMA  
**Formation :** Concepteur Développeur d'Applications (CDA)  
**Évaluation :** Bloc 1 – Développer une application sécurisée  
**Année :** 2026

## 1. Choix techniques effectués

Le développement de TechCare repose sur HTML5, CSS3 et JavaScript, conformément aux contraintes du cahier des charges. La séparation de ces technologies permet de distinguer la structure de l'application, sa présentation graphique et sa logique métier.

Figma a été utilisé pour concevoir les maquettes avant le développement. Flexbox, CSS Grid et les media queries ont permis de mettre en place une interface adaptée aux ordinateurs, tablettes et smartphones.

Git et GitHub ont été utilisés afin d'assurer le versionnement du code source et la traçabilité des différentes étapes du projet.

## 2. Difficultés rencontrées

Les premières difficultés ont concerné la configuration de Git et la connexion au dépôt distant GitHub. Une erreur de chargement du favicon a également été identifiée lors du lancement de l'application.

Le développement des fonctionnalités métier a nécessité une attention particulière concernant la synchronisation du catalogue, l'affichage automatique des tarifs, la validation des données saisies et la sécurisation de leur affichage.

## 3. Solutions apportées

La configuration de Git a été corrigée afin de permettre l'enregistrement et la publication des modifications sur GitHub.

Les prestations ont été centralisées dans un tableau d'objets JavaScript afin de faciliter leur gestion et de garantir la cohérence des tarifs affichés.

Des expressions régulières ont été utilisées pour contrôler les informations saisies dans le formulaire. Des messages d'erreur contextualisés permettent d'accompagner l'utilisateur dans la correction de ses données.

L'utilisation de createElement() et de textContent permet d'afficher les informations sans interpréter les données utilisateur comme du code HTML. Un test d'injection XSS a permis de vérifier ce comportement dans le récapitulatif.

## 4. Fonctionnalités réalisées

- Présentation de l'entreprise TechCare.
- Interface responsive.
- Catalogue dynamique des prestations.
- Tableau des tarifs.
- Recherche dynamique des prestations.
- Sélection d'une prestation.
- Affichage automatique du tarif.
- Formulaire de demande d'intervention.
- Validation des données saisies.
- Gestion des messages d'erreur.
- Récapitulatif de la demande.
- Modification de la demande.
- Confirmation simulée.
- Affichage sécurisé des données utilisateur.

## 5. Fonctionnalités non réalisées et limites

La version actuelle de TechCare fonctionne exclusivement côté navigateur.

Elle ne dispose pas de serveur backend, de base de données, de système d'authentification ni de mécanisme d'enregistrement réel des demandes.

Ces fonctionnalités ne sont pas exigées dans le périmètre de cette première version. Elles constituent des perspectives d'évolution du projet.

## 6. Améliorations proposées au client

Afin de faire évoluer TechCare vers une application complète, plusieurs améliorations pourraient être envisagées :

- Développement d'une API REST sécurisée.
- Mise en place d'une base de données relationnelle.
- Enregistrement et gestion des demandes d'intervention.
- Création d'un espace client sécurisé.
- Création d'un espace administrateur.
- Suivi de l'état des interventions.
- Notifications par courrier électronique.
- Mise en place de tests automatisés.
- Déploiement de l'application en production.

## 7. Conclusion personnelle

La réalisation du projet TechCare m'a permis de mobiliser les compétences du Bloc 1 du référentiel Concepteur Développeur d'Applications, depuis la préparation de l'environnement de travail jusqu'au développement des interfaces et des fonctionnalités métier.

Ce projet m'a également permis de renforcer ma compréhension de la programmation JavaScript, de la validation des données, du responsive design, des bonnes pratiques de sécurité et de la gestion du code source avec Git et GitHub.

Cette expérience constitue une base pour le développement futur d'applications web plus complètes intégrant une architecture frontend et backend sécurisée.

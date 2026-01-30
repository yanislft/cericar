

# CERICAR – Application de covoiturage

Projet réalisé dans le cadre du module **Architecture Web (AMS)** à l’Université d’Avignon.

CERICAR est une application web de covoiturage permettant aux utilisateurs de rechercher, proposer et réserver des trajets de manière simple et intuitive.

---

## 🚗 Fonctionnalités principales

- Inscription et connexion des utilisateurs
- Recherche de trajets (ville de départ, arrivée, nombre de places)
- Affichage dynamique des résultats via AJAX
- Réservation de voyages avec gestion automatique des places disponibles
- Proposition de trajets pour les conducteurs disposant d’un permis
- Page profil utilisateur :
  - historique des réservations
  - voyages proposés
- Navigation AJAX sans rechargement de page
- Système de notifications dynamiques
- Interface responsive avec Bootstrap 5

---

## 🧱 Architecture du projet

Le projet repose sur l’architecture **MVC du framework Yii2**.

```
controllers/    → logique métier
models/         → modèles ActiveRecord et formulaires
views/          → vues PHP / HTML
web/            → point d’entrée, JS, CSS, images
assets/         → gestion des ressources
config/         → configuration de l’application
```

---

## ⚙️ Technologies utilisées

- PHP 8
- Yii2 Framework
- PostgreSQL
- JavaScript (AJAX, jQuery)
- Bootstrap 5
- HTML5 / CSS3

---

## 🔁 Fonctionnement AJAX

- Recherche de voyages sans rechargement de page
- Réservation dynamique
- Proposition de voyage en AJAX
- Navigation interne du site sans rechargement
- Notifications affichées côté client

---

## 👤 Gestion des utilisateurs

- Authentification sécurisée
- Gestion de session Yii
- Différenciation des rôles :
  - passager
  - conducteur (permis requis)

---

## 📄 Pages principales

- Accueil
- Recherche de voyage
- Résultats dynamiques
- Connexion / Inscription
- Profil utilisateur
- Proposition de voyage
- Mentions légales
- Contact
- À propos

---

## 🧪 Base de données

Base de données PostgreSQL contenant notamment :

- internaute
- voyage
- reservation
- trajet
- typevehicule
- marquevehicule

Les relations sont gérées via **ActiveRecord (Yii2)**.

---

## 🎓 Cadre du projet

Projet pédagogique réalisé dans le cadre du cours :

**Architecture Web – AMS**  
Université d’Avignon

Objectifs :

- Comprendre l’architecture MVC
- Manipuler une base de données relationnelle
- Mettre en œuvre des requêtes AJAX
- Gérer l’authentification et les sessions
- Développer une application web complète

---

## 👨‍💻 Auteur

**Yanis Laftimi**  
Licence 3 Informatique – Université d’Avignon

---

## 📌 Remarque

Ce projet a été développé à des fins pédagogiques.  
Aucune utilisation commerciale n’est prévue.
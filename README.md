# 📚 KITABU - Plateforme de Location de Livres Académiques

**KITABU** ("livre" en swahili) est une solution web conçue pour faciliter l'accès aux ouvrages académiques pour les étudiants de l'**Université Protestante au Congo (UPC)**. Le projet vise à rendre le savoir plus accessible en proposant un système de réservation en ligne simple et efficace.

---

## 🚀 Fonctionnalités

* **Catalogue Dynamique** : Visualisation d'une large sélection d'ouvrages couvrant les mathématiques, l'algorithmique, le droit et l'économie.
* **Recherche Intuitive** : Filtrage en temps réel des livres par titre via une barre de recherche dédiée.
* **Système de Réservation** : Formulaire complet permettant de choisir un ouvrage, un point de retrait et une date précise.
* **Points de Retrait Locaux** : Informations détaillées sur les lieux de retrait, incluant la Bibliothèque de l'UPC et le Bureau du comité d'étudiants.
* **Interface Responsive** : Design moderne et épuré avec une navigation fluide adaptée aux besoins académiques.

## 🛠️ Technologies Utilisées

* **Frontend** : HTML5, CSS3 (Variables CSS, Grid, Flexbox).
* **Backend** : PHP
* **Scripting** : JavaScript (Vanilla JS) pour la gestion dynamique du catalogue et des interactions utilisateurs.
* **Base de données** : MySQL
* **Design & Ressources** : 
    * *Google Fonts* : Poppins & Playfair Display.
    * *Font Awesome* : Bibliothèque d'icônes pour l'interface.

## 📂 Structure du Projet

```text
kitabu2/
│
├── config/
│   └── database.php 
│
├── includes/
│   ├── header.php
│   ├── footer.php
│   └── functions.php
│
├── assets/
│   ├── css/
│   ├── styles.css
│   └── responsive.css
│   ├── js/
│   │   └── script.js
│   └── images/
│
├── auth/
│   ├── login.php
│   ├── register.php
│   ├── logout.php
│   └── auth_action.php
│
├── public/
│   ├── index.php
│   ├── catalogue.php
│   ├── points.php 
│   └── details_livre.php 
│
├── etudiant/
│   ├── dashboard.php
│   └── profil.php
│
├── gestionnaire/
│   ├── dashboard.php
│   └── gestion_action.php
│
└── admin/ 
    ├── dashboard.php
    ├── gerer_livres.php
    ├── gerer_utilisateurs.php
    └── admin_action.php

```
## 📝 À propos de KITABU

Le projet repose sur une vision claire : **Remettre le livre au cœur de l'apprentissage !**

> "KITABU est bien plus qu'une simple plateforme de location. C'est une solution locale pensée pour permettre à chaque étudiant d'avoir un accès rapide, abordable et flexible aux ouvrages essentiels à sa réussite."

---

### 🎓 Crédits

Projet développé par **Michael Akalefa** pour la communauté estudiantine de l'**Université Protestante au Congo (UPC)**.

---

*© 2026 KITABU - Tous droits réservés.*

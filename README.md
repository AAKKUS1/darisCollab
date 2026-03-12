# hotelManagerLyon_2026

Development of a management software for the Eden Hotel.  It will allow hotel employees to manage the reservation of rooms, restaurants, swimming pool, conference room, etc.

## Features
See [specifications](cahier-de-charge.pdf)

Vous êtes libres sur la disposition et le style mais l'application doit être responsive.

## Préparer / concevoir votre futur développement :
> modéliser le modèle conceptuel 
> modéliser le modèle logique 
> expliquer et argumenter la démarche à suivre pour développer la tâche demandée : 
   - découper en tâches unitaires et sous-tâches 
   - estimer le temps nécessaire pour réaliser les tâches

## Créer la maquette HTML/ CSS

## Le projet en MVC doit contenir au moins un héritage

## Créer quelques tests unitaires

##  Graphic chart
Title: #3F90D3; Title font: Kaushan Script Paragraph: #000 paragraph font: Pacifico Button: #3F90D3; Nav link: #3F90D3;

## Le projet est en binôme, il faut une branche par binôme avec vos 2 prénoms



## Fonctionnalités implémentées

- **Créer un voyage**  
  Ajoutez un nouveau voyage.
- **Afficher les voyage dispo**  
  Liste complète des voyage dans une vue catalogue.
- **Supprimer un voyage**  
  Supprimez définitivement un voyage de la base de données.
- **register user**
- **login user**
- **edit un voyage**  
  changer les données du nombre de personne, du nombre de semaine et de l'email si on le souhaite.

---

## Technologies utilisées

- **Langage** : PHP 8+
- **Base de données** : MySQL
- **Architecture** : MVC (Modèle-Vue-Contrôleur)
- **Autres** : HTML, CSS, PHPMYADMIN (sql), Composer

---

## Structure du projet

```
ProjetA2Phoenix2026/
├── public/
│ ├── .htaccess
│ ├── index.php
│ └── style.css
│
├── src/
│ ├── config/
│ │ └── config.php
│ │
│ ├── Controllers/
│ │ ├── UserController.php
│ │ └── VoyageController.php
│ │
│ ├── Models/
│ │ ├── Order.php
│ │ ├── User.php
│ │ ├── UserManager.php
│ │ ├── Voyage.php
│ │ └── VoyageManager.php
│ │
│ ├── Views/
│ │ ├── 404.php
│ │ ├── accueil.php
│ │ ├── catalogue.php
│ │ ├── confirmation.php
│ │ ├── contact.php
│ │ ├── edit.php
│ │ ├── layout.php
│ │ ├── login.php
│ │ ├── register.php
│ │ └── reservation.php
│ │
│ ├── Email.php
│ ├── helper.php
│ ├── Route.php
│ └── Router.php
│
├── Tests/
│
├── vendor/
│ ├── composer.json
│ └── composer.lock
│
├── phoenix (1).sql
|── Phoenix.mcd
└── Readme.md

```

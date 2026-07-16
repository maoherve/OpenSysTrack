# OpenSysTrack

OpenSysTrack est un projet Open Source de gestion de parc informatique développé dans le but de progresser en administration système, DevOps et développement Laravel.

Le projet est construit progressivement afin de comprendre les bonnes pratiques de développement, d'architecture et de gestion d'une application métier.

---

# Objectifs

* Gérer un inventaire informatique
* Suivre le cycle de vie des équipements
* Associer du matériel à des utilisateurs
* Construire une application Laravel moderne
* Utiliser Docker comme environnement de développement
* Découvrir les bonnes pratiques de conception

---

# Stack technique

* PHP 8.4
* Laravel 13
* PostgreSQL 17
* Nginx
* Docker / Docker Compose
* Blade
* Git

---

# Architecture Docker

Le projet est composé de trois conteneurs.

## PHP

Contient Laravel et exécute le code PHP.

Responsabilités :

* PHP-FPM
* Composer
* Artisan

---

## Nginx

Serveur Web.

Responsabilités :

* reçoit les requêtes HTTP
* sert les fichiers publics
* transmet les requêtes PHP à PHP-FPM

---

## PostgreSQL

Base de données.

Responsabilités :

* stockage des données
* persistance via un volume Docker

---

# Ce qui a été réalisé

## Infrastructure

* Docker Compose
* Image PHP personnalisée
* Conteneur Nginx
* Conteneur PostgreSQL
* Réseau Docker dédié
* Variables d'environnement

---

## Laravel

Installation complète de Laravel.

Configuration de :

* connexion PostgreSQL
* migrations
* modèles Eloquent
* contrôleurs
* routes

---

## Premier module : Assets

CRUD complet.

Fonctionnalités :

* création d'un équipement
* modification
* suppression
* affichage de la liste

---

# Structure MVC

Le module suit l'architecture MVC.

Model

```
Asset
```

Controller

```
AssetController
```

Views

```
assets/
    index.blade.php
    create.blade.php
    edit.blade.php
    _form.blade.php
```

---

# Formulaire partagé

Les formulaires Create et Edit utilisent un partial Blade.

```
assets/_form.blade.php
```

Cela évite la duplication du code.

---

# Form Requests

La validation est externalisée.

```
StoreAssetRequest
UpdateAssetRequest
```

Le contrôleur ne contient plus les règles de validation.

Il ne fait que :

* recevoir la requête
* créer ou modifier le modèle
* rediriger

---

# Enums

Deux Enums PHP sont utilisés.

## AssetStatus

Statuts possibles :

* Active
* Maintenance
* Stock
* Retired
* Lost

Chaque Enum possède une méthode :

```
label()
```

qui permet d'afficher un libellé utilisateur.

---

## AssetType

Types de matériel :

* Laptop
* Desktop
* Server
* Phone
* Tablet
* Monitor
* Printer
* Network
* Storage
* Other

L'utilisation des Enums évite les chaînes de caractères écrites "en dur" dans le projet.

---

# Eloquent

Le modèle Asset utilise :

* fillable
* casts

Exemple :

```
status -> AssetStatus
type -> AssetType
purchase_date -> date (Carbon)
purchase_price -> decimal
```

Les casts permettent à Laravel de convertir automatiquement les données provenant de la base de données.

---

# Validation

La validation est réalisée via les Form Requests.

Les règles comprennent notamment :

* champs obligatoires
* validation des Enums
* unicité du numéro de série
* validation des dates
* validation des nombres

---

# Blade

Le projet utilise :

* layouts simples
* partials
* directives Blade

Exemples :

```
@csrf
@method()
@foreach
@if
@include
@error
```

---

# Ce qui a été appris

## Docker

* images
* conteneurs
* volumes
* réseaux
* Docker Compose

Comprendre la différence entre :

Image

→ modèle de conteneur

Conteneur

→ instance en cours d'exécution

---

## Laravel

Comprendre :

* Routes
* Controllers
* Models
* Blade
* Eloquent
* Migrations
* Validation
* Form Requests
* Enums
* Mass Assignment
* Route Model Binding

---

## HTTP

Comprendre les méthodes :

GET

Afficher une page.

POST

Créer une ressource.

PUT/PATCH

Modifier une ressource.

DELETE

Supprimer une ressource.

---

## Sécurité

### CSRF

Chaque formulaire contient :

```
@csrf
```

Laravel vérifie que la requête provient bien du formulaire généré par l'application.

---

## Route Model Binding

Laravel transforme automatiquement :

```
/assets/5
```

en :

```
Asset $asset
```

sans écrire de requête SQL.

---

## Form Requests

Les contrôleurs restent légers.

Ils ne contiennent plus les règles de validation.

Cela respecte le principe de responsabilité unique (Single Responsibility Principle).

---

## Enum

Les Enums remplacent les chaînes de caractères.

Exemple :

Avant

```
active
maintenance
stock
```

Après

```
AssetStatus::ACTIVE
AssetStatus::MAINTENANCE
```

Les avantages :

* moins d'erreurs
* autocomplétion
* validation plus sûre
* code plus lisible

---

# À venir

Le projet continuera avec :

* utilisateurs
* affectation du matériel
* catégories
* localisation
* historique des mouvements
* authentification
* tableau de bord
* API REST
* tests
* CI/CD
* déploiement

---

# Objectif pédagogique

L'objectif n'est pas uniquement de produire une application fonctionnelle.

Chaque fonctionnalité est développée afin de comprendre :

* pourquoi Laravel fonctionne ainsi ;
* quelles sont les bonnes pratiques ;
* comment structurer un projet professionnel ;
* comment produire un code maintenable.

L'application évoluera progressivement jusqu'à devenir un véritable outil de gestion de parc informatique.

# Médiathèque (MédiaGest)

Application de gestion d'une médiathèque en PHP 8.2+ orienté objet, organisée selon une architecture MVC maison.

## Prérequis

- PHP >= 8.2
- Composer

## Installation

Depuis la racine du projet :

```bash
composer install
```

*(Si vous ajoutez des classes ou modifiez `composer.json`, pensez à relancer `composer dump-autoload`.)*

## Lancement

### Application web

Lancer le serveur PHP intégré **depuis la racine du projet** (là où se trouve `composer.json`) :

```bash
php -S localhost:8000 -t public
```

Ouvrir ensuite [http://localhost:8000](http://localhost:8000) dans le navigateur.

### Scénario en ligne de commande

Le scénario de test du modèle métier reste exécutable en terminal :

```bash
php scripts/scenario.php
```

## Routes disponibles

| Méthode | Adresse | Rôle |
| --- | --- | --- |
| `GET` | `/` | Redirige vers `/catalogue` (`302`) |
| `GET` | `/catalogue` | Liste des documents paginée (20 par page) |
| `GET` | `/catalogue/{id}` | Fiche détaillée d'un document (`404` si introuvable) |
| `GET` | *Toute autre adresse* | Page d'erreur `404` |

## Décisions de conception

- **Pagination hors limites (`?page=999`, `?page=abc`, `?page=-3`)** : dans `CatalogueController::liste()`, le numéro de page reçu depuis `$_GET['page']` est converti en entier puis borné entre `1` et `$nbPages` (`max(1, min($page, $nbPages))`).
  - `/catalogue?page=999` affiche donc la **dernière page** (et non une liste vide).
  - `/catalogue?page=abc` ou `/catalogue?page=-3` affiche la **première page** sans erreur.
- **Échappement XSS** : tout texte affiché dans les gabarits passe par la fonction `e()` (`htmlspecialchars(..., ENT_QUOTES, 'UTF-8')` dans `src/helpers.php`).

## Structure du projet

```text
mediatheque/
├── composer.json
├── public/               # Seul dossier exposé au navigateur
│   ├── index.php         # Point d'entrée unique et déclaration des routes
│   └── style.css
├── scripts/
│   └── scenario.php      # Scénario métier en ligne de commande
├── src/
│   ├── Controller/       # Contrôleurs (CatalogueController)
│   ├── Core/             # Noyau MVC (Router, View)
│   ├── Exception/        # Exceptions métier (MediathequeException et filles)
│   ├── Model/            # Modèle métier (Document, Livre, Dvd, Magazine, Membre, Emprunt, Statut...)
│   ├── Repository/       # Accès aux données (DocumentRepository, DocumentsEnMemoire)
│   ├── Service/          # Services métier (Bibliotheque)
│   └── helpers.php       # Fonction d'échappement e()
├── templates/            # Gabarits HTML
│   ├── layout.php        # Mise en page commune
│   ├── catalogue/        # liste.php, fiche.php
│   └── erreur/           # 404.php, 500.php
└── vendor/
```

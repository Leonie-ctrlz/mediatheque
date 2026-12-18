# Médiathèque (MédiaGest)

Application de gestion d'une médiathèque en PHP 8.2+ orienté objet, organisée selon une architecture MVC maison.

## Prérequis

- PHP >= 8.2, avec l'extension `pdo_mysql`
- Composer
- MySQL ou MariaDB (par exemple celui fourni avec XAMPP)

## Installation

Toutes les commandes se lancent depuis la racine du projet (là où se trouve `composer.json`).

**1. Installer les dépendances**

```bash
composer install
```

**2. Créer le fichier de configuration**

```bash
cp .env.example .env
```

Ouvrez ensuite `.env` et renseignez l'hôte, le nom de la base, l'utilisateur et le mot de passe de votre serveur MySQL. Ce fichier contient des secrets : il est exclu de Git par `.gitignore` et ne doit jamais être commité.

**3. Créer la base de données**

```bash
mysql -u root -p -e "CREATE DATABASE mediatheque CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci"
```

**4. Importer le schéma, puis le jeu de données**

L'ordre compte : le jeu de données remplit des tables qui doivent déjà exister.

```bash
mysql -u root -p mediatheque < database/schema.sql
```

```bash
mysql -u root -p mediatheque < database/jeu_de_donnees.sql
```

**5. Lancer le serveur** (voir la section « Lancement » ci-dessous)

```bash
php -S localhost:8000 -t public
```

> **Avec XAMPP sur macOS**, le client MySQL n'est pas dans le `PATH` : remplacez `mysql` par `/Applications/XAMPP/xamppfiles/bin/mysql`. Par défaut, l'utilisateur `root` de XAMPP n'a pas de mot de passe : retirez alors l'option `-p`.

**Repartir d'une base propre** : supprimez la base (`DROP DATABASE mediatheque`), puis refaites les étapes 3 et 4.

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

Deux scripts vérifient les repositories sur la base (ils nécessitent les étapes 2 à 4 de l'installation) :

```bash
php scripts/test_membre.php
```

```bash
php scripts/test_emprunt.php
```

`test_emprunt.php` travaille dans une transaction annulée à la fin : il ne modifie pas la base.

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
- **Document introuvable à l'enregistrement d'un emprunt** : si la clé étrangère `document_id` échoue, `PdoEmpruntRepository` lève une `DocumentIndisponibleException` avec le message « Document introuvable. ».
- **`EmpruntRepository::parMembre()`** ne renvoie que les emprunts **en cours** du membre (`rendu_le IS NULL`), pas l'historique.
- **Constantes `DUREE_PRET` et `PREFIXE`** : déclarées dans `Document` avec des valeurs invalides. Une classe fille qui oublie de les redéfinir est refusée dès sa construction (`LogicException`).

## Structure du projet

```text
mediatheque/
├── composer.json
├── .env.example          # Modèle de configuration de la base (à copier en .env)
├── database/
│   ├── schema.sql        # Structure des tables (documents, membres, emprunts)
│   └── jeu_de_donnees.sql # Données fictives de l'annexe A du CDC
├── public/               # Seul dossier exposé au navigateur
│   ├── index.php         # Point d'entrée unique et déclaration des routes
│   └── style.css
├── scripts/              # Scénarios et vérifications en ligne de commande
├── src/
│   ├── Controller/       # Contrôleurs (CatalogueController)
│   ├── Core/             # Noyau (Router, View, Database)
│   ├── Exception/        # Exceptions métier (MediathequeException et filles)
│   ├── Model/            # Modèle métier (Document, Livre, Dvd, Magazine, Membre, Emprunt, Statut...)
│   ├── Repository/       # Accès aux données : interfaces (DocumentRepository, MembreRepository,
│   │                     # EmpruntRepository) et implémentations PDO, plus DocumentsEnMemoire
│   ├── Service/          # Services métier (Bibliotheque)
│   └── helpers.php       # Fonction d'échappement e()
├── templates/            # Gabarits HTML
│   ├── layout.php        # Mise en page commune
│   ├── catalogue/        # liste.php, fiche.php
│   └── erreur/           # 404.php, 500.php
└── vendor/               # Dépendances Composer (non versionné)
```
## Diagramme de classes

```mermaid
classDiagram
    direction TB

    class Empruntable {
        <<interface>>
        +emprunter() void
        +rendre() void
        +estDisponible() bool
        +dureePret() int
    }
    class Document {
        <<abstract>>
        -titre string
        -reference string
        -statut Statut
        +depuisTableau(array) Document$
        +type()* string
        +createur()* string
    }
    class Statut {
        <<enum>>
        Disponible
        Emprunte
    }
    class Livre {
        DUREE_PRET = 21
        -auteur string
        -isbn string
    }
    class Dvd {
        DUREE_PRET = 7
        -realisateur string
        -dureeMinutes int
    }
    class Magazine {
        DUREE_PRET = 3
        -numero int
    }
    class LivreNumerique {
        +estDisponible() bool
    }
    class Membre {
        MAX_EMPRUNTS = 3
        -nom string
        -email string
        -numero_carte string
    }
    class Emprunt {
        -dateEmprunt DateTimeImmutable
        -dateRetourPrevue DateTimeImmutable
        -dateRetour DateTimeImmutable
        +cloturer(DateTimeImmutable) void
        +estEnRetard(DateTimeImmutable) bool
        +joursDeRetard(DateTimeImmutable) int
    }
    class Bibliotheque {
        +emprunter(Membre, Document, DateTimeImmutable) Emprunt
        +rendre(Emprunt, DateTimeImmutable) void
        +empruntsEnRetard(DateTimeImmutable) array
    }

    class DocumentRepository { <<interface>> }
    class MembreRepository { <<interface>> }
    class EmpruntRepository { <<interface>> }

    Empruntable <|.. Document
    Document <|-- Livre
    Document <|-- Dvd
    Document <|-- Magazine
    Livre <|-- LivreNumerique
    Document --> Statut
    Emprunt --> Document
    Emprunt --> Membre
    Bibliotheque --> EmpruntRepository

    DocumentRepository <|.. PdoDocumentRepository
    DocumentRepository <|.. DocumentsEnMemoire
    MembreRepository <|.. PdoMembreRepository
    EmpruntRepository <|.. PdoEmpruntRepository
    EmpruntRepository <|.. EmpruntsEnMemoire
    PdoEmpruntRepository --> DocumentRepository
    PdoEmpruntRepository --> MembreRepository

    CatalogueController --> DocumentRepository
    DocumentController --> DocumentRepository
    MembreController --> MembreRepository
    MembreController --> EmpruntRepository
    EmpruntController --> Bibliotheque
    EmpruntController --> EmpruntRepository
```
# Papeterie

Application web de gestion d'une papeterie, développée avec PHP, FlightPHP et SQLite.

## Prérequis

- PHP 8.2 ou supérieur
- Composer 2
- L'extension PHP `pdo_sqlite`
- (Facultatif) le programme `sqlite3` pour recréer la base depuis les scripts

Vérifier que PHP et son extension SQLite sont disponibles :

```bash
php -v
php -m | grep -i sqlite
```

## Installation

Cloner le dépôt, puis installer les dépendances PHP :

```bash
git clone https://github.com/PAO-create4259/PAPETERIE.git
cd PAPETERIE
composer install
```

La configuration de la connexion SQLite se trouve dans `app/config/config.php`. Elle pointe vers `base SQLite/papeterie.db`, incluse dans le dépôt.

Si la base est absente et que `sqlite3` est installé, la recréer depuis la racine du projet :

```bash
sqlite3 "base SQLite/papeterie.db" < "base SQLite/schema.sql"
sqlite3 "base SQLite/papeterie.db" < "base SQLite/seed.sql"
```

Ces commandes créent le schéma et ajoutent les données de démonstration. Ne les exécutez pas sur une base contenant des données à conserver.

## Lancer le projet

Depuis la racine du dépôt :

```bash
composer start
```

Ouvrir ensuite [http://localhost:8000](http://localhost:8000) dans un navigateur. Pour consulter la liste des clients, aller sur [http://localhost:8000/admin/customers](http://localhost:8000/admin/customers).

Si le port 8000 est déjà utilisé, lancer le serveur sur un autre port :

```bash
php -S localhost:8001 -t public
```

Puis ouvrir [http://localhost:8001](http://localhost:8001).

## Structure du projet

- `app/config/` : configuration, services et routes FlightPHP
- `app/controllers/` : contrôleurs de l'application
- `app/models/` : accès aux données
- `app/views/` : vues PHP
- `base SQLite/` : base de données et scripts SQL de création et de démonstration
- `public/` : point d'entrée web de l'application

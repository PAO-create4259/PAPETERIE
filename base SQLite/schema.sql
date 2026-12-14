PRAGMA foreign_keys = ON;

--1. TABLE USERS

CREATE TABLE users (
    id              INTEGER PRIMARY KEY AUTOINCREMENT,
    name            TEXT NOT NULL,
    email           TEXT NOT NULL UNIQUE,
    password_hash   TEXT NOT NULL,
    first_name      TEXT NOT NULL DEFAULT '',
    phone           TEXT NOT NULL DEFAULT '',
    city            TEXT NOT NULL DEFAULT '',

    role            TEXT NOT NULL DEFAULT 'visitor'
                    CHECK (role IN ('visitor', 'user', 'manager', 'admin')),

    is_active       INTEGER NOT NULL DEFAULT 1
                    CHECK (is_active IN (0, 1)),

    failed_attempts INTEGER NOT NULL DEFAULT 0
                    CHECK (failed_attempts >= 0),

    locked_until    TEXT,

    created_at      TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at      TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);


    --indique si le compte de l'utilisateur est actif(imaginons qu'un employé quitte la papeterie)
    is_active       INTEGER NOT NULL DEFAULT 1
                    CHECK (is_active IN (0, 1)),

    --Cette colonne compte le nombre de tentatives de connexion échouées(un mauvais mot de passe)
    failed_attempts INTEGER NOT NULL DEFAULT 0
                    CHECK (failed_attempts >= 0),

    --Cette colonne indique jusqu'à quelle date et heure un compte est temporairement bloqué.Elle est liée à failed_attempts.
    locked_until    TEXT,

    --Enregistre automatiquement la date et l'heure de création du compte.
    created_at      TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    --Enregistre automatiquement la date et l'heure de la modification  du compte.
    updated_at      TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- 2. TABLE PASSWORD_RESETS
-- Il est utilisé au cas ou un utilisateur a oublié le mot de passe
CREATE TABLE password_resets (
    id          INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id     INTEGER NOT NULL,
    token_hash  TEXT NOT NULL UNIQUE,
    expires_at  TEXT NOT NULL,
    used_at     TEXT,

    CONSTRAINT fk_reset_user
        FOREIGN KEY (user_id)
        REFERENCES users(id)
        ON DELETE CASCADE
);

---- 3. TABLE CUSTOMERS/customer
CREATE TABLE customers (
    id          INTEGER PRIMARY KEY AUTOINCREMENT,
    first_name  TEXT NOT NULL,
    last_name   TEXT NOT NULL,
    email       TEXT UNIQUE,
    phone       TEXT,
    address     TEXT,
    city        TEXT,
    
    --permet de savoir quel utilisateur a enregistré le client dans la base de données.
    created_by  INTEGER,

    created_at  TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at  TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,

    --relation entre les tables customers et users.
    CONSTRAINT fk_customer_user
        FOREIGN KEY (created_by)
        REFERENCES users(id)
        ON DELETE SET NULL
);

--Cette instruction crée un index pour accélérer les recherches de clients par nom et prénom.
CREATE INDEX idx_customer_name
ON customers(last_name, first_name);

-- 4. TABLE CATEGORIES
CREATE TABLE categories (
    id          INTEGER PRIMARY KEY AUTOINCREMENT,
    name        TEXT NOT NULL UNIQUE,
    description TEXT,
    created_at  TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);

--5. TABLE PRODUCTS
CREATE TABLE products (
    id          INTEGER PRIMARY KEY AUTOINCREMENT,
    reference   TEXT NOT NULL UNIQUE,
    name        TEXT NOT NULL,
    description TEXT,

    --prix unitaire
    unit_price  NUMERIC NOT NULL
                CHECK (unit_price >= 0),

    --quantité disponible
    stock       INTEGER NOT NULL DEFAULT 0
                CHECK (stock >= 0),

    --c'est pour décider si on veut commercialiser ou pas le produitt
    is_active   INTEGER NOT NULL DEFAULT 1
                CHECK (is_active IN (0, 1)),
    

    --lien de l'image du produit
    image       TEXT,

    --catégorie
    category_id INTEGER NOT NULL,

    created_at  TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at  TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_product_category
        FOREIGN KEY (category_id)
        REFERENCES categories(id)
        ON DELETE RESTRICT
);

--accélerer les recherches de produits par leur nom
CREATE INDEX idx_product_name
ON products(name);

--6.TABLE ORDERS ;la gestion des commandes
CREATE TABLE orders (
    id           INTEGER PRIMARY KEY AUTOINCREMENT,
    customer_id  INTEGER NOT NULL,

    --Identifie l'utilisateur qui a enregistré la commande.
    created_by   INTEGER,

   status TEXT NOT NULL DEFAULT 'en_attente'
    CHECK (
        status IN (
            'en_attente',
            'confirmee',
            'livree',
            'annulee'
        )
    ),

    --Représente le montant total de la commande.
    total_amount NUMERIC NOT NULL DEFAULT 0
                 CHECK (total_amount >= 0),

    --Permet d'ajouter des remarques concernant la commande
    notes        TEXT,

    ordered_at   TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at   TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_order_customer
        FOREIGN KEY (customer_id)
        REFERENCES customers(id)
        ON DELETE RESTRICT,

    CONSTRAINT fk_order_user
        FOREIGN KEY (created_by)
        REFERENCES users(id)
        ON DELETE SET NULL
);

--Permet d'accélérer les recherches de commandes par date et par status
CREATE INDEX idx_order_date
ON orders(ordered_at);

CREATE INDEX idx_order_status
ON orders(status);

-- 7. TABLE ORDER_LINES
-- Détails des commandes
CREATE TABLE order_lines (
    id         INTEGER PRIMARY KEY AUTOINCREMENT,
    order_id   INTEGER NOT NULL,
    product_id INTEGER NOT NULL,

    quantity   INTEGER NOT NULL
               CHECK (quantity > 0),

    --représente le prix du produit au moment où le client passe sa commande.
    unit_price NUMERIC NOT NULL
               CHECK (unit_price >= 0),

    --représente le montant total d'une ligne de commande.
    line_total NUMERIC NOT NULL,
    line_total NUMERIC NOT NULL
    CHECK (line_total >= 0),

    --Elle signifie qu'un même produit ne peut apparaître qu'une seule fois dans une même commande.
    UNIQUE (order_id, product_id),

    CONSTRAINT fk_line_order
        FOREIGN KEY (order_id)
        REFERENCES orders(id)
        ON DELETE CASCADE,

    CONSTRAINT fk_line_product
        FOREIGN KEY (product_id)
        REFERENCES products(id)
        ON DELETE RESTRICT
);

--8. TABLE AUDIT_LOGS
-- Historique des actions

CREATE TABLE audit_logs (
    id         INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id    INTEGER,

    action     TEXT NOT NULL,
    entity     TEXT NOT NULL,
    entity_id  INTEGER,

    details    TEXT,

    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_audit_user
        FOREIGN KEY (user_id)
        REFERENCES users(id)
        ON DELETE SET NULL
);

CREATE INDEX idx_audit_date
ON audit_logs(created_at);

CREATE INDEX idx_order_customer
ON orders(customer_id);

CREATE INDEX idx_order_created_by
ON orders(created_by);

CREATE INDEX idx_order_line_order
ON order_lines(order_id);

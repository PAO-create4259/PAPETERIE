PRAGMA foreign_keys = ON;

-- =========================================
-- 1. UTILISATEURS
-- =========================================

INSERT INTO users (name, email, password_hash, role)
VALUES
('Rakoto', 'admin@papeterie.mg', 'HASH_ADMIN', 'admin'),
('Rabe', 'gestionnaire@papeterie.mg', 'HASH_MANAGER', 'manager'),
('Andry', 'andry@gmail.com', 'HASH_CLIENT', 'user');


-- =========================================
-- 2. CLIENTS
-- =========================================

INSERT INTO customers
(first_name, last_name, email, phone, address, city, created_by)
VALUES
('Hery', 'Rakoto', 'hery@gmail.com', '0341234567',
 'Analamahitsy', 'Antananarivo', 2),

('Miora', 'Rasoa', 'miora@gmail.com', '0331234567',
 'Ankadifotsy', 'Antananarivo', 2),

('Fara', 'Andria', 'fara@gmail.com', '0321234567',
 'Ambohijatovo', 'Antananarivo', 2),

('Tiana', 'Rabe', 'tiana@gmail.com', '0347654321',
 'Ivandry', 'Antananarivo', 2),

('Niry', 'Rakoto', 'niry@gmail.com', '0337654321',
 'Ankorondrano', 'Antananarivo', 2);

-- 100 clients supplémentaires pour les essais de recherche et de pagination.
WITH RECURSIVE serie(n) AS (
    SELECT 1
    UNION ALL
    SELECT n + 1 FROM serie WHERE n < 100
)
INSERT INTO customers
(first_name, last_name, email, phone, address, city, created_by, created_at, updated_at)
SELECT
    'Client test',
    printf('Papeterie %03d', n),
    printf('client.test.%03d@example.test', n),
    printf('034%07d', n),
    printf('Adresse de test %03d', n),
    CASE n % 5
        WHEN 0 THEN 'Antananarivo'
        WHEN 1 THEN 'Toamasina'
        WHEN 2 THEN 'Fianarantsoa'
        WHEN 3 THEN 'Mahajanga'
        ELSE 'Antsirabe'
    END,
    2,
    datetime('now', printf('-%d days', n)),
    datetime('now', printf('-%d days', n))
FROM serie;


-- =========================================
-- 3. CATEGORIES
-- =========================================

INSERT INTO categories (name, description)
VALUES
('Stylos', 'Stylos et instruments pour écrire'),
('Cahiers', 'Cahiers et blocs-notes'),
('Papier', 'Ramettes et feuilles de papier'),
('Dessin', 'Matériel de dessin et de coloriage'),
('Accessoires', 'Accessoires et fournitures scolaires');


-- =========================================
-- 4. PRODUITS
-- =========================================

INSERT INTO products
(reference, name, description, unit_price, stock, category_id, image)
VALUES

('STY001', 'Stylo bleu', 'Stylo à bille bleu', 1000, 100, 1, 'images/stylo_bleu.jpg'),

('STY002', 'Stylo rouge', 'Stylo à bille rouge', 1000, 80, 1, 'images/stylo_rouge.jpg'),

('STY003', 'Stylo noir', 'Stylo à bille noir', 1000, 90, 1, 'images/stylo_noir.jpg'),

('CAH001', 'Cahier 100 pages', 'Cahier scolaire de 100 pages', 2500, 50, 2, 'images/cahier_100.jpg'),

('CAH002', 'Cahier 200 pages', 'Cahier scolaire de 200 pages', 4500, 40, 2, 'images/cahier_200.jpg'),

('PAP001', 'Ramette A4', 'Papier blanc format A4, 500 feuilles', 25000, 30, 3, 'images/ramette_a4.jpg'),

('DES001', 'Crayon de couleur', 'Boîte de 12 crayons de couleur', 8000, 25, 4, 'images/crayons.jpg'),

('DES002', 'Crayon à papier', 'Crayon à papier HB', 800, 100, 4, 'images/crayon_hb.jpg'),

('ACC001', 'Gomme', 'Gomme blanche scolaire', 500, 120, 5, 'images/gomme.jpg'),

('ACC002', 'Règle 30 cm', 'Règle graduée de 30 cm', 1500, 60, 5, 'images/regle.jpg');

-- 100 produits supplémentaires pour les essais de recherche et de pagination.
WITH RECURSIVE serie(n) AS (
    SELECT 1
    UNION ALL
    SELECT n + 1 FROM serie WHERE n < 100
)
INSERT INTO products
(reference, name, description, unit_price, stock, is_active, category_id, created_at, updated_at)
SELECT
    printf('TEST%03d', n),
    printf('Produit de test %03d', n),
    printf('Produit de test pour la recherche %03d', n),
    500 + n * 100,
    10 + n,
    CASE WHEN n % 10 = 0 THEN 0 ELSE 1 END,
    ((n - 1) % 5) + 1,
    datetime('now', printf('-%d days', n)),
    datetime('now', printf('-%d days', n))
FROM serie;


-- =========================================
-- 5. COMMANDES
-- =========================================

INSERT INTO orders
(customer_id, created_by, status, total_amount, notes)
VALUES

(1, 2, 'livree', 8000, 'Commande remise au client'),

(2, 2, 'confirmee', 14000, 'Commande confirmée'),

(3, 2, 'en_attente', 5000, 'En attente de validation'),

(4, 2, 'annulee', 9000, 'Commande annulée par le client');


-- =========================================
-- 6. DETAILS DES COMMANDES
-- =========================================

-- Commande 1 : Hery
-- 5 stylos bleus + 2 cahiers de 100 pages

INSERT INTO order_lines
(order_id, product_id, quantity, unit_price, line_total)
VALUES
(1, 1, 5, 1000, 5000),
(1, 4, 1, 2500, 2500),
(1, 9, 1, 500, 500);


-- Commande 2 : Miora
-- 2 cahiers de 200 pages + 5 stylos rouges

INSERT INTO order_lines
(order_id, product_id, quantity, unit_price, line_total)
VALUES
(2, 5, 2, 4500, 9000),
(2, 2, 5, 1000, 5000);


-- Commande 3 : Fara
-- 2 cahiers de 100 pages

INSERT INTO order_lines
(order_id, product_id, quantity, unit_price, line_total)
VALUES
(3, 4, 2, 2500, 5000);


-- Commande 4 : Tiana
-- 2 cahiers de 200 pages

INSERT INTO order_lines
(order_id, product_id, quantity, unit_price, line_total)
VALUES
(4, 5, 2, 4500, 9000);


-- =========================================
-- 7. HISTORIQUE DES ACTIONS
-- =========================================

INSERT INTO audit_logs
(user_id, action, entity, entity_id, details)
VALUES

(1, 'creation', 'users', 2,
 'Création du compte gestionnaire'),

(2, 'creation', 'customers', 1,
 'Ajout du client Hery Rakoto'),

(2, 'creation', 'products', 1,
 'Ajout du produit Stylo bleu'),

(2, 'creation', 'orders', 1,
 'Création de la commande numéro 1');

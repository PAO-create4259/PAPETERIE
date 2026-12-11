<?php

namespace app\models;

use flight\database\PdoWrapper;

/**
 * Accès à la table "products".
 * Le modèle ne connaît que SQL ; il ne sait rien du HTML ni des routes.
 */
class Product {

	protected PdoWrapper $db;

	public function __construct(PdoWrapper $db) {
		$this->db = $db;
	}

	// MODIFICATION ÉTAPE 3 : comptage des produits selon les filtres.
public function count(array $filters = []): int {
	$sql = "SELECT COUNT(*) FROM products p WHERE 1=1";
	$params = [];

	if (!empty($filters['q'])) {
		$sql .= " AND (p.name LIKE ? OR p.reference LIKE ?)";
		$search = '%' . $filters['q'] . '%';
		$params[] = $search;
		$params[] = $search;
	}

	if (!empty($filters['category_id'])) {
		$sql .= " AND p.category_id = ?";
		$params[] = (int) $filters['category_id'];
	}

	if (!empty($filters['date_from'])) {
		$sql .= " AND date(p.created_at) >= date(?)";
		$params[] = $filters['date_from'];
	}

	if (!empty($filters['date_to'])) {
		$sql .= " AND date(p.created_at) <= date(?)";
		$params[] = $filters['date_to'];
	}

	return (int) $this->db->fetchField($sql, $params);
}

// MODIFICATION ÉTAPE 3 : récupération des produits filtrés et triés côté serveur.
public function getPage(int $page, int $perPage, array $filters = []): array {
	$limit = max(1, $perPage);
	$offset = max(0, ($page - 1) * $limit);

	$sql = "SELECT p.id, p.reference, p.name, p.unit_price, p.stock,
	               p.is_active, p.image, p.created_at,
	               c.name AS category_name
	        FROM products p
	        JOIN categories c ON c.id = p.category_id
	        WHERE 1=1";

	$params = [];

	if (!empty($filters['q'])) {
		$sql .= " AND (p.name LIKE ? OR p.reference LIKE ?)";
		$search = '%' . $filters['q'] . '%';
		$params[] = $search;
		$params[] = $search;
	}

	if (!empty($filters['category_id'])) {
		$sql .= " AND p.category_id = ?";
		$params[] = (int) $filters['category_id'];
	}

	if (!empty($filters['date_from'])) {
		$sql .= " AND date(p.created_at) >= date(?)";
		$params[] = $filters['date_from'];
	}

	if (!empty($filters['date_to'])) {
		$sql .= " AND date(p.created_at) <= date(?)";
		$params[] = $filters['date_to'];
	}

	// Tri alphabétique demandé : A vers Z.
	$sql .= " ORDER BY p.name COLLATE NOCASE ASC, p.id ASC";
	$sql .= " LIMIT $limit OFFSET $offset";

	return $this->db->fetchAll($sql, $params);
}

	/** Un produit, sa catégorie et le nombre de lignes de commande qui le contiennent ; null s'il n'existe pas. */
	public function find(int $id): ?array {
		$rows = $this->db->fetchAll(
			"SELECT p.*, c.name AS category_name,
			        (SELECT COUNT(*) FROM order_lines l WHERE l.product_id = p.id) AS lines_count
			 FROM products p
			 JOIN categories c ON c.id = p.category_id
			 WHERE p.id = ?
			 LIMIT 1",
			[ $id ]
		);
		if (count($rows) === 0) {
			return null;
		}
		$row = $rows[0];
		return is_array($row) ? $row : $row->getData();
	}

	/** Cette référence est-elle déjà prise par un AUTRE produit ? */
	public function referenceTaken(string $reference, int $exceptId = 0): bool {
		return (int) $this->db->fetchField(
			'SELECT COUNT(*) FROM products WHERE reference = ? AND id <> ?',
			[ $reference, $exceptId ]
		) > 0;
	}

	/** Crée un produit et retourne son identifiant. */
	public function create(array $d): int {
		$this->db->runQuery(
			'INSERT INTO products (reference, name, description, unit_price, stock, is_active, image, category_id)
			 VALUES (?, ?, ?, ?, ?, ?, ?, ?)',
			[ $d['reference'], $d['name'], $d['description'], $d['unit_price'], $d['stock'], $d['is_active'], $d['image'], $d['category_id'] ]
		);
		return (int) $this->db->lastInsertId();
	}

	/** Met à jour un produit (pas de trigger dans la base : updated_at est renseigné ici). */
	public function update(int $id, array $d): void {
		$this->db->runQuery(
			'UPDATE products
			 SET reference = ?, name = ?, description = ?, unit_price = ?, stock = ?, is_active = ?, image = ?,
			     category_id = ?, updated_at = CURRENT_TIMESTAMP
			 WHERE id = ?',
			[ $d['reference'], $d['name'], $d['description'], $d['unit_price'], $d['stock'], $d['is_active'], $d['image'], $d['category_id'], $id ]
		);
	}
}
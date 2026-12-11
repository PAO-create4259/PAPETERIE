<?php

namespace app\models;

use flight\database\PdoWrapper;

/**
 * Accès à la table "customers".
 * Le modèle ne connaît que SQL ; il ne sait rien du HTML ni des routes.
 */
class Customer {

	protected PdoWrapper $db;

	public function __construct(PdoWrapper $db) {
		$this->db = $db;
	}

	// MODIFICATION ÉTAPE 3 : compter les clients selon les filtres.
public function count(array $filters = []): int {
	$sql = "SELECT COUNT(*) FROM customers c WHERE 1=1";
	$params = [];

	if (!empty($filters['q'])) {
		$sql .= " AND (
			c.first_name LIKE ?
			OR c.last_name LIKE ?
			OR c.email LIKE ?
			OR c.phone LIKE ?
			OR c.city LIKE ?
		)";

		$search = '%' . $filters['q'] . '%';

		for ($i = 0; $i < 5; $i++) {
			$params[] = $search;
		}
	}

	if (!empty($filters['status']) && $filters['status'] === 'with_orders') {
		$sql .= " AND EXISTS (
			SELECT 1 FROM orders o WHERE o.customer_id = c.id
		)";
	}

	if (!empty($filters['status']) && $filters['status'] === 'without_orders') {
		$sql .= " AND NOT EXISTS (
			SELECT 1 FROM orders o WHERE o.customer_id = c.id
		)";
	}

	if (!empty($filters['date_from'])) {
		$sql .= " AND date(c.created_at) >= date(?)";
		$params[] = $filters['date_from'];
	}

	if (!empty($filters['date_to'])) {
		$sql .= " AND date(c.created_at) <= date(?)";
		$params[] = $filters['date_to'];
	}

	return (int) $this->db->fetchField($sql, $params);
}

// MODIFICATION ÉTAPE 3 : liste des clients filtrés avec pagination.
public function getPage(int $page, int $perPage, array $filters = []): array {
	$limit = max(1, $perPage);
	$offset = max(0, ($page - 1) * $limit);

	$sql = "SELECT c.id, c.first_name, c.last_name, c.email,
	               c.phone, c.city, c.created_at,
	               (SELECT COUNT(*) FROM orders o
	                WHERE o.customer_id = c.id) AS orders_count
	        FROM customers c
	        WHERE 1=1";

	$params = [];

	if (!empty($filters['q'])) {
		$sql .= " AND (
			c.first_name LIKE ?
			OR c.last_name LIKE ?
			OR c.email LIKE ?
			OR c.phone LIKE ?
			OR c.city LIKE ?
		)";

		$search = '%' . $filters['q'] . '%';

		for ($i = 0; $i < 5; $i++) {
			$params[] = $search;
		}
	}

	if (!empty($filters['status']) && $filters['status'] === 'with_orders') {
		$sql .= " AND EXISTS (
			SELECT 1 FROM orders o WHERE o.customer_id = c.id
		)";
	}

	if (!empty($filters['status']) && $filters['status'] === 'without_orders') {
		$sql .= " AND NOT EXISTS (
			SELECT 1 FROM orders o WHERE o.customer_id = c.id
		)";
	}

	if (!empty($filters['date_from'])) {
		$sql .= " AND date(c.created_at) >= date(?)";
		$params[] = $filters['date_from'];
	}

	if (!empty($filters['date_to'])) {
		$sql .= " AND date(c.created_at) <= date(?)";
		$params[] = $filters['date_to'];
	}

	$sql .= " ORDER BY c.last_name COLLATE NOCASE ASC,
	                 c.first_name COLLATE NOCASE ASC, c.id ASC";

	$sql .= " LIMIT $limit OFFSET $offset";

	return $this->db->fetchAll($sql, $params);
}

	//trouver la page détaillé d'un client
	public function find(int $id): ?array {
		$rows = $this->db->fetchAll(
			"SELECT c.*,
			        u.name AS created_by_name,
			        (SELECT COUNT(*) FROM orders o WHERE o.customer_id = c.id) AS orders_count
			 FROM customers c
			 LEFT JOIN users u ON u.id = c.created_by
			 WHERE c.id = ?
			 LIMIT 1",
			[ $id ]
		);
 
		if (count($rows) === 0) {
			return null;
		}
		$row = $rows[0];
		return is_array($row) ? $row : $row->getData();
	}

	//Modifier un client
	public function update(int $id, array $data): void {
		$this->db->runQuery(
			'UPDATE customers
			 SET first_name = ?, last_name = ?, email = ?, phone = ?, address = ?, city = ?,
			     updated_at = CURRENT_TIMESTAMP
			 WHERE id = ?',
			[
				$data['first_name'],
				$data['last_name'],
				$data['email'] !== '' ? $data['email'] : null,
				$data['phone'] !== '' ? $data['phone'] : null,
				$data['address'] !== '' ? $data['address'] : null,
				$data['city'] !== '' ? $data['city'] : null,
				$id,
			]
		);
	}

	public function delete(int $id): void {
		$this->db->runQuery('DELETE FROM customers WHERE id = ?', [ $id ]);
	}
	//insérer un client
	public function create(array $data): int {
		$this->db->runQuery(
			'INSERT INTO customers (first_name, last_name, email, phone, address, city)
			 VALUES (?, ?, ?, ?, ?, ?)',
			[
				$data['first_name'],
				$data['last_name'],
				$data['email'] !== '' ? $data['email'] : null,
				$data['phone'] !== '' ? $data['phone'] : null,
				$data['address'] !== '' ? $data['address'] : null,
				$data['city'] !== '' ? $data['city'] : null,
			]
		);

		return (int) $this->db->lastInsertId();
	}
}
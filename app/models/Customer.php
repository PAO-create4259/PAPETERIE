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

	public function count(): int {
		return (int) $this->db->fetchField('SELECT COUNT(*) FROM customers');
	}

	/**
	 * Une page de clients, triés par nom puis prénom.
	 * LIMIT et OFFSET sont forcés en entiers : on ne les passe pas en paramètre texte.
	 */
	public function getPage(int $page, int $perPage): array {
		$limit  = max(1, $perPage);
		$offset = max(0, ($page - 1) * $limit);

		return $this->db->fetchAll(
			"SELECT id, first_name, last_name, email, phone, city, created_at
			 FROM customers
			 ORDER BY last_name, first_name, id
			 LIMIT $limit OFFSET $offset"
		);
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
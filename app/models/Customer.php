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
}
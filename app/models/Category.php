<?php

namespace app\models;

use flight\database\PdoWrapper;

/** Accès à la table "categories" (ici : seulement ce dont les produits ont besoin). */
class Category {

	protected PdoWrapper $db;

	public function __construct(PdoWrapper $db) {
		$this->db = $db;
	}

	/** Toutes les catégories, pour la liste déroulante du formulaire produit. */
	public function all(): array {
		return $this->db->fetchAll('SELECT id, name FROM categories ORDER BY name');
	}

	public function find(int $id): ?array {
		$rows = $this->db->fetchAll('SELECT id, name FROM categories WHERE id = ? LIMIT 1', [ $id ]);
		if (count($rows) === 0) {
			return null;
		}
		$row = $rows[0];
		return is_array($row) ? $row : $row->getData();
	}

	public function exists(int $id): bool {
		return (int) $this->db->fetchField('SELECT COUNT(*) FROM categories WHERE id = ?', [ $id ]) > 0;
	}
}
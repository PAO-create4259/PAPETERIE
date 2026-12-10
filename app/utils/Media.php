<?php

namespace app\utils;

class Media {

	/**
	 * URL publique de l'image d'un produit, ou null si elle est absente.
	 * - le chemin en base doit ressembler à "images/nom_du_fichier.jpg" (aucun "..", aucun sous-dossier) ;
	 * - le fichier doit exister dans public/images/ : sinon la vue affiche un texte à la place.
	 */
	public static function productImage(?string $path): ?string {
		if (!$path || !preg_match('#^images/[A-Za-z0-9_-]+\.(jpe?g|png|webp)$#i', $path)) {
			return null;
		}
		return is_file(dirname(__DIR__, 2) . '/public/' . $path) ? '/' . $path : null;
	}
}
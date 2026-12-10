<?php
use app\utils\Media;

$e = fn($v) => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
$money = fn($v) => number_format((float) $v, fmod((float) $v, 1) == 0 ? 0 : 2, ',', ' ') . ' Ar';
// SQLite enregistre CURRENT_TIMESTAMP en UTC : on convertit vers le fuseau de l'application pour l'affichage
$date = function (?string $v) use ($e): string {
	if (!$v) { return '—'; }
	$d = new DateTime($v, new DateTimeZone('UTC'));
	$d->setTimezone(new DateTimeZone(date_default_timezone_get()));
	return $e($d->format('d/m/Y H:i'));
};
$img = Media::productImage($product['image']);
?>
<section class="product-detail-page">
	<a class="product-detail-back" href="/products">&larr; Retour au catalogue</a>

	<article class="product-detail-card">
		<div class="product-detail-image-wrap">
			<?php if ($img) { ?>
				<img class="product-detail-image" src="<?= $e($img) ?>" alt="<?= $e($product['name']) ?>">
			<?php } else { ?>
				<div class="product-detail-image-placeholder">Aucune image pour ce produit.</div>
			<?php } ?>
		</div>

		<div class="product-detail-content">
			<div class="product-detail-kicker">
				<span class="product-detail-category"><?= $e($product['category_name']) ?></span>
				<span class="product-detail-reference">Réf. : <?= $e($product['reference']) ?></span>
			</div>

			<h1><?= $e($product['name']) ?></h1>

			<p class="product-detail-status<?= (int) $product['is_active'] === 1 ? ' is-active' : ' is-inactive' ?>">
				<?= (int) $product['is_active'] === 1 ? 'Commercialisé' : 'Non commercialisé' ?>
			</p>

			<p class="product-detail-price"><?= $e($money($product['unit_price'])) ?></p>
			<p class="product-detail-description"><?= nl2br($e($product['description'] ?: 'Aucune description pour ce produit.')) ?></p>

			<div class="product-detail-stock">
				<strong>Disponibilité en boutique :</strong>
				<span class="<?= (int) $product['stock'] > 0 ? 'is-available' : 'is-unavailable' ?>">
					<?= (int) $product['stock'] === 0 ? 'Rupture de stock' : (int) $product['stock'] . ' exemplaire' . ((int) $product['stock'] > 1 ? 's' : '') . ' disponible' . ((int) $product['stock'] > 1 ? 's' : '') ?>
				</span>
			</div>

			<a class="product-detail-edit" href="/products/<?= (int) $product['id'] ?>/edit">Modifier le produit</a>
		</div>
	</article>

	<dl class="product-detail-meta">
		<div><dt>N°</dt><dd><?= (int) $product['id'] ?></dd></div>
		<div><dt>Lignes de commande</dt><dd><?= (int) $product['lines_count'] ?></dd></div>
		<div><dt>Créé le</dt><dd><?= $date($product['created_at']) ?></dd></div>
		<div><dt>Modifié le</dt><dd><?= $date($product['updated_at']) ?></dd></div>
	</dl>
</section>
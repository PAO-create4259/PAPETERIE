<?php
use app\utils\Media;

$e = fn($v) => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
$money = fn($v) => number_format((float) $v, fmod((float) $v, 1) == 0 ? 0 : 2, ',', ' ') . ' Ar';
?>
<section class="products-page">
	<div class="products-container">
		<header class="products-heading">
			<div>
				<h1><?= $category !== null ? $e($category['name']) : 'Catalogue Papeterie' ?> (<?= (int) $total ?>)</h1>
				<p><?= $category !== null ? 'Produits de cette catégorie.' : 'Découvrez les produits et fournitures disponibles.' ?></p>
				<?php if ($category !== null) { ?><a class="products-category-back" href="/categories">&larr; Toutes les catégories</a><?php } ?>
			</div>
			<a class="products-create-button" href="/products/create">＋ Ajouter un produit</a>
		</header>

		<?php if (empty($products)) { ?>
			<div class="products-empty">
				<p>Aucun produit enregistré pour le moment.</p>
			</div>
		<?php } else { ?>
			<div class="products-grid">
				<?php foreach ($products as $p) { ?>
					<?php $img = Media::productImage($p['image']); ?>
					<article class="product-card">
						<a class="product-image-link" href="/products/<?= (int) $p['id'] ?>" aria-label="Voir <?= $e($p['name']) ?>">
							<span class="product-badges">
								<span class="product-stock-badge<?= (int) $p['stock'] === 0 ? ' is-out-of-stock' : '' ?>">
									<?= (int) $p['stock'] === 0 ? 'Rupture' : 'En stock' ?>
								</span>
								<?php if ((int) $p['is_active'] !== 1) { ?>
									<span class="product-inactive">Non commercialisé</span>
								<?php } ?>
							</span>
							<?php if ($img) { ?>
								<img class="product-image" src="<?= $e($img) ?>" alt="<?= $e($p['name']) ?>">
							<?php } else { ?>
								<span class="product-image-placeholder" aria-hidden="true">Image indisponible</span>
							<?php } ?>
						</a>

						<div class="product-card-content">
							<p class="product-category"><?= $e($p['category_name']) ?></p>
							<h2><a href="/products/<?= (int) $p['id'] ?>"><?= $e($p['name']) ?></a></h2>
							<p class="product-reference">Réf. <?= $e($p['reference']) ?></p>
							<div class="product-card-footer">
								<strong class="product-price"><?= $e($money($p['unit_price'])) ?></strong>
								<span class="product-stock">Stock : <?= (int) $p['stock'] ?></span>
							</div>
						</div>
					</article>
				<?php } ?>
			</div>

			<div class="products-pager">
				<span><?= (int) $total ?> produit<?= $total > 1 ? 's' : '' ?> – page <?= (int) $page ?> sur <?= (int) $pages ?></span>
				<?php if ($pages > 1) { ?>
					<nav aria-label="Pagination">
						<?php if ($page > 1) { ?><a href="/products?page=<?= $page - 1 ?><?= $category !== null ? '&category_id=' . (int) $category['id'] : '' ?>">Précédent</a><?php } ?>
						<?php for ($i = 1; $i <= $pages; $i++) { ?>
							<?php if ($i === $page) { ?>
								<span class="current" aria-current="page"><?= $i ?></span>
							<?php } else { ?>
								<a href="/products?page=<?= $i ?><?= $category !== null ? '&category_id=' . (int) $category['id'] : '' ?>"><?= $i ?></a>
							<?php } ?>
						<?php } ?>
						<?php if ($page < $pages) { ?><a href="/products?page=<?= $page + 1 ?><?= $category !== null ? '&category_id=' . (int) $category['id'] : '' ?>">Suivant</a><?php } ?>
					</nav>
				<?php } ?>
			</div>
		<?php } ?>
	</div>
</section>
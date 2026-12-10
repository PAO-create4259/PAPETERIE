<?php $e = fn($v) => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8'); ?>
<section class="categories-page">
	<div class="categories-container">
		<header class="categories-heading">
			<div>
				<h1>Catégories</h1>
				<p>Choisissez une catégorie pour découvrir les produits associés.</p>
			</div>
		</header>

		<?php if (empty($categories)) { ?>
			<div class="categories-empty">
				<p>Aucune catégorie n’est disponible pour le moment.</p>
			</div>
		<?php } else { ?>
			<div class="categories-grid">
				<?php foreach ($categories as $category) { ?>
					<a class="category-card" href="/products?category_id=<?= (int) $category['id'] ?>">
						<span class="category-card-icon" aria-hidden="true"><?= $e(mb_strtoupper(mb_substr($category['name'], 0, 1))) ?></span>
						<span class="category-card-content">
							<strong><?= $e($category['name']) ?></strong>
							<small>Voir les produits de cette catégorie</small>
						</span>
						<span class="category-card-arrow" aria-hidden="true">→</span>
					</a>
				<?php } ?>
			</div>
		<?php } ?>
	</div>
</section>

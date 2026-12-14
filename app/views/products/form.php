<?php
use app\utils\Media;

$e = fn($v) => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
$editing = $product !== null;
$action  = $editing ? '/products/' . (int) $product['id'] : '/products';
$back    = $editing ? '/products/' . (int) $product['id'] : '/products';
$imagePreview = $editing ? Media::productImage($product['image'] ?? null) : null;
?>
<section class="product-form-page">
	<a class="product-form-back" href="<?= $back ?>">&larr; Annuler et revenir <?= $editing ? 'à la fiche' : 'à la liste' ?></a>

	<div class="product-form-card">
		<h1><?= $editing ? 'Modifier « ' . $e($product['name']) . ' »' : 'Nouveau produit' ?></h1>

		<?php if (!empty($errors)) { ?>
			<div class="product-form-errors" role="alert">
				<p><strong>Le formulaire contient des erreurs :</strong></p>
				<ul>
					<?php foreach ($errors as $message) { ?><li><?= $e($message) ?></li><?php } ?>
				</ul>
			</div>
		<?php } ?>

		<form class="product-form" method="post" action="<?= $action ?>" enctype="multipart/form-data"<?= $editing ? '' : ' data-disable-on-submit' ?>>
			<input type="hidden" name="_csrf" value="<?= $e($csrf) ?>">

			<div class="product-form-image-panel">
				<div class="product-form-image-preview">
					<?php if ($imagePreview) { ?>
						<img src="<?= $e($imagePreview) ?>" alt="Image actuelle de <?= $e($product['name']) ?>">
					<?php } else { ?>
						<svg aria-hidden="true" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="3"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="m21 15-5-5L5 21"/></svg>
					<?php } ?>
				</div>
				<div class="product-form-image-info">
					<label for="image_file">Image du produit</label>
					<p>Choisissez une image JPEG, PNG ou WebP (5 Mo maximum).</p>
					<input id="image_file" type="file" name="image_file" accept="image/jpeg,image/png,image/webp">
					<?php if (isset($errors['image'])) { ?><small><?= $e($errors['image']) ?></small><?php } ?>
				</div>
			</div>

			<div class="product-form-field product-form-name">
				<label for="name">Nom du produit *</label>
				<input id="name" type="text" name="name" value="<?= $e($form['name']) ?>" maxlength="150" required>
				<?php if (isset($errors['name'])) { ?><small><?= $e($errors['name']) ?></small><?php } ?>
			</div>

			<div class="product-form-field product-form-reference">
				<label for="reference">Référence SKU *</label>
				<input id="reference" type="text" name="reference" value="<?= $e($form['reference']) ?>" maxlength="40" required>
				<?php if (isset($errors['reference'])) { ?><small><?= $e($errors['reference']) ?></small><?php } ?>
			</div>

			<div class="product-form-field">
				<label for="category_id">Catégorie *</label>
				<select id="category_id" name="category_id" required>
					<option value="">— Choisir une catégorie —</option>
					<?php foreach ($categories as $c) { ?>
						<option value="<?= (int) $c['id'] ?>"<?= (string) $form['category_id'] === (string) $c['id'] ? ' selected' : '' ?>><?= $e($c['name']) ?></option>
					<?php } ?>
				</select>
				<?php if (isset($errors['category_id'])) { ?><small><?= $e($errors['category_id']) ?></small><?php } ?>
			</div>

			<div class="product-form-field">
				<label for="unit_price">Prix unitaire (Ar) *</label>
				<input id="unit_price" type="text" inputmode="decimal" name="unit_price" value="<?= $e($form['unit_price']) ?>" required>
				<?php if (isset($errors['unit_price'])) { ?><small><?= $e($errors['unit_price']) ?></small><?php } ?>
			</div>

			<div class="product-form-field">
				<label for="stock">Stock disponible *</label>
				<input id="stock" type="number" name="stock" min="0" step="1" value="<?= $e($form['stock']) ?>" required>
				<?php if (isset($errors['stock'])) { ?><small><?= $e($errors['stock']) ?></small><?php } ?>
			</div>

			<label class="product-form-checkbox" for="is_active">
				<input id="is_active" type="checkbox" name="is_active" value="1"<?= (int) $form['is_active'] === 1 ? ' checked' : '' ?>>
				<span>Produit commercialisé</span>
				<small>Décochez pour le retirer de la vente sans le supprimer.</small>
			</label>

			<div class="product-form-field product-form-description">
				<label for="description">Description détaillée</label>
				<textarea id="description" name="description" rows="3" maxlength="1000"><?= $e($form['description']) ?></textarea>
				<?php if (isset($errors['description'])) { ?><small><?= $e($errors['description']) ?></small><?php } ?>
			</div>

			<div class="product-form-actions">
				<a href="<?= $back ?>">Annuler</a>
				<button type="submit"><?= $editing ? 'Enregistrer le produit' : 'Créer le produit' ?></button>
			</div>
		</form>
	</div>
</section>
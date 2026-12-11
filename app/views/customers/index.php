<?php $e = fn($v) => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8'); ?>
<section class="customers-page">
	<div class="customers-titlebar">
		<div>
			<h1>Fichier Clients (<?= (int) $total ?>)</h1>
			<p class="customers-subtitle">Consultez les profils et les coordonnées de vos clients.</p>
		</div>
		<?php if (!empty($customers)) { ?>
			<a class="customers-add-button" href="/admin/customers/ajouter">＋ Nouveau client</a>
		<?php } ?>
	</div>
	<form class="filter-form" method="GET" action="/admin/customers" data-customers-filters>
		<label class="filter-field filter-search">
			<span>Rechercher un client</span>
			<input
				type="search"
				name="q"
				placeholder="Nom, prénom, e-mail, téléphone ou ville..."
				value="<?= $e($filters['q']) ?>"
			>
		</label>

		<label class="filter-field">
			<span>Commandes</span>
			<select name="status">
				<option value="all" <?= $filters['status'] === 'all' ? 'selected' : '' ?>>
				Tous
				</option>
				<option value="with_orders" <?= $filters['status'] === 'with_orders' ? 'selected' : '' ?>>
					Avec commandes
				</option>
				<option value="without_orders" <?= $filters['status'] === 'without_orders' ? 'selected' : '' ?>>
					Sans commandes
				</option>
			</select>
		</label>

		<label class="filter-field filter-date">
			<span>Date d'enregistrement</span>
			<input type="date" name="date_from" value="<?= $e($filters['date_from']) ?>">
		</label>

		<label class="filter-field filter-date">
			<span>Jusqu'au</span>
			<input type="date" name="date_to" value="<?= $e($filters['date_to']) ?>">
		</label>

		<button class="filter-submit" type="submit">Rechercher</button>
		<a class="filter-reset" href="/admin/customers" data-customers-reset>Réinitialiser</a>
	</form>

	<p class="filter-live" data-customers-live aria-live="polite"></p>
<div id="customers-results">

	<?php if (empty($customers)) { ?>
		<div class="customers-empty">
<p>Aucun client ne correspond à votre recherche.</p>
		</div>
	<?php } else { ?>
		<div class="customers-table-card">
			<div class="customers-table-scroll">
				<table class="customers-table">
					<thead>
						<tr>
							<th>N°</th>
							<th>Nom</th>
							<th>Prénom</th>
							<th>E-mail</th>
							<th>Téléphone</th>
							<th>Ville</th>
						</tr>
					</thead>
					<tbody>
						<?php foreach ($customers as $c) { ?>
							<tr>
								<td><?= (int) $c['id'] ?></td>
								<td><a href="/customers/<?= (int) $c['id'] ?>"><?= $e($c['last_name']) ?></a></td>
								<td><?= $e($c['first_name']) ?></td>
								<td><?= $e($c['email'] ?: '—') ?></td>
								<td><?= $e($c['phone'] ?: '—') ?></td>
								<td><?= $e($c['city'] ?: '—') ?></td>
							</tr>
						<?php } ?>
					</tbody>
				</table>
			</div>

			<div class="customers-pager">
				<span><?= (int) $total ?> client<?= $total > 1 ? 's' : '' ?> – page <?= (int) $page ?> sur <?= (int) $pages ?></span>
				<?php if ($pages > 1) { ?>
					<nav aria-label="Pagination">
						<?php if ($page > 1) { ?><a href="/admin/customers?page=<?= $page - 1 ?>">Précédent</a><?php } ?>
						<?php for ($i = 1; $i <= $pages; $i++) { ?>
							<?php if ($i === $page) { ?>
								<span class="current" aria-current="page"><?= $i ?></span>
							<?php } else { ?>
								<a href="/admin/customers?page=<?= $i ?>"><?= $i ?></a>
							<?php } ?>
						<?php } ?>
						<?php if ($page < $pages) { ?><a href="/admin/customers?page=<?= $page + 1 ?>">Suivant</a><?php } ?>
					</nav>
				<?php } ?>
			</div>
		</div>
	<?php } ?>
</div>	
</section>
<script src="/filtre/customers-filters.js" defer></script>
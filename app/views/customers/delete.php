<?php $e = fn($v) => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8'); ?>
<?php $hasOrders = (int) $customer['orders_count'] > 0; ?>
<section class="customer-delete-page">
	<div class="customer-delete-dialog">
		<header class="customer-delete-header">
			<span class="customer-delete-icon" aria-hidden="true">
				<svg viewBox="0 0 24 24"><path d="M12 3 2.8 19a1.5 1.5 0 0 0 1.3 2.2h15.8a1.5 1.5 0 0 0 1.3-2.2L12 3z"/><path d="M12 9v5m0 3h.01"/></svg>
			</span>
			<div>
				<h1><?= $hasOrders ? 'Suppression impossible' : 'Confirmer la suppression' ?></h1>
				<p><?= $hasOrders ? 'Ce client possède des commandes associées.' : 'Cette opération est définitive.' ?></p>
			</div>
		</header>

		<div class="customer-delete-body">
			<?php if ($hasOrders) { ?>
				<p class="customer-delete-message" role="alert">
					<strong><?= $e($customer['first_name'] . ' ' . $customer['last_name']) ?></strong> a
					<?= (int) $customer['orders_count'] ?> commande<?= (int) $customer['orders_count'] > 1 ? 's' : '' ?> :
					il ne peut pas être supprimé.
				</p>
				<p class="customer-delete-actions">
					<a class="customer-delete-cancel" href="/customers/<?= (int) $customer['id'] ?>">&larr; Retour à la fiche</a>
				</p>
			<?php } else { ?>
				<p class="customer-delete-message">
					Voulez-vous vraiment supprimer
					<strong><?= $e($customer['first_name'] . ' ' . $customer['last_name']) ?></strong>
					(n°<?= (int) $customer['id'] ?>) ? Cette action est <strong>irréversible</strong>.
				</p>

				<form class="customer-delete-actions" method="post" action="/customers/delete/<?= (int) $customer['id'] ?>">
					<input type="hidden" name="" value="">
					<a class="customer-delete-cancel" href="/customers/<?= (int) $customer['id'] ?>">Annuler</a>
					<button class="customer-delete-confirm" type="submit">Supprimer</button>
				</form>
			<?php } ?>
		</div>
	</div>
</section>
 
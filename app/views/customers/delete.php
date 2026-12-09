<?php $e = fn($v) => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8'); ?>
<h1>Supprimer le client</h1>
 
<?php if ((int) $customer['orders_count'] > 0) { ?>
	<p role="alert">
		<strong><?= $e($customer['first_name'] . ' ' . $customer['last_name']) ?></strong> a
		<?= (int) $customer['orders_count'] ?> commande<?= $customer['orders_count'] > 1 ? 's' : '' ?> :
		il ne peut pas être supprimé.
	</p>
	<p><a href="/customers/<?= (int) $customer['id'] ?>">&larr; Retour à la fiche</a></p>
<?php } else { ?>
	<p>
		Voulez-vous vraiment supprimer
		<strong><?= $e($customer['first_name'] . ' ' . $customer['last_name']) ?></strong>
		(n°<?= (int) $customer['id'] ?>) ? Cette action est <strong>irréversible</strong>.
	</p>
 
	<form method="post" action="/customers/delete/<?= (int) $customer['id'] ?>">
		<input type="hidden" name="" value="">
		<button type="submit">Oui, supprimer définitivement</button>
		<a href="/customers/<?= (int) $customer['id'] ?>">Non, garder ce client</a>
	</form>
<?php } ?>
 
<?php
$e = fn($v) => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
// SQLite enregistre CURRENT_TIMESTAMP en UTC : on convertit vers le fuseau de l'application pour l'affichage
$date = function (?string $v) use ($e): string {
	if (!$v) { return '—'; }
	$d = new DateTime($v, new DateTimeZone('UTC'));
	$d->setTimezone(new DateTimeZone(date_default_timezone_get()));
	return $e($d->format('d/m/Y H:i'));
};
?>
<p><a href="/admin/customers">&larr; Retour à la liste des clients</a></p>

<?php if (!empty($deleteError)) { ?><p role="alert"><?= $e($deleteError) ?></p><?php } ?>

<h1><?= $e($customer['first_name'] . ' ' . $customer['last_name']) ?></h1>

<p>
	<!-- Boutons volontairement sans destination pour l'instant (étapes suivantes) -->
	<a href="/admin/customers/modifier/<?= (int) $customer['id'] ?>">Modifier</a>
	<a href="/admin/customers/confirmation_suppression/<?= (int) $customer['id'] ?>">Supprimer</a>
</p>

<table>
	<tbody>
		<tr><th>N°</th><td><?= (int) $customer['id'] ?></td></tr>
		<tr><th>Nom</th><td><?= $e($customer['last_name']) ?></td></tr>
		<tr><th>Prénom</th><td><?= $e($customer['first_name']) ?></td></tr>
		<tr><th>E-mail</th><td><?= $e($customer['email'] ?: '—') ?></td></tr>
		<tr><th>Téléphone</th><td><?= $e($customer['phone'] ?: '—') ?></td></tr>
		<tr><th>Adresse</th><td><?= $e($customer['address'] ?: '—') ?></td></tr>
		<tr><th>Ville</th><td><?= $e($customer['city'] ?: '—') ?></td></tr>
		<tr><th>Commandes</th><td><?= (int) $customer['orders_count'] ?></td></tr>
		<tr><th>Enregistré par</th><td><?= $e($customer['created_by_name'] ?: '—') ?></td></tr>
		<tr><th>Créé le</th><td><?= $date($customer['created_at']) ?></td></tr>
		<tr><th>Modifié le</th><td><?= $date($customer['updated_at']) ?></td></tr>
	</tbody>
</table>
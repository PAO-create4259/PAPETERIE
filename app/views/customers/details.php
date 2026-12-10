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
<section class="customer-detail-page">
	<div class="customer-detail-toolbar">
		<a class="customer-back-link" href="/admin/customers">&larr; Retour à la liste des clients</a>
		<div class="customer-detail-actions">
			<a class="customer-action-button" href="/admin/customers/modifier/<?= (int) $customer['id'] ?>">Modifier la fiche</a>
			<a class="customer-action-button customer-action-danger" href="/admin/customers/confirmation_suppression/<?= (int) $customer['id'] ?>">Supprimer</a>
		</div>
	</div>

	<?php if (!empty($deleteError)) { ?><p class="customer-detail-error" role="alert"><?= $e($deleteError) ?></p><?php } ?>

	<div class="customer-detail-grid">
		<section class="customer-profile-card" aria-labelledby="customer-name">
			<div class="customer-profile-heading">
				<span class="customer-avatar" aria-hidden="true">
					<svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="3.5"/><path d="M5 21v-2a7 7 0 0 1 14 0v2z"/></svg>
				</span>
				<div>
					<h1 id="customer-name"><?= $e($customer['first_name'] . ' ' . $customer['last_name']) ?></h1>
					<span class="customer-id">Client n°<?= (int) $customer['id'] ?></span>
				</div>
			</div>

			<dl class="customer-contact-list">
				<div><dt>E-mail</dt><dd><?= $e($customer['email'] ?: '—') ?></dd></div>
				<div><dt>Téléphone</dt><dd><?= $e($customer['phone'] ?: '—') ?></dd></div>
				<div><dt>Adresse</dt><dd><?= $e($customer['address'] ?: '—') ?></dd></div>
				<div><dt>Ville</dt><dd><?= $e($customer['city'] ?: '—') ?></dd></div>
				<div><dt>Créé le</dt><dd><?= $date($customer['created_at']) ?></dd></div>
				<div><dt>Modifié le</dt><dd><?= $date($customer['updated_at']) ?></dd></div>
				<div><dt>Enregistré par</dt><dd><?= $e($customer['created_by_name'] ?: '—') ?></dd></div>
			</dl>

			<div class="customer-profile-summary">
				<span>Commandes enregistrées</span>
				<strong><?= (int) $customer['orders_count'] ?></strong>
			</div>
		</section>

		<section class="customer-history-card" aria-labelledby="customer-history-title">
			<h2 id="customer-history-title">Historique des commandes (<?= (int) $customer['orders_count'] ?>)</h2>
			<?php if ((int) $customer['orders_count'] === 0) { ?>
				<p class="customer-history-empty">Aucune commande enregistrée pour ce client.</p>
			<?php } else { ?>
				<p class="customer-history-count"><?= (int) $customer['orders_count'] ?> commande<?= (int) $customer['orders_count'] > 1 ? 's' : '' ?> enregistrée<?= (int) $customer['orders_count'] > 1 ? 's' : '' ?>.</p>
			<?php } ?>
		</section>
	</div>
</section>
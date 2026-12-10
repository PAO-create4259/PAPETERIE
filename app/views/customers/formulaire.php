<?php
$e = fn($v) => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');

// [ nom du champ => [ libellé, type HTML, obligatoire ] ]
$fields = [
	'first_name' => [ 'Prénom',    'text',  true  ],
	'last_name'  => [ 'Nom',       'text',  true  ],
	'email'      => [ 'E-mail',    'email', false ],
	'phone'      => [ 'Téléphone', 'tel',  false ],
	'city'       => [ 'Ville',     'text',  false ],
	'address'    => [ 'Adresse',   'text',  false ],
];
?>
<section class="customer-form-page">
	<a class="customer-form-back" href="/customers/<?= (int) $customer['id'] ?>">&larr; Retour à la fiche</a>

	<div class="customer-form-card">
		<h1>Modifier <?= $e($customer['first_name'] . ' ' . $customer['last_name']) ?></h1>

		<?php if (!empty($errors)) { ?>
			<div class="customer-form-errors" role="alert">
				<p><strong>Le formulaire contient des erreurs :</strong></p>
				<ul>
					<?php foreach ($errors as $message) { ?><li><?= $e($message) ?></li><?php } ?>
				</ul>
			</div>
		<?php } ?>

		<form class="customer-form" method="post" action="/customers/enregistrer_modif/<?= (int) $customer['id'] ?>">
			<?php foreach ($fields as $name => [$label, $type, $required]) { ?>
				<p class="customer-form-field<?= $name === 'address' ? ' customer-form-field-wide' : '' ?>">
					<label for="<?= $name ?>"><?= $e($label) ?><?= $required ? ' *' : '' ?></label>
			<input id="<?= $name ?>" type="<?= $type ?>" name="<?= $name ?>" value="<?= $e($form[$name] ?? $customer[$name] ?? '') ?>"<?= $required ? ' required' : '' ?><?= $name === 'phone' ? ' pattern="0[0-9]{2} [0-9]{2} [0-9]{3} [0-9]{2}" placeholder="033 33 333 33" title="Format attendu : 033 33 333 33"' : '' ?>>
					<?php if (isset($errors[$name])) { ?><small><?= $e($errors[$name]) ?></small><?php } ?>
				</p>
			<?php } ?>

			<div class="customer-form-actions">
				<a href="/customers/<?= (int) $customer['id'] ?>">Annuler</a>
				<button type="submit">Enregistrer</button>
			</div>
		</form>
	</div>
</section>
<?php
$e = fn($v) => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');

// [ nom du champ => [ libellé, type HTML, obligatoire ] ]
$fields = [
	'last_name'  => [ 'Nom',       'text',  true  ],
	'first_name' => [ 'Prénom',    'text',  true  ],
	'email'      => [ 'E-mail',    'email', false ],
	'phone'      => [ 'Téléphone', 'text',  false ],
	'address'    => [ 'Adresse',   'text',  false ],
	'city'       => [ 'Ville',     'text',  false ],
];
?>
<p><a href="/customers/<?= (int) $customer['id'] ?>">&larr; Annuler et revenir à la fiche</a></p>

<h1>Modifier le client n°<?= (int) $customer['id'] ?></h1>

<?php if (!empty($errors)) { ?>
	<div role="alert">
		<p><strong>Le formulaire contient des erreurs :</strong></p>
		<ul>
			<?php foreach ($errors as $message) { ?><li><?= $e($message) ?></li><?php } ?>
		</ul>
	</div>
<?php } ?>

<form method="post" action="/customers/enregistrer_modif/<?= (int) $customer['id'] ?>">

	<?php foreach ($fields as $name => [$label, $type, $required]) { ?>
		<p>
			<label for="<?= $name ?>"><?= $e($label) ?><?= $required ? ' *' : '' ?></label><br>
			<input id="<?= $name ?>" type="<?= $type ?>" name="<?= $name ?>" value="<?= $e($form[$name] ?? $customer[$name] ?? '') ?>"<?= $required ? ' required' : '' ?>>
			<?php if (isset($errors[$name])) { ?><br><small><?= $e($errors[$name]) ?></small><?php } ?>
		</p>
	<?php } ?>

	<p>
		<button type="submit">Enregistrer les modifications</button>
		<a href="/customers/<?= (int) $customer['id'] ?>">Annuler</a>
	</p>
</form>
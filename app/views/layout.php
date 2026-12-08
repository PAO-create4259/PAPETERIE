<?php $e = fn($v) => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8'); ?>
<!doctype html>
<html lang="fr">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title><?= $e($title ?? 'Papeterie') ?> – Papeterie</title>
	<!-- Feuille externe : la politique CSP du projet (SecurityHeadersMiddleware) bloque le CSS en ligne -->
	<link rel="stylesheet" href="/css/app.css">
</head>
<body>
	<header class="top">
		<a class="brand" href="/">Papeterie</a>
		<nav><a href="/customers">Clients</a></nav>
	</header>
	<main>
		<?= $content ?>
	</main>
</body>
</html>
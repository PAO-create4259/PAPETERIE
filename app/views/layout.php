<?php
$e = fn($v) => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
$currentPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$isCustomersRoute = is_string($currentPath)
	&& (str_starts_with($currentPath, '/admin/customers') || str_starts_with($currentPath, '/customers'));
$isCategoriesRoute = is_string($currentPath) && str_starts_with($currentPath, '/categories');
$isProductsRoute = is_string($currentPath) && str_starts_with($currentPath, '/products');
?>
<!doctype html>
<html lang="fr">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title><?= $e($title ?? 'Papeterie') ?> – Papeterie</title>
	<!-- Feuille externe : la politique CSP du projet (SecurityHeadersMiddleware) bloque le CSS en ligne -->
	<link rel="stylesheet" href="/css/app.css">
	<?php if ($isProductsRoute || $isCustomersRoute) { ?><link rel="stylesheet" href="/css/filtre.css"><?php } ?>

</head>
<body>
	<div class="app-shell">
		<aside class="sidebar">
			<a class="sidebar-brand" href="/" aria-label="Nectar, accueil">
				<span class="sidebar-brand-mark" aria-hidden="true">N</span>
				<span class="sidebar-brand-text">
					<strong>NECTAR</strong>
					<small>ADMINISTRATION</small>
				</span>
			</a>

			<nav class="sidebar-nav" aria-label="Navigation principale">
				<p class="sidebar-section-title">GESTION PAPETERIE</p>
				<a class="sidebar-link<?= $currentPath === '/' ? ' is-active' : '' ?>" href="/"<?= $currentPath === '/' ? ' aria-current="page"' : '' ?>>
					<svg aria-hidden="true" viewBox="0 0 24 24"><path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-5v-7H9v7H4a1 1 0 0 1-1-1z"/></svg>
					<span>Accueil</span>
				</a>
				<a class="sidebar-link<?= $isCustomersRoute ? ' is-active' : '' ?>" href="/admin/customers"<?= $isCustomersRoute ? ' aria-current="page"' : '' ?>>
					<svg aria-hidden="true" viewBox="0 0 24 24"><circle cx="9" cy="8" r="3"/><path d="M3.5 20v-1.5a5.5 5.5 0 0 1 11 0V20zM16 5.5a3 3 0 0 1 0 5.8M18 14a4.5 4.5 0 0 1 2.5 4.1V20h-3"/></svg>
					<span>Clients</span>
				</a>
				<a class="sidebar-link<?= $isCategoriesRoute ? ' is-active' : '' ?>" href="/categories"<?= $isCategoriesRoute ? ' aria-current="page"' : '' ?>>
					<svg aria-hidden="true" viewBox="0 0 24 24"><path d="M4 5h6v6H4zM14 5h6v6h-6zM4 15h6v6H4zM14 15h6v6h-6z"/></svg>
					<span>Catégories</span>
				</a>
				<a class="sidebar-link<?= $isProductsRoute ? ' is-active' : '' ?>" href="/products"<?= $isProductsRoute ? ' aria-current="page"' : '' ?>>
					<svg aria-hidden="true" viewBox="0 0 24 24"><path d="m12 3 9 5-9 5-9-5 9-5z"/><path d="M3 8v9l9 5 9-5V8M12 13v9"/></svg>
					<span>Produits</span>
				</a>
			</nav>

			<div class="sidebar-footer">
				<span class="sidebar-footer-mark" aria-hidden="true">N</span>
				<span><strong>Papeterie Nectar</strong><small>Gestion des clients</small></span>
			</div>
		</aside>

		<div class="app-main">
			<header class="top">
				<div class="top-heading">
					<span class="top-eyebrow">GESTION PAPETERIE NECTAR</span>
					<strong class="top-title"><?= $e(($title ?? '') === 'Clients' ? 'Base Clients' : ($title ?? 'Accueil')) ?></strong>
				</div>
			</header>
			<main>
				<?= $content ?>
			</main>
		</div>
	</div>
	<?php if ($currentPath === '/admin/customers/ajouter' || $currentPath === '/products/create') { ?><script src="/js/form-submit.js" defer></script><?php } ?>
</body>
</html>
<?php

namespace app\controllers;

use app\models\Category;
use app\models\Product;
use app\utils\Session;
use flight\Engine;
use PDOException;
use RuntimeException;

class ProductController {

	// Nombre de produits par page
	private const PER_PAGE = 5;
	private const MAX_IMAGE_SIZE = 5242880;

	protected Engine $app;

	public function __construct($app) {
		$this->app = $app;
	}

	/* ------------------------------------------------------------------
	 *  Liste et détail
	 * ------------------------------------------------------------------ */

	/** GET /products : liste paginée, chaque produit avec sa catégorie */
	// MODIFICATION ÉTAPE 3 : recherche, filtres et tri des produits.
public function index(): void {
	$db = $this->app->db();

	$products = new Product($db);
	$categoryModel = new Category($db);

	$query = $this->app->request()->query;

	// Récupération et nettoyage des paramètres de recherche.
	$filters = [
		'q' => trim((string) ($query['q'] ?? '')),
		'category_id' => '',
		'date_from' => trim((string) ($query['date_from'] ?? '')),
		'date_to' => trim((string) ($query['date_to'] ?? '')),
	];

	// Vérification de la catégorie.
	$categoryId = $query['category_id'] ?? '';

	if ($categoryId !== '' && ctype_digit((string) $categoryId)
		&& (int) $categoryId > 0) {
		$filters['category_id'] = (int) $categoryId;
	}

	// Vérification des dates.
	foreach (['date_from', 'date_to'] as $dateField) {
		if ($filters[$dateField] !== ''
			&& !preg_match('/^\d{4}-\d{2}-\d{2}$/', $filters[$dateField])) {
			$filters[$dateField] = '';
		}
	}

	// Vérification de la catégorie sélectionnée.
	$category = null;

	if ($filters['category_id'] !== '') {
		$category = $categoryModel->find($filters['category_id']);

		if ($category === null) {
			$filters['category_id'] = '';
		}
	}

	// Comptage après application des filtres.
	$total = $products->count($filters);

	$pages = max(1, (int) ceil($total / self::PER_PAGE));

	$page = max(1, (int) ($query['page'] ?? 1));
	$page = min($page, $pages);

	// Récupération des résultats depuis SQLite.
	$productList = $products->getPage(
		$page,
		self::PER_PAGE,
		$filters
	);

	// Récupération des catégories pour le menu déroulant.
	$categories = $categoryModel->all();

	$this->app->render('products/index', [
		'products' => $productList,
		'total' => $total,
		'page' => $page,
		'pages' => $pages,
		'category' => $category,
		'categories' => $categories,
		'filters' => $filters,
	], 'content');

	$this->app->render('layout', [
		'title' => 'Produits'
	]);
}

	/** GET /products/@id : fiche d'un produit */
	public function show($id): void {
		$product = (new Product($this->app->db()))->find((int) $id);
		if ($product === null) {
			$this->app->notFound();
			return;
		}

		$this->app->render('products/show', [ 'product' => $product ], 'content');
		$this->app->render('layout', [ 'title' => $product['name'] ]);
	}

	/* ------------------------------------------------------------------
	 *  Création
	 * ------------------------------------------------------------------ */

	/** GET /products/create : formulaire vide */
	public function create(): void {
		$empty = [
			'reference' => '', 'name' => '', 'category_id' => '', 'unit_price' => '',
			'stock' => '0', 'is_active' => 1, 'image' => '', 'description' => '',
		];
		$this->renderForm(null, $empty, []);
	}

	/** POST /products : enregistre un nouveau produit */
	public function store(): void {
		if (!$this->checkCsrf()) {
			return;
		}

		$db       = $this->app->db();
		$products = new Product($db);
		$form     = $this->readForm();
		$originalImage = $form['image'];
		$upload   = $this->inspectImageUpload();
		$validationForm = $form;
		if ($upload['file'] !== null) {
			$validationForm['image'] = '';
		}
		$errors = $upload['error'] !== null
			? [ 'image' => $upload['error'] ]
			: $this->validate($validationForm, $products, new Category($db), 0);
		$newId    = 0;
		$uploadedImage = null;

		if (!$errors && $upload['file'] !== null) {
			try {
				$uploadedImage = $this->saveProductImage($upload);
				$form['image'] = $uploadedImage;
			} catch (RuntimeException $e) {
				$errors['image'] = $e->getMessage();
			}
		}

		if (!$errors) {
			try {
				$newId = $products->create($this->toRecord($form));
			} catch (PDOException $e) {
				$this->removeUploadedImage($uploadedImage);
				$form['image'] = $originalImage;
				// Course critique : la référence a été prise entre la validation et l'écriture
				if (!str_contains($e->getMessage(), 'UNIQUE')) {
					throw $e;
				}
				$errors['reference'] = 'Un autre produit utilise déjà cette référence.';
			}
		}

		if ($errors) {
			$this->app->response()->status(422);
			$this->renderForm(null, $form, $errors);
			return;
		}

		Session::flash('success', 'Le produit a bien été créé.');
		$this->app->redirect('/products/' . $newId);
	}

	/* ------------------------------------------------------------------
	 *  Modification
	 * ------------------------------------------------------------------ */

	/** GET /products/@id/edit : formulaire prérempli */
	public function edit($id): void {
		$product = (new Product($this->app->db()))->find((int) $id);
		if ($product === null) {
			$this->app->notFound();
			return;
		}

		$form = [
			'reference'   => (string) $product['reference'],
			'name'        => (string) $product['name'],
			'category_id' => (string) $product['category_id'],
			'unit_price'  => (string) $product['unit_price'],
			'stock'       => (string) $product['stock'],
			'is_active'   => (int) $product['is_active'],
			'image'       => (string) preg_replace('#^images/#', '', (string) $product['image']),
			'description' => (string) $product['description'],
		];
		$this->renderForm($product, $form, []);
	}

	/** POST /products/@id : enregistre la modification */
	public function update($id): void {
		$db       = $this->app->db();
		$products = new Product($db);
		$product  = $products->find((int) $id);
		if ($product === null) {
			$this->app->notFound();
			return;
		}
		if (!$this->checkCsrf()) {
			return;
		}

		$form   = $this->readForm();
		$form['image'] = (string) preg_replace('#^images/#', '', (string) $product['image']);
		$originalImage = $form['image'];
		$upload = $this->inspectImageUpload();
		$validationForm = $form;
		if ($upload['file'] !== null) {
			$validationForm['image'] = '';
		}
		$errors = $upload['error'] !== null
			? [ 'image' => $upload['error'] ]
			: $this->validate($validationForm, $products, new Category($db), (int) $id);
		$uploadedImage = null;

		if (!$errors && $upload['file'] !== null) {
			try {
				$uploadedImage = $this->saveProductImage($upload);
				$form['image'] = $uploadedImage;
			} catch (RuntimeException $e) {
				$errors['image'] = $e->getMessage();
			}
		}

		if (!$errors) {
			try {
				$products->update((int) $id, $this->toRecord($form));
			} catch (PDOException $e) {
				$this->removeUploadedImage($uploadedImage);
				$form['image'] = $originalImage;
				if (!str_contains($e->getMessage(), 'UNIQUE')) {
					throw $e;
				}
				$errors['reference'] = 'Un autre produit utilise déjà cette référence.';
			}
		}

		if ($errors) {
			$this->app->response()->status(422);
			$this->renderForm($product, $form, $errors);
			return;
		}

		// Post/Redirect/Get : un rafraîchissement ne renvoie pas le formulaire une 2e fois
		Session::flash('success', 'Le produit a bien été modifié.');
		$this->app->redirect('/products/' . (int) $id);
	}

	/* ------------------------------------------------------------------
	 *  Outils internes
	 * ------------------------------------------------------------------ */

	/** $product = null en création, le produit existant en modification. */
	private function renderForm(?array $product, array $form, array $errors): void {
		$this->app->render('products/form', [
			'product'    => $product,
			'form'       => $form,
			'errors'     => $errors,
			'categories' => (new Category($this->app->db()))->all(),
			'csrf'       => Session::csrfToken(),
		], 'content');
		$this->app->render('layout', [ 'title' => $product ? 'Modifier le produit' : 'Nouveau produit' ]);
	}

	/**
	 * Vérifie le fichier temporaire fourni par PHP sans faire confiance au nom ou au MIME du navigateur.
	 *
	 * @return array{file: ?array, extension: ?string, error: ?string}
	 */
	private function inspectImageUpload(): array {
		$file = $_FILES['image_file'] ?? null;
		if ($file === null) {
			return [ 'file' => null, 'extension' => null, 'error' => null ];
		}
		if (!is_array($file) || !isset($file['error']) || !is_int($file['error'])) {
			return [ 'file' => null, 'extension' => null, 'error' => 'Le fichier image envoyé est invalide.' ];
		}

		if ($file['error'] === UPLOAD_ERR_NO_FILE) {
			return [ 'file' => null, 'extension' => null, 'error' => null ];
		}
		if ($file['error'] !== UPLOAD_ERR_OK) {
			$message = match ($file['error']) {
				UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => 'L’image dépasse la taille maximale autorisée de 5 Mo.',
				UPLOAD_ERR_PARTIAL => 'Le transfert de l’image est incomplet. Réessayez.',
				UPLOAD_ERR_NO_TMP_DIR => 'Le serveur ne peut pas recevoir de fichier pour le moment.',
				UPLOAD_ERR_CANT_WRITE => 'Le serveur n’a pas pu enregistrer l’image.',
				default => 'Le transfert de l’image a échoué.',
			};
			return [ 'file' => null, 'extension' => null, 'error' => $message ];
		}

		$tempPath = $file['tmp_name'] ?? null;
		if (!is_string($tempPath) || !is_uploaded_file($tempPath)) {
			return [ 'file' => null, 'extension' => null, 'error' => 'Le fichier image envoyé est invalide.' ];
		}

		$size = filesize($tempPath);
		if ($size === false || $size === 0) {
			return [ 'file' => null, 'extension' => null, 'error' => 'Le fichier image est vide ou illisible.' ];
		}
		if ($size > self::MAX_IMAGE_SIZE) {
			return [ 'file' => null, 'extension' => null, 'error' => 'L’image ne doit pas dépasser 5 Mo.' ];
		}

		$mimeExtensions = [
			'image/jpeg' => 'jpg',
			'image/png'  => 'png',
			'image/webp' => 'webp',
		];
		$mime = (new \finfo(FILEINFO_MIME_TYPE))->file($tempPath);
		$imageInfo = @getimagesize($tempPath);
		if (!is_string($mime) || !isset($mimeExtensions[$mime]) || $imageInfo === false || ($imageInfo['mime'] ?? null) !== $mime) {
			return [ 'file' => null, 'extension' => null, 'error' => 'Choisissez une image JPEG, PNG ou WebP valide.' ];
		}

		return [
			'file' => [ 'tmp_name' => $tempPath ],
			'extension' => $mimeExtensions[$mime],
			'error' => null,
		];
	}

	/** Déplace un fichier validé vers un nom généré dans public/images. */
	private function saveProductImage(array $upload): string {
		$directory = dirname(__DIR__, 2) . '/public/images';
		if (!is_dir($directory) || !is_writable($directory)) {
			throw new RuntimeException('Le dossier des images est indisponible. Réessayez plus tard.');
		}

		$filename = 'product_' . bin2hex(random_bytes(16)) . '.' . $upload['extension'];
		$destination = $directory . DIRECTORY_SEPARATOR . $filename;
		if (!move_uploaded_file($upload['file']['tmp_name'], $destination)) {
			throw new RuntimeException('Le serveur n’a pas pu enregistrer l’image. Vérifiez les permissions du dossier.');
		}

		return $filename;
	}

	/** Supprime uniquement le fichier généré pour cette requête si l’écriture en base échoue. */
	private function removeUploadedImage(?string $filename): void {
		if ($filename === null) {
			return;
		}

		if (!preg_match('/^product_[a-f0-9]{32}\.(jpg|png|webp)$/', $filename)) {
			throw new RuntimeException('Impossible de nettoyer le fichier image temporaire.');
		}

		$path = dirname(__DIR__, 2) . '/public/images/' . $filename;
		if (is_file($path) && !unlink($path)) {
			throw new RuntimeException('Impossible de nettoyer le fichier image après une erreur d’enregistrement.');
		}
	}

	/** Lit les champs du formulaire : toujours des chaînes nettoyées. */
	private function readForm(): array {
		$data = $this->app->request()->data;
		$get  = function (string $key) use ($data): string {
			$v = $data[$key] ?? '';
			return is_string($v) ? trim($v) : '';
		};

		return [
			'reference'   => mb_strtoupper($get('reference')),
			'name'        => $get('name'),
			'category_id' => $get('category_id'),
			// "1 500" et "1500,50" sont acceptés : espaces retirés, virgule -> point
			'unit_price'  => str_replace([ ' ', "\u{00A0}", ',' ], [ '', '', '.' ], $get('unit_price')),
			'stock'       => $get('stock'),
			'is_active'   => isset($data['is_active']) ? 1 : 0,
			'image'       => $get('image'),
			'description' => $get('description'),
		];
	}

	/** Validation côté serveur (le navigateur peut toujours être contourné). */
	private function validate(array $f, Product $products, Category $categories, int $id): array {
		$errors = [];

		if (!preg_match('/^[A-Z0-9._-]{2,40}$/', $f['reference'])) {
			$errors['reference'] = 'La référence est obligatoire (2 à 40 caractères : lettres, chiffres, - _ .).';
		} elseif ($products->referenceTaken($f['reference'], $id)) {
			$errors['reference'] = 'Un autre produit utilise déjà cette référence.';
		}

		if ($f['name'] === '' || mb_strlen($f['name']) > 150) {
			$errors['name'] = 'Le nom est obligatoire (150 caractères maximum).';
		}

		if (!ctype_digit($f['category_id']) || !$categories->exists((int) $f['category_id'])) {
			$errors['category_id'] = 'Choisissez une catégorie dans la liste.';
		}

		if (!preg_match('/^\d{1,10}(\.\d{1,2})?$/', $f['unit_price'])) {
			$errors['unit_price'] = 'Le prix doit être un nombre positif ou nul (ex. 1500).';
		}

		if (!ctype_digit($f['stock']) || (int) $f['stock'] > 1000000) {
			$errors['stock'] = 'Le stock doit être un entier positif ou nul (1 000 000 maximum).';
		}

		// On n'accepte qu'un NOM de fichier (placé dans public/images/) : pas de chemin, donc pas de "../"
		if ($f['image'] !== '' && !preg_match('/^[A-Za-z0-9_-]+\.(jpe?g|png|webp)$/i', $f['image'])) {
			$errors['image'] = 'L’image actuelle est invalide. Choisissez un fichier JPEG, PNG ou WebP.';
		}

		if (mb_strlen($f['description']) > 1000) {
			$errors['description'] = 'La description ne doit pas dépasser 1000 caractères.';
		}

		return $errors;
	}

	/** Formulaire validé -> enregistrement en base ('' devient null, le fichier image reçoit son dossier). */
	private function toRecord(array $f): array {
		return [
			'reference'   => $f['reference'],
			'name'        => $f['name'],
			'description' => $f['description'] === '' ? null : $f['description'],
			'unit_price'  => (float) $f['unit_price'],
			'stock'       => (int) $f['stock'],
			'is_active'   => (int) $f['is_active'],
			'image'       => $f['image'] === '' ? null : 'images/' . $f['image'],
			'category_id' => (int) $f['category_id'],
		];
	}

	/** Refuse tout POST sans jeton valide (protection CSRF). Retourne false après avoir répondu 403. */
	private function checkCsrf(): bool {
		$token = $this->app->request()->data['_csrf'] ?? null;
		if (Session::csrfValid($token)) {
			return true;
		}
		$this->app->response()->status(403);
		$this->app->render('errors/csrf', [], 'content');
		$this->app->render('layout', [ 'title' => 'Formulaire expiré' ]);
		return false;
	}
}
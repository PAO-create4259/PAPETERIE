<?php

use app\controllers\ApiExampleController;
use app\controllers\CategoryController;
use app\controllers\CustomerController;
use app\controllers\InscriptionController;
use app\controllers\ProductController;
use app\middlewares\SecurityHeadersMiddleware;

use flight\Engine;
use flight\net\Router;


/** 
 * @var Router $router 
 * @var Engine $app
 */

// This wraps all routes in the group with the SecurityHeadersMiddleware
$router->group('', function(Router $router) use ($app) {

	/*$router->get('/', function() use ($app) {
		$app->render('welcome', [ 'message' => 'You are gonna do great things!' ]);
	});*/

	$router->get('/hello-world/@name', function($name) {
		echo '<h1>Hello world! Oh hey '.$name.'!</h1>';
	});

	$router->group('/api', function() use ($router) {
		$router->get('/users', [ ApiExampleController::class, 'getUsers' ]);
		$router->get('/users/@id:[0-9]', [ ApiExampleController::class, 'getUser' ]);
		$router->post('/users/@id:[0-9]', [ ApiExampleController::class, 'updateUser' ]);
	});
	
	// TEMPORAIRE : verifie la connexion PDO. A supprimer ensuite (expose la structure de la base).
	$router->get('/db-check', function() use ($app) {
		$db = $app->db();
		$result = [
			'sqlite_version' => $db->fetchField('SELECT sqlite_version()'),
			'foreign_keys'   => (int) $db->query('PRAGMA foreign_keys')->fetchColumn(),
			'tables'         => [],
		];
		$tables = $db->fetchAll("SELECT name FROM sqlite_master WHERE type = 'table' AND name NOT LIKE 'sqlite_%' ORDER BY name");
		foreach ($tables as $t) {
			$result['tables'][$t['name']] = (int) $db->fetchField('SELECT COUNT(*) FROM "' . $t['name'] . '"');
		}
		$app->json($result);
	});
	//Entrée 
	$router->get('/', [ CustomerController::class, 'index' ]);

	// Étape 6 : clients

	$router->get('/admin/customers', [ CustomerController::class, 'index' ]);
	//détails
	$router->get('/customers/@id', [ CustomerController::class, 'show' ]);
	//modifier un client
	$router->get('/admin/customers/modifier/@id', [ CustomerController::class, 'edit' ]);
	$router->post('/customers/enregistrer_modif/@id', [ CustomerController::class, 'update' ]);
	//supprimer
	$router->get('/admin/customers/confirmation_suppression/@id', [ CustomerController::class, 'confirmDelete' ]);
	$router->post('/customers/delete/@id', [ CustomerController::class, 'destroy' ]);
    //créer un client
	$router->get('/admin/customers/ajouter', [ CustomerController::class, 'creation' ]);
	$router->post('/admin/customers/ajouter', [ CustomerController::class, 'store' ]);

	//Niveau 2
	// Produit et catégories
	$router->get('/categories', [ CategoryController::class, 'index' ]);
	$router->get('/products', [ ProductController::class, 'index' ]);
	$router->get('/products/create', [ ProductController::class, 'create' ]);
	$router->post('/products', [ ProductController::class, 'store' ]);
	$router->get('/products/@id:[0-9]+', [ ProductController::class, 'show' ]);
	$router->get('/products/@id:[0-9]+/edit', [ ProductController::class, 'edit' ]);
	$router->post('/products/@id:[0-9]+', [ ProductController::class, 'update' ]);


	//====================================== Morgan

	// Etape 7 : inscription
$router->get('/inscription', [
    InscriptionController::class,
    'showInscription'
]);

$router->post('/inscription', [
    InscriptionController::class,
    'inscription'
]);

// MOT DE PASSE OUBLIE
$router->post('/INSCRIPTIONmot-de-passe-oublie', [
    InscriptionController::class,
    'demanderReinitialisation'
]);

// REINITIALISATION DU MOT DE PASSE
$router->get('/reinitialiser', [
    InscriptionController::class,
    'showReinitialisation'
]);

$router->post('/reinitialiser', [
    InscriptionController::class,
    'reinitialiserMotDePasse'
]);


}, [ SecurityHeadersMiddleware::class ]);



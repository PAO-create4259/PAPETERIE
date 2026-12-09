<?php

use app\controllers\ApiExampleController;
use app\controllers\CustomerController;
use app\controllers\InscriptionController;
use app\middlewares\SecurityHeadersMiddleware;
use flight\Engine;
use flight\net\Router;


/** 
 * @var Router $router 
 * @var Engine $app
 */

// This wraps all routes in the group with the SecurityHeadersMiddleware
$router->group('', function(Router $router) use ($app) {

	$router->get('/', function() use ($app) {
		$app->render('welcome', [ 'message' => 'You are gonna do great things!' ]);
	});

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

	// Étape 6 : clients
	$router->get('/admin/customers', [ CustomerController::class, 'index' ]);

	// ÉTAPE : --

// Afficher le formulaire
$router->get('/inscription', [
    InscriptionController::class,
    'showInscription'
]);

// Traiter l'inscription
$router->post('/inscription', [
    InscriptionController::class,
    'inscription'
]);

// Demander une réinitialisation du mot de passe
$router->post('/mot-de-passe-oublie', [
    InscriptionController::class,
    'demanderReinitialisation'
]);

// Afficher le formulaire de réinitialisation
$router->get('/reinitialiser', [
    InscriptionController::class,
    'showReinitialisation'
]);

// Enregistrer le nouveau mot de passe
$router->post('/reinitialiser', [
    InscriptionController::class,
    'reinitialiserMotDePasse'
]);


}, [ SecurityHeadersMiddleware::class ]);



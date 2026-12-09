<?php

namespace app\controllers;

use app\models\Customer;
use flight\Engine;

class CustomerController {

	// Nombre de clients par page (passez à 10 quand vous aurez plus de données)
	private const PER_PAGE = 3;

	protected Engine $app;

	public function __construct($app) {
		$this->app = $app;
	}

	/** GET /customers : liste paginée des clients */
	public function index(): void {
		$customers = new Customer($this->app->db());

		$total = $customers->count();
		$pages = max(1, (int) ceil($total / self::PER_PAGE));

		// ?page=abc, ?page=-4 ou ?page=999 ne cassent rien : on ramène la valeur dans [1 ; $pages]
		$page = (int) ($this->app->request()->query['page'] ?? 1);
		$page = min(max(1, $page), $pages);

		// La vue est rendue dans la variable $content, puis insérée dans le gabarit "layout"
		$this->app->render('customers/index', [
			'customers' => $customers->getPage($page, self::PER_PAGE),
			'total'     => $total,
			'page'      => $page,
			'pages'     => $pages,
		], 'content');
		$this->app->render('layout', [ 'title' => 'Clients' ]);
	}

	/** GET /customers/@id : fiche détaillée d'un client */
	public function show($id): void {
		$customer = (new Customer($this->app->db()))->find((int) $id);
 
		// Identifiant inexistant : page 404 (et on s'arrête là)
		if ($customer === null) {
			$this->app->response()->status(404);
			$this->app->render('page404', [], 'content');
			$this->app->render('layout', [ 'title' => 'Page introuvable' ]);
			return;
		}
 
		$this->app->render('customers/show', [ 'customer' => $customer ], 'content');
		$this->app->render('layout', [ 'title' => $customer['first_name'] . ' ' . $customer['last_name'] ]);
	}
}
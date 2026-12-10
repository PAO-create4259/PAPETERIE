<?php

namespace app\controllers;

use app\models\Customer;
use flight\Engine;
use PDOException;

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
 
		$this->app->render('customers/details', [ 'customer' => $customer ], 'content');
		$this->app->render('layout', [ 'title' => $customer['first_name'] . ' ' . $customer['last_name'] ]);
	}


	//Etape 6: Modification
	public function edit($id): void {
		$customer = (new Customer($this->app->db()))->find((int) $id);
		if ($customer === null) {
			$this->app->notFound();
			return;
		}
		$this->app->render('customers/formulaire', [ 'customer' => $customer ], 'content');
		$this->app->render('layout', [ 'title' => 'Modifier le client' ]);
	}

	

	public function update($id): void {
		$id = (int) $id;
		$customers = new Customer($this->app->db());
		$customer = $customers->find($id);
		if ($customer === null) {
			$this->app->notFound();
			return;
		}

		$form = [];
		foreach ([ 'last_name', 'first_name', 'email', 'phone', 'address', 'city' ] as $field) {
			$form[$field] = trim((string) ($_POST[$field] ?? ''));
		}

		$errors = [];
		foreach ([ 'last_name' => 'Nom', 'first_name' => 'Prénom' ] as $field => $label) {
			if ($form[$field] === '') {
				$errors[$field] = "$label obligatoire.";
			}

			
		}
		if ($form['email'] !== '' && filter_var($form['email'], FILTER_VALIDATE_EMAIL) === false) {
			$errors['email'] = 'Adresse e-mail invalide.';
		}
		if ($form['phone'] !== '' && !preg_match('/^0[0-9]{2} [0-9]{2} [0-9]{3} [0-9]{2}$/', $form['phone'])) {
			$errors['phone'] = 'Le téléphone doit respecter le format 03X XX XXX XX.';
		}

		if (!$errors) {
			try {
				$customers->update($id, $form);
			} catch (PDOException $e) {
				if (!str_contains($e->getMessage(), 'UNIQUE')) {
					throw $e;
				}
				$errors['email'] = 'Un autre client utilise déjà cette adresse e-mail.';
			}
		}

		if ($errors) {
			$this->app->response()->status(422);
			$this->app->render('customers/formulaire', [
				'customer' => $customer,
				'form' => $form,
				'errors' => $errors,
			], 'content');
			$this->app->render('layout', [ 'title' => 'Modifier le client' ]);
			return;
		}

		$this->app->redirect('/customers/' . $id);
	}

	//supprimer un client
	public function confirmDelete($id): void {
		$customer = (new Customer($this->app->db()))->find((int) $id);
		if ($customer === null) {
			$this->app->notFound();
			return;
		}
 
		$this->app->render('customers/delete', [ 'customer' => $customer ], 'content');
		$this->app->render('layout', [ 'title' => 'Supprimer le client' ]);
	}

	public function destroy($id): void {
				$id = (int) $id;
				$customers = new Customer($this->app->db());
				$customer = $customers->find($id);

				if ($customer === null) {
					$this->app->notFound();
					return;
				}

				if ((int) $customer['orders_count'] > 0) {
					$this->app->response()->status(409);
					$this->app->render('customers/details', [
						'customer' => $customer,
						'deleteError' => 'Impossible de supprimer ce client : il a des commandes associées.',
					], 'content');
					$this->app->render('layout', [
						'title' => $customer['first_name'] . ' ' . $customer['last_name'],
					]);
					return;
				}

				$customers->delete($id);
				$this->app->redirect('/admin/customers');
			}

	//creation
	public function creation(): void {
		$this->app->render('customers/creation', [ 'form' => [] ], 'content');
		$this->app->render('layout', [ 'title' => 'Ajouter un client' ]);
	}

	public function store(): void {
		$customers = new Customer($this->app->db());
		$form = [];
		foreach ([ 'last_name', 'first_name', 'email', 'phone', 'address', 'city' ] as $field) {
			$form[$field] = trim((string) ($_POST[$field] ?? ''));
		}

		$errors = [];
		foreach ([ 'last_name' => 'Nom', 'first_name' => 'Prénom' ] as $field => $label) {
			if ($form[$field] === '') {
				$errors[$field] = "$label obligatoire.";
			}
		}
		if ($form['email'] !== '' && filter_var($form['email'], FILTER_VALIDATE_EMAIL) === false) {
			$errors['email'] = 'Adresse e-mail invalide.';
		}
		if ($form['phone'] !== '' && !preg_match('/^0[0-9]{2} [0-9]{2} [0-9]{3} [0-9]{2}$/', $form['phone'])) {
			$errors['phone'] = 'Le téléphone doit respecter le format 033 33 333 33.';
		}

		if (!$errors) {
			try {
				$id = $customers->create($form);
			} catch (PDOException $e) {
				if (!str_contains($e->getMessage(), 'UNIQUE')) {
					throw $e;
				}
				$errors['email'] = 'Un autre client utilise déjà cette adresse e-mail.';
			}
		}

		if ($errors) {
			$this->app->response()->status(422);
			$this->app->render('customers/creation', [
				'form' => $form,
				'errors' => $errors,
			], 'content');
			$this->app->render('layout', [ 'title' => 'Ajouter un client' ]);
			return;
		}

		$this->app->redirect('/customers/' . $id);
	}
}
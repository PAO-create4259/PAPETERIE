<?php

namespace app\controllers;

use app\models\Category;
use flight\Engine;

class CategoryController {

	protected Engine $app;

	public function __construct($app) {
		$this->app = $app;
	}

	public function index(): void {
		$categories = (new Category($this->app->db()))->all();
		$this->app->render('categories/index', [ 'categories' => $categories ], 'content');
		$this->app->render('layout', [ 'title' => 'Catégories' ]);
	}
}

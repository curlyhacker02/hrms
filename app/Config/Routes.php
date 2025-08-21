<?php

use CodeIgniter\Router\RouteCollection;
use App\Core\Controllers\AuthController;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
service('auth')->routes($routes);
$routes->get('auth/github', 'AuthController::githubRedirect');
$routes->get('auth/callback/github', 'AuthController::githubCallback');
$routes->get('admin/dashboard', 'Admin\Dashboard::index');

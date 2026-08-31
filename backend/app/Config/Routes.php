<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->group('api', ['namespace' => 'App\Controllers\Api'], static function ($routes) {
    // Public Auth Routes
    $routes->post('auth/login', 'AuthController::login');
    $routes->post('auth/logout', 'AuthController::logout');

    // Protected Routes
    $routes->group('', ['filter' => 'jwt_auth'], static function ($routes) {
        $routes->get('auth/me', 'AuthController::me');

        // Products and Categories (Read-only for Cashier)
        $routes->get('products', 'ProductController::index');
        $routes->get('products/(:num)', 'ProductController::show/$1');
        $routes->get('categories', 'CategoryController::index');

        // Admin Only Routes
        $routes->group('', ['filter' => 'role:admin'], static function ($routes) {
            $routes->post('products', 'ProductController::create');
            $routes->put('products/(:num)', 'ProductController::update/$1');
            $routes->delete('products/(:num)', 'ProductController::delete/$1');

            $routes->post('categories', 'CategoryController::create');
            $routes->put('categories/(:num)', 'CategoryController::update/$1');
            $routes->delete('categories/(:num)', 'CategoryController::delete/$1');

            $routes->get('users', 'UserController::index');
            $routes->post('users', 'UserController::create');
            $routes->put('users/(:num)', 'UserController::update/$1');
            $routes->delete('users/(:num)', 'UserController::delete/$1');
        });
    });
});

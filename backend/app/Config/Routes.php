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

        // Transactions (Cashier + Admin)
        $routes->get('transactions', 'TransactionServiceController::index');
        $routes->post('transactions', 'TransactionServiceController::create');
        $routes->get('transactions/(:segment)', 'TransactionServiceController::show/$1');
        
        $routes->get('analytics/top-menus', 'AnalyticsController::topMenus');
        
        $routes->get('reports/daily', 'ReportServiceController::daily');
        $routes->get('deliveries', 'DeliveryController::index');
        $routes->get('deliveries/(:num)', 'DeliveryController::show/$1');
        $routes->post('deliveries', 'DeliveryController::create');
        $routes->put('deliveries/(:num)/status', 'DeliveryController::updateStatus/$1');

        // Admin Only Routes
        $routes->group('', ['filter' => 'role:admin'], static function ($routes) {
            $routes->get('reports/financial', 'ReportServiceController::financial');
            $routes->put('transactions/(:num)/void', 'TransactionServiceController::void/$1');
            $routes->post('products', 'ProductController::create');
            $routes->put('products/(:num)', 'ProductController::update/$1');
            $routes->delete('products/(:num)', 'ProductController::delete/$1');

            $routes->post('categories', 'CategoryController::create');
            $routes->put('categories/(:num)', 'CategoryController::update/$1');
            $routes->delete('categories/(:num)', 'CategoryController::delete/$1');

            $routes->get('inventory', 'InventoryController::index');
            $routes->post('inventory/adjust', 'InventoryController::adjust');
            $routes->get('inventory/logs', 'InventoryController::logs');

            $routes->get('users', 'UserController::index');
            $routes->post('users', 'UserController::create');
            $routes->put('users/(:num)', 'UserController::update/$1');
            $routes->delete('users/(:num)', 'UserController::delete/$1');
        });
    });
});

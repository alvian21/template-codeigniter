<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

$routes->get('login', 'AuthController::login');
$routes->post('login/process', 'AuthController::process');
$routes->get('logout', 'AuthController::logout');

$routes->group('', ['filter' => 'auth'], function ($routes) {
    // Normal users access
    $routes->get('dashboard', 'DashboardController::index');

    // Admin access (assuming role checking within the group)
    $routes->group('', ['filter' => 'role'], function ($routes) {
        $routes->presenter('users', ['controller' => 'UserController']);
        $routes->presenter('roles', ['controller' => 'RoleController']);
    });
});

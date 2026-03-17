<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', '\Taskly\Controllers\Tasks::index', ['filter' => 'auth']);

$routes->group('tasks', ['filter' => 'auth'], static function ($routes) {
    $routes->get('/', '\Taskly\Controllers\Tasks::index');
    $routes->post('create', '\Taskly\Controllers\Tasks::create');
    $routes->post('delete/(:num)', '\Taskly\Controllers\Tasks::delete/$1');
    $routes->get('edit/(:num)', '\Taskly\Controllers\Tasks::edit/$1');
    $routes->post('saveUpdate/(:num)', '\Taskly\Controllers\Tasks::saveUpdate/$1');
});

$routes->get('/register', '\Auth\Controllers\AuthController::showRegister');
$routes->post('/register', '\Auth\Controllers\AuthController::register');
$routes->get('/login', '\Auth\Controllers\AuthController::showLogin');
$routes->post('/login', '\Auth\Controllers\AuthController::login');
$routes->get('/logout', '\Auth\Controllers\AuthController::logout');

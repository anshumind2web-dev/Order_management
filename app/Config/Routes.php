<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

$routes->get('Userdata', 'UserMainController::UserList');
$routes->get('SignUpForm','SignUpController::form');
$routes->post('SignUpForm','SignUpController::Submit');
$routes->get('/','LoginController::Form');
$routes->post('LoginSubmit','LoginController::Login');
$routes->get('dashboard','DashboardController::Dashboard');
$routes->get('logout','DashboardController::logout');
$routes->get('list_stores','ListStoresControllers::list');
$routes->get('list_products','ListProductsControllers::list');

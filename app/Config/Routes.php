<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

$routes->get('userdata', 'UserMainController::userList');
$routes->get('signUp','SignUpController::form');
$routes->post('SignUpForm','SignUpController::submit');
$routes->get('/','HomePageController::page');
$routes->get('Login','LoginController::form');
$routes->post('LoginSubmit','LoginController::login');
$routes->get('dashboard','DashboardController::dashboard');
$routes->get('Logout','DashboardController::logout');
$routes->get('ListStores','ListStoresControllers::show');
$routes->get('Products','ProductController::show');
$routes->post('Products/Add','ProductController::add');
$routes->get('Products/Delete/(:num)','ProductController::delete/$1'); 
$routes->post('Products/Update/','ProductController::ProductUpdate/'); 
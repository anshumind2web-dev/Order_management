<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

$routes->get('Userdata', 'UserMainController::UserList');
$routes->get('SignUp','SignUpController::form');
$routes->post('SignUpForm','SignUpController::Submit');
$routes->get('/','HomePageController::Page');
$routes->get('Login','LoginController::Form');
$routes->post('LoginSubmit','LoginController::Login');
$routes->get('Dashboard','DashboardController::Dashboard');
$routes->get('Logout','DashboardController::logout');
$routes->get('ListStores','ListStoresControllers::show');
$routes->get('Products','ProductController::show');
$routes->post('Products/Add','ProductController::Add');
$routes->get('Products/Delete/(:num)','ProductController::Delete/$1'); 
$routes->get('Products/Edit/(:num)','ProductController::Edit/$1'); 
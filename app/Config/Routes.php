<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->post('auth/dologin', 'AuthController::doLogin');
$routes->get('/auth/logout', 'AuthController::logout');
$routes->get('auth/register', 'UserController::register');
$routes->post('register', 'UserController::processRegistration');
$routes->get('/dashboard', 'DashboardController::index');
$routes->get('apply_id', 'ApplicationController::index');
$routes->post('application/submit', 'ApplicationController::submit');
$routes->post('cancel_application', 'ApplicationController::cancel_application');
$routes->post('delete_application', 'ApplicationController::delete_application');
$routes->get('user/edit', 'UserController::editProfile');
$routes->post('user/update', 'UserController::updateProfile');
$routes->get('application_page', 'ApplicationController::showProgress');
$routes->post('complete_application', 'ApplicationController::completeApplication');
$routes->post('submit_receipt', 'ApplicationController::submit_receipt');

/** ADMIN */
$routes->get('admin/logout', 'AdminDashboardController::logout');
$routes->get('admin_users', 'AdminDashboardController::users');
$routes->get('admin', 'AdminDashboardController::login');
$routes->post('admin/login', 'AdminDashboardController::authenticate');
$routes->get('admin_dashboard', 'AdminDashboardController::index');
$routes->get('admin_applications', 'AdminDashboardController::admin_applications');
$routes->get('/admin_pending', 'AdminDashboardController::pendingApplications');
$routes->get('admin/approve_application', 'AdminDashboardController::approveApplication');
$routes->get('admin/confirm_print', 'AdminDashboardController::confirmPrint');
$routes->get('admin_application_page', 'AdminDashboardController::viewApplicationPage');
$routes->post('admin/cancel_application', 'AdminDashboardController::cancel_application');










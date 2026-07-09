<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->get('/', 'ReviewController::index');
$routes->post('save-review', 'ReviewController::saveReview');

$routes->get('admin', 'AdminController::login');
$routes->post('admin/check-login', 'AdminController::checkLogin');

$routes->get('admin/dashboard', 'AdminController::dashboard');

$routes->get('forgot-password', 'AdminController::forgotPassword');
$routes->post('send-otp', 'AdminController::sendOtp');
$routes->get('change-password', 'AdminController::changePassword');

$routes->post('update-password', 'AdminController::updatePassword');

$routes->get('admin/manage-admins', 'AdminController::manageAdmins');

$routes->post('admin/save-admin', 'AdminController::saveAdmin');

$routes->post('admin/delete-admin', 'AdminController::deleteAdmin');
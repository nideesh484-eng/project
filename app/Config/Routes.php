<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->get('/', 'LoginController::index');
$routes->post('login/checkLogin', 'LoginController::checkLogin');
$routes->get('dashboard', 'LoginController::dashboard');
$routes->get('logout', 'LoginController::logout');

$routes->get('versions/list', 'VersionController::list');
$routes->post('versions/save', 'VersionController::save');
$routes->post('versions/delete/(:num)', 'VersionController::delete/$1');
$routes->get('versions', 'VersionController::index');
$routes->post('versions/checkName', 'VersionController::checkVersionName');

$routes->group('charts', function($routes){
    $routes->post('save', 'ChartController::save');
    $routes->post('checkType', 'ChartController::checkType');
    $routes->get('dropdown', 'ChartController::dropdown');
});


$routes->get('preview/(:num)', 'PreviewController::show/$1');
$routes->get('preview/load/(:num)', 'PreviewController::loadData/$1');
$routes->get('/preview/chart/(:num)', 'PreviewController::chart/$1');
$routes->get('/preview/chartData/(:num)', 'PreviewController::chartData/$1');
$routes->get('preview/mixedchart/(:num)', 'PreviewController::getMixedChartData/$1');



$routes->get('preview/download/(:num)', 'PreviewController::download/$1');

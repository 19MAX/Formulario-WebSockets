<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */


// Página principal - Dashboard
$routes->get('/', 'DashboardController::index');
$routes->get('dashboard', 'DashboardController::index');
$routes->get('dashboard/data', 'DashboardController::data');
$routes->get('dashboard/estadisticasGenerales', 'DashboardController::estadisticasGenerales');

// Encuesta
$routes->get('encuesta', 'EncuestaController::index');
$routes->post('encuesta/guardar', 'EncuestaController::guardar');

// Pusher Test (Para debugging - eliminar en producción)
$routes->get('pusher/test', 'PusherTestController::index');
$routes->post('pusher/test', 'PusherTestController::test');

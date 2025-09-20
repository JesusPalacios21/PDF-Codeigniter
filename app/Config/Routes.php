<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

//Reportes
$routes->get('/reportes/r1', 'ReporteController::getReport1');
$routes->get('/reportes/r2', 'ReporteController::getReport2');
$routes->get('/reportes/r3', 'ReporteController::getReport3');


$routes->get('/reportes/r4', 'ReporteController::getReport4');
$routes->get('/reportes/generar_pdf', 'ReporteController::generarPDF');

// Rutas para la Tarea 5
$routes->get('/reportes/r5', 'ReporteController::getReport5');
$routes->get('/reportes/buscar_heroe', 'ReporteController::buscarHeroe');
$routes->get('/reportes/generar_pdf_poderes/(:num)', 'ReporteController::generarPDFPoderes/$1');
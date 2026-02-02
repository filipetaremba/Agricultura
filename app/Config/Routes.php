<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('/sobre-nos', 'SobreNos::index');
$routes->get('/servicos', 'Servicos::index');
$routes->get('/contato', 'Contato::index');
$routes->post('/contato/enviar', 'Contato::enviar');

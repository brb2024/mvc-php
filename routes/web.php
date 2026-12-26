<?php

use App\Controllers\ProductoController;
use App\Core\Router;

/** 
 * @var Router $router
 * @var ProductoController $productos
 * */

$router->get('/productos', fn () => $productos()->index());

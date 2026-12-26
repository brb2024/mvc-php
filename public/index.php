<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use Dotenv\Dotenv;
use App\Controllers\ProductoController;
use App\Core\{Database, Router};
use App\Repositories\ProductoRepository;
use App\Services\ProductoService;

session_start();

$dotenv = Dotenv::createImmutable(__DIR__ . "/../");
$dotenv->load();

$config = require __DIR__ . '/../config/config.php';

$pdo = Database::conectar($config['bd']);

$productos = fn() => new ProductoController(
    new ProductoService(new ProductoRepository($pdo))
);

$router = new Router();
require __DIR__ . '/../routes/web.php';

// if ($_SERVER['REQUEST_METHOD'] === 'POST') {
//     Csrf::verificar($_POST['_token'] ?? null);
// }

$router->dispatch(
    $_SERVER['REQUEST_METHOD'],
    parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH)
);

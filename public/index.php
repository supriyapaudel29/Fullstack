<?php
require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../db.php';

use Jenssegers\Blade\Blade;

$views = __DIR__ . '/../app/views';
$cache = __DIR__ . '/../cache/views';

if (!is_dir($cache)) {
    mkdir($cache, 0777, true);
}

$blade = new Blade($views, $cache);

// Load controller
require __DIR__ . '/../app/controllers/studentController.php';

// Read request
$action = $_GET['action'] ?? 'index';
$id     = $_GET['id'] ?? null;

// Simple routing
switch ($action) {

    case 'create':
        create($blade);
        break;

    case 'edit':
        edit($blade, $conn, $id);
        break;

    case 'delete':
        delete($conn, $id);
        break;

    default:
        index($blade, $conn);
        break;
}

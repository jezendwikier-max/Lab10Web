<?php
// index.php - front controller dan router.
ob_start();
session_start();

require_once __DIR__ . '/class/Database.php';
require_once __DIR__ . '/class/Form.php';
require_once __DIR__ . '/helpers/functions.php';

// "/lab10_php_oop" di XAMPP, "" jika project berada di root.
define('BASE_URL', rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/'));

$path = trim($_SERVER['PATH_INFO'] ?? '', '/');
define('CURRENT_ROUTE', $path === '' ? 'dashboard' : $path);

// Whitelist rute
$routes = [
    'dashboard' => __DIR__ . '/module/dashboard/index.php',
    'login'     => __DIR__ . '/module/auth/login.php',
    'logout'    => __DIR__ . '/module/auth/logout.php',
];
foreach (['user', 'artikel', 'kategori'] as $m) {
    foreach (['index', 'tambah', 'ubah', 'hapus'] as $p) {
        $routes["$m/$p"] = __DIR__ . "/module/$m/$p.php";
    }
}
$publicRoutes = ['login'];

// Modul diproses dulu, template dicetak sesudahnya.
ob_start();
try {
    if (!isset($routes[CURRENT_ROUTE])) {
        http_response_code(404);
        require __DIR__ . '/template/404.php';
    } elseif (!isLoggedIn() && !in_array(CURRENT_ROUTE, $publicRoutes, true)) {
        redirect('login');
    } else {
        $db = new Database();
        require $routes[CURRENT_ROUTE];
    }
} catch (Throwable $ex) {
    error_log($ex->getMessage());
    ob_clean();
    http_response_code(500);
    echo '<h2>Terjadi kesalahan</h2><p>Periksa MySQL, config.php, dan error log.</p>';
}
$content = ob_get_clean();

require __DIR__ . '/template/header.php';
echo $content;
require __DIR__ . '/template/footer.php';
ob_end_flush();

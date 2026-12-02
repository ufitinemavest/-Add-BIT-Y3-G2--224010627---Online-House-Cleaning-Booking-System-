<?php
/**
 * Front controller - every request enters here.
 * URL pattern:  index.php?r=controller/action   e.g. index.php?r=booking/create
 */
ini_set('session.cookie_httponly', '1');
ini_set('session.use_strict_mode', '1');
session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
session_start();

$app = __DIR__ . '/../app';
require $app . '/config/config.php';
require $app . '/core/helpers.php';
foreach (['Database', 'Csrf', 'Auth', 'Validator', 'Controller'] as $core) require "$app/core/$core.php";
foreach (['User', 'Cleaner', 'Service', 'Booking'] as $model) require "$app/models/$model.php";

// ----- tiny router -----
$route = $_GET['r'] ?? 'home/index';
if (!preg_match('/^[a-z]+\/[a-z]+$/', $route)) { http_response_code(404); exit('404 - Page not found'); }
[$ctrl, $action] = explode('/', $route);
$class = ucfirst($ctrl) . 'Controller';
$file  = "$app/controllers/$class.php";

if (!is_file($file)) { http_response_code(404); exit('404 - Page not found'); }
require $file;

$controller = new $class();
$action = $action ?: 'index';
if (!method_exists($controller, $action) || !(new ReflectionMethod($controller, $action))->isPublic()) {
    http_response_code(404);
    exit('404 - Page not found');
}
try {
    $controller->$action();
} catch (PDOException $e) {
    error_log($e->getMessage());               // log details, never show them to the user
    http_response_code(500);
    exit('Database error. Please try again later.');
}
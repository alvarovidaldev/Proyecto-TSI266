<?php


session_start();


define('ROOT_PATH', dirname(__DIR__));
define('APP_PATH', ROOT_PATH . '/app');
define('CONFIG_PATH', ROOT_PATH . '/config');
define('CORE_PATH', ROOT_PATH . '/core');


require_once CORE_PATH . '/Router.php';
require_once CORE_PATH . '/Controller.php';


$url = isset($_GET['url']) ? $_GET['url'] : '';
$url = rtrim($url, '/');
$url = filter_var($url, FILTER_SANITIZE_URL);


$router = new Router();


$router->addRoute('', 'AuthController', 'login');          
$router->addRoute('login', 'AuthController', 'login');     
$router->addRoute('process-login', 'AuthController', 'processLogin');
$router->addRoute('dashboard', 'DashboardController', 'index'); 
$router->addRoute('logout', 'AuthController', 'logout');  


$router->route($url);

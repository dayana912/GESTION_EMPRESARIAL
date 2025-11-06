<?php
session_start();

error_reporting(E_ALL);
ini_set('display_errors', 1);

define('ROOT', __DIR__);
define('APP_PATH', ROOT . '/app');
define('VIEWS_PATH', APP_PATH . '/views');
define('MODELS_PATH', APP_PATH . '/models');
define('CONTROLLERS_PATH', APP_PATH . '/controllers');
define('PUBLIC_PATH', ROOT . '/public');

require_once ROOT . '/config/autoloader.php';

require_once ROOT . '/config/config.php';

$router = new Router();
$router->route();

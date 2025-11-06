<?php
define('DB_HOST', 'localhost');
define('DB_NAME', 'gestion_empresarial');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

define('APP_NAME', 'Sistema de Gestión Empresarial');
define('APP_URL', 'http://localhost/Proyecto/');
define('APP_VERSION', '1.0.0');

$scriptName = $_SERVER['SCRIPT_NAME'];
$basePath = dirname($scriptName);
$basePath = $basePath === '/' ? '' : $basePath;
define('BASE_URL', $basePath . '/');

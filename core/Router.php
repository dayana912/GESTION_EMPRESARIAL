<?php

class Router {
    private $routes = [];

    public function __construct() {
        $this->routes = [
            '/' => ['HomeController', 'index'],
            '/home' => ['HomeController', 'index'],
            '/registro' => ['UserController', 'registro'],
            '/registro/procesar' => ['UserController', 'processRegistration'],
            '/login' => ['UserController', 'login'],
            '/login/procesar' => ['UserController', 'processLogin'],
            '/logout' => ['UserController', 'logout'],
            '/dashboard' => ['CompanyController', 'dashboard'],
            '/empresas' => ['CompanyController', 'listAll'],
            '/empresas/crear' => ['CompanyController', 'create'],
            '/empresas/guardar' => ['CompanyController', 'save'],
            '/empresas/editar' => ['CompanyController', 'edit'],
            '/empresas/actualizar' => ['CompanyController', 'update'],
            '/empresas/eliminar' => ['CompanyController', 'delete'],
            '/clientes' => ['ClientController', 'listAll'],
            '/clientes/crear' => ['ClientController', 'create'],
            '/clientes/guardar' => ['ClientController', 'save'],
            '/clientes/editar' => ['ClientController', 'edit'],
            '/clientes/actualizar' => ['ClientController', 'update'],
            '/clientes/eliminar' => ['ClientController', 'delete'],
            '/contacto' => ['ContactController', 'index'],
            '/contacto/enviar' => ['ContactController', 'send'],
        ];
    }

    public function route() {
        $uri = $_SERVER['REQUEST_URI'];
        
        $scriptName = $_SERVER['SCRIPT_NAME'];
        $basePath = dirname($scriptName);
        $basePath = $basePath === '/' ? '' : $basePath;
        
        $uri = parse_url($uri, PHP_URL_PATH);
        if ($basePath && strpos($uri, $basePath) === 0) {
            $uri = substr($uri, strlen($basePath));
        }
        
        $uri = rtrim($uri, '/');
        if (empty($uri)) {
            $uri = '/';
        }
        $uri = '/' . ltrim($uri, '/');

        if (isset($this->routes[$uri])) {
            $route = $this->routes[$uri];
            $controllerName = $route[0];
            $methodName = $route[1];

            $controllerFile = CONTROLLERS_PATH . '/' . $controllerName . '.php';
            if (file_exists($controllerFile)) {
                require_once $controllerFile;
                $controller = new $controllerName();
                if (method_exists($controller, $methodName)) {
                    $controller->$methodName();
                } else {
                    $this->error404();
                }
            } else {
                $this->error404();
            }
        } else {
            $this->error404();
        }
    }

    private function error404() {
        http_response_code(404);
        require_once VIEWS_PATH . '/errors/404.php';
    }
}

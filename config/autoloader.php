<?php

spl_autoload_register(function ($class) {
    $paths = [
        'App\\Models\\' => MODELS_PATH . '/',
        'App\\Controllers\\' => CONTROLLERS_PATH . '/',
        'App\\Core\\' => ROOT . '/core/',
    ];

    $directPaths = [
        ROOT . '/core/',
        MODELS_PATH . '/',
        CONTROLLERS_PATH . '/',
    ];

    foreach ($paths as $namespace => $path) {
        if (strpos($class, $namespace) === 0) {
            $relativeClass = substr($class, strlen($namespace));
            $file = $path . str_replace('\\', '/', $relativeClass) . '.php';
            
            if (file_exists($file)) {
                require_once $file;
                return;
            }
        }
    }

    foreach ($directPaths as $path) {
        $file = $path . $class . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

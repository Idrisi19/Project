<?php

class Router
{
    private $routes = [];

    public function get($uri, $callback)
    {
        $this->routes['GET'][$uri] = $callback;
    }

    public function post($uri, $callback)
    {
        $this->routes['POST'][$uri] = $callback;
    }

    public function dispatch()
    {
        $method = $_SERVER['REQUEST_METHOD'];
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

        // Remove base folder if needed
        $uri = str_replace('/test/public', '', $uri);

        if (isset($this->routes[$method][$uri])) {

            $callback = $this->routes[$method][$uri];

            if (is_string($callback)) {

                list($controllerName, $methodName) = explode('@', $callback);

                $controllerFile = __DIR__ . "/../controllers/$controllerName.php";

                if (!file_exists($controllerFile)) {
                    die("Controller not found");
                }

                require_once $controllerFile;

                $controller = new $controllerName();

                if (!method_exists($controller, $methodName)) {
                    die("Method not found in controller");
                }

                return call_user_func([$controller, $methodName]);
            }

            // Normal callable
            return call_user_func($callback);
        }

        http_response_code(404);
        echo "404 - Page Not Found";
    }
}
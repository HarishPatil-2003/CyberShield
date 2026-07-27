<?php
/**
 * CyberShield - HTTP Router
 */

class Router
{
    private array $routes = [];
    private array $params  = [];

    /**
     * Register a GET route.
     */
    public function get(string $path, string $handler, array $middleware = []): void
    {
        $this->addRoute('GET', $path, $handler, $middleware);
    }

    /**
     * Register a POST route.
     */
    public function post(string $path, string $handler, array $middleware = []): void
    {
        $this->addRoute('POST', $path, $handler, $middleware);
    }

    private function addRoute(string $method, string $path, string $handler, array $middleware): void
    {
        // Convert {param} placeholders to named regex groups
        $pattern = preg_replace('/\{([a-zA-Z_]+)\}/', '(?P<$1>[^/]+)', $path);
        $pattern = '#^' . $pattern . '$#';

        $this->routes[] = [
            'method'     => $method,
            'pattern'    => $pattern,
            'handler'    => $handler,
            'middleware' => $middleware,
        ];
    }

    /**
     * Match the current request and dispatch.
     */
    public function dispatch(string $method, string $uri): void
    {
        // Strip query string
        $uri = strtok($uri, '?');

        foreach ($this->routes as $route) {
            if ($route['method'] !== strtoupper($method)) {
                continue;
            }

            if (preg_match($route['pattern'], $uri, $matches)) {
                // Collect named params
                $params = array_filter($matches, fn($k) => !is_int($k), ARRAY_FILTER_USE_KEY);

                // Run middleware
                foreach ($route['middleware'] as $mw) {
                    $this->runMiddleware($mw, $params);
                }

                // Parse Controller@method
                [$controllerName, $action] = explode('@', $route['handler']);

                // Support Admin\SubController
                $controllerPath = str_replace('\\', '/', $controllerName);
                $classFile = APP_PATH . '/Controllers/' . $controllerPath . '.php';

                if (!file_exists($classFile)) {
                    $this->abort(500, "Controller file not found: {$classFile}");
                    return;
                }

                require_once $classFile;

                // Resolve final class name (last segment)
                $parts     = explode('\\', $controllerName);
                $className = end($parts);

                if (!class_exists($className)) {
                    $this->abort(500, "Controller class not found: {$className}");
                    return;
                }

                $controller = new $className();
                if (!method_exists($controller, $action)) {
                    $this->abort(500, "Method {$action} not found in {$className}");
                    return;
                }

                $controller->$action($params);
                return;
            }
        }

        // No route matched
        $this->abort(404, 'Page not found');
    }

    /**
     * Run a named middleware.
     */
    private function runMiddleware(string $name, array $params): void
    {
        $map = [
            'auth'  => APP_PATH . '/Middleware/AuthMiddleware.php',
            'admin' => APP_PATH . '/Middleware/AdminMiddleware.php',
            'csrf'  => APP_PATH . '/Middleware/CsrfMiddleware.php',
            'rate'  => APP_PATH . '/Middleware/RateLimitMiddleware.php',
        ];

        if (!isset($map[$name])) {
            return;
        }

        require_once $map[$name];

        $classes = [
            'auth'  => 'AuthMiddleware',
            'admin' => 'AdminMiddleware',
            'csrf'  => 'CsrfMiddleware',
            'rate'  => 'RateLimitMiddleware',
        ];

        $class = $classes[$name];
        (new $class())->handle($params);
    }

    /**
     * Abort with an HTTP error.
     */
    public function abort(int $code, string $message = ''): void
    {
        http_response_code($code);
        $viewFile = VIEW_PATH . "/errors/{$code}.php";
        if (file_exists($viewFile)) {
            require $viewFile;
        } else {
            echo "<h1>{$code}</h1><p>{$message}</p>";
        }
        exit;
    }
}

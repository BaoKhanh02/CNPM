<?php

class Router
{
    private $routes = [];

    public function get($uri, $action, $middleware = [])
    {
        $this->addRoute('GET', $uri, $action, $middleware);
    }

    public function post($uri, $action, $middleware = [])
    {
        $this->addRoute('POST', $uri, $action, $middleware);
    }

    private function addRoute($method, $uri, $action, $middleware)
    {
        // Convert /clb/detail/{id} → regex
        $uri = preg_replace('/\{([a-zA-Z_]+)\}/', '(?P<$1>[^/]+)', $uri);
        $uri = "#^" . $uri . "$#";

        $this->routes[$method][] = [
            'uri' => $uri,
            'action' => $action,
            'middleware' => $middleware
        ];
    }

    public function dispatch()
    {
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

        $basePath = '/he_thong_quan_ly_clb/public';
        if (strpos($uri, $basePath) === 0) {
            $uri = substr($uri, strlen($basePath));
        }

        $uri = rtrim($uri, '/') ?: '/';
        $method = $_SERVER['REQUEST_METHOD'];

        if (!isset($this->routes[$method])) {
            return $this->notFound();
        }

        foreach ($this->routes[$method] as $route) {

            if (preg_match($route['uri'], $uri, $matches)) {

                // Middleware
                if (!$this->handleMiddleware($route['middleware'])) {
                    return;
                }

                $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);

                $action = $route['action'];

                if (is_callable($action)) {
                    return call_user_func_array($action, $params);
                }

                list($controller, $methodAction) = explode('@', $action);

                require_once __DIR__ . '/../controllers/' . $controller . '.php';

                $controllerObj = new $controller();

                return call_user_func_array([$controllerObj, $methodAction], $params);
            }
        }

        return $this->notFound();
    }

    private function handleMiddleware($middlewares)
    {
        foreach ($middlewares as $middleware) {

            if ($middleware === 'auth') {
                if (!isset($_SESSION['user'])) {
                    header('Location: /he_thong_quan_ly_clb/public/auth/login');
                    return false;
                }
            }

            if ($middleware === 'admin') {
                if (!isset($_SESSION['user']) || $_SESSION['user']['vai_tro'] !== 'admin') {
                    header('Location: /he_thong_quan_ly_clb/public/403');
                    return false;
                }
            }
        }

        return true;
    }

    private function notFound()
    {
        http_response_code(404);
        echo "404 - Page Not Found";
    }
}
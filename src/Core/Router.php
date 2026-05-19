<?php

namespace App\Core;

use ReflectionClass;
use ReflectionMethod;

/**
 * Router Class
 * 
 * Handles routing and attribute-based routing
 */
class Router
{
    private array $routes = [];
    private array $attributeRoutes = [];

    /**
     * Add a GET route
     */
    public function get(string $path, callable $handler): void
    {
        $this->addRoute('GET', $path, $handler);
    }

    /**
     * Add a POST route
     */
    public function post(string $path, callable $handler): void
    {
        $this->addRoute('POST', $path, $handler);
    }

    /**
     * Add a PUT route
     */
    public function put(string $path, callable $handler): void
    {
        $this->addRoute('PUT', $path, $handler);
    }

    /**
     * Add a DELETE route
     */
    public function delete(string $path, callable $handler): void
    {
        $this->addRoute('DELETE', $path, $handler);
    }

    /**
     * Add a route to the routes array
     */
    private function addRoute(string $method, string $path, callable $handler): void
    {
        $this->routes[$method][$path] = $handler;
    }

    /**
     * Register a controller with attribute routes
     */
    public function registerController(string $controllerClass): void
    {
        $reflection = new ReflectionClass($controllerClass);
        
        foreach ($reflection->getMethods(ReflectionMethod::IS_PUBLIC) as $method) {
            $attributes = $method->getAttributes(Route::class);
            
            foreach ($attributes as $attribute) {
                $routeInstance = $attribute->newInstance();
                $this->attributeRoutes[] = [
                    'method' => $routeInstance->method,
                    'path' => $routeInstance->path,
                    'controller' => $controllerClass,
                    'action' => $method->getName()
                ];
            }
        }
    }

    /**
     * Dispatch the request to the appropriate handler
     */
    public function dispatch(string $requestMethod, string $requestUri): void
    {
        // Parse the URL to get the path
        $parsedUrl = parse_url($requestUri);
        $path = $parsedUrl['path'] ?? '/';
        
        // Remove trailing slash except for root
        if ($path !== '/' && str_ends_with($path, '/')) {
            $path = rtrim($path, '/');
        }

        // Sort attribute routes: static routes (no parameters) first, then dynamic routes
        $sortedRoutes = $this->attributeRoutes;
        usort($sortedRoutes, function($a, $b) {
            $aHasParams = strpos($a['path'], '{') !== false;
            $bHasParams = strpos($b['path'], '{') !== false;
            return $aHasParams <=> $bHasParams;
        });

        // Check attribute routes (static first, then dynamic)
        foreach ($sortedRoutes as $route) {
            if ($route['method'] === $requestMethod && $this->matchPath($route['path'], $path)) {
                $params = $this->extractParams($route['path'], $path);
                $this->executeHandler($route['controller'], $route['action'], $params);
                return;
            }
        }

        // Check standard routes
        if (isset($this->routes[$requestMethod][$path])) {
            call_user_func($this->routes[$requestMethod][$path]);
            return;
        }

        // Check routes with parameters
        foreach ($this->routes[$requestMethod] ?? [] as $routePath => $handler) {
            if ($this->matchPath($routePath, $path)) {
                $params = $this->extractParams($routePath, $path);
                call_user_func($handler, $params);
                return;
            }
        }

        // No route found - 404
        http_response_code(404);
        echo "404 - Page Not Found";
    }

    /**
     * Match a route pattern against a path
     */
    private function matchPath(string $pattern, string $path): bool
    {
        // Convert route pattern to regex
        $regex = preg_replace('/\{([a-zA-Z]+)\}/', '([^/]+)', $pattern);
        $regex = '#^' . $regex . '$#';
        
        return preg_match($regex, $path);
    }

    /**
     * Extract parameters from the path
     */
    private function extractParams(string $pattern, string $path): array
    {
        $params = [];
        
        // Get parameter names from pattern
        preg_match_all('/\{([a-zA-Z]+)\}/', $pattern, $paramNames);
        
        // Get parameter values from path
        $regex = preg_replace('/\{[a-zA-Z]+\}/', '([^/]+)', $pattern);
        $regex = '#^' . $regex . '$#';
        preg_match($regex, $path, $matches);
        
        // Combine names with values
        for ($i = 0; $i < count($paramNames[1]); $i++) {
            $params[$paramNames[1][$i]] = $matches[$i + 1];
        }
        
        return $params;
    }

    /**
     * Execute controller action with parameters
     */
    private function executeHandler(string $controller, string $action, array $params): void
    {
        $controllerInstance = new $controller();
        call_user_func_array([$controllerInstance, $action], array_values($params));
    }
}

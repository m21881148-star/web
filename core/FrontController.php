<?php

declare(strict_types=1);

final class FrontController
{
    public static function dispatch(string $page, string $action): void
    {
        $page = trim($page, '/');
        $parts = explode('/', $page);
        $controllerKey = $parts[0] ?? 'auth';
        $controllerName = ucfirst($controllerKey) . 'Controller';
        $methodName = $action;

        $controllerFile = __DIR__ . '/../controllers/' . $controllerName . '.php';
        if (!file_exists($controllerFile)) {
            http_response_code(404);
            die('Page not found');
        }

        require_once $controllerFile;

        if (!class_exists($controllerName)) {
            http_response_code(404);
            die('Page not found');
        }

        $controller = new $controllerName();
        if (!method_exists($controller, $methodName)) {
            http_response_code(404);
            die('Action not found');
        }

        $controller->$methodName();
    }
}


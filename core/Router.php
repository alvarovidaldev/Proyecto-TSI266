<?php

class Router
{
    private $routes = [];

    public function addRoute($url, $controller, $method)
    {
        $this->routes[$url] = [
            'controller' => $controller,
            'method' => $method
        ];
    }

    public function route($url)
    {
       
        if (array_key_exists($url, $this->routes)) {
            $controller = $this->routes[$url]['controller'];
            $method = $this->routes[$url]['method'];

            
            $controllerFile = APP_PATH . '/controllers/' . $controller . '.php';

            if (file_exists($controllerFile)) {
                require_once $controllerFile;

              
                $controllerInstance = new $controller();

                if (method_exists($controllerInstance, $method)) {
                   
                    $controllerInstance->$method();
                } else {
                    $this->show404("Método no encontrado: $method");
                }
            } else {
                $this->show404("Controlador no encontrado: $controller");
            }
        } else {
            $this->show404("Ruta no encontrada: $url");
        }
    }

    private function show404($message = "Página no encontrada")
    {
        http_response_code(404);
        echo "<h1>Error 404</h1>";
        echo "<p>$message</p>";
        echo "<a href='/'>Volver al inicio</a>";
    }
}

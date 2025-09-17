<?php

abstract class Controller
{

    
    protected function view($view, $data = [])
    {
        
        extract($data);

      
        $viewFile = APP_PATH . '/views/' . $view . '.php';

        if (file_exists($viewFile)) {
            require_once $viewFile;
        } else {
            echo "Vista no encontrada: $view";
        }
    }

 
    protected function model($model)
    {
       
        $modelFile = APP_PATH . '/models/' . $model . '.php';

        if (file_exists($modelFile)) {
            require_once $modelFile;
            return new $model();
        } else {
            throw new Exception("Modelo no encontrado: $model");
        }
    }

   
    protected function redirect($url)
    {
        header("Location: /$url");
        exit();
    }

    
    protected function isAuthenticated()
    {
        return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
    }

    protected function requireAuth()
    {
        if (!$this->isAuthenticated()) {
            $this->redirect('login');
        }
    }
}

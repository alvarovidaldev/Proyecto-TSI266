<?php

class DashboardController extends Controller
{

    private $userModel;

    public function __construct()
    {
        $this->userModel = $this->model('UserModel');
    }

    public function index()
    {
      
        $this->requireAuth();

        
        $user = $this->userModel->findUserById($_SESSION['user_id']);

        if (!$user) {
            $this->redirect('logout');
        }

      
        $section = $_GET['section'] ?? 'general';

        
        $data = [
            'user' => $user,
            'section' => $section,
            'title' => 'Dashboard - Sistema Edificio Inteligente',
            'login_time' => $_SESSION['login_time'] ?? time()
        ];

       
        $this->view('dashboard', $data);
    }
}

<?php


class AuthController extends Controller
{

    private $userModel;

    public function __construct()
    {
        $this->userModel = $this->model('UserModel');
    }

    
    public function login()
    {
       
        if ($this->isAuthenticated()) {
            $this->redirect('dashboard');
        }

        
        $num1 = rand(1, 10);
        $num2 = rand(1, 10);
        $captcha_question = "$num1 + $num2";
        $captcha_answer = $num1 + $num2;

        
        $_SESSION['captcha_answer'] = $captcha_answer;

       
        $data = [
            'captcha_question' => $captcha_question,
            'error' => isset($_SESSION['login_error']) ? $_SESSION['login_error'] : '',
            'title' => 'Iniciar Sesión - Sistema Edificio Inteligente'
        ];

        
        unset($_SESSION['login_error']);

       
        $this->view('login', $data);
    }

    
    public function processLogin()
    {
      
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('login');
        }

        
        $email = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);
        $password = $_POST['password'] ?? '';
        $captcha_response = $_POST['captcha'] ?? '';

       
        if (empty($email) || empty($password) || empty($captcha_response)) {
            $_SESSION['login_error'] = 'Todos los campos son obligatorios';
            $this->redirect('login');
        }

       
        if (
            !isset($_SESSION['captcha_answer']) ||
            intval($captcha_response) !== $_SESSION['captcha_answer']
        ) {
            $_SESSION['login_error'] = 'Respuesta del CAPTCHA incorrecta';
            $this->redirect('login');
        }

        
        unset($_SESSION['captcha_answer']);

        
        $user = $this->userModel->findUserByCredentials($email, $password);

        if ($user) {
            
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_role'] = $user['role'];
            $_SESSION['login_time'] = time();

            
            switch ($user['role']) {
                case 'admin':
                    $this->redirect('dashboard?section=admin');
                    break;
                case 'security':
                    $this->redirect('dashboard?section=security');
                    break;
                case 'maintenance':
                    $this->redirect('dashboard?section=maintenance');
                    break;
                default:
                    $this->redirect('dashboard');
            }
        } else {
           
            $_SESSION['login_error'] = 'Credenciales incorrectas';
            $this->redirect('login');
        }
    }

    
    public function logout()
    {
       
        $_SESSION = array();

       
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params["path"],
                $params["domain"],
                $params["secure"],
                $params["httponly"]
            );
        }

       
        session_destroy();

        
        $this->redirect('login');
    }
}

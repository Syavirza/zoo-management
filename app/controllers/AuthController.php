<?php
class AuthController extends Controller {
    private $userModel;
    
    public function __construct() {
        $this->userModel = $this->model('UserModel');
        // TIDAK ADA session_start() DI SINI
    }
    
    public function login() {
        // Jika sudah login, redirect ke dashboard
        if(isset($_SESSION['user_id'])) {
            header('Location: ' . BASEURL . '/dashboard');
            exit;
        }
        
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $username = trim($_POST['username']);
            $password = trim($_POST['password']);
            
            $user = $this->userModel->getUserByUsername($username);
            
            // Password tanpa hash (plain text)
            if($user && $password == $user['password']) {
                // Set session
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
                $_SESSION['role'] = $user['role'];
                
                // Flash message
                $_SESSION['flash'] = [
                    'message' => 'Login berhasil!',
                    'type' => 'success'
                ];
                
                header('Location: ' . BASEURL . '/dashboard');
                exit;
            } else {
                $data['error'] = 'Username atau password salah!';
                $this->showLoginPage($data);
            }
        } else {
            $this->showLoginPage();
        }
    }
    
    private function showLoginPage($data = []) {
        include '../app/views/auth/login.php';
    }
    
    public function logout() {
        session_destroy();
        header('Location: ' . BASEURL . '/auth/login');
        exit;
    }
}
?>
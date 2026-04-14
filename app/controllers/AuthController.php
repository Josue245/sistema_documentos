<?php
// app/controllers/AuthController.php
require_once ROOT_PATH . '/app/controllers/Controller.php';
require_once ROOT_PATH . '/app/models/AuthModel.php';

class AuthController extends Controller {
    private AuthModel $model;

    public function __construct() {
        $this->model = new AuthModel();
    }

    public function login(): void {
        if (isLoggedIn()) {
            $this->redirect(BASE_URL . '/index.php');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim($_POST['username'] ?? '');
            $password = $_POST['password'] ?? '';

            $user = $this->model->login($username, $password);
            if ($user) {
                $_SESSION['usuario_id'] = $user['id'];
                $_SESSION['usuario']    = $user;
                setFlash('success', 'Bienvenido, ' . $user['nombre']);
                $this->redirect(BASE_URL . '/index.php');
            } else {
                setFlash('error', 'Usuario o contraseña incorrectos.');
                $this->redirect(BASE_URL . '/index.php?c=auth&a=login');
            }
            return;
        }

        // Render login without layout
        require ROOT_PATH . '/app/views/auth/login.php';
    }

    public function logout(): void {
        session_destroy();
        $this->redirect(BASE_URL . '/index.php?c=auth&a=login');
    }
}

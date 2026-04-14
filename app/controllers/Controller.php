<?php
// app/controllers/Controller.php
abstract class Controller {
    protected function render(string $view, array $data = []): void {
        extract($data);
        $viewPath = ROOT_PATH . "/app/views/$view.php";
        if (!file_exists($viewPath)) {
            die("Vista no encontrada: $view");
        }
        require ROOT_PATH . '/app/views/partials/header.php';
        require $viewPath;
        require ROOT_PATH . '/app/views/partials/footer.php';
    }

    protected function renderPartial(string $view, array $data = []): void {
        extract($data);
        require ROOT_PATH . "/app/views/$view.php";
    }

    protected function json(array $data, int $status = 200): void {
        http_response_code($status);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    protected function redirect(string $url): void {
        header("Location: $url");
        exit;
    }

    protected function requireLogin(): void {
        if (!isLoggedIn()) {
            $this->redirect(BASE_URL . '/index.php?c=auth&a=login');
        }
    }

    protected function requireRole(string $role): void {
        $this->requireLogin();
        if (!hasRole($role)) {
            setFlash('error', 'No tienes permisos para realizar esta acción.');
            $this->redirect(BASE_URL . '/index.php');
        }
    }
}

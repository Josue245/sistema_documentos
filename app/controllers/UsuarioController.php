<?php
// app/controllers/UsuarioController.php
require_once ROOT_PATH . '/app/controllers/Controller.php';
require_once ROOT_PATH . '/app/models/UsuarioModel.php';

class UsuarioController extends Controller {
    private UsuarioModel $model;

    public function __construct() {
        $this->model = new UsuarioModel();
    }

    public function index(): void {
        $this->requireRole('admin');
        $usuarios = $this->model->getAll();
        $this->render('usuarios/index', compact('usuarios'));
    }

    public function crear(): void {
        $this->requireRole('admin');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $errors = [];
            $nombre   = trim($_POST['nombre'] ?? '');
            $username = trim($_POST['username'] ?? '');
            $password = $_POST['password'] ?? '';
            $rol      = $_POST['rol'] ?? '';

            if (empty($nombre))   $errors[] = 'El nombre es obligatorio.';
            if (empty($username)) $errors[] = 'El username es obligatorio.';
            if (empty($password)) $errors[] = 'La contraseña es obligatoria.';
            if (strlen($password) < 6) $errors[] = 'La contraseña debe tener al menos 6 caracteres.';
            if (!in_array($rol, ['admin','operador','consultor'])) $errors[] = 'Rol no válido.';
            if ($this->model->usernameExiste($username)) $errors[] = "El username '$username' ya está en uso.";

            if ($errors) {
                setFlash('error', implode('<br>', $errors));
                $this->render('usuarios/form', ['usuario' => $_POST, 'modo' => 'crear']);
                return;
            }

            $id = $this->model->crear(compact('nombre', 'username', 'password', 'rol'));
            if ($id) {
                setFlash('success', "Usuario <strong>$username</strong> creado correctamente.");
                $this->redirect(BASE_URL . '/index.php?c=usuario');
            } else {
                setFlash('error', 'Error al crear el usuario.');
                $this->render('usuarios/form', ['usuario' => $_POST, 'modo' => 'crear']);
            }
            return;
        }

        $this->render('usuarios/form', ['usuario' => [], 'modo' => 'crear']);
    }

    public function editar(): void {
        $this->requireRole('admin');
        $id      = (int)($_GET['id'] ?? 0);
        $usuario = $this->model->findById($id);

        if (!$usuario) {
            setFlash('error', 'Usuario no encontrado.');
            $this->redirect(BASE_URL . '/index.php?c=usuario');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $errors   = [];
            $nombre   = trim($_POST['nombre'] ?? '');
            $username = $usuario['username']; // no se cambia
            $password = $_POST['password'] ?? '';
            $rol      = $_POST['rol'] ?? '';
            $activo   = isset($_POST['activo']) ? 1 : 0;

            if (empty($nombre)) $errors[] = 'El nombre es obligatorio.';
            if (!in_array($rol, ['admin','operador','consultor'])) $errors[] = 'Rol no válido.';
            if (!empty($password) && strlen($password) < 6) $errors[] = 'La contraseña debe tener al menos 6 caracteres.';

            // Evitar que el admin se desactive a sí mismo
            if ($id === (int)($_SESSION['usuario_id'] ?? 0) && $activo === 0) {
                $errors[] = 'No puedes desactivar tu propia cuenta.';
            }

            if ($errors) {
                setFlash('error', implode('<br>', $errors));
                $this->render('usuarios/form', ['usuario' => array_merge($usuario, $_POST), 'modo' => 'editar']);
                return;
            }

            $ok = $this->model->actualizar($id, compact('nombre', 'password', 'rol', 'activo'));
            if ($ok) {
                setFlash('success', "Usuario <strong>$username</strong> actualizado correctamente.");
                $this->redirect(BASE_URL . '/index.php?c=usuario');
            } else {
                setFlash('error', 'Error al actualizar el usuario.');
                $this->render('usuarios/form', ['usuario' => $usuario, 'modo' => 'editar']);
            }
            return;
        }

        $this->render('usuarios/form', ['usuario' => $usuario, 'modo' => 'editar']);
    }

    public function eliminar(): void {
        $this->requireRole('admin');
        $id = (int)($_GET['id'] ?? 0);

        if ($id === (int)($_SESSION['usuario_id'] ?? 0)) {
            setFlash('error', 'No puedes eliminar tu propia cuenta.');
            $this->redirect(BASE_URL . '/index.php?c=usuario');
        }

        $ok = $this->model->eliminar($id);
        if ($ok) {
            setFlash('success', 'Usuario desactivado correctamente.');
        } else {
            setFlash('error', 'Error al desactivar el usuario.');
        }
        $this->redirect(BASE_URL . '/index.php?c=usuario');
    }
}
<?php
// app/controllers/AuditoriaController.php
require_once ROOT_PATH . '/app/controllers/Controller.php';
require_once ROOT_PATH . '/app/models/AuditoriaModel.php';
require_once ROOT_PATH . '/app/models/UsuarioModel.php';

class AuditoriaController extends Controller {
    private AuditoriaModel $model;
    private UsuarioModel   $usuarioModel;

    public function __construct() {
        $this->model        = new AuditoriaModel();
        $this->usuarioModel = new UsuarioModel();
    }

    public function index(): void {
        $this->requireRole('admin');

        $filtros = [
            'tabla'   => trim($_GET['tabla']   ?? ''),
            'accion'  => trim($_GET['accion']  ?? ''),
            'usuario' => (int)($_GET['usuario'] ?? 0),
            'desde'   => trim($_GET['desde']   ?? ''),
            'hasta'   => trim($_GET['hasta']   ?? ''),
        ];

        $registros = $this->model->getAll($filtros);
        $tablas    = $this->model->getTablas();
        $usuarios  = $this->usuarioModel->getAll();

        $this->render('auditoria/index', compact('registros', 'tablas', 'usuarios', 'filtros'));
    }
}
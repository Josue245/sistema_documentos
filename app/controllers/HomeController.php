<?php
// app/controllers/HomeController.php
require_once ROOT_PATH . '/app/controllers/Controller.php';
require_once ROOT_PATH . '/app/models/DocumentoModel.php';
require_once ROOT_PATH . '/app/models/GuiaModel.php';
require_once ROOT_PATH . '/app/models/DespachoModel.php';

class HomeController extends Controller {
    public function index(): void {
        $this->requireLogin();
        $docModel      = new DocumentoModel();
        $guiaModel     = new GuiaModel();
        $despachoModel = new DespachoModel();

        $estadisticas = $docModel->getEstadisticas();
        $despachos    = $despachoModel->getConEstadisticas();
        $ultimos      = array_slice($docModel->getAll(), 0, 8);
        $guiasRecientes = array_slice($guiaModel->getAll(), 0, 5);

        $this->render('home/index', compact('estadisticas', 'despachos', 'ultimos', 'guiasRecientes'));
    }
}

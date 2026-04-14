<?php
// app/controllers/GuiaController.php
require_once ROOT_PATH . '/app/controllers/Controller.php';
require_once ROOT_PATH . '/app/models/GuiaModel.php';
require_once ROOT_PATH . '/app/models/DespachoModel.php';
require_once ROOT_PATH . '/app/models/DocumentoModel.php';

class GuiaController extends Controller {
    private GuiaModel      $model;
    private DespachoModel  $despachoModel;
    private DocumentoModel $docModel;

    public function __construct() {
        $this->model         = new GuiaModel();
        $this->despachoModel = new DespachoModel();
        $this->docModel      = new DocumentoModel();
    }

    public function index(): void {
        $this->requireLogin();
        $guias = $this->model->getAll();
        $this->render('guias/index', compact('guias'));
    }

    public function crear(): void {
        $this->requireRole('operador');
        $despachos = $this->despachoModel->getActivos();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $idDespacho  = (int)($_POST['id_despacho'] ?? 0);
            $fechaEnvio  = trim($_POST['fecha_envio'] ?? date('Y-m-d'));
            $responsable = trim($_POST['responsable'] ?? '');
            $docs        = $_POST['documentos'] ?? [];

            if (!$idDespacho || empty($docs)) {
                setFlash('error', 'Seleccione un despacho y al menos un documento.');
                $this->render('guias/form', compact('despachos'));
                return;
            }

            $idGuia = $this->model->crear($idDespacho, $fechaEnvio, $responsable, $docs);

            if ($idGuia) {
                $guia = $this->model->findById($idGuia);
                setFlash('success', "Guía <strong>{$guia['numero']}</strong> generada correctamente.");
                $this->redirect(BASE_URL . '/index.php?c=guia&a=ver&id=' . $idGuia);
            } else {
                setFlash('error', 'Error al generar la guía.');
                $this->render('guias/form', compact('despachos'));
            }
            return;
        }

        $this->render('guias/form', compact('despachos'));
    }

    public function ver(): void {
        $this->requireLogin();
        $id   = (int)($_GET['id'] ?? 0);
        $guia = $this->model->findById($id);

        if (!$guia) {
            setFlash('error', 'Guía no encontrada.');
            $this->redirect(BASE_URL . '/index.php?c=guia');
        }

        $detalles = $this->model->getDetalles($id);
        $this->render('guias/ver', compact('guia', 'detalles'));
    }

    public function getPendientes(): void {
        $this->requireLogin();
        $idDespacho = (int)($_GET['id_despacho'] ?? 0);
        $docs = $this->docModel->getPendientesByDespacho($idDespacho);
        $this->json(['documentos' => $docs]);
    }

    public function confirmarEntrega(): void {
        $this->requireRole('operador');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id    = (int)($_POST['id'] ?? 0);
            $fecha = trim($_POST['fecha_devolucion'] ?? date('Y-m-d'));
            $obs   = trim($_POST['observacion'] ?? '');

            $ok = $this->model->confirmarEntrega($id, $fecha, $obs);
            if ($ok) {
                setFlash('success', 'Cargo de entrega confirmado. Documentos marcados como entregados.');
            } else {
                setFlash('error', 'Error al confirmar la entrega.');
            }
            $this->redirect(BASE_URL . '/index.php?c=guia&a=ver&id=' . $id);
        }
    }

    public function noRecepcionado(): void {
        $this->requireRole('operador');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id  = (int)($_POST['id'] ?? 0);
            $obs = trim($_POST['observacion'] ?? '');

            $this->model->marcarNoRecepcionado($id, $obs);
            setFlash('warning', 'Documentos marcados como No Recepcionados. Remitente notificado.');
            $this->redirect(BASE_URL . '/index.php?c=guia&a=ver&id=' . $id);
        }
    }
}

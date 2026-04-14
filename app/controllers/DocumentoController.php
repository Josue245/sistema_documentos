<?php
// app/controllers/DocumentoController.php
require_once ROOT_PATH . '/app/controllers/Controller.php';
require_once ROOT_PATH . '/app/models/DocumentoModel.php';
require_once ROOT_PATH . '/app/models/DespachoModel.php';

class DocumentoController extends Controller {
    private DocumentoModel $model;
    private DespachoModel  $despachoModel;

    public function __construct() {
        $this->model         = new DocumentoModel();
        $this->despachoModel = new DespachoModel();
    }

    public function index(): void {
        $this->requireLogin();
        $busqueda  = trim($_GET['q'] ?? '');
        $despacho  = (int)($_GET['despacho'] ?? 0);
        $estado    = trim($_GET['estado'] ?? '');

        if ($busqueda) {
            $documentos = $this->model->buscar($busqueda);
        } elseif ($despacho) {
            $documentos = $this->model->getByDespacho($despacho);
        } else {
            $documentos = $this->model->getAll();
        }

        // Filtro por estado
        if ($estado) {
            $documentos = array_filter($documentos, fn($d) => $d['estado'] === $estado);
        }

        $despachos    = $this->despachoModel->getActivos();
        $estadisticas = $this->model->getEstadisticas();

        $this->render('documentos/index', compact('documentos', 'despachos', 'estadisticas', 'busqueda', 'despacho', 'estado'));
    }

    public function crear(): void {
    $this->requireRole('operador');
    $despachos = $this->despachoModel->getActivos();
    $codigo    = $this->model->generarCodigo(); // ← agregar

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $codigo = strtoupper(trim($_POST['codigo'] ?? ''));
        $errors = [];

        // ❌ Elimina esta validación — ya no puede estar vacío ni existir
        // if (empty($codigo)) $errors[] = 'El código es obligatorio.';
        // if ($this->model->codigoExiste($codigo)) $errors[] = "El código '$codigo' ya existe.";

        if (empty($_POST['tipo'])) $errors[] = 'El tipo de documento es obligatorio.';
        if (empty($_POST['fecha_recepcion'])) $errors[] = 'La fecha de recepción es obligatoria.';
        if (empty($_POST['remitente'])) $errors[] = 'El remitente es obligatorio.';
        if (empty($_POST['id_despacho'])) $errors[] = 'El despacho destino es obligatorio.';

        if ($errors) {
            setFlash('error', implode('<br>', $errors));
            $this->render('documentos/form', compact('despachos', 'codigo')); // ← pasar $codigo
            return;
        }

        $id = $this->model->crear([
            'codigo'          => $codigo,
            'tipo'            => $_POST['tipo'],
            'asunto'          => $_POST['asunto'] ?? '',
            'fecha_recepcion' => $_POST['fecha_recepcion'],
            'remitente'       => $_POST['remitente'],
            'id_despacho'     => $_POST['id_despacho'],
            'observaciones'   => $_POST['observaciones'] ?? '',
        ]);

        if ($id) {
            setFlash('success', "Documento <strong>$codigo</strong> registrado correctamente.");
            $this->redirect(BASE_URL . '/index.php?c=documento&a=ver&id=' . $id);
        } else {
            setFlash('error', 'Error al registrar el documento.');
            $this->render('documentos/form', compact('despachos', 'codigo')); // ← pasar $codigo
        }
        return;
    }

    $this->render('documentos/form', compact('despachos', 'codigo')); // ← pasar $codigo
}
    public function ver(): void {
        $this->requireLogin();
        $id = (int)($_GET['id'] ?? 0);
        $documento = $this->model->findById($id);

        if (!$documento) {
            setFlash('error', 'Documento no encontrado.');
            $this->redirect(BASE_URL . '/index.php?c=documento');
        }

        $seguimiento = $this->model->getSeguimiento($id);
        $this->render('documentos/ver', compact('documento', 'seguimiento'));
    }

    public function cambiarEstado(): void {
        $this->requireRole('operador');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id       = (int)($_POST['id'] ?? 0);
            $estado   = trim($_POST['estado'] ?? '');
            $obs      = trim($_POST['observacion'] ?? '');

            $estadosValidos = ['Pendiente de entrega','Cargo de envío','Cargo devuelto entregado','No recepcionado'];

            if (!in_array($estado, $estadosValidos)) {
                $this->json(['success' => false, 'message' => 'Estado no válido.'], 400);
            }

            $ok = $this->model->cambiarEstado($id, $estado, $obs);
            $this->json(['success' => $ok, 'message' => $ok ? 'Estado actualizado.' : 'Error al actualizar.']);
        }
    }

    public function buscar(): void {
        $this->requireLogin();
        $codigo = trim($_GET['codigo'] ?? '');

        if ($codigo) {
            $doc = $this->model->findByCodigo($codigo);
            if ($doc) {
                $this->redirect(BASE_URL . '/index.php?c=documento&a=ver&id=' . $doc['id']);
                return;
            }
            setFlash('error', "No se encontró el documento con código: $codigo");
        }
        $this->redirect(BASE_URL . '/index.php?c=documento');
    }

    
}

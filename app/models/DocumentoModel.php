<?php
// app/models/DocumentoModel.php
require_once ROOT_PATH . '/app/models/Model.php';

class DocumentoModel extends Model {
    protected string $table = 'documento';

    public function getAll(): array {
        return $this->fetchAll("
            SELECT d.*, dp.nombre AS despacho_nombre, u.nombre AS usuario_nombre
            FROM documento d
            LEFT JOIN despacho dp ON d.id_despacho = dp.id
            LEFT JOIN usuario u ON d.id_usuario_registro = u.id
            ORDER BY d.created_at DESC
        ");
    }

    public function findById(int $id): ?array {
        return $this->fetchOne("
            SELECT d.*, dp.nombre AS despacho_nombre
            FROM documento d
            LEFT JOIN despacho dp ON d.id_despacho = dp.id
            WHERE d.id = $id
        ");
    }

    public function findByCodigo(string $codigo): ?array {
        $codigo = $this->db->escape($codigo);
        return $this->fetchOne("
            SELECT d.*, dp.nombre AS despacho_nombre
            FROM documento d
            LEFT JOIN despacho dp ON d.id_despacho = dp.id
            WHERE d.codigo = '$codigo'
        ");
    }

    public function getByDespacho(int $idDespacho): array {
        $idDespacho = (int)$idDespacho;
        return $this->fetchAll("
            SELECT d.*, dp.nombre AS despacho_nombre
            FROM documento d
            LEFT JOIN despacho dp ON d.id_despacho = dp.id
            WHERE d.id_despacho = $idDespacho
            ORDER BY d.created_at DESC
        ");
    }

    public function getPendientesByDespacho(int $idDespacho): array {
        $idDespacho = (int)$idDespacho;
        return $this->fetchAll("
            SELECT d.* FROM documento d
            WHERE d.id_despacho = $idDespacho
            AND d.estado = 'Pendiente de entrega'
            AND d.id NOT IN (
                SELECT dg.id_documento FROM detalle_guia dg
                INNER JOIN guia_remito g ON dg.id_guia = g.id
                WHERE g.estado != 'Anulada'
            )
        ");
    }

    public function crear(array $data): int|false {
        $codigo     = $this->db->escape($data['codigo']);
        $tipo       = $this->db->escape($data['tipo']);
        $asunto     = $this->db->escape($data['asunto'] ?? '');
        $fecha      = $this->db->escape($data['fecha_recepcion']);
        $remitente  = $this->db->escape($data['remitente']);
        $despacho   = (int)$data['id_despacho'];
        $obs        = $this->db->escape($data['observaciones'] ?? '');
        $usuario    = (int)($_SESSION['usuario_id'] ?? 0);

        $ok = $this->db->query("
            INSERT INTO documento (codigo, tipo, asunto, fecha_recepcion, remitente, id_despacho, observaciones, id_usuario_registro)
            VALUES ('$codigo','$tipo','$asunto','$fecha','$remitente',$despacho,'$obs',$usuario)
        ");

        if (!$ok) return false;
        $id = $this->db->lastInsertId();

        // Registrar seguimiento inicial
        $this->registrarSeguimiento($id, null, 'Pendiente de entrega', 'Documento registrado en el sistema');
        $this->registrarAuditoria('INSERT', $id, null, $data);

        return $id;
    }

    public function cambiarEstado(int $id, string $estadoNuevo, string $observacion = ''): bool {
        $doc = $this->findById($id);
        if (!$doc) return false;

        $estadoAnterior = $doc['estado'];
        $estadoNuevo    = $this->db->escape($estadoNuevo);
        $id = (int)$id;

        $ok = $this->db->query("UPDATE documento SET estado = '$estadoNuevo' WHERE id = $id");
        if (!$ok) return false;

        $this->registrarSeguimiento($id, $estadoAnterior, $estadoNuevo, $observacion);
        $this->registrarAuditoria('UPDATE', $id, ['estado' => $estadoAnterior], ['estado' => $estadoNuevo]);

        return true;
    }

    public function registrarSeguimiento(int $idDoc, ?string $anterior, string $nuevo, string $obs = ''): void {
        $obs      = $this->db->escape($obs);
        $nuevo    = $this->db->escape($nuevo);
        $anterior = $anterior ? "'" . $this->db->escape($anterior) . "'" : 'NULL';
        $usuario  = (int)($_SESSION['usuario_id'] ?? 0);

        $this->db->query("
            INSERT INTO seguimiento (id_documento, estado_anterior, estado_nuevo, observacion, id_usuario)
            VALUES ($idDoc, $anterior, '$nuevo', '$obs', $usuario)
        ");
    }

    public function getSeguimiento(int $idDoc): array {
        $idDoc = (int)$idDoc;
        return $this->fetchAll("
            SELECT s.*, u.nombre AS usuario_nombre
            FROM seguimiento s
            LEFT JOIN usuario u ON s.id_usuario = u.id
            WHERE s.id_documento = $idDoc
            ORDER BY s.fecha_cambio ASC
        ");
    }

    public function getEstadisticas(): array {
        $stats = $this->fetchOne("
            SELECT
                COUNT(*) AS total,
                SUM(estado = 'Pendiente de entrega') AS pendientes,
                SUM(estado = 'Cargo de envío') AS en_envio,
                SUM(estado = 'Cargo devuelto entregado') AS entregados,
                SUM(estado = 'No recepcionado') AS no_recepcionados
            FROM documento
        ");
        return $stats ?? [];
    }

    public function codigoExiste(string $codigo): bool {
        $codigo = $this->db->escape($codigo);
        $r = $this->fetchOne("SELECT id FROM documento WHERE codigo = '$codigo'");
        return $r !== null;
    }

    public function buscar(string $termino): array {
        $t = $this->db->escape($termino);
        return $this->fetchAll("
            SELECT d.*, dp.nombre AS despacho_nombre
            FROM documento d
            LEFT JOIN despacho dp ON d.id_despacho = dp.id
            WHERE d.codigo LIKE '%$t%' OR d.remitente LIKE '%$t%' OR d.asunto LIKE '%$t%'
            ORDER BY d.created_at DESC
        ");
    }

    public function generarCodigo(): string {
    $result = $this->db->query(
        "SELECT codigo FROM documento 
         WHERE codigo LIKE 'DOC%' 
         ORDER BY id DESC LIMIT 1"
    );

    if ($result && $result->num_rows > 0) {
        $ultimo  = $result->fetch_assoc()['codigo']; // DOC005
        $numero  = (int) substr($ultimo, 3) + 1;     // 6
    } else {
        $numero = 1;
    }

    return 'DOC' . str_pad($numero, 3, '0', STR_PAD_LEFT);
}
}

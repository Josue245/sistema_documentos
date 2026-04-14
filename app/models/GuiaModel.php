<?php
// app/models/GuiaModel.php
require_once ROOT_PATH . '/app/models/Model.php';

class GuiaModel extends Model {
    protected string $table = 'guia_remito';

    public function getAll(): array {
        return $this->fetchAll("
            SELECT g.*, dp.nombre AS despacho_nombre, u.nombre AS usuario_nombre,
                   COUNT(dg.id) AS total_documentos
            FROM guia_remito g
            LEFT JOIN despacho dp ON g.id_despacho = dp.id
            LEFT JOIN usuario u ON g.id_usuario = u.id
            LEFT JOIN detalle_guia dg ON dg.id_guia = g.id
            GROUP BY g.id
            ORDER BY g.created_at DESC
        ");
    }

    public function findById(int $id): ?array {
        $id = (int)$id;
        return $this->fetchOne("
            SELECT g.*, dp.nombre AS despacho_nombre, u.nombre AS usuario_nombre
            FROM guia_remito g
            LEFT JOIN despacho dp ON g.id_despacho = dp.id
            LEFT JOIN usuario u ON g.id_usuario = u.id
            WHERE g.id = $id
        ");
    }

    public function getDetalles(int $idGuia): array {
        $idGuia = (int)$idGuia;
        return $this->fetchAll("
            SELECT dg.*, d.codigo, d.tipo, d.remitente, d.asunto, d.estado
            FROM detalle_guia dg
            INNER JOIN documento d ON dg.id_documento = d.id
            WHERE dg.id_guia = $idGuia
        ");
    }

    public function generarNumero(): string {
        $ultimo = $this->fetchOne("SELECT MAX(CAST(SUBSTRING(numero, 6) AS UNSIGNED)) AS num FROM guia_remito");
        $siguiente = ($ultimo['num'] ?? 0) + 1;
        return 'GUIA-' . str_pad($siguiente, 4, '0', STR_PAD_LEFT);
    }

    public function crear(int $idDespacho, string $fechaEnvio, string $responsable, array $idsDocumentos): int|false {
        $numero      = $this->generarNumero();
        $idDespacho  = (int)$idDespacho;
        $fechaEnvio  = $this->db->escape($fechaEnvio);
        $responsable = $this->db->escape($responsable);
        $usuario     = (int)($_SESSION['usuario_id'] ?? 0);

        $ok = $this->db->query("
            INSERT INTO guia_remito (numero, id_despacho, fecha_envio, responsable_entrega, id_usuario)
            VALUES ('$numero', $idDespacho, '$fechaEnvio', '$responsable', $usuario)
        ");
        if (!$ok) return false;

        $idGuia = $this->db->lastInsertId();

        // Insertar detalles y actualizar estado de documentos
        require_once ROOT_PATH . '/app/models/DocumentoModel.php';
        $docModel = new DocumentoModel();

        foreach ($idsDocumentos as $idDoc) {
            $idDoc = (int)$idDoc;
            $this->db->query("INSERT INTO detalle_guia (id_guia, id_documento) VALUES ($idGuia, $idDoc)");
            $docModel->cambiarEstado($idDoc, 'Cargo de envío', "Incluido en guía $numero");
        }

        $this->registrarAuditoria('INSERT', $idGuia, null, ['numero' => $numero, 'documentos' => $idsDocumentos]);

        return $idGuia;
    }

    public function confirmarEntrega(int $idGuia, string $fechaDevolucion, string $observacion = ''): bool {
        $idGuia          = (int)$idGuia;
        $fechaDevolucion = $this->db->escape($fechaDevolucion);
        $obs             = $this->db->escape($observacion);

        $ok = $this->db->query("
            UPDATE guia_remito SET estado = 'Devuelta', fecha_devolucion = '$fechaDevolucion', observaciones = '$obs'
            WHERE id = $idGuia
        ");
        if (!$ok) return false;

        // Cambiar estado de todos los documentos de esta guía
        $detalles = $this->getDetalles($idGuia);
        require_once ROOT_PATH . '/app/models/DocumentoModel.php';
        $docModel = new DocumentoModel();

        foreach ($detalles as $d) {
            $docModel->cambiarEstado((int)$d['id_documento'], 'Cargo devuelto entregado', 'Cargo firmado devuelto');
        }

        return true;
    }

    public function marcarNoRecepcionado(int $idGuia, string $observacion = ''): bool {
        $idGuia = (int)$idGuia;
        $obs    = $this->db->escape($observacion);

        $this->db->query("UPDATE guia_remito SET estado = 'Anulada', observaciones = '$obs' WHERE id = $idGuia");

        $detalles = $this->getDetalles($idGuia);
        require_once ROOT_PATH . '/app/models/DocumentoModel.php';
        $docModel = new DocumentoModel();

        foreach ($detalles as $d) {
            $docModel->cambiarEstado((int)$d['id_documento'], 'No recepcionado', 'Despacho no recepcionó el documento');
        }

        return true;
    }
}

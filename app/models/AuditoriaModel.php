<?php
// app/models/AuditoriaModel.php
require_once ROOT_PATH . '/app/models/Model.php';

class AuditoriaModel extends Model {
    protected string $table = 'auditoria';

    public function getAll(array $filtros = []): array {
        $where = '1=1';

        if (!empty($filtros['tabla'])) {
            $t = $this->db->escape($filtros['tabla']);
            $where .= " AND a.tabla = '$t'";
        }
        if (!empty($filtros['accion'])) {
            $ac = $this->db->escape($filtros['accion']);
            $where .= " AND a.accion = '$ac'";
        }
        if (!empty($filtros['usuario'])) {
            $u = (int)$filtros['usuario'];
            $where .= " AND a.id_usuario = $u";
        }
        if (!empty($filtros['desde'])) {
            $d = $this->db->escape($filtros['desde']);
            $where .= " AND DATE(a.fecha) >= '$d'";
        }
        if (!empty($filtros['hasta'])) {
            $h = $this->db->escape($filtros['hasta']);
            $where .= " AND DATE(a.fecha) <= '$h'";
        }

        return $this->fetchAll("
            SELECT a.*, u.nombre AS usuario_nombre, u.username
            FROM auditoria a
            LEFT JOIN usuario u ON a.id_usuario = u.id
            WHERE $where
            ORDER BY a.fecha DESC
            LIMIT 500
        ");
    }

    public function getTablas(): array {
        return $this->fetchAll("SELECT DISTINCT tabla FROM auditoria ORDER BY tabla");
    }
}
<?php
// app/models/DespachoModel.php
require_once ROOT_PATH . '/app/models/Model.php';

class DespachoModel extends Model {
    protected string $table = 'despacho';

    public function getActivos(): array {
        return $this->fetchAll("SELECT * FROM despacho WHERE activo = 1 ORDER BY nombre");
    }

    public function getConEstadisticas(): array {
        return $this->fetchAll("
            SELECT dp.*,
                COUNT(d.id) AS total_docs,
                SUM(d.estado = 'Pendiente de entrega') AS pendientes,
                SUM(d.estado = 'Cargo de envío') AS en_envio,
                SUM(d.estado = 'Cargo devuelto entregado') AS entregados
            FROM despacho dp
            LEFT JOIN documento d ON d.id_despacho = dp.id
            WHERE dp.activo = 1
            GROUP BY dp.id
            ORDER BY dp.nombre
        ");
    }
}

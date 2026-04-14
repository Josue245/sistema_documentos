<?php
// app/models/Model.php
require_once ROOT_PATH . '/config/database.php';

abstract class Model {
    protected Database $db;
    protected string $table = '';

    public function __construct() {
        $this->db = Database::getInstance();
    }

    protected function fetchAll(string $sql): array {
        $result = $this->db->query($sql);
        if (!$result) return [];
        $rows = [];
        while ($row = $result->fetch_assoc()) {
            $rows[] = $row;
        }
        return $rows;
    }

    protected function fetchOne(string $sql): ?array {
        $result = $this->db->query($sql);
        if (!$result) return null;
        return $result->fetch_assoc() ?: null;
    }

    public function findById(int $id): ?array {
        $id = (int)$id;
        return $this->fetchOne("SELECT * FROM {$this->table} WHERE id = $id");
    }

    public function getAll(): array {
        return $this->fetchAll("SELECT * FROM {$this->table}");
    }

    protected function registrarAuditoria(string $accion, int $idRegistro, ?array $anterior = null, ?array $nuevo = null): void {
        $idUsuario = $_SESSION['usuario_id'] ?? 'NULL';
        $ip = $this->db->escape($_SERVER['REMOTE_ADDR'] ?? '');
        $anteriores = $anterior ? $this->db->escape(json_encode($anterior)) : 'NULL';
        $nuevos = $nuevo ? $this->db->escape(json_encode($nuevo)) : 'NULL';
        $tabla = $this->db->escape($this->table);

        $this->db->query("INSERT INTO auditoria (tabla, accion, id_registro, datos_anteriores, datos_nuevos, id_usuario, ip_usuario)
            VALUES ('$tabla', '$accion', $idRegistro, " . ($anterior ? "'$anteriores'" : 'NULL') . ", " . ($nuevo ? "'$nuevos'" : 'NULL') . ", $idUsuario, '$ip')");
    }
}

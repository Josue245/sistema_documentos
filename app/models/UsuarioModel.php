<?php
// app/models/UsuarioModel.php
require_once ROOT_PATH . '/app/models/Model.php';

class UsuarioModel extends Model {
    protected string $table = 'usuario';

    public function getAll(): array {
        return $this->fetchAll("SELECT id, nombre, username, rol, activo, created_at FROM usuario ORDER BY created_at DESC");
    }

    public function findByUsername(string $username): ?array {
        $username = $this->db->escape($username);
        return $this->fetchOne("SELECT * FROM usuario WHERE username = '$username' LIMIT 1");
    }

    public function crear(array $data): int|false {
        $nombre   = $this->db->escape($data['nombre']);
        $username = $this->db->escape($data['username']);
        $password = password_hash($data['password'], PASSWORD_BCRYPT);
        $password = $this->db->escape($password);
        $rol      = $this->db->escape($data['rol']);

        $ok = $this->db->query("
            INSERT INTO usuario (nombre, username, password, rol)
            VALUES ('$nombre', '$username', '$password', '$rol')
        ");

        if (!$ok) return false;
        $id = $this->db->lastInsertId();
        $this->registrarAuditoria('INSERT', $id, null, ['nombre' => $data['nombre'], 'username' => $data['username'], 'rol' => $data['rol']]);
        return $id;
    }

    public function actualizar(int $id, array $data): bool {
        $anterior = $this->findById($id);
        $nombre   = $this->db->escape($data['nombre']);
        $rol      = $this->db->escape($data['rol']);
        $activo   = (int)$data['activo'];
        $id       = (int)$id;

        $passSQL = '';
        if (!empty($data['password'])) {
            $password = password_hash($data['password'], PASSWORD_BCRYPT);
            $password = $this->db->escape($password);
            $passSQL  = ", password = '$password'";
        }

        $ok = $this->db->query("
            UPDATE usuario SET nombre = '$nombre', rol = '$rol', activo = $activo $passSQL
            WHERE id = $id
        ");

        if ($ok) {
            $this->registrarAuditoria('UPDATE', $id, $anterior, $data);
        }
        return $ok !== false;
    }

    public function eliminar(int $id): bool {
        $anterior = $this->findById($id);
        $id = (int)$id;
        $ok = $this->db->query("UPDATE usuario SET activo = 0 WHERE id = $id");
        if ($ok) $this->registrarAuditoria('DELETE', $id, $anterior, null);
        return $ok !== false;
    }

    public function usernameExiste(string $username, int $excludeId = 0): bool {
        $username = $this->db->escape($username);
        $exclude  = (int)$excludeId;
        $r = $this->fetchOne("SELECT id FROM usuario WHERE username = '$username' AND id != $exclude");
        return $r !== null;
    }
}
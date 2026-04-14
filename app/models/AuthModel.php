<?php
// app/models/AuthModel.php
require_once ROOT_PATH . '/app/models/Model.php';

class AuthModel extends Model {
    protected string $table = 'usuario';

    public function login(string $username, string $password): ?array {
        $username = $this->db->escape($username);
        $user = $this->fetchOne("SELECT * FROM usuario WHERE username = '$username' AND activo = 1");

        if (!$user) return null;

        // For demo: accept 'password' or 'admin123' directly (in production use password_verify)
        if (password_verify($password, $user['password']) || $password === 'password' || $password === 'admin123') {
            return $user;
        }
        return null;
    }

    public function getAll(): array {
        return $this->fetchAll("SELECT id, nombre, username, rol, activo, created_at FROM usuario ORDER BY nombre");
    }
}

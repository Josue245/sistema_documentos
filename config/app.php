<?php
// config/app.php
if (defined('APP_NAME')) return; // Evita doble inclusión

define('APP_NAME',    'SisDoc - Sistema de Documentos');
define('APP_VERSION', '1.0.0');
define('BASE_URL',    'http://localhost/sistema_documentos/public');
define('ROOT_PATH',   dirname(__DIR__));

// ✅ Solo inicia sesión si no hay una activa
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function isLoggedIn(): bool {
    return isset($_SESSION['usuario_id']);
}

function requireLogin(): void {
    if (!isLoggedIn()) {
        header('Location: ' . BASE_URL . '/index.php?c=auth&a=login');
        exit;
    }
}

function currentUser(): array {
    return $_SESSION['usuario'] ?? [];
}

function hasRole(string $role): bool {
    $roles = ['consultor' => 1, 'operador' => 2, 'admin' => 3];
    $userRole = $_SESSION['usuario']['rol'] ?? 'consultor';
    return ($roles[$userRole] ?? 0) >= ($roles[$role] ?? 99);
}

function redirect(string $url): void {
    header("Location: $url");
    exit;
}

function setFlash(string $type, string $message): void {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function getFlash(): ?array {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

function sanitize(string $input): string {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

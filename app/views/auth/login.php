<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso - <?= APP_NAME ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Space+Mono:wght@400;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/style.css">
</head>
<body class="login-body">
<?php $flash = getFlash(); ?>
<div class="login-container">
    <div class="login-brand">
        <div class="login-logo">
            <svg width="40" height="40" viewBox="0 0 40 40" fill="none">
                <rect x="6" y="4" width="18" height="24" rx="3" fill="var(--accent)" opacity="0.25"/>
                <rect x="10" y="8" width="20" height="26" rx="3" fill="var(--accent)"/>
                <line x1="15" y1="17" x2="27" y2="17" stroke="white" stroke-width="2" stroke-linecap="round"/>
                <line x1="15" y1="22" x2="24" y2="22" stroke="white" stroke-width="2" stroke-linecap="round"/>
            </svg>
        </div>
        <h1 class="login-title">SisDoc</h1>
        <p class="login-subtitle">Sistema de Registro y Distribución de Documentos</p>
    </div>

    <?php if ($flash): ?>
    <div class="flash flash-<?= $flash['type'] ?>" style="margin-bottom:1rem">
        <?= $flash['message'] ?>
    </div>
    <?php endif; ?>

    <div class="login-card">
        <h2>Iniciar Sesión</h2>
        <form method="POST" action="<?= BASE_URL ?>/index.php?c=auth&a=login">
            <div class="form-group">
                <label for="username">Usuario</label>
                <input type="text" id="username" name="username" class="form-control" placeholder="Ingrese su usuario" required autofocus>
            </div>
            <div class="form-group">
                <label for="password">Contraseña</label>
                <input type="password" id="password" name="password" class="form-control" placeholder="••••••••" required>
            </div>
            <button type="submit" class="btn btn-primary btn-full">Ingresar al Sistema</button>
        </form>
        <p class="login-hint">Demo: usuario <code>admin</code> / clave <code>password</code></p>
    </div>
</div>
</body>
</html>

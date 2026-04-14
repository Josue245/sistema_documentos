<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= APP_NAME ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Space+Mono:wght@400;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/style.css">
</head>
<body>
<?php $flash = getFlash(); ?>
<div class="app-wrapper">

<!-- Sidebar -->
<nav class="sidebar">
    <div class="sidebar-brand">
        <div class="brand-icon">
            <svg width="28" height="28" viewBox="0 0 28 28" fill="none">
                <rect x="4" y="2" width="14" height="18" rx="2" fill="var(--accent)" opacity="0.3"/>
                <rect x="8" y="6" width="14" height="18" rx="2" fill="var(--accent)"/>
                <line x1="11" y1="12" x2="19" y2="12" stroke="white" stroke-width="1.5" stroke-linecap="round"/>
                <line x1="11" y1="16" x2="17" y2="16" stroke="white" stroke-width="1.5" stroke-linecap="round"/>
            </svg>
        </div>
        <div class="brand-text">
            <span class="brand-name">SisDoc</span>
            <span class="brand-sub">v1.0</span>
        </div>
    </div>

    <div class="sidebar-user">
        <div class="user-avatar"><?= strtoupper(substr(currentUser()['nombre'] ?? 'U', 0, 1)) ?></div>
        <div class="user-info">
            <span class="user-name"><?= sanitize(currentUser()['nombre'] ?? '') ?></span>
            <span class="user-role badge-<?= currentUser()['rol'] ?? '' ?>"><?= ucfirst(currentUser()['rol'] ?? '') ?></span>
        </div>
    </div>

    <ul class="sidebar-nav">
        <!-- PRINCIPAL -->
        <li class="nav-section">PRINCIPAL</li>
        <li><a href="<?= BASE_URL ?>/index.php" class="nav-link <?= (!isset($_GET['c']) || $_GET['c']==='home') ? 'active':'' ?>">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
            Dashboard
        </a></li>

        <!-- DOCUMENTOS -->
        <li class="nav-section">DOCUMENTOS</li>
        <li><a href="<?= BASE_URL ?>/index.php?c=documento" class="nav-link <?= ($_GET['c']??'')==='documento'?'active':'' ?>">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
            Documentos
        </a></li>
        <?php if(hasRole('operador')): ?>
        <li><a href="<?= BASE_URL ?>/index.php?c=documento&a=crear" class="nav-link">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="16"/><line x1="8" y1="12" x2="16" y2="12"/></svg>
            Registrar Documento
        </a></li>
        <?php endif; ?>

        <!-- GUÍAS / REMITOS -->
        <li class="nav-section">GUÍAS / REMITOS</li>
        <li><a href="<?= BASE_URL ?>/index.php?c=guia" class="nav-link <?= ($_GET['c']??'')==='guia'?'active':'' ?>">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
            Guías de Envío
        </a></li>
        <?php if(hasRole('operador')): ?>
        <li><a href="<?= BASE_URL ?>/index.php?c=guia&a=crear" class="nav-link">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
            Generar Guía
        </a></li>
        <?php endif; ?>

        <!-- ADMINISTRACIÓN — solo admin -->
        <?php if(hasRole('admin')): ?>
        <li class="nav-section">ADMINISTRACIÓN</li>
        <li><a href="<?= BASE_URL ?>/index.php?c=usuario" class="nav-link <?= ($_GET['c']??'')==='usuario'?'active':'' ?>">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                <circle cx="9" cy="7" r="4"/>
                <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
            </svg>
            Usuarios
        </a></li>
        <li><a href="<?= BASE_URL ?>/index.php?c=auditoria" class="nav-link <?= ($_GET['c']??'')==='auditoria'?'active':'' ?>">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                <polyline points="14 2 14 8 20 8"/>
                <line x1="16" y1="13" x2="8" y2="13"/>
                <line x1="16" y1="17" x2="8" y2="17"/>
                <polyline points="10 9 9 9 8 9"/>
            </svg>
            Auditoría
        </a></li>
        <?php endif; ?>
    </ul>

    <div class="sidebar-footer">
        <a href="<?= BASE_URL ?>/index.php?c=auth&a=logout" class="btn-logout">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
            Cerrar Sesión
        </a>
    </div>
</nav>

<!-- Main Content -->
<main class="main-content">
    <?php if ($flash): ?>
    <div class="flash flash-<?= $flash['type'] ?>" id="flash-msg">
        <?= $flash['message'] ?>
        <button onclick="this.parentElement.remove()" class="flash-close">×</button>
    </div>
    <?php endif; ?>
<?php // app/views/usuarios/index.php ?>

<div class="page-header">
    <div>
        <h1 class="page-title">Gestión de Usuarios</h1>
        <p class="page-sub">Administra los accesos al sistema</p>
    </div>
    <?php if(hasRole('admin')): ?>
    <a href="<?= BASE_URL ?>/index.php?c=usuario&a=crear" class="btn btn-primary">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><line x1="19" y1="8" x2="19" y2="14"/><line x1="22" y1="11" x2="16" y2="11"/></svg>
        Nuevo Usuario
    </a>
    <?php endif; ?>
</div>

<?php $flash = getFlash(); if ($flash): ?>
<div class="alert alert-<?= $flash['type'] ?>"><?= $flash['message'] ?></div>
<?php endif; ?>

<div class="card">
    <div class="card-body" style="padding:0">
        <table class="table">
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Username</th>
                    <th>Rol</th>
                    <th>Estado</th>
                    <th>Registrado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
            <?php if(empty($usuarios)): ?>
                <tr><td colspan="6" style="text-align:center;color:var(--text-muted)">No hay usuarios registrados.</td></tr>
            <?php else: foreach($usuarios as $u): ?>
                <tr>
                    <td>
                        <div style="display:flex;align-items:center;gap:.6rem">
                            <div style="width:34px;height:34px;border-radius:50%;background:var(--accent);display:flex;align-items:center;justify-content:center;font-weight:700;font-size:.85rem;flex-shrink:0">
                                <?= strtoupper(substr($u['nombre'],0,1)) ?>
                            </div>
                            <span><?= sanitize($u['nombre']) ?></span>
                        </div>
                    </td>
                    <td><code style="background:var(--bg-secondary);padding:.2rem .5rem;border-radius:4px"><?= sanitize($u['username']) ?></code></td>
                    <td>
                        <?php
                        $rolColor = ['admin'=>'#f59e0b','operador'=>'#3b82f6','consultor'=>'#6b7280'];
                        $color = $rolColor[$u['rol']] ?? '#6b7280';
                        ?>
                        <span style="background:<?= $color ?>22;color:<?= $color ?>;padding:.2rem .7rem;border-radius:20px;font-size:.78rem;font-weight:600;text-transform:uppercase;letter-spacing:.05em">
                            <?= sanitize($u['rol']) ?>
                        </span>
                    </td>
                    <td>
                        <?php if($u['activo']): ?>
                            <span class="badge badge-green">Activo</span>
                        <?php else: ?>
                            <span class="badge badge-red">Inactivo</span>
                        <?php endif; ?>
                    </td>
                    <td style="color:var(--text-muted);font-size:.85rem"><?= date('d/m/Y', strtotime($u['created_at'])) ?></td>
                    <td>
                        <?php if(hasRole('admin')): ?>
                        <div style="display:flex;gap:.4rem">
                            <a href="<?= BASE_URL ?>/index.php?c=usuario&a=editar&id=<?= $u['id'] ?>" class="btn btn-ghost btn-sm">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                Editar
                            </a>
                            <?php if($u['id'] != ($_SESSION['usuario_id'] ?? 0) && $u['activo']): ?>
                            <a href="<?= BASE_URL ?>/index.php?c=usuario&a=eliminar&id=<?= $u['id'] ?>"
                               class="btn btn-ghost btn-sm"
                               style="color:#ef4444"
                               onclick="return confirm('¿Desactivar al usuario <?= sanitize($u['username']) ?>?')">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
                                Desactivar
                            </a>
                            <?php endif; ?>
                        </div>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div>
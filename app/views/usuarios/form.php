<?php // app/views/usuarios/form.php ?>

<div class="page-header">
    <div>
        <h1 class="page-title"><?= $modo === 'crear' ? 'Nuevo Usuario' : 'Editar Usuario' ?></h1>
        <p class="page-sub"><?= $modo === 'crear' ? 'Registra un nuevo acceso al sistema' : 'Modifica los datos del usuario' ?></p>
    </div>
    <a href="<?= BASE_URL ?>/index.php?c=usuario" class="btn btn-ghost">← Volver</a>
</div>

<?php $flash = getFlash(); if ($flash): ?>
<div class="alert alert-<?= $flash['type'] ?>"><?= $flash['message'] ?></div>
<?php endif; ?>

<div class="card" style="max-width:560px">
    <div class="card-header">
        <h3><?= $modo === 'crear' ? 'Datos del nuevo usuario' : 'Modificar datos' ?></h3>
    </div>
    <div class="card-body">
        <form method="POST" action="<?= BASE_URL ?>/index.php?c=usuario&a=<?= $modo ?><?= $modo === 'editar' ? '&id='.$usuario['id'] : '' ?>">

            <div class="form-group">
                <label for="nombre">Nombre completo *</label>
                <input type="text" id="nombre" name="nombre" class="form-control"
                       placeholder="Ej: Juan Pérez"
                       value="<?= sanitize($usuario['nombre'] ?? '') ?>" required>
            </div>

            <div class="form-group">
                <label for="username">Username *</label>
                <?php if($modo === 'editar'): ?>
                    <input type="text" class="form-control"
                           value="<?= sanitize($usuario['username'] ?? '') ?>"
                           disabled
                           style="background:var(--bg-secondary);color:var(--text-muted);cursor:not-allowed">
                    <small style="color:var(--text-muted)">El username no puede modificarse.</small>
                <?php else: ?>
                    <input type="text" id="username" name="username" class="form-control"
                           placeholder="Ej: jperez"
                           value="<?= sanitize($usuario['username'] ?? '') ?>"
                           autocomplete="off" required>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="password">
                    Contraseña <?= $modo === 'editar' ? '<span style="color:var(--text-muted);font-weight:400">(dejar vacío para no cambiar)</span>' : '*' ?>
                </label>
                <input type="password" id="password" name="password" class="form-control"
                       placeholder="<?= $modo === 'crear' ? 'Mínimo 6 caracteres' : 'Nueva contraseña (opcional)' ?>"
                       autocomplete="new-password"
                       <?= $modo === 'crear' ? 'required' : '' ?>>
            </div>

            <div class="form-group">
                <label for="rol">Rol *</label>
                <select id="rol" name="rol" class="form-control" required>
                    <option value="">Seleccione un rol...</option>
                    <?php foreach(['admin' => 'Administrador', 'operador' => 'Operador', 'consultor' => 'Consultor'] as $val => $label): ?>
                    <option value="<?= $val ?>" <?= ($usuario['rol'] ?? '') === $val ? 'selected' : '' ?>>
                        <?= $label ?>
                    </option>
                    <?php endforeach; ?>
                </select>
                <small style="color:var(--text-muted)">
                    <strong>Consultor:</strong> solo lectura ·
                    <strong>Operador:</strong> registrar y enviar documentos ·
                    <strong>Admin:</strong> acceso total
                </small>
            </div>

            <?php if($modo === 'editar'): ?>
            <div class="form-group">
                <label style="display:flex;align-items:center;gap:.6rem;cursor:pointer">
                    <input type="checkbox" name="activo" value="1"
                           <?= ($usuario['activo'] ?? 1) ? 'checked' : '' ?>
                           style="width:16px;height:16px;accent-color:var(--accent)">
                    <span>Usuario activo</span>
                </label>
            </div>
            <?php endif; ?>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                    <?= $modo === 'crear' ? 'Crear Usuario' : 'Guardar Cambios' ?>
                </button>
                <a href="<?= BASE_URL ?>/index.php?c=usuario" class="btn btn-ghost">Cancelar</a>
            </div>
        </form>
    </div>
</div>
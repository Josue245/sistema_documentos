<?php // app/views/auditoria/index.php ?>

<div class="page-header">
    <div>
        <h1 class="page-title">Auditoría del Sistema</h1>
        <p class="page-sub">Registro completo de acciones realizadas</p>
    </div>
</div>

<!-- Filtros -->
<div class="card" style="margin-bottom:1.25rem">
    <div class="card-body">
        <form method="GET" action="<?= BASE_URL ?>/index.php" style="display:flex;flex-wrap:wrap;gap:.75rem;align-items:flex-end">
            <input type="hidden" name="c" value="auditoria">

            <div class="form-group" style="margin:0;flex:1;min-width:130px">
                <label style="font-size:.8rem;margin-bottom:.3rem;display:block">Tabla</label>
                <select name="tabla" class="form-control">
                    <option value="">Todas</option>
                    <?php foreach($tablas as $t): ?>
                    <option value="<?= $t['tabla'] ?>" <?= $filtros['tabla']===$t['tabla']?'selected':'' ?>>
                        <?= sanitize($t['tabla']) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group" style="margin:0;flex:1;min-width:120px">
                <label style="font-size:.8rem;margin-bottom:.3rem;display:block">Acción</label>
                <select name="accion" class="form-control">
                    <option value="">Todas</option>
                    <?php foreach(['INSERT','UPDATE','DELETE'] as $ac): ?>
                    <option value="<?= $ac ?>" <?= $filtros['accion']===$ac?'selected':'' ?>><?= $ac ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group" style="margin:0;flex:1;min-width:140px">
                <label style="font-size:.8rem;margin-bottom:.3rem;display:block">Usuario</label>
                <select name="usuario" class="form-control">
                    <option value="">Todos</option>
                    <?php foreach($usuarios as $u): ?>
                    <option value="<?= $u['id'] ?>" <?= $filtros['usuario']==$u['id']?'selected':'' ?>>
                        <?= sanitize($u['nombre']) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group" style="margin:0;flex:1;min-width:130px">
                <label style="font-size:.8rem;margin-bottom:.3rem;display:block">Desde</label>
                <input type="date" name="desde" class="form-control" value="<?= sanitize($filtros['desde']) ?>">
            </div>

            <div class="form-group" style="margin:0;flex:1;min-width:130px">
                <label style="font-size:.8rem;margin-bottom:.3rem;display:block">Hasta</label>
                <input type="date" name="hasta" class="form-control" value="<?= sanitize($filtros['hasta']) ?>">
            </div>

            <div style="display:flex;gap:.5rem">
                <button type="submit" class="btn btn-primary">Filtrar</button>
                <a href="<?= BASE_URL ?>/index.php?c=auditoria" class="btn btn-ghost">Limpiar</a>
            </div>
        </form>
    </div>
</div>

<!-- Tabla de registros -->
<div class="card">
    <div class="card-header" style="display:flex;justify-content:space-between;align-items:center">
        <h3>Registros de Auditoría</h3>
        <span style="color:var(--text-muted);font-size:.85rem"><?= count($registros) ?> registros</span>
    </div>
    <div class="card-body" style="padding:0;overflow-x:auto">
        <table class="table">
            <thead>
                <tr>
                    <th>Fecha</th>
                    <th>Usuario</th>
                    <th>Tabla</th>
                    <th>Acción</th>
                    <th>ID Reg.</th>
                    <th>IP</th>
                    <th>Detalle</th>
                </tr>
            </thead>
            <tbody>
            <?php if(empty($registros)): ?>
                <tr><td colspan="7" style="text-align:center;color:var(--text-muted);padding:2rem">No hay registros con los filtros aplicados.</td></tr>
            <?php else: foreach($registros as $r): ?>
                <?php
                $accionColor = ['INSERT'=>'#22c55e','UPDATE'=>'#3b82f6','DELETE'=>'#ef4444'];
                $color = $accionColor[$r['accion']] ?? '#6b7280';
                ?>
                <tr>
                    <td style="font-size:.82rem;white-space:nowrap;color:var(--text-muted)">
                        <?= date('d/m/Y H:i:s', strtotime($r['fecha'])) ?>
                    </td>
                    <td>
                        <?php if($r['usuario_nombre']): ?>
                        <div style="font-size:.85rem">
                            <div><?= sanitize($r['usuario_nombre']) ?></div>
                            <div style="color:var(--text-muted);font-size:.78rem"><?= sanitize($r['username'] ?? '') ?></div>
                        </div>
                        <?php else: ?>
                            <span style="color:var(--text-muted)">Sistema</span>
                        <?php endif; ?>
                    </td>
                    <td><code style="background:var(--bg-secondary);padding:.15rem .45rem;border-radius:4px;font-size:.8rem"><?= sanitize($r['tabla']) ?></code></td>
                    <td>
                        <span style="background:<?= $color ?>22;color:<?= $color ?>;padding:.2rem .6rem;border-radius:20px;font-size:.78rem;font-weight:700;letter-spacing:.05em">
                            <?= $r['accion'] ?>
                        </span>
                    </td>
                    <td style="text-align:center;color:var(--text-muted)">#<?= $r['id_registro'] ?></td>
                    <td style="font-size:.82rem;color:var(--text-muted)"><?= sanitize($r['ip_usuario'] ?? '') ?></td>
                    <td>
                        <?php if($r['datos_nuevos'] || $r['datos_anteriores']): ?>
                        <button onclick="toggleDetalle(<?= $r['id'] ?>)" class="btn btn-ghost btn-sm">
                            Ver
                        </button>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php if($r['datos_nuevos'] || $r['datos_anteriores']): ?>
                <tr id="detalle-<?= $r['id'] ?>" style="display:none">
                    <td colspan="7" style="background:var(--bg-secondary);padding:1rem">
                        <div style="display:flex;gap:1.5rem;flex-wrap:wrap">
                            <?php if($r['datos_anteriores']): ?>
                            <div style="flex:1;min-width:200px">
                                <div style="font-size:.75rem;font-weight:700;color:#ef4444;margin-bottom:.4rem;text-transform:uppercase;letter-spacing:.08em">Antes</div>
                                <pre style="font-size:.78rem;color:var(--text-muted);margin:0;white-space:pre-wrap"><?= json_encode(json_decode($r['datos_anteriores']), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) ?></pre>
                            </div>
                            <?php endif; ?>
                            <?php if($r['datos_nuevos']): ?>
                            <div style="flex:1;min-width:200px">
                                <div style="font-size:.75rem;font-weight:700;color:#22c55e;margin-bottom:.4rem;text-transform:uppercase;letter-spacing:.08em">Después</div>
                                <pre style="font-size:.78rem;color:var(--text-muted);margin:0;white-space:pre-wrap"><?= json_encode(json_decode($r['datos_nuevos']), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) ?></pre>
                            </div>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
                <?php endif; ?>
            <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
function toggleDetalle(id) {
    const row = document.getElementById('detalle-' + id);
    row.style.display = row.style.display === 'none' ? 'table-row' : 'none';
}
</script>
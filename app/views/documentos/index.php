<div class="page-header">
    <div>
        <h1 class="page-title">Documentos</h1>
        <p class="page-sub">Registro y seguimiento de documentos</p>
    </div>
    <?php if(hasRole('operador')): ?>
    <div class="page-actions">
        <a href="<?= BASE_URL ?>/index.php?c=documento&a=crear" class="btn btn-primary">
            + Registrar Documento
        </a>
    </div>
    <?php endif; ?>
</div>

<!-- Filtros -->
<div class="card mb-2">
    <div class="card-body">
        <form method="GET" action="<?= BASE_URL ?>/index.php" class="filter-form">
            <input type="hidden" name="c" value="documento">
            <div class="filter-row">
                <div class="filter-group">
                    <label>Buscar</label>
                    <input type="text" name="q" class="form-control" placeholder="Código, remitente, asunto..." value="<?= sanitize($busqueda ?? '') ?>">
                </div>
                <div class="filter-group">
                    <label>Despacho</label>
                    <select name="despacho" class="form-control">
                        <option value="">Todos</option>
                        <?php foreach ($despachos as $d): ?>
                        <option value="<?= $d['id'] ?>" <?= ($despacho??0)==$d['id']?'selected':'' ?>><?= sanitize($d['nombre']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="filter-group">
                    <label>Estado</label>
                    <select name="estado" class="form-control">
                        <option value="">Todos</option>
                        <option value="Pendiente de entrega" <?= ($estado??'')==='Pendiente de entrega'?'selected':'' ?>>Pendiente de entrega</option>
                        <option value="Cargo de envío" <?= ($estado??'')==='Cargo de envío'?'selected':'' ?>>Cargo de envío</option>
                        <option value="Cargo devuelto entregado" <?= ($estado??'')==='Cargo devuelto entregado'?'selected':'' ?>>Cargo devuelto entregado</option>
                        <option value="No recepcionado" <?= ($estado??'')==='No recepcionado'?'selected':'' ?>>No recepcionado</option>
                    </select>
                </div>
                <div class="filter-actions">
                    <button type="submit" class="btn btn-primary">Filtrar</button>
                    <a href="<?= BASE_URL ?>/index.php?c=documento" class="btn btn-ghost">Limpiar</a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Búsqueda por código -->
<div class="card mb-2">
    <div class="card-body">
        <form method="GET" action="<?= BASE_URL ?>/index.php" class="filter-form">
            <input type="hidden" name="c" value="documento">
            <input type="hidden" name="a" value="buscar">
            <div class="filter-row">
                <div class="filter-group" style="flex:1">
                    <label>🔍 Búsqueda rápida por código exacto</label>
                    <input type="text" name="codigo" class="form-control" placeholder="Ej: DOC001" style="font-family:var(--font-mono)">
                </div>
                <div class="filter-actions">
                    <button type="submit" class="btn btn-secondary">Buscar código</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Tabla -->
<div class="card">
    <div class="card-header">
        <h3>Resultados (<?= count($documentos) ?> documentos)</h3>
    </div>
    <div class="card-body p0">
        <?php if (empty($documentos)): ?>
        <div class="empty-state">
            <div class="empty-icon">📄</div>
            <p>No se encontraron documentos.</p>
            <?php if(hasRole('operador')): ?>
            <a href="<?= BASE_URL ?>/index.php?c=documento&a=crear" class="btn btn-primary">Registrar primer documento</a>
            <?php endif; ?>
        </div>
        <?php else: ?>
        <table class="table">
            <thead>
                <tr>
                    <th>Código</th>
                    <th>Tipo</th>
                    <th>Asunto</th>
                    <th>Remitente</th>
                    <th>Despacho</th>
                    <th>Fecha</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($documentos as $doc): ?>
            <tr>
                <td><code class="doc-codigo"><?= sanitize($doc['codigo']) ?></code></td>
                <td><span class="tipo-badge"><?= sanitize($doc['tipo']) ?></span></td>
                <td class="td-asunto"><?= sanitize($doc['asunto'] ?: '—') ?></td>
                <td><?= sanitize($doc['remitente']) ?></td>
                <td><?= sanitize($doc['despacho_nombre']) ?></td>
                <td><?= date('d/m/Y', strtotime($doc['fecha_recepcion'])) ?></td>
                <td><span class="badge badge-estado" data-estado="<?= $doc['estado'] ?>"><?= $doc['estado'] ?></span></td>
                <td>
                    <a href="<?= BASE_URL ?>/index.php?c=documento&a=ver&id=<?= $doc['id'] ?>" class="btn btn-xs btn-ghost">Ver</a>
                </td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
</div>

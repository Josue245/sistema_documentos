<div class="page-header">
    <div>
        <h1 class="page-title">Guías de Envío</h1>
        <p class="page-sub">Control de remitos y distribución de documentos</p>
    </div>
    <?php if(hasRole('operador')): ?>
    <div class="page-actions">
        <a href="<?= BASE_URL ?>/index.php?c=guia&a=crear" class="btn btn-primary">+ Generar Guía</a>
    </div>
    <?php endif; ?>
</div>

<div class="card">
    <div class="card-header">
        <h3>Guías Registradas (<?= count($guias) ?>)</h3>
    </div>
    <div class="card-body p0">
        <?php if (empty($guias)): ?>
        <div class="empty-state">
            <div class="empty-icon">📋</div>
            <p>No hay guías generadas aún.</p>
            <?php if(hasRole('operador')): ?>
            <a href="<?= BASE_URL ?>/index.php?c=guia&a=crear" class="btn btn-primary" style="margin-top:1rem">Generar primera guía</a>
            <?php endif; ?>
        </div>
        <?php else: ?>
        <table class="table">
            <thead>
                <tr>
                    <th>Número</th>
                    <th>Despacho</th>
                    <th>Fecha Envío</th>
                    <th>Fecha Devolución</th>
                    <th>Documentos</th>
                    <th>Responsable</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($guias as $g): ?>
            <?php
            $badgeMap = [
                'Generada' => 'warning',
                'Enviada'  => 'info',
                'Devuelta' => 'success',
                'Anulada'  => 'danger',
            ];
            $bc = $badgeMap[$g['estado']] ?? 'warning';
            ?>
            <tr>
                <td><code class="doc-codigo"><?= sanitize($g['numero']) ?></code></td>
                <td><?= sanitize($g['despacho_nombre']) ?></td>
                <td><?= date('d/m/Y', strtotime($g['fecha_envio'])) ?></td>
                <td><?= $g['fecha_devolucion'] ? date('d/m/Y', strtotime($g['fecha_devolucion'])) : '—' ?></td>
                <td><span class="badge badge-info"><?= $g['total_documentos'] ?> docs</span></td>
                <td><?= sanitize($g['responsable_entrega'] ?: '—') ?></td>
                <td><span class="badge badge-<?= $bc ?>"><?= $g['estado'] ?></span></td>
                <td>
                    <a href="<?= BASE_URL ?>/index.php?c=guia&a=ver&id=<?= $g['id'] ?>" class="btn btn-xs btn-ghost">Ver</a>
                </td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
</div>

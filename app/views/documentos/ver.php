<div class="page-header">
    <div>
        <h1 class="page-title">
            <code style="font-size:1.4rem"><?= sanitize($documento['codigo']) ?></code>
        </h1>
        <span class="badge badge-estado" data-estado="<?= $documento['estado'] ?>"><?= $documento['estado'] ?></span>
    </div>
    <div class="page-actions">
        <?php if(hasRole('operador') && $documento['estado'] !== 'Cargo devuelto entregado'): ?>
        <button class="btn btn-secondary" onclick="document.getElementById('modal-estado').style.display='flex'">
            Cambiar Estado
        </button>
        <?php endif; ?>
        <a href="<?= BASE_URL ?>/index.php?c=documento" class="btn btn-ghost">← Volver</a>
    </div>
</div>

<div class="detail-grid">
    <!-- Info card -->
    <div class="card">
        <div class="card-header"><h3>Información del Documento</h3></div>
        <div class="card-body">
            <dl class="detail-list">
                <dt>Código</dt>
                <dd><code class="doc-codigo" style="font-size:.95rem"><?= sanitize($documento['codigo']) ?></code></dd>
                <dt>Tipo</dt>
                <dd><?= sanitize($documento['tipo']) ?></dd>
                <dt>Asunto</dt>
                <dd><?= sanitize($documento['asunto'] ?: '—') ?></dd>
                <dt>Remitente</dt>
                <dd><?= sanitize($documento['remitente']) ?></dd>
                <dt>Despacho Destino</dt>
                <dd><?= sanitize($documento['despacho_nombre']) ?></dd>
                <dt>Fecha de Recepción</dt>
                <dd><?= date('d/m/Y', strtotime($documento['fecha_recepcion'])) ?></dd>
                <dt>Estado Actual</dt>
                <dd><span class="badge badge-estado" data-estado="<?= $documento['estado'] ?>"><?= $documento['estado'] ?></span></dd>
                <?php if($documento['observaciones']): ?>
                <dt>Observaciones</dt>
                <dd><?= sanitize($documento['observaciones']) ?></dd>
                <?php endif; ?>
                <dt>Registrado</dt>
                <dd><?= date('d/m/Y H:i', strtotime($documento['created_at'])) ?></dd>
            </dl>
        </div>
    </div>

    <!-- Timeline -->
    <div class="card">
        <div class="card-header"><h3>Historial / Seguimiento</h3></div>
        <div class="card-body">
            <?php if (empty($seguimiento)): ?>
            <p class="empty-msg">Sin historial registrado.</p>
            <?php else: ?>
            <div class="timeline">
                <?php foreach($seguimiento as $s): ?>
                <div class="timeline-item">
                    <div class="timeline-dot" data-estado="<?= $s['estado_nuevo'] ?>"></div>
                    <div class="timeline-content">
                        <strong><?= sanitize($s['estado_nuevo']) ?></strong>
                        <span class="timeline-date"><?= date('d/m/Y H:i', strtotime($s['fecha_cambio'])) ?></span>
                        <?php if($s['observacion']): ?>
                        <p><?= sanitize($s['observacion']) ?></p>
                        <?php endif; ?>
                        <small>por <?= sanitize($s['usuario_nombre'] ?? 'Sistema') ?></small>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Modal Cambiar Estado -->
<?php if(hasRole('operador')): ?>
<div id="modal-estado" class="modal-overlay" style="display:none">
    <div class="modal-box">
        <div class="modal-header">
            <h3>Cambiar Estado del Documento</h3>
            <button onclick="document.getElementById('modal-estado').style.display='none'" class="modal-close">×</button>
        </div>
        <form method="POST" action="<?= BASE_URL ?>/index.php?c=documento&a=cambiarEstado" id="form-estado">
            <input type="hidden" name="id" value="<?= $documento['id'] ?>">
            <div class="form-group">
                <label>Nuevo Estado</label>
                <select name="estado" class="form-control" required>
                    <?php
                    $estados = ['Pendiente de entrega','Cargo de envío','Cargo devuelto entregado','No recepcionado'];
                    foreach($estados as $e): ?>
                    <option value="<?= $e ?>" <?= $documento['estado']===$e?'selected':'' ?>><?= $e ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Observación</label>
                <textarea name="observacion" class="form-control" rows="2" placeholder="Motivo del cambio..."></textarea>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Guardar Cambio</button>
                <button type="button" onclick="document.getElementById('modal-estado').style.display='none'" class="btn btn-ghost">Cancelar</button>
            </div>
        </form>
    </div>
</div>
<script>
document.getElementById('form-estado').addEventListener('submit', function(e) {
    e.preventDefault();
    const fd = new FormData(this);
    fetch(this.action, {method:'POST', body:fd})
        .then(r=>r.json())
        .then(d=>{
            if(d.success) location.reload();
            else alert(d.message);
        });
});
</script>
<?php endif; ?>

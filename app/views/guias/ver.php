<?php
$badgeMap = ['Generada'=>'warning','Enviada'=>'info','Devuelta'=>'success','Anulada'=>'danger'];
$bc = $badgeMap[$guia['estado']] ?? 'warning';
?>
<div class="page-header">
    <div>
        <h1 class="page-title"><code style="font-size:1.4rem"><?= sanitize($guia['numero']) ?></code></h1>
        <span class="badge badge-<?= $bc ?>"><?= $guia['estado'] ?></span>
    </div>
    <div class="page-actions">
        <?php if(hasRole('operador') && in_array($guia['estado'], ['Generada','Enviada'])): ?>
        <button class="btn btn-primary" onclick="document.getElementById('modal-entrega').style.display='flex'">
            ✅ Confirmar Entrega
        </button>
        <button class="btn btn-secondary" onclick="document.getElementById('modal-norecep').style.display='flex'">
            ⚠️ No Recepcionado
        </button>
        <?php endif; ?>
        <a href="<?= BASE_URL ?>/index.php?c=guia" class="btn btn-ghost">← Volver</a>
    </div>
</div>

<div class="detail-grid">
    <!-- Info guia -->
    <div class="card">
        <div class="card-header"><h3>Datos de la Guía</h3></div>
        <div class="card-body">
            <dl class="detail-list">
                <dt>Número</dt>
                <dd><code class="doc-codigo" style="font-size:.95rem"><?= sanitize($guia['numero']) ?></code></dd>
                <dt>Despacho Destino</dt>
                <dd><?= sanitize($guia['despacho_nombre']) ?></dd>
                <dt>Fecha de Envío</dt>
                <dd><?= date('d/m/Y', strtotime($guia['fecha_envio'])) ?></dd>
                <?php if($guia['fecha_devolucion']): ?>
                <dt>Fecha Devolución Cargo</dt>
                <dd><?= date('d/m/Y', strtotime($guia['fecha_devolucion'])) ?></dd>
                <?php endif; ?>
                <dt>Responsable Entrega</dt>
                <dd><?= sanitize($guia['responsable_entrega'] ?: '—') ?></dd>
                <dt>Estado</dt>
                <dd><span class="badge badge-<?= $bc ?>"><?= $guia['estado'] ?></span></dd>
                <?php if($guia['observaciones']): ?>
                <dt>Observaciones</dt>
                <dd><?= sanitize($guia['observaciones']) ?></dd>
                <?php endif; ?>
                <dt>Generado por</dt>
                <dd><?= sanitize($guia['usuario_nombre'] ?? 'Sistema') ?></dd>
                <dt>Fecha Generación</dt>
                <dd><?= date('d/m/Y H:i', strtotime($guia['created_at'])) ?></dd>
            </dl>
        </div>
    </div>

    <!-- Resumen visual -->
    <div class="card">
        <div class="card-header"><h3>Flujo del Proceso</h3></div>
        <div class="card-body">
            <div class="proceso-steps">
                <?php
                $steps = [
                    ['label'=>'Documentos registrados', 'estado'=>'done'],
                    ['label'=>'Guía generada', 'estado'=>'done'],
                    ['label'=>'Enviado al despacho', 'estado'=>in_array($guia['estado'],['Enviada','Devuelta'])?'done':($guia['estado']==='Generada'?'current':'skip')],
                    ['label'=>'Cargo devuelto firmado', 'estado'=>$guia['estado']==='Devuelta'?'done':($guia['estado']==='Anulada'?'skip':'pending')],
                ];
                foreach($steps as $i => $step): ?>
                <div class="proceso-step proceso-<?= $step['estado'] ?>">
                    <div class="paso-num"><?= $i+1 ?></div>
                    <span><?= $step['label'] ?></span>
                </div>
                <?php endforeach; ?>
                <?php if($guia['estado'] === 'Anulada'): ?>
                <div class="proceso-step proceso-danger">
                    <div class="paso-num">!</div>
                    <span>No recepcionado — Remitente notificado</span>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Tabla de documentos -->
<div class="card mt-2">
    <div class="card-header">
        <h3>Documentos incluidos en esta guía (<?= count($detalles) ?>)</h3>
    </div>
    <div class="card-body p0">
        <table class="table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Código</th>
                    <th>Tipo</th>
                    <th>Asunto</th>
                    <th>Remitente</th>
                    <th>Estado Actual</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
            <?php foreach($detalles as $i => $d): ?>
            <tr>
                <td style="color:var(--text-muted)"><?= $i+1 ?></td>
                <td><code class="doc-codigo"><?= sanitize($d['codigo']) ?></code></td>
                <td><?= sanitize($d['tipo']) ?></td>
                <td><?= sanitize($d['asunto'] ?: '—') ?></td>
                <td><?= sanitize($d['remitente']) ?></td>
                <td><span class="badge badge-estado" data-estado="<?= $d['estado'] ?>"><?= $d['estado'] ?></span></td>
                <td><a href="<?= BASE_URL ?>/index.php?c=documento&a=ver&id=<?= $d['id_documento'] ?>" class="btn btn-xs btn-ghost">Ver</a></td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Confirmar Entrega -->
<?php if(hasRole('operador')): ?>
<div id="modal-entrega" class="modal-overlay" style="display:none">
    <div class="modal-box">
        <div class="modal-header">
            <h3>✅ Confirmar Cargo Devuelto</h3>
            <button onclick="document.getElementById('modal-entrega').style.display='none'" class="modal-close">×</button>
        </div>
        <p style="color:var(--text-muted);font-size:.875rem;margin-bottom:1rem">
            Confirme que el cargo fue devuelto firmado por el despacho <strong><?= sanitize($guia['despacho_nombre']) ?></strong>.
            Todos los documentos de esta guía pasarán a estado <em>Cargo devuelto entregado</em>.
        </p>
        <form method="POST" action="<?= BASE_URL ?>/index.php?c=guia&a=confirmarEntrega">
            <input type="hidden" name="id" value="<?= $guia['id'] ?>">
            <div class="form-group">
                <label>Fecha de Devolución del Cargo</label>
                <input type="date" name="fecha_devolucion" class="form-control" value="<?= date('Y-m-d') ?>" required>
            </div>
            <div class="form-group">
                <label>Observación</label>
                <textarea name="observacion" class="form-control" rows="2" placeholder="Quién firmó, condiciones..."></textarea>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Confirmar Entrega</button>
                <button type="button" onclick="document.getElementById('modal-entrega').style.display='none'" class="btn btn-ghost">Cancelar</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal No Recepcionado -->
<div id="modal-norecep" class="modal-overlay" style="display:none">
    <div class="modal-box">
        <div class="modal-header">
            <h3>⚠️ Marcar como No Recepcionado</h3>
            <button onclick="document.getElementById('modal-norecep').style.display='none'" class="modal-close">×</button>
        </div>
        <p style="color:var(--text-muted);font-size:.875rem;margin-bottom:1rem">
            Los documentos pasarán a estado <em>No recepcionado</em> y se notificará al remitente.
        </p>
        <form method="POST" action="<?= BASE_URL ?>/index.php?c=guia&a=noRecepcionado">
            <input type="hidden" name="id" value="<?= $guia['id'] ?>">
            <div class="form-group">
                <label>Motivo / Observación *</label>
                <textarea name="observacion" class="form-control" rows="3" placeholder="Descripción del motivo de no recepción..." required></textarea>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-secondary" style="border-color:var(--danger);color:var(--danger)">Confirmar No Recepción</button>
                <button type="button" onclick="document.getElementById('modal-norecep').style.display='none'" class="btn btn-ghost">Cancelar</button>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>

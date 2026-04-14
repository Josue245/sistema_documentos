<div class="page-header">
    <div>
        <h1 class="page-title">Generar Guía de Envío</h1>
        <p class="page-sub">Agrupe documentos pendientes y genere un remito de envío</p>
    </div>
    <a href="<?= BASE_URL ?>/index.php?c=guia" class="btn btn-ghost">← Volver</a>
</div>

<div class="card" style="max-width:800px">
    <div class="card-header"><h3>Nueva Guía / Remito</h3></div>
    <div class="card-body">
        <form method="POST" action="<?= BASE_URL ?>/index.php?c=guia&a=crear" id="form-guia">
            <div class="form-row">
                <div class="form-group">
                    <label for="id_despacho">Despacho Destino *</label>
                    <select id="id_despacho" name="id_despacho" class="form-control" required>
                        <option value="">Seleccione despacho...</option>
                        <?php foreach($despachos as $d): ?>
                        <option value="<?= $d['id'] ?>"><?= sanitize($d['nombre']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="fecha_envio">Fecha de Envío *</label>
                    <input type="date" id="fecha_envio" name="fecha_envio" class="form-control"
                           value="<?= date('Y-m-d') ?>" required>
                </div>
            </div>
            <div class="form-group">
                <label for="responsable">Responsable de Entrega</label>
                <input type="text" id="responsable" name="responsable" class="form-control"
                       placeholder="Nombre del mensajero o notificador">
            </div>

            <div class="form-group">
                <label>Documentos Pendientes del Despacho</label>
                <div id="docs-container">
                    <div class="docs-placeholder">
                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="var(--text-muted)" stroke-width="1.5"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                        <p>Seleccione un despacho para cargar los documentos pendientes</p>
                    </div>
                </div>
                <div id="docs-count" style="display:none;margin-top:.5rem;font-size:.82rem;color:var(--text-muted)"></div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary" id="btn-generar" disabled>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                    Generar Guía
                </button>
                <a href="<?= BASE_URL ?>/index.php?c=guia" class="btn btn-ghost">Cancelar</a>
            </div>
        </form>
    </div>
</div>

<script>
const BASE_URL = '<?= BASE_URL ?>';
document.getElementById('id_despacho').addEventListener('change', function() {
    const id = this.value;
    const container = document.getElementById('docs-container');
    const countEl   = document.getElementById('docs-count');
    const btnGenerar = document.getElementById('btn-generar');

    if (!id) {
        container.innerHTML = '<div class="docs-placeholder"><p>Seleccione un despacho para cargar los documentos pendientes</p></div>';
        countEl.style.display = 'none';
        btnGenerar.disabled = true;
        return;
    }

    container.innerHTML = '<p class="empty-msg" style="padding:.5rem 0">Cargando documentos...</p>';

    fetch(`${BASE_URL}/index.php?c=guia&a=getPendientes&id_despacho=${id}`)
        .then(r => r.json())
        .then(data => {
            if (!data.documentos || !data.documentos.length) {
                container.innerHTML = '<div class="docs-placeholder"><p>No hay documentos pendientes para este despacho.</p></div>';
                countEl.style.display = 'none';
                btnGenerar.disabled = true;
                return;
            }
            container.innerHTML = data.documentos.map(d => `
                <label class="doc-check">
                    <input type="checkbox" name="documentos[]" value="${d.id}" checked onchange="updateCount()">
                    <div class="doc-check-info">
                        <code>${d.codigo}</code>
                        <span>${d.tipo} — ${d.remitente}</span>
                        ${d.asunto ? `<small>${d.asunto}</small>` : ''}
                    </div>
                </label>
            `).join('');
            updateCount();
            btnGenerar.disabled = false;
        })
        .catch(() => {
            container.innerHTML = '<p class="empty-msg" style="color:var(--danger)">Error al cargar documentos.</p>';
        });
});

function updateCount() {
    const checked = document.querySelectorAll('input[name="documentos[]"]:checked').length;
    const total   = document.querySelectorAll('input[name="documentos[]"]').length;
    const countEl = document.getElementById('docs-count');
    const btnGenerar = document.getElementById('btn-generar');
    countEl.style.display = 'block';
    countEl.textContent = `${checked} de ${total} documentos seleccionados`;
    btnGenerar.disabled = checked === 0;
}

document.getElementById('form-guia').addEventListener('submit', function() {
    const checked = document.querySelectorAll('input[name="documentos[]"]:checked').length;
    if (checked === 0) {
        alert('Seleccione al menos un documento para incluir en la guía.');
        return false;
    }
});
</script>

<div class="page-header">
    <div>
        <h1 class="page-title">Registrar Documento</h1>
        <p class="page-sub">Complete los datos del documento recibido</p>
    </div>
    <a href="<?= BASE_URL ?>/index.php?c=documento" class="btn btn-ghost">← Volver</a>
</div>

<!-- Panel IA -->
<div class="ai-banner">
    <div class="ai-banner-left">
        <div class="ai-orb"></div>
        <div>
            <div class="ai-banner-title">Asistente IA activo</div>
            <div class="ai-banner-sub">Escribe el asunto y la IA completará tipo y despacho automáticamente</div>
        </div>
    </div>
    <div class="ai-status" id="ai-status">En espera...</div>
</div>

<div class="card" style="max-width:720px">
    <div class="card-header">
        <h3>Datos del Documento</h3>
    </div>
    <div class="card-body">
        <form method="POST" action="<?= BASE_URL ?>/index.php?c=documento&a=crear">

            <div class="form-row">
                <div class="form-group">
                    <label for="codigo">Código Único</label>
                    <input type="text" id="codigo" name="codigo" class="form-control"
                           readonly
                           style="font-family:var(--font-mono);background:var(--surface2);color:var(--text-muted);cursor:not-allowed;"
                           value="<?= sanitize($_POST['codigo'] ?? $codigo) ?>">
                    <small style="color:var(--text-muted)">⚙ Asignado automáticamente</small>
                </div>

                <div class="form-group">
                    <label for="tipo">
                        Tipo de Documento *
                        <span class="ai-field-badge" id="tipo-badge" style="display:none">✦ IA</span>
                    </label>
                    <select id="tipo" name="tipo" class="form-control" required>
                        <option value="">Seleccione tipo...</option>
                        <?php foreach(['Oficio','Memorando','Informe','Carta','Resolución','Expediente','Otro'] as $t): ?>
                        <option value="<?= $t ?>" <?= ($_POST['tipo']??'')===$t?'selected':'' ?>><?= $t ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label for="asunto">
                    Asunto / Descripción
                    <span style="color:var(--text-muted);font-weight:400;font-size:.75rem">(la IA analiza este campo)</span>
                </label>
                <div style="position:relative">
                    <input type="text" id="asunto" name="asunto" class="form-control"
                           placeholder="Escribe el asunto y la IA sugerirá tipo y despacho..."
                           value="<?= sanitize($_POST['asunto'] ?? '') ?>"
                           autocomplete="off">
                    <div class="ai-thinking" id="ai-thinking">
                        <span></span><span></span><span></span>
                    </div>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="fecha_recepcion">Fecha de Recepción *</label>
                    <input type="date" id="fecha_recepcion" name="fecha_recepcion" class="form-control"
                           value="<?= $_POST['fecha_recepcion'] ?? date('Y-m-d') ?>" required>
                </div>
                <div class="form-group">
                    <label for="remitente">Remitente *</label>
                    <input type="text" id="remitente" name="remitente" class="form-control"
                           placeholder="Entidad o persona que envía"
                           value="<?= sanitize($_POST['remitente'] ?? '') ?>" required>
                </div>
            </div>

            <div class="form-group">
                <label for="id_despacho">
                    Despacho Destino *
                    <span class="ai-field-badge" id="despacho-badge" style="display:none">✦ IA</span>
                </label>
                <select id="id_despacho" name="id_despacho" class="form-control" required>
                    <option value="">Seleccione despacho destino...</option>
                    <?php foreach($despachos as $d): ?>
                    <option value="<?= $d['id'] ?>"
                            data-nombre="<?= strtolower(sanitize($d['nombre'])) ?>"
                            <?= ($_POST['id_despacho']??'')==$d['id']?'selected':'' ?>>
                        <?= sanitize($d['nombre']) ?> <?= $d['responsable'] ? '— '.$d['responsable'] : '' ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Sugerencia IA -->
            <div class="ai-suggestion" id="ai-suggestion" style="display:none">
                <div class="ai-suggestion-header">
                    <div class="ai-orb ai-orb-sm"></div>
                    <strong>Sugerencia de la IA</strong>
                    <button type="button" onclick="cerrarSugerencia()" class="ai-close">×</button>
                </div>
                <div class="ai-suggestion-body" id="ai-suggestion-text"></div>
                <div class="ai-suggestion-actions">
                    <button type="button" onclick="aplicarSugerencia()" class="btn btn-primary btn-xs">
                        ✓ Aplicar sugerencia
                    </button>
                    <button type="button" onclick="cerrarSugerencia()" class="btn btn-ghost btn-xs">
                        Ignorar
                    </button>
                </div>
            </div>

            <div class="form-group">
                <label for="observaciones">Observaciones</label>
                <textarea id="observaciones" name="observaciones" class="form-control" rows="3"
                          placeholder="Notas adicionales sobre el documento..."><?= sanitize($_POST['observaciones'] ?? '') ?></textarea>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                    Registrar Documento
                </button>
                <a href="<?= BASE_URL ?>/index.php?c=documento" class="btn btn-ghost">Cancelar</a>
            </div>
        </form>
    </div>
</div>

<style>
.ai-banner {
    max-width: 720px;
    display: flex; align-items: center; justify-content: space-between;
    background: linear-gradient(135deg, rgba(79,110,247,.12), rgba(124,58,237,.08));
    border: 1px solid rgba(79,110,247,.3);
    border-radius: var(--radius); padding: .9rem 1.25rem;
    margin-bottom: 1.25rem; gap: 1rem;
}
.ai-banner-left  { display: flex; align-items: center; gap: .85rem; }
.ai-banner-title { font-weight: 600; font-size: .9rem; color: var(--text); }
.ai-banner-sub   { font-size: .78rem; color: var(--text-muted); margin-top: .1rem; }
.ai-status {
    font-family: var(--font-mono); font-size: .72rem;
    color: var(--text-muted); white-space: nowrap;
    background: var(--surface); padding: .25rem .65rem;
    border-radius: 20px; border: 1px solid var(--border);
    transition: all .3s;
}
.ai-status.thinking { color: var(--accent); border-color: rgba(79,110,247,.4); }
.ai-status.done     { color: var(--success); border-color: rgba(46,204,113,.4); }
.ai-orb {
    width: 36px; height: 36px; border-radius: 50%; flex-shrink: 0;
    background: conic-gradient(from 0deg, #4f6ef7, #7c3aed, #06b6d4, #4f6ef7);
    animation: spin 3s linear infinite;
    box-shadow: 0 0 16px rgba(79,110,247,.4);
}
.ai-orb-sm { width: 18px; height: 18px; box-shadow: 0 0 8px rgba(79,110,247,.4); }
@keyframes spin { to { transform: rotate(360deg); } }
.ai-field-badge {
    display: inline-block; font-size: .65rem; font-weight: 700;
    background: linear-gradient(135deg, #4f6ef7, #7c3aed);
    color: #fff; padding: .1rem .45rem; border-radius: 10px;
    margin-left: .4rem; vertical-align: middle;
    animation: pulse 2s ease-in-out infinite;
}
@keyframes pulse { 0%,100%{opacity:1} 50%{opacity:.6} }
.ai-thinking {
    position: absolute; right: .75rem; top: 50%; transform: translateY(-50%);
    display: none; gap: 4px; align-items: center;
}
.ai-thinking.active { display: flex; }
.ai-thinking span {
    width: 5px; height: 5px; border-radius: 50%;
    background: var(--accent); animation: bounce 1.2s ease-in-out infinite;
}
.ai-thinking span:nth-child(2) { animation-delay: .2s; }
.ai-thinking span:nth-child(3) { animation-delay: .4s; }
@keyframes bounce { 0%,80%,100%{transform:scale(0.6);opacity:.4} 40%{transform:scale(1);opacity:1} }
.ai-suggestion {
    background: linear-gradient(135deg, rgba(79,110,247,.08), rgba(124,58,237,.05));
    border: 1px solid rgba(79,110,247,.35);
    border-radius: var(--radius); padding: 1rem 1.1rem;
    margin-bottom: 1rem;
    animation: slideDown .25s ease;
}
.ai-suggestion-header { display: flex; align-items: center; gap: .6rem; margin-bottom: .6rem; }
.ai-suggestion-header strong { flex: 1; font-size: .875rem; color: var(--accent); }
.ai-close { background: none; border: none; color: var(--text-muted); cursor: pointer; font-size: 1.2rem; line-height: 1; padding: 0 .2rem; }
.ai-close:hover { color: var(--text); }
.ai-suggestion-body { font-size: .875rem; color: var(--text-muted); line-height: 1.6; margin-bottom: .85rem; }
.ai-suggestion-body strong { color: var(--text); }
.ai-suggestion-actions { display: flex; gap: .5rem; }
.ai-applied {
    border-color: var(--accent) !important;
    box-shadow: 0 0 0 3px rgba(79,110,247,.2) !important;
    transition: all .3s !important;
}
.ai-error {
    font-size: .78rem; color: var(--danger);
    background: rgba(231,76,60,.08); border: 1px solid rgba(231,76,60,.2);
    border-radius: 6px; padding: .5rem .75rem; margin-top: .5rem;
    display: none;
}
</style>

<script>
// ✅ Solo la URL del proxy — la key está segura en el servidor
const GROQ_URL = '<?= BASE_URL ?>/api/groq.php';
const TIPOS    = ['Oficio','Memorando','Informe','Carta','Resolución','Expediente','Otro'];
const DESPACHOS = [
    <?php foreach($despachos as $d): ?>
    { id: "<?= $d['id'] ?>", nombre: "<?= sanitize($d['nombre']) ?>" },
    <?php endforeach; ?>
];

let debounceTimer  = null;
let sugerenciaData = null;

document.getElementById('asunto').addEventListener('input', function() {
    clearTimeout(debounceTimer);
    const texto = this.value.trim();
    if (texto.length < 10) {
        setStatus('En espera...', '');
        return;
    }
    debounceTimer = setTimeout(() => consultarIA(texto), 900);
});

async function consultarIA(asunto) {
    setStatus('Analizando...', 'thinking');
    mostrarPensando(true);
    ocultarError();

    const despachosStr = DESPACHOS.map(d => `- ID ${d.id}: ${d.nombre}`).join('\n');

    const prompt = `Eres un asistente experto en gestión documental para una institución legal/gubernamental peruana.
Analiza el siguiente asunto y responde ÚNICAMENTE con JSON válido, sin texto adicional ni bloques de código.

Asunto: "${asunto}"

Tipos disponibles: ${TIPOS.join(', ')}
Despachos disponibles:
${despachosStr}

Responde exactamente con este formato JSON:
{
  "tipo": "<uno de los tipos disponibles>",
  "id_despacho": "<ID numérico>",
  "despacho_nombre": "<nombre del despacho>",
  "razon": "<explicación breve en español>"
}`;

    try {
        const res = await fetch(GROQ_URL, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            // ✅ Sin Authorization — el proxy maneja la key
            body: JSON.stringify({
                model: 'llama-3.3-70b-versatile',
                messages: [{ role: 'user', content: prompt }],
                temperature: 0.2,
                max_tokens: 300
            })
        });

        const data = await res.json();

        // Mostrar error del servidor si lo hay
        if (!res.ok) {
            const msg = data?.error?.message || data?.error || `HTTP ${res.status}`;
            throw new Error(msg);
        }

        const content = data.choices?.[0]?.message?.content ?? '';

        // Extraer JSON aunque venga con texto extra
        const match = content.match(/\{[\s\S]*?\}/);
        if (!match) throw new Error('La IA no devolvió un JSON válido');

        const parsed = JSON.parse(match[0]);

        // Validar que los campos existan
        if (!parsed.tipo || !parsed.id_despacho) throw new Error('Respuesta incompleta de la IA');

        sugerenciaData = parsed;
        mostrarSugerencia(parsed);
        setStatus('Sugerencia lista ✓', 'done');

    } catch (err) {
        console.error('IA error:', err);
        setStatus('Error al consultar IA', '');
        mostrarError(err.message);
    } finally {
        mostrarPensando(false);
    }
}

function mostrarSugerencia(data) {
    document.getElementById('ai-suggestion-text').innerHTML = `
        Tipo sugerido: <strong>${data.tipo}</strong><br>
        Despacho sugerido: <strong>${data.despacho_nombre}</strong><br>
        <span style="font-size:.8rem;margin-top:.3rem;display:block;opacity:.8">💡 ${data.razon}</span>
    `;
    document.getElementById('ai-suggestion').style.display = 'block';
}

function aplicarSugerencia() {
    if (!sugerenciaData) return;

    const tipoSel = document.getElementById('tipo');
    for (let opt of tipoSel.options) {
        if (opt.value === sugerenciaData.tipo) { opt.selected = true; break; }
    }

    const despSel = document.getElementById('id_despacho');
    for (let opt of despSel.options) {
        if (opt.value === sugerenciaData.id_despacho) { opt.selected = true; break; }
    }

    document.getElementById('tipo-badge').style.display     = 'inline-block';
    document.getElementById('despacho-badge').style.display = 'inline-block';

    [tipoSel, despSel].forEach(el => {
        el.classList.add('ai-applied');
        setTimeout(() => el.classList.remove('ai-applied'), 2000);
    });

    cerrarSugerencia();
    setStatus('Aplicado ✓', 'done');
}

function cerrarSugerencia() {
    document.getElementById('ai-suggestion').style.display = 'none';
}

function mostrarPensando(active) {
    document.getElementById('ai-thinking').classList.toggle('active', active);
}

function setStatus(texto, clase) {
    const el = document.getElementById('ai-status');
    el.textContent = texto;
    el.className   = 'ai-status ' + clase;
}

function mostrarError(msg) {
    let el = document.getElementById('ai-error-msg');
    if (!el) {
        el = document.createElement('div');
        el.id = 'ai-error-msg';
        el.className = 'ai-error';
        document.getElementById('asunto').parentElement.after(el);
    }
    el.textContent = '⚠ ' + msg;
    el.style.display = 'block';
}

function ocultarError() {
    const el = document.getElementById('ai-error-msg');
    if (el) el.style.display = 'none';
}
</script>
<?php
$estados = [
    'Pendiente de entrega'     => ['color' => 'warning', 'icon' => '⏳'],
    'Cargo de envío'           => ['color' => 'info',    'icon' => '📤'],
    'Cargo devuelto entregado' => ['color' => 'success', 'icon' => '✅'],
    'No recepcionado'          => ['color' => 'danger',  'icon' => '⚠️'],
];

// Datos del sistema para pasar a la IA
$datosIA = [
    'total'          => $estadisticas['total'] ?? 0,
    'pendientes'     => $estadisticas['pendientes'] ?? 0,
    'en_envio'       => $estadisticas['en_envio'] ?? 0,
    'entregados'     => $estadisticas['entregados'] ?? 0,
    'no_recepcionados' => $estadisticas['no_recepcionados'] ?? 0,
    'despachos'      => array_map(fn($d) => [
        'nombre'     => $d['nombre'],
        'pendientes' => $d['pendientes'] ?? 0,
        'en_envio'   => $d['en_envio'] ?? 0,
        'entregados' => $d['entregados'] ?? 0,
        'total'      => $d['total_docs'] ?? 0,
    ], $despachos),
    'ultimos'        => array_map(fn($d) => [
        'codigo'    => $d['codigo'],
        'tipo'      => $d['tipo'],
        'estado'    => $d['estado'],
        'despacho'  => $d['despacho_nombre'],
        'fecha'     => $d['fecha_recepcion'],
        'remitente' => $d['remitente'],
    ], $ultimos),
];
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Dashboard</h1>
        <p class="page-sub">Resumen general del sistema</p>
    </div>
    <div class="page-actions">
        <span class="date-badge"><?= date('d/m/Y H:i') ?></span>
    </div>
</div>

<!-- ═══ RESUMEN IA ═══ -->
<div class="ai-resumen-card" id="ai-resumen-card">
    <div class="ai-resumen-header">
        <div style="display:flex;align-items:center;gap:.75rem">
            <div class="ai-orb-dash"></div>
            <div>
                <div class="ai-resumen-title">Análisis IA del sistema</div>
                <div class="ai-resumen-sub">Generado automáticamente al cargar el dashboard</div>
            </div>
        </div>
        <button onclick="generarResumen()" class="btn btn-ghost btn-xs" id="btn-regenerar" title="Regenerar análisis">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="23 4 23 10 17 10"/><path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"/></svg>
            Regenerar
        </button>
    </div>
    <div class="ai-resumen-body" id="ai-resumen-body">
        <div class="ai-resumen-loading" id="ai-resumen-loading">
            <div class="ai-dots"><span></span><span></span><span></span></div>
            <span>Analizando el estado del sistema...</span>
        </div>
        <div id="ai-resumen-texto" style="display:none"></div>
    </div>
</div>

<!-- Stats Cards -->
<div class="stats-grid">
    <div class="stat-card stat-total">
        <div class="stat-icon">📁</div>
        <div class="stat-body">
            <div class="stat-num"><?= $estadisticas['total'] ?? 0 ?></div>
            <div class="stat-label">Total Documentos</div>
        </div>
    </div>
    <div class="stat-card stat-warning">
        <div class="stat-icon">⏳</div>
        <div class="stat-body">
            <div class="stat-num"><?= $estadisticas['pendientes'] ?? 0 ?></div>
            <div class="stat-label">Pendientes</div>
        </div>
    </div>
    <div class="stat-card stat-info">
        <div class="stat-icon">📤</div>
        <div class="stat-body">
            <div class="stat-num"><?= $estadisticas['en_envio'] ?? 0 ?></div>
            <div class="stat-label">En Envío</div>
        </div>
    </div>
    <div class="stat-card stat-success">
        <div class="stat-icon">✅</div>
        <div class="stat-body">
            <div class="stat-num"><?= $estadisticas['entregados'] ?? 0 ?></div>
            <div class="stat-label">Entregados</div>
        </div>
    </div>
</div>

<div class="dashboard-grid">
    <!-- Despachos -->
    <div class="card">
        <div class="card-header">
            <h3>Estado por Despacho</h3>
        </div>
        <div class="card-body">
            <?php foreach ($despachos as $d): ?>
            <div class="despacho-row">
                <div class="despacho-info">
                    <span class="despacho-name"><?= sanitize($d['nombre']) ?></span>
                    <span class="despacho-total"><?= $d['total_docs'] ?> docs</span>
                </div>
                <div class="despacho-bars">
                    <span class="mini-badge badge-warning"><?= $d['pendientes'] ?? 0 ?> pendientes</span>
                    <span class="mini-badge badge-info"><?= $d['en_envio'] ?? 0 ?> envío</span>
                    <span class="mini-badge badge-success"><?= $d['entregados'] ?? 0 ?> entregados</span>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Últimas guías -->
    <div class="card">
        <div class="card-header">
            <h3>Últimas Guías</h3>
            <a href="<?= BASE_URL ?>/index.php?c=guia" class="card-link">Ver todas →</a>
        </div>
        <div class="card-body">
            <?php if (empty($guiasRecientes)): ?>
            <p class="empty-msg">No hay guías registradas aún.</p>
            <?php else: ?>
            <?php foreach ($guiasRecientes as $g): ?>
            <a href="<?= BASE_URL ?>/index.php?c=guia&a=ver&id=<?= $g['id'] ?>" class="guia-row">
                <div class="guia-num"><?= $g['numero'] ?></div>
                <div class="guia-dest"><?= sanitize($g['despacho_nombre']) ?></div>
                <div class="guia-info">
                    <span class="badge badge-<?= $g['estado'] === 'Devuelta' ? 'success' : ($g['estado'] === 'Enviada' ? 'info' : 'warning') ?>">
                        <?= $g['estado'] ?>
                    </span>
                    <span class="guia-docs"><?= $g['total_documentos'] ?> docs</span>
                </div>
            </a>
            <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Últimos Documentos -->
<div class="card mt-2">
    <div class="card-header">
        <h3>Últimos Documentos Registrados</h3>
        <a href="<?= BASE_URL ?>/index.php?c=documento" class="card-link">Ver todos →</a>
    </div>
    <div class="card-body p0">
        <table class="table">
            <thead>
                <tr>
                    <th>Código</th><th>Tipo</th><th>Remitente</th><th>Despacho</th><th>Fecha</th><th>Estado</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($ultimos as $doc): ?>
            <tr onclick="window.location='<?= BASE_URL ?>/index.php?c=documento&a=ver&id=<?= $doc['id'] ?>'" class="tr-link">
                <td><code><?= sanitize($doc['codigo']) ?></code></td>
                <td><?= sanitize($doc['tipo']) ?></td>
                <td><?= sanitize($doc['remitente']) ?></td>
                <td><?= sanitize($doc['despacho_nombre']) ?></td>
                <td><?= date('d/m/Y', strtotime($doc['fecha_recepcion'])) ?></td>
                <td><span class="badge badge-estado" data-estado="<?= $doc['estado'] ?>"><?= $doc['estado'] ?></span></td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- ═══ CHAT IA FLOTANTE ═══ -->
<button class="chat-fab" id="chat-fab" onclick="toggleChat()" title="Asistente IA">
    <svg id="fab-icon-open" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
    <svg id="fab-icon-close" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="display:none"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
    <span class="chat-fab-label">Consultar IA</span>
</button>

<div class="chat-panel" id="chat-panel" style="display:none">
    <div class="chat-panel-header">
        <div style="display:flex;align-items:center;gap:.6rem">
            <div class="ai-orb-sm-dash"></div>
            <div>
                <div style="font-weight:600;font-size:.9rem">Asistente SisDoc</div>
                <div style="font-size:.72rem;color:var(--text-muted)">Pregunta sobre tus documentos</div>
            </div>
        </div>
        <button onclick="toggleChat()" class="modal-close">×</button>
    </div>

    <div class="chat-messages" id="chat-messages">
        <div class="chat-msg chat-msg-ai">
            <div class="chat-bubble">
                👋 Hola, soy tu asistente de SisDoc. Puedes preguntarme cosas como:<br><br>
                <span class="chat-hint" onclick="enviarPregunta(this)">¿Cuántos documentos están pendientes?</span>
                <span class="chat-hint" onclick="enviarPregunta(this)">¿Qué despacho tiene más carga?</span>
                <span class="chat-hint" onclick="enviarPregunta(this)">¿Cuáles son los últimos documentos registrados?</span>
            </div>
        </div>
    </div>

    <div class="chat-input-row">
        <input type="text" id="chat-input" class="form-control"
               placeholder="Escribe tu pregunta..."
               onkeydown="if(event.key==='Enter') enviarMensaje()">
        <button class="btn btn-primary" onclick="enviarMensaje()" id="chat-send">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
        </button>
    </div>
</div>

<!-- ── Estilos IA Dashboard ── -->
<style>
/* Resumen IA */
.ai-resumen-card {
    background: linear-gradient(135deg, rgba(79,110,247,.1), rgba(6,182,212,.06));
    border: 1px solid rgba(79,110,247,.25);
    border-radius: var(--radius); padding: 1.1rem 1.4rem;
    margin-bottom: 1.5rem;
}
.ai-resumen-header {
    display: flex; justify-content: space-between; align-items: center;
    margin-bottom: .85rem;
}
.ai-resumen-title { font-weight: 600; font-size: .9rem; }
.ai-resumen-sub   { font-size: .72rem; color: var(--text-muted); margin-top: .1rem; }
.ai-resumen-loading {
    display: flex; align-items: center; gap: .75rem;
    color: var(--text-muted); font-size: .875rem;
}
.ai-dots { display: flex; gap: 4px; }
.ai-dots span {
    width: 6px; height: 6px; border-radius: 50%;
    background: var(--accent); animation: bounce 1.2s ease-in-out infinite;
}
.ai-dots span:nth-child(2) { animation-delay: .2s; }
.ai-dots span:nth-child(3) { animation-delay: .4s; }
@keyframes bounce { 0%,80%,100%{transform:scale(.6);opacity:.4} 40%{transform:scale(1);opacity:1} }

#ai-resumen-texto {
    font-size: .9rem; line-height: 1.7; color: var(--text);
}
#ai-resumen-texto strong { color: var(--accent); }
#ai-resumen-texto .ai-alerta {
    display: inline-block; background: rgba(243,156,18,.12);
    color: var(--warning); padding: .15rem .5rem; border-radius: 4px;
    font-size: .82rem; margin: .1rem 0;
}
#ai-resumen-texto .ai-ok {
    display: inline-block; background: rgba(46,204,113,.12);
    color: var(--success); padding: .15rem .5rem; border-radius: 4px;
    font-size: .82rem;
}

/* Orbs */
.ai-orb-dash {
    width: 32px; height: 32px; border-radius: 50%; flex-shrink: 0;
    background: conic-gradient(from 0deg, #4f6ef7, #7c3aed, #06b6d4, #4f6ef7);
    animation: spin 3s linear infinite;
    box-shadow: 0 0 12px rgba(79,110,247,.35);
}
.ai-orb-sm-dash {
    width: 22px; height: 22px; border-radius: 50%; flex-shrink: 0;
    background: conic-gradient(from 0deg, #4f6ef7, #7c3aed, #06b6d4, #4f6ef7);
    animation: spin 3s linear infinite;
}
@keyframes spin { to { transform: rotate(360deg); } }

/* FAB */
.chat-fab {
    position: fixed; bottom: 2rem; right: 2rem;
    background: linear-gradient(135deg, var(--accent), #7c3aed);
    color: #fff; border: none; border-radius: 50px;
    padding: .75rem 1.25rem; cursor: pointer;
    display: flex; align-items: center; gap: .5rem;
    font-size: .875rem; font-weight: 600;
    box-shadow: 0 4px 20px rgba(79,110,247,.45);
    transition: all .2s; z-index: 500;
}
.chat-fab:hover { transform: translateY(-2px); box-shadow: 0 6px 28px rgba(79,110,247,.55); }
.chat-fab-label { font-family: var(--font-main); }

/* Panel chat */
.chat-panel {
    position: fixed; bottom: 5.5rem; right: 2rem;
    width: 370px; max-height: 520px;
    background: var(--surface); border: 1px solid var(--border);
    border-radius: var(--radius); box-shadow: var(--shadow);
    display: flex; flex-direction: column;
    z-index: 499; animation: slideUp .22s ease;
}
@keyframes slideUp { from { transform: translateY(16px); opacity: 0; } to { transform: none; opacity: 1; } }

.chat-panel-header {
    display: flex; justify-content: space-between; align-items: center;
    padding: .9rem 1rem; border-bottom: 1px solid var(--border);
    background: linear-gradient(135deg, rgba(79,110,247,.08), transparent);
}
.chat-messages {
    flex: 1; overflow-y: auto; padding: .75rem;
    display: flex; flex-direction: column; gap: .6rem;
    min-height: 0;
}
.chat-msg { display: flex; }
.chat-msg-ai  { justify-content: flex-start; }
.chat-msg-user { justify-content: flex-end; }
.chat-bubble {
    max-width: 88%; padding: .6rem .9rem;
    border-radius: 12px; font-size: .845rem; line-height: 1.55;
}
.chat-msg-ai .chat-bubble {
    background: var(--surface2); color: var(--text);
    border-bottom-left-radius: 3px;
}
.chat-msg-user .chat-bubble {
    background: var(--accent); color: #fff;
    border-bottom-right-radius: 3px;
}
.chat-hint {
    display: inline-block; background: rgba(79,110,247,.15);
    color: var(--accent); padding: .2rem .55rem;
    border-radius: 20px; font-size: .78rem; cursor: pointer;
    margin: .15rem .1rem; transition: background .15s;
}
.chat-hint:hover { background: rgba(79,110,247,.3); }
.chat-typing {
    display: flex; gap: 4px; align-items: center;
    padding: .5rem .75rem;
}
.chat-typing span {
    width: 5px; height: 5px; border-radius: 50%;
    background: var(--text-muted); animation: bounce 1.2s ease-in-out infinite;
}
.chat-typing span:nth-child(2) { animation-delay: .2s; }
.chat-typing span:nth-child(3) { animation-delay: .4s; }

.chat-input-row {
    display: flex; gap: .5rem; padding: .75rem;
    border-top: 1px solid var(--border);
}
.chat-input-row .form-control { margin: 0; font-size: .875rem; }

@media (max-width: 480px) {
    .chat-panel { width: calc(100vw - 2rem); right: 1rem; }
    .chat-fab   { right: 1rem; bottom: 1rem; }
}
</style>

<script>
const GROQ_URL   = '<?= BASE_URL ?>/api/groq.php';
const DATOS_SISTEMA = <?= json_encode($datosIA, JSON_UNESCAPED_UNICODE) ?>;
let chatAbierto  = false;
let chatHistory  = []; // historial para contexto multi-turno

// ══════════════════════════════════════════
// RESUMEN EJECUTIVO IA
// ══════════════════════════════════════════
async function generarResumen() {
    document.getElementById('ai-resumen-loading').style.display = 'flex';
    document.getElementById('ai-resumen-texto').style.display   = 'none';
    document.getElementById('btn-regenerar').disabled = true;

    const prompt = `Eres un asistente de gestión documental. Analiza estos datos reales del sistema SisDoc y genera un resumen ejecutivo breve (3-4 oraciones) en español.

Datos actuales:
- Total documentos: ${DATOS_SISTEMA.total}
- Pendientes de entrega: ${DATOS_SISTEMA.pendientes}
- En envío: ${DATOS_SISTEMA.en_envio}
- Entregados: ${DATOS_SISTEMA.entregados}
- No recepcionados: ${DATOS_SISTEMA.no_recepcionados}

Estado por despacho:
${DATOS_SISTEMA.despachos.map(d => `  • ${d.nombre}: ${d.pendientes} pendientes, ${d.en_envio} en envío, ${d.entregados} entregados`).join('\n')}

Últimos documentos: ${DATOS_SISTEMA.ultimos.slice(0,3).map(d => `${d.codigo} (${d.tipo}, ${d.estado})`).join(', ')}

Instrucciones:
- Sé directo y profesional
- Si hay muchos pendientes, menciona que se debe priorizar el envío
- Si todo está bien, felicita al equipo
- Menciona el despacho con más carga si hay diferencia notable
- NO uses markdown, solo texto plano con oraciones normales
- Máximo 4 oraciones`;

    try {
        const res = await fetch(GROQ_URL, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                model: 'llama-3.3-70b-versatile',
                messages: [{ role: 'user', content: prompt }],
                temperature: 0.5,
                max_tokens: 200
            })
        });
        const data = await res.json();
        const texto = data.choices?.[0]?.message?.content ?? 'No se pudo generar el resumen.';

        document.getElementById('ai-resumen-texto').innerHTML = formatearResumen(texto);
        document.getElementById('ai-resumen-loading').style.display = 'none';
        document.getElementById('ai-resumen-texto').style.display   = 'block';
    } catch(e) {
        document.getElementById('ai-resumen-loading').style.display = 'none';
        document.getElementById('ai-resumen-texto').innerHTML = '<span style="color:var(--danger)">No se pudo conectar con la IA.</span>';
        document.getElementById('ai-resumen-texto').style.display = 'block';
    } finally {
        document.getElementById('btn-regenerar').disabled = false;
    }
}

function formatearResumen(texto) {
    // Resalta números y palabras clave
    return texto
        .replace(/(\d+)\s*(documentos?|pendientes?|envío|entregados?)/gi, '<strong>$1 $2</strong>')
        .replace(/\b(urgente|atención|priorizar|recomien[a-z]*)\b/gi, '<span class="ai-alerta">$1</span>')
        .replace(/\b(excelente|bien|óptimo|felicit[a-z]*)\b/gi, '<span class="ai-ok">$1</span>');
}

// ══════════════════════════════════════════
// CHAT IA
// ══════════════════════════════════════════
function toggleChat() {
    chatAbierto = !chatAbierto;
    document.getElementById('chat-panel').style.display = chatAbierto ? 'flex' : 'none';
    document.getElementById('fab-icon-open').style.display  = chatAbierto ? 'none' : 'block';
    document.getElementById('fab-icon-close').style.display = chatAbierto ? 'block' : 'none';
    if (chatAbierto) document.getElementById('chat-input').focus();
}

function enviarPregunta(el) {
    document.getElementById('chat-input').value = el.textContent;
    enviarMensaje();
}

async function enviarMensaje() {
    const input   = document.getElementById('chat-input');
    const mensaje = input.value.trim();
    if (!mensaje) return;

    input.value = '';
    agregarMensaje(mensaje, 'user');

    // Agregar al historial
    chatHistory.push({ role: 'user', content: mensaje });

    // Mostrar typing
    const typingId = mostrarTyping();

    const systemPrompt = `Eres un asistente experto del sistema SisDoc de gestión documental. Responde preguntas sobre los datos actuales del sistema de forma concisa y útil en español.

DATOS ACTUALES DEL SISTEMA (hoy ${new Date().toLocaleDateString('es-PE')}):
- Total documentos: ${DATOS_SISTEMA.total}
- Pendientes: ${DATOS_SISTEMA.pendientes}
- En envío: ${DATOS_SISTEMA.en_envio}  
- Entregados: ${DATOS_SISTEMA.entregados}
- No recepcionados: ${DATOS_SISTEMA.no_recepcionados}

Despachos:
${DATOS_SISTEMA.despachos.map(d => `• ${d.nombre}: ${d.total} docs total (${d.pendientes} pend, ${d.en_envio} envío, ${d.entregados} entregados)`).join('\n')}

Últimos documentos registrados:
${DATOS_SISTEMA.ultimos.map(d => `• ${d.codigo} | ${d.tipo} | ${d.remitente} | ${d.despacho} | ${d.estado} | ${d.fecha}`).join('\n')}

Responde de forma breve y directa. Si te preguntan algo que no está en los datos, dilo claramente.`;

    try {
        const messages = [
            { role: 'system', content: systemPrompt },
            ...chatHistory
        ];

        const res = await fetch(GROQ_URL, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                model: 'llama-3.3-70b-versatile',
                messages,
                temperature: 0.3,
                max_tokens: 300
            })
        });

        const data     = await res.json();
        const respuesta = data.choices?.[0]?.message?.content ?? 'No pude obtener una respuesta.';

        quitarTyping(typingId);
        agregarMensaje(respuesta, 'ai');

        // Agregar respuesta al historial (máx 10 turnos para no exceder tokens)
        chatHistory.push({ role: 'assistant', content: respuesta });
        if (chatHistory.length > 20) chatHistory = chatHistory.slice(-20);

    } catch(e) {
        quitarTyping(typingId);
        agregarMensaje('Error al conectar con la IA. Intenta de nuevo.', 'ai');
    }
}

function agregarMensaje(texto, tipo) {
    const container = document.getElementById('chat-messages');
    const div = document.createElement('div');
    div.className = `chat-msg chat-msg-${tipo}`;
    div.innerHTML = `<div class="chat-bubble">${texto.replace(/\n/g, '<br>')}</div>`;
    container.appendChild(div);
    container.scrollTop = container.scrollHeight;
}

function mostrarTyping() {
    const container = document.getElementById('chat-messages');
    const id = 'typing-' + Date.now();
    const div = document.createElement('div');
    div.className = 'chat-msg chat-msg-ai';
    div.id = id;
    div.innerHTML = `<div class="chat-bubble"><div class="chat-typing"><span></span><span></span><span></span></div></div>`;
    container.appendChild(div);
    container.scrollTop = container.scrollHeight;
    return id;
}

function quitarTyping(id) {
    document.getElementById(id)?.remove();
}

// Generar resumen al cargar la página
window.addEventListener('DOMContentLoaded', () => {
    generarResumen();
});
</script>
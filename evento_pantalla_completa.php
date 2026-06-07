<?php
session_start();
if (!isset($_SESSION['username'])) {
    header('Location: index.html');
    exit();
}

$evento_id = $_GET['id'] ?? 0;
require_once 'config.php';
$conn = Database::getConnection();

$stmt = $conn->prepare("
    SELECT e.*, u.nombre as creador_nombre
    FROM eventos e
    JOIN usuarios u ON e.created_by = u.id
    WHERE e.id = ?
");
$stmt->execute([$evento_id]);
$evento = $stmt->fetch();

if (!$evento) die("Evento no encontrado");

$stmt = $conn->prepare("
    SELECT c.*, ec.orden
    FROM evento_canciones ec
    JOIN canciones c ON ec.cancion_id = c.id
    WHERE ec.evento_id = ?
    ORDER BY ec.orden
");
$stmt->execute([$evento_id]);
$canciones = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title><?= htmlspecialchars($evento['nombre']) ?> - Modo Alabanza</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
            min-height: 100vh;
            color: white;
            overflow: hidden;
        }
        .fullscreen-mode {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
            z-index: 9999;
            display: flex;
            flex-direction: column;
        }
        .cancion-container {
            flex: 1;
            overflow-y: auto;
            overflow-x: hidden;
            padding: 80px 40px 120px 40px;
        }
        .cancion-container::-webkit-scrollbar { width: 10px; }
        .cancion-container::-webkit-scrollbar-track { background: rgba(255,255,255,0.1); border-radius: 10px; }
        .cancion-container::-webkit-scrollbar-thumb { background: #667eea; border-radius: 10px; }
        .cancion-titulo {
            font-size: 4rem;
            text-align: center;
            margin-bottom: 20px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            animation: fadeInUp 0.5s ease;
        }
        .cancion-artista {
            font-size: 1.5rem;
            text-align: center;
            color: #a0aec0;
            margin-bottom: 50px;
            animation: fadeInUp 0.5s ease 0.1s both;
        }
        .cancion-letra {
            font-size: 1.8rem;
            line-height: 1.8;
            text-align: center;
            max-width: 900px;
            margin: 0 auto;
            white-space: pre-wrap;
            word-wrap: break-word;
            font-family: 'Georgia', serif;
            animation: fadeInUp 0.5s ease 0.2s both;
            padding-bottom: 40px;
        }
        .progress-bar {
            position: fixed;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: rgba(255,255,255,0.2);
            z-index: 10000;
        }
        .progress {
            height: 100%;
            background: linear-gradient(90deg, #667eea, #764ba2);
            transition: width 0.3s ease;
        }
        .indicador-cancion {
            position: fixed;
            bottom: 80px;
            left: 20px;
            background: rgba(0,0,0,0.7);
            backdrop-filter: blur(10px);
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 14px;
            z-index: 10000;
        }
        .info-evento {
            position: fixed;
            top: 20px;
            left: 20px;
            background: rgba(0,0,0,0.6);
            backdrop-filter: blur(10px);
            padding: 10px 20px;
            border-radius: 10px;
            z-index: 10000;
            font-size: 14px;
        }
        .controles {
            position: fixed;
            bottom: 20px;
            right: 20px;
            display: flex;
            gap: 15px;
            z-index: 10000;
        }
        .control-btn {
            background: rgba(255,255,255,0.2);
            backdrop-filter: blur(10px);
            border: none;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            cursor: pointer;
            font-size: 24px;
            transition: all 0.3s;
            color: white;
        }
        .control-btn:hover { background: rgba(255,255,255,0.4); transform: scale(1.1); }
        .scroll-buttons {
            position: fixed;
            right: 20px;
            bottom: 100px;
            display: flex;
            flex-direction: column;
            gap: 10px;
            z-index: 10000;
        }
        .scroll-btn {
            background: rgba(102,126,234,0.8);
            backdrop-filter: blur(10px);
            border: none;
            width: 45px;
            height: 45px;
            border-radius: 50%;
            cursor: pointer;
            font-size: 20px;
            transition: all 0.3s;
            color: white;
        }
        .scroll-btn:hover { background: #667eea; transform: scale(1.05); }
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @media (max-width: 768px) {
            .cancion-container { padding: 60px 20px 100px 20px; }
            .cancion-titulo { font-size: 2rem; }
            .cancion-letra { font-size: 1.2rem; line-height: 1.6; }
            .cancion-artista { font-size: 1rem; margin-bottom: 30px; }
            .control-btn { width: 40px; height: 40px; font-size: 18px; }
            .scroll-btn { width: 38px; height: 38px; font-size: 16px; }
        }
    </style>
</head>
<body>
    <div class="fullscreen-mode">
        <div class="info-evento">
            🎵 <?= htmlspecialchars($evento['nombre']) ?> | 
            📅 <?= date('d/m/Y', strtotime($evento['fecha'])) ?> | 
            ⏰ <?= date('H:i', strtotime($evento['hora'])) ?>
        </div>
        <div class="cancion-container" id="cancionContainer">
            <div id="cancionContent"></div>
        </div>
        <div class="progress-bar"><div class="progress" id="progressBar"></div></div>
        <div class="indicador-cancion" id="cancionIndicator"></div>
        <div class="scroll-buttons">
            <button class="scroll-btn" onclick="scrollToTop()" title="Ir arriba">▲</button>
            <button class="scroll-btn" onclick="scrollToBottom()" title="Ir abajo">▼</button>
        </div>
        <div class="controles">
            <button class="control-btn" onclick="cancionAnterior()" title="Anterior">◀</button>
            <button class="control-btn" onclick="toggleFullscreen()" title="Pantalla completa">⛶</button>
            <button class="control-btn" onclick="cancionSiguiente()" title="Siguiente">▶</button>
            <button class="control-btn" onclick="cerrar()" title="Salir">✕</button>
        </div>
    </div>
    <script>
        const canciones = <?= json_encode($canciones) ?>;
        let indiceActual = 0;
        let fullscreen = false;
        const container = document.getElementById('cancionContainer');
        function escapeHtml(text) { if (!text) return ''; const d = document.createElement('div'); d.textContent = text; return d.innerHTML; }
        function mostrarCancion(index) {
            if (index < 0) index = 0;
            if (index >= canciones.length) index = canciones.length - 1;
            indiceActual = index;
            const cancion = canciones[indiceActual];
            if (!cancion) {
                document.getElementById('cancionContent').innerHTML = '<div class="cancion-titulo">🎵 Fin del setlist</div><div class="cancion-letra" style="text-align:center;">Has completado todas las canciones del repertorio. ¡Dios te bendiga!</div>';
                document.getElementById('cancionIndicator').innerHTML = '🎉 Fin del repertorio';
                document.getElementById('progressBar').style.width = '100%';
                return;
            }
            const letraFormateada = cancion.letra ? cancion.letra.replace(/\n/g, '<br>') : '<em>Sin letra registrada</em>';
            document.getElementById('cancionContent').innerHTML = `<div class="cancion-titulo">🎵 ${escapeHtml(cancion.titulo)}</div><div class="cancion-artista">🎤 ${escapeHtml(cancion.artista || 'Tradicional')} | 🎼 Tono: ${escapeHtml(cancion.tono || 'G')}</div><div class="cancion-letra">${letraFormateada}</div>`;
            document.getElementById('cancionIndicator').innerHTML = `${indiceActual + 1} / ${canciones.length} - ${escapeHtml(cancion.titulo)}`;
            document.getElementById('progressBar').style.width = ((indiceActual + 1) / canciones.length) * 100 + '%';
            setTimeout(() => { container.scrollTop = 0; }, 50);
        }
        function scrollToTop() { container.scrollTo({ top: 0, behavior: 'smooth' }); }
        function scrollToBottom() { container.scrollTo({ top: container.scrollHeight, behavior: 'smooth' }); }
        function cancionSiguiente() { if (indiceActual + 1 < canciones.length) mostrarCancion(indiceActual + 1); else alert('🎉 ¡Has completado todo el repertorio!'); }
        function cancionAnterior() { if (indiceActual > 0) mostrarCancion(indiceActual - 1); }
        function toggleFullscreen() { if (!fullscreen) { document.documentElement.requestFullscreen(); fullscreen = true; } else { document.exitFullscreen(); fullscreen = false; } }
        function cerrar() { window.location.href = 'dashboard.php'; }
        document.addEventListener('keydown', (e) => {
            if (e.key === 'ArrowRight') cancionSiguiente();
            if (e.key === 'ArrowLeft') cancionAnterior();
            if (e.key === 'ArrowDown') scrollToBottom();
            if (e.key === 'ArrowUp') scrollToTop();
            if (e.key === 'f' || e.key === 'F') toggleFullscreen();
            if (e.key === 'Escape' && fullscreen) { document.exitFullscreen(); fullscreen = false; }
        });
        document.addEventListener('fullscreenchange', () => { fullscreen = !!document.fullscreenElement; });
        mostrarCancion(0);
    </script>
</body>
</html>
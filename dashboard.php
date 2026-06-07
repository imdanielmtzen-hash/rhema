<?php
session_start();

if (!isset($_SESSION['username'])) {
    header('Location: index.html');
    exit();
}

$username = $_SESSION['username'];
$role = $_SESSION['role'];

require_once 'config.php';
$conn = Database::getConnection();
$stmt = $conn->prepare("SELECT p.imagen FROM usuarios u LEFT JOIN perfiles p ON u.id = p.usuario_id WHERE u.nombre = ?");
$stmt->execute([$username]);
$profile = $stmt->fetch();
$fotoPerfil = $profile && $profile['imagen'] ? $profile['imagen'] : '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Grupo de Alabanza</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        .navbar {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 20px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            z-index: 100;
            flex-wrap: wrap;
            gap: 15px;
        }
        .navbar h2 {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .user-info { display: flex; align-items: center; gap: 20px; flex-wrap: wrap; }
        .user-details { text-align: right; }
        .user-name { font-weight: bold; color: #667eea; }
        .user-role { font-size: 12px; color: #666; }
        .user-avatar {
            width: 45px; height: 45px; border-radius: 50%;
            object-fit: cover; border: 3px solid #667eea;
            cursor: pointer; transition: transform 0.3s;
        }
        .user-avatar:hover { transform: scale(1.05); }
        .logout-btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white; padding: 8px 20px; border-radius: 25px;
            cursor: pointer; border: none; transition: all 0.3s;
        }
        .logout-btn:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(102,126,234,0.4); }
        .container { max-width: 1200px; margin: 2rem auto; padding: 0 20px; }
        .welcome-card {
            background: white; border-radius: 20px; padding: 30px;
            margin-bottom: 30px; box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        .welcome-card h1 { color: #333; margin-bottom: 10px; }
        .welcome-card p { color: #666; }
        .cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px; margin-bottom: 40px;
        }
        .card {
            background: white; border-radius: 20px; padding: 30px;
            text-align: center; cursor: pointer; transition: all 0.3s;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            position: relative; overflow: hidden;
        }
        .card::before {
            content: ''; position: absolute; top: 0; left: -100%;
            width: 100%; height: 100%;
            background: linear-gradient(90deg, transparent, rgba(102,126,234,0.1), transparent);
            transition: left 0.5s;
        }
        .card:hover::before { left: 100%; }
        .card:hover { transform: translateY(-10px); box-shadow: 0 15px 30px rgba(0,0,0,0.2); }
        .card-icon { font-size: 60px; margin-bottom: 15px; }
        .card h3 { color: #333; margin-bottom: 10px; font-size: 1.3rem; }
        .card p { color: #666; font-size: 14px; }
        .amigos-section {
            background: white; border-radius: 20px; padding: 25px;
            margin-top: 20px; box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .amigos-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            flex-wrap: wrap;
            gap: 15px;
        }
        .amigos-header h2 { color: #667eea; display: flex; align-items: center; gap: 10px; }
        .buscar-input { display: flex; gap: 10px; align-items: center; flex-wrap: wrap; }
        .buscar-input input {
            padding: 10px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 25px;
            width: 220px;
            font-size: 14px;
        }
        .buscar-input input:focus { outline: none; border-color: #667eea; }
        .buscar-input button, .btn-notificaciones {
            background: #667eea;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 25px;
            cursor: pointer;
            transition: all 0.3s;
        }
        .buscar-input button:hover, .btn-notificaciones:hover {
            background: #5a67d8;
            transform: translateY(-2px);
        }
        .btn-notificaciones { position: relative; }
        .notificacion-badge {
            background: #e53e3e;
            color: white;
            border-radius: 50%;
            padding: 2px 8px;
            font-size: 12px;
            position: absolute;
            top: -8px;
            right: -8px;
        }
        .tabs {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
            border-bottom: 2px solid #e0e0e0;
            flex-wrap: wrap;
        }
        .tab {
            padding: 10px 20px;
            cursor: pointer;
            border: none;
            background: none;
            font-size: 16px;
            transition: all 0.3s;
            color: #666;
        }
        .tab:hover { color: #667eea; }
        .tab.active { color: #667eea; border-bottom: 2px solid #667eea; }
        .solicitud-card, .amigo-card, .usuario-card {
            border: 1px solid #e0e0e0;
            border-radius: 15px;
            padding: 15px;
            margin-bottom: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: all 0.3s;
            flex-wrap: wrap;
            gap: 10px;
        }
        .solicitud-card:hover, .amigo-card:hover, .usuario-card:hover {
            background: #f8f9fa;
            transform: translateX(5px);
        }
        .usuario-info {
            display: flex;
            align-items: center;
            gap: 15px;
            flex: 1;
            flex-wrap: wrap;
        }
        .usuario-avatar-small {
            width: 50px; height: 50px; border-radius: 50%;
            object-fit: cover;
        }
        .usuario-nombre { font-weight: bold; color: #333; }
        .usuario-rol { font-size: 12px; color: #666; }
        .btn-amistad {
            background: #48bb78;
            color: white;
            border: none;
            padding: 8px 20px;
            border-radius: 20px;
            cursor: pointer;
            transition: all 0.3s;
        }
        .btn-amistad:hover { background: #38a169; transform: scale(1.05); }
        .btn-aceptar { background: #48bb78; }
        .btn-rechazar { background: #e53e3e; }
        .btn-rechazar:hover { background: #c53030; }
        .btn-editar { background: #ecc94b; color: #333; }
        .btn-eliminar { background: #e53e3e; }
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            backdrop-filter: blur(5px);
            z-index: 1000;
            overflow-y: auto;
            animation: fadeIn 0.3s ease;
        }
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        .modal-content {
            background: white;
            margin: 50px auto;
            padding: 30px;
            border-radius: 20px;
            max-width: 700px;
            width: 90%;
            animation: slideDown 0.3s ease;
        }
        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-50px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid #f0f0f0;
        }
        .modal-header h2 { color: #667eea; }
        .close {
            font-size: 32px;
            cursor: pointer;
            color: #999;
            transition: color 0.3s;
        }
        .close:hover { color: #333; }
        .form-group { margin-bottom: 20px; }
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #333;
        }
        .form-group input, .form-group select, .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 14px;
            font-family: inherit;
        }
        .form-group input:focus, .form-group select:focus, .form-group textarea:focus {
            outline: none;
            border-color: #667eea;
        }
        select[multiple] {
            background: white;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            padding: 10px;
            min-height: 120px;
        }
        select[multiple] option {
            padding: 8px 12px;
            border-bottom: 1px solid #f0f0f0;
            cursor: pointer;
        }
        select[multiple] option:checked {
            background: #667eea linear-gradient(0deg, #667eea 0%, #667eea 100%);
            color: white;
        }
        select[multiple] option:hover {
            background: #e8e8e8;
        }
        .btn-submit {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 12px 24px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            width: 100%;
            transition: all 0.3s;
        }
        .btn-submit:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(102,126,234,0.4); }
        .loading { text-align: center; padding: 40px; color: #667eea; }
        .empty-state { text-align: center; padding: 40px; color: #999; }
        .resultados-busqueda { max-height: 400px; overflow-y: auto; }
        .evento-card {
            background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
            border-left: 5px solid #667eea;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        .evento-titulo { color: #667eea; margin: 0 0 15px 0; font-size: 1.4rem; }
        .evento-detalles { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 12px; margin-bottom: 15px; }
        .evento-detail { display: flex; align-items: center; gap: 8px; }
        .evento-detail-icon { font-size: 20px; }
        .evento-detail-label { font-size: 12px; color: #999; }
        .evento-detail-value { font-weight: 500; }
        .evento-descripcion { background: #f5f5f5; padding: 12px; border-radius: 10px; margin-bottom: 15px; }
        .badge { padding: 4px 12px; border-radius: 20px; font-size: 12px; }
        .badge-canciones { background: #667eea20; color: #667eea; }
        .badge-invitados { background: #48bb7820; color: #38a169; }
        .calendario-grid {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 10px;
            margin-top: 20px;
        }
        .calendario-dia {
            background: #f5f5f5;
            border-radius: 10px;
            padding: 15px 10px;
            text-align: center;
            min-height: 100px;
            position: relative;
            cursor: pointer;
            transition: all 0.3s;
        }
        .calendario-dia:hover { transform: scale(1.02); box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        .calendario-dia.otro-mes { opacity: 0.3; }
        .calendario-dia.hoy { background: #667eea20; border: 2px solid #667eea; }
        .dia-numero { font-size: 18px; font-weight: bold; margin-bottom: 8px; }
        .evento-marcador {
            background: #667eea;
            color: white;
            border-radius: 15px;
            padding: 4px 8px;
            font-size: 11px;
            margin-top: 5px;
            display: inline-block;
        }
        .mes-navegacion {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        .mes-actual { font-size: 24px; font-weight: bold; color: #667eea; }
        .nav-mes-btn {
            background: #667eea;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 8px;
            cursor: pointer;
        }
        @media (max-width: 768px) {
            .navbar { flex-direction: column; }
            .user-info { width: 100%; justify-content: space-between; }
            .cards-grid { grid-template-columns: 1fr; }
            .amigos-header { flex-direction: column; align-items: stretch; }
            .buscar-input { flex-direction: column; }
            .buscar-input input { width: 100%; }
            .calendario-grid { gap: 5px; }
            .calendario-dia { padding: 8px 4px; min-height: 70px; font-size: 12px; }
        }
    </style>
</head>
<body>
    <div class="navbar">
        <h2>🎵 Grupo de Alabanza</h2>
        <div class="user-info">
            <div class="user-details">
                <div class="user-name"><?= htmlspecialchars($username) ?></div>
                <div class="user-role"><?= htmlspecialchars($role) ?></div>
            </div>
            <img src="<?= $fotoPerfil ?: 'https://ui-avatars.com/api/?name=' . urlencode($username) . '&background=667eea&color=fff&size=45' ?>" 
                 class="user-avatar" alt="Avatar" onclick="miPerfil()">
            <button onclick="cerrarSesion()" class="logout-btn">Cerrar Sesión</button>
        </div>
    </div>

    <div class="container">
        <div class="welcome-card">
            <h1>🙏 ¡Bienvenido, <?= htmlspecialchars($username) ?>!</h1>
            <p>Dios te bendiga. Aquí puedes gestionar todas las actividades del grupo de alabanza.</p>
        </div>

        <div class="cards-grid" id="cardsGrid"></div>

        <div class="amigos-section">
            <div class="amigos-header">
                <h2>👥 Mis Amigos en la Alabanza</h2>
                <div class="buscar-input">
                    <input type="text" id="buscarUsuario" placeholder="Buscar por nombre..." onkeypress="if(event.key==='Enter') buscarUsuarios()">
                    <button onclick="buscarUsuarios()">🔍 Buscar</button>
                    <button class="btn-notificaciones" onclick="verSolicitudes()" style="position: relative;">
                        🔔 Amigos
                        <span id="notificacionCount" class="notificacion-badge" style="display: none;">0</span>
                    </button>
                    <button class="btn-notificaciones" onclick="verInvitacionesEventos()" style="position: relative; background: #48bb78;">
                        📅 Eventos
                        <span id="notificacionEventosCount" class="notificacion-badge" style="display: none;">0</span>
                    </button>
                </div>
            </div>
            <div class="tabs">
                <button class="tab active" onclick="cargarMisAmigos()">👥 Mis Amigos</button>
                <button class="tab" onclick="cargarSolicitudesPendientes()">⏳ Solicitudes Amistad</button>
                <button class="tab" onclick="verInvitacionesEventos()">📨 Invitaciones Eventos</button>
                <button class="tab" onclick="verEventos()">📅 Mis Eventos</button>
                <button class="tab" onclick="verCalendario()">📆 Calendario</button>
            </div>

            <div id="amigosContent">
                <div class="loading">Cargando...</div>
            </div>
        </div>
    </div>

    <div id="modal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 id="modalTitle"></h2>
                <span class="close" onclick="cerrarModal()">&times;</span>
            </div>
            <div id="modalBody"></div>
        </div>
    </div>

    <div id="modalBusqueda" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>🔍 Buscar Usuarios</h2>
                <span class="close" onclick="cerrarModalBusqueda()">&times;</span>
            </div>
            <div id="resultadosBusqueda" class="resultados-busqueda"></div>
        </div>
    </div>

    <script>
        const username = "<?= $username ?>";
        const role = "<?= $role ?>";
        let notificacionInterval;
        let notificacionEventosInterval;
        let cancionesDisponibles = [];
        let eventosGlobal = [];

        function escapeHtml(text) {
            if (!text) return '';
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        function cerrarSesion() { window.location.href = 'logout.php'; }
        function cerrarModal() { document.getElementById('modal').style.display = 'none'; }
        function cerrarModalBusqueda() { document.getElementById('modalBusqueda').style.display = 'none'; }
        
        function mostrarModal(titulo, contenido) {
            document.getElementById('modalTitle').innerHTML = titulo;
            document.getElementById('modalBody').innerHTML = contenido;
            document.getElementById('modal').style.display = 'block';
        }

        function copiarAlPortapapeles(texto) {
            navigator.clipboard.writeText(texto).then(() => {
                alert('✅ Enlace copiado al portapapeles');
                cerrarModal();
            }).catch(() => {
                alert('❌ No se pudo copiar el enlace');
            });
        }

        const cardsConfig = {
            'Administrador': [
                { icon: '👥', title: 'Agregar Usuarios', desc: 'Registrar nuevos miembros', action: 'agregarUsuario' },
                { icon: '📅', title: 'Crear Evento', desc: 'Programar actividades', action: 'agregarEvento' },
                { icon: '🎵', title: 'Canciones', desc: 'Gestionar repertorio', action: 'gestionarCanciones' },
                { icon: '👤', title: 'Mi Perfil', desc: 'Editar información personal', action: 'miPerfil' }
            ],
            'default': [
                { icon: '🎵', title: 'Ver Canciones', desc: 'Explorar repertorio', action: 'verCanciones' },
                { icon: '📅', title: 'Ver Eventos', desc: 'Próximas actividades', action: 'verEventos' },
                { icon: '📆', title: 'Calendario', desc: 'Ver eventos por fecha', action: 'verCalendario' },
                { icon: '👤', title: 'Mi Perfil', desc: 'Editar información', action: 'miPerfil' }
            ]
        };

        function cargarCards() {
            const cards = cardsConfig[role] || cardsConfig.default;
            const grid = document.getElementById('cardsGrid');
            grid.innerHTML = cards.map(card => `
                <div class="card" onclick="${card.action}()">
                    <div class="card-icon">${card.icon}</div>
                    <h3>${card.title}</h3>
                    <p>${card.desc}</p>
                </div>
            `).join('');
        }

        // ============ USUARIOS ============
        async function agregarUsuario() {
            mostrarModal('👥 Agregar Usuario', `
                <form id="formUsuario">
                    <div class="form-group"><label>👤 Nombre</label><input type="text" id="nombre" required></div>
                    <div class="form-group"><label>🔒 Contraseña</label><input type="password" id="clave" required></div>
                    <div class="form-group">
                        <label>🎭 Rol</label>
                        <select id="rol"><option>Miembro</option><option>Administrador</option></select>
                    </div>
                    <button type="submit" class="btn-submit">✅ Crear</button>
                </form>
            `);
            document.getElementById('formUsuario').onsubmit = async (e) => {
                e.preventDefault();
                const res = await fetch('actions.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        action: 'addUser',
                        data: {
                            nombre: document.getElementById('nombre').value,
                            clave: document.getElementById('clave').value,
                            rol: document.getElementById('rol').value
                        }
                    })
                });
                const result = await res.json();
                alert(result.message);
                if (result.success) cerrarModal();
            };
        }

        // ============ CALENDARIO ============
        let fechaActual = new Date();

        async function verCalendario() {
            mostrarModal('📆 Calendario de Eventos', '<div class="loading">Cargando calendario...</div>');
            await cargarEventosCalendario();
        }

        async function cargarEventosCalendario() {
            try {
                const res = await fetch('actions.php?action=getEventosConDetalles');
                eventosGlobal = await res.json();
                mostrarCalendario();
            } catch (error) {
                document.getElementById('modalBody').innerHTML = `<div class="empty-state">❌ Error: ${error.message}</div>`;
            }
        }

        function mostrarCalendario() {
            const year = fechaActual.getFullYear();
            const month = fechaActual.getMonth();
            
            const primerDiaMes = new Date(year, month, 1);
            const ultimoDiaMes = new Date(year, month + 1, 0);
            const diasEnMes = ultimoDiaMes.getDate();
            const diaInicioSemana = primerDiaMes.getDay();
            
            const diasAnteriores = diaInicioSemana === 0 ? 6 : diaInicioSemana - 1;
            
            const meses = ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];
            const diasSemana = ['Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb', 'Dom'];
            
            let html = `
                <div class="mes-navegacion">
                    <button class="nav-mes-btn" onclick="cambiarMes(-1)">◀ Anterior</button>
                    <span class="mes-actual">${meses[month]} ${year}</span>
                    <button class="nav-mes-btn" onclick="cambiarMes(1)">Siguiente ▶</button>
                </div>
                <div style="display: grid; grid-template-columns: repeat(7, 1fr); gap: 5px; margin-bottom: 10px;">
                    ${diasSemana.map(d => `<div style="text-align: center; font-weight: bold; color: #667eea;">${d}</div>`).join('')}
                </div>
                <div class="calendario-grid">
            `;
            
            for (let i = 0; i < diasAnteriores; i++) {
                const fechaAnterior = new Date(year, month, -diasAnteriores + i + 1);
                html += `<div class="calendario-dia otro-mes"><div class="dia-numero">${fechaAnterior.getDate()}</div></div>`;
            }
            
            for (let d = 1; d <= diasEnMes; d++) {
                const fechaEvento = `${year}-${String(month+1).padStart(2,'0')}-${String(d).padStart(2,'0')}`;
                const eventosDia = eventosGlobal.filter(e => e.fecha === fechaEvento);
                const esHoy = new Date().toDateString() === new Date(year, month, d).toDateString();
                
                html += `<div class="calendario-dia ${esHoy ? 'hoy' : ''}" onclick="verEventosDia('${fechaEvento}')">
                    <div class="dia-numero">${d}</div>
                    ${eventosDia.length > 0 ? `<div class="evento-marcador">${eventosDia.length} evento${eventosDia.length > 1 ? 's' : ''}</div>` : ''}
                </div>`;
            }
            
            const diasRestantes = 42 - (diasAnteriores + diasEnMes);
            for (let i = 1; i <= diasRestantes; i++) {
                html += `<div class="calendario-dia otro-mes"><div class="dia-numero">${i}</div></div>`;
            }
            
            html += `</div>`;
            document.getElementById('modalBody').innerHTML = html;
        }

        function cambiarMes(delta) {
            fechaActual.setMonth(fechaActual.getMonth() + delta);
            mostrarCalendario();
        }

        async function verEventosDia(fecha) {
            const eventosDia = eventosGlobal.filter(e => e.fecha === fecha);
            const fechaObj = new Date(fecha);
            const fechaFormateada = fechaObj.toLocaleDateString('es-ES', { year:'numeric', month:'long', day:'numeric' });
            
            if (eventosDia.length === 0) {
                mostrarModal(`📅 Eventos del ${fechaFormateada}`, `<div class="empty-state">No hay eventos programados para esta fecha</div>`);
                return;
            }
            
            let html = `<div style="max-height:400px; overflow-y:auto;">`;
            for (const e of eventosDia) {
                const horaFormateada = e.hora ? e.hora.substring(0,5) : '00:00';
                html += `
                    <div class="evento-card" style="margin-bottom:10px;">
                        <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px;">
                            <h3 style="color:#667eea; margin:0;">🎯 ${escapeHtml(e.nombre)}</h3>
                            <div>
                                <button class="btn-amistad btn-editar" style="background:#ecc94b; color:#333;" onclick="editarEvento(${e.id})">✏️ Editar</button>
                                <button class="btn-amistad btn-eliminar" onclick="eliminarEvento(${e.id})">🗑️ Eliminar</button>
                            </div>
                        </div>
                        <div class="evento-detalles" style="margin-top:10px;">
                            <div class="evento-detail"><span>⏰</span><div><div class="evento-detail-label">Hora</div><div>${horaFormateada} hrs</div></div></div>
                            <div class="evento-detail"><span>📍</span><div><div class="evento-detail-label">Lugar</div><div>${escapeHtml(e.lugar || 'No especificado')}</div></div></div>
                        </div>
                        ${e.descripcion ? `<div class="evento-descripcion">📝 ${escapeHtml(e.descripcion)}</div>` : ''}
                        <button class="btn-amistad" style="background:#48bb78; margin-top:10px;" onclick="modoCanciones(${e.id})">🎵 Modo Alabanza</button>
                    </div>
                `;
            }
            html += `</div>`;
            mostrarModal(`📅 Eventos del ${fechaFormateada}`, html);
        }

        // ============ AMIGOS ============
        async function cargarMisAmigos() {
            const content = document.getElementById('amigosContent');
            content.innerHTML = '<div class="loading">Cargando amigos...</div>';
            try {
                const res = await fetch('actions.php?action=getMisAmigos');
                const amigos = await res.json();
                if (!amigos || amigos.length === 0) {
                    content.innerHTML = '<div class="empty-state">👋 Aún no tienes amigos. ¡Busca y agrega!</div>';
                    return;
                }
                let html = '';
                for (const a of amigos) {
                    const foto = a.imagen || `https://ui-avatars.com/api/?name=${encodeURIComponent(a.nombre)}&background=667eea&color=fff`;
                    html += `<div class="amigo-card"><div class="usuario-info"><img src="${foto}" class="usuario-avatar-small"><div><div class="usuario-nombre">${escapeHtml(a.nombre)}</div><div class="usuario-rol">${escapeHtml(a.rol)}</div></div></div></div>`;
                }
                content.innerHTML = html;
                document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
                document.querySelectorAll('.tab')[0]?.classList.add('active');
            } catch (error) {
                content.innerHTML = `<div class="empty-state">❌ Error: ${error.message}</div>`;
            }
        }

        async function cargarSolicitudesPendientes() {
            const content = document.getElementById('amigosContent');
            content.innerHTML = '<div class="loading">Cargando solicitudes...</div>';
            try {
                const res = await fetch('amigos_action.php?action=solicitudes_pendientes');
                const solicitudes = await res.json();
                if (!solicitudes || solicitudes.length === 0) {
                    content.innerHTML = '<div class="empty-state">📭 No hay solicitudes pendientes</div>';
                    return;
                }
                let html = '';
                for (const s of solicitudes) {
                    const foto = s.solicitante_foto || `https://ui-avatars.com/api/?name=${encodeURIComponent(s.solicitante_nombre)}&background=667eea&color=fff`;
                    html += `<div class="solicitud-card" id="solicitud-${s.id}"><div class="usuario-info"><img src="${foto}" class="usuario-avatar-small"><div><div class="usuario-nombre">${escapeHtml(s.solicitante_nombre)}</div><div class="usuario-rol">Quiere ser tu amigo</div></div></div><div><button class="btn-amistad btn-aceptar" onclick="responderSolicitud(${s.id},'aceptada')">✅ Aceptar</button><button class="btn-amistad btn-rechazar" onclick="responderSolicitud(${s.id},'rechazada')">❌ Rechazar</button></div></div>`;
                }
                content.innerHTML = html;
                await fetch('amigos_action.php?action=marcar_leidas', { method: 'POST' });
                actualizarNotificaciones();
                document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
                document.querySelectorAll('.tab')[1]?.classList.add('active');
            } catch (error) {
                content.innerHTML = `<div class="empty-state">❌ Error: ${error.message}</div>`;
            }
        }

        async function buscarUsuarios() {
            const busqueda = document.getElementById('buscarUsuario').value.trim();
            if (!busqueda) { alert('Ingresa un nombre'); return; }
            const res = await fetch(`amigos_action.php?action=buscar_usuarios&q=${encodeURIComponent(busqueda)}`);
            const usuarios = await res.json();
            const div = document.getElementById('resultadosBusqueda');
            if (!usuarios || usuarios.length === 0) { div.innerHTML = '<div class="empty-state">🔍 No encontrados</div>'; document.getElementById('modalBusqueda').style.display = 'block'; return; }
            let html = '';
            for (const u of usuarios) {
                let btn = '';
                if (u.ya_son_amigos) btn = '<button disabled style="background:#a0aec0;">✓ Amigos</button>';
                else if (u.solicitud_enviada) btn = '<button disabled style="background:#ecc94b;">⏳ Enviada</button>';
                else if (u.solicitud_recibida) btn = `<button onclick="aceptarSolicitudDirecta(${u.id})" style="background:#48bb78;">📨 Aceptar</button>`;
                else btn = `<button onclick="enviarSolicitud(${u.id})" style="background:#48bb78;">➕ Enviar</button>`;
                html += `<div class="usuario-card"><div class="usuario-info"><div><div class="usuario-nombre">${escapeHtml(u.nombre)}</div><div class="usuario-rol">${escapeHtml(u.rol)}</div></div></div>${btn}</div>`;
            }
            div.innerHTML = html;
            document.getElementById('modalBusqueda').style.display = 'block';
        }

        async function enviarSolicitud(id) {
            const fd = new FormData();
            fd.append('action', 'enviar_solicitud');
            fd.append('amigo_id', id);
            const res = await fetch('amigos_action.php', { method: 'POST', body: fd });
            const result = await res.json();
            alert(result.message);
            if (result.success) cerrarModalBusqueda();
        }

        async function responderSolicitud(id, resp) {
            const fd = new FormData();
            fd.append('action', 'responder_solicitud');
            fd.append('solicitud_id', id);
            fd.append('respuesta', resp);
            const res = await fetch('amigos_action.php', { method: 'POST', body: fd });
            const result = await res.json();
            alert(result.message);
            if (result.success) {
                document.getElementById(`solicitud-${id}`)?.remove();
                if (resp === 'aceptada') cargarMisAmigos();
                actualizarNotificaciones();
            }
        }

        async function aceptarSolicitudDirecta(id) {
            const res = await fetch('amigos_action.php?action=solicitudes_pendientes');
            const solicitudes = await res.json();
            const s = solicitudes.find(s => s.usuario_id == id);
            if (s) responderSolicitud(s.id, 'aceptada');
        }

        async function actualizarNotificaciones() {
            const res = await fetch('amigos_action.php?action=notificaciones_no_leidas');
            const data = await res.json();
            const badge = document.getElementById('notificacionCount');
            if (data.total > 0) { badge.textContent = data.total; badge.style.display = 'inline-block'; }
            else { badge.style.display = 'none'; }
        }

        function verSolicitudes() { cargarSolicitudesPendientes(); }

        // ============ NOTIFICACIONES EVENTOS ============
        async function actualizarNotificacionesEventos() {
            try {
                const res = await fetch('amigos_action.php?action=notificaciones_eventos');
                const data = await res.json();
                const badge = document.getElementById('notificacionEventosCount');
                if (badge) {
                    if (data.total > 0) { badge.textContent = data.total; badge.style.display = 'inline-block'; }
                    else { badge.style.display = 'none'; }
                }
            } catch (error) { console.error('Error:', error); }
        }

        async function verInvitacionesEventos() {
            const content = document.getElementById('amigosContent');
            content.innerHTML = '<div class="loading">Cargando invitaciones...</div>';
            try {
                const res = await fetch('amigos_action.php?action=mis_invitaciones');
                const invitaciones = await res.json();
                if (!invitaciones || invitaciones.length === 0) {
                    content.innerHTML = '<div class="empty-state">📭 No tienes invitaciones pendientes a eventos</div>';
                    await fetch('amigos_action.php?action=marcar_leidas_eventos', { method: 'POST' });
                    actualizarNotificacionesEventos();
                    return;
                }
                let html = '<div style="max-height:400px; overflow-y:auto;">';
                for (const inv of invitaciones) {
                    const fecha = new Date(inv.fecha);
                    const fechaFormateada = fecha.toLocaleDateString('es-ES');
                    const horaFormateada = inv.hora ? inv.hora.substring(0,5) : '00:00';
                    html += `<div class="solicitud-card" id="invitacion-${inv.id}"><div class="usuario-info"><div><div class="usuario-nombre">🎯 ${escapeHtml(inv.evento_nombre)}</div><div class="usuario-rol">📅 ${fechaFormateada} | ⏰ ${horaFormateada} | 📍 ${inv.lugar || 'Sin lugar'}<br>👤 Invitado por: ${escapeHtml(inv.creador_nombre)}</div></div></div><div><button class="btn-amistad btn-aceptar" onclick="responderInvitacionEvento(${inv.id}, 'confirmado')">✅ Confirmar</button><button class="btn-amistad btn-rechazar" onclick="responderInvitacionEvento(${inv.id}, 'rechazado')">❌ Rechazar</button></div></div>`;
                }
                html += '</div>';
                content.innerHTML = html;
                await fetch('amigos_action.php?action=marcar_leidas_eventos', { method: 'POST' });
                actualizarNotificacionesEventos();
                document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
                document.querySelectorAll('.tab')[2]?.classList.add('active');
            } catch (error) {
                content.innerHTML = `<div class="empty-state">❌ Error: ${error.message}</div>`;
            }
        }

        async function responderInvitacionEvento(id, respuesta) {
            const fd = new FormData();
            fd.append('action', 'responder_invitacion');
            fd.append('invitacion_id', id);
            fd.append('respuesta', respuesta);
            const res = await fetch('amigos_action.php', { method: 'POST', body: fd });
            const result = await res.json();
            alert(result.message);
            if (result.success) {
                document.getElementById(`invitacion-${id}`)?.remove();
                actualizarNotificacionesEventos();
                const restantes = document.querySelectorAll('#amigosContent .solicitud-card').length;
                if (restantes === 0) verInvitacionesEventos();
            }
        }

        // ============ EVENTOS ============
        async function agregarEvento() {
            try {
                const [amigosRes, cancionesRes] = await Promise.all([
                    fetch('actions.php?action=getMisAmigos'),
                    fetch('actions.php?action=getSongs')
                ]);
                const amigos = await amigosRes.json();
                const canciones = await cancionesRes.json();
                cancionesDisponibles = canciones;

                let amigosHtml = '<div class="form-group"><label>👥 Invitar Amigos (puedes seleccionar múltiples)</label><select id="invitadosSelect" multiple class="form-control">';
                if (amigos && amigos.length > 0) {
                    amigos.forEach(amigo => {
                        amigosHtml += `<option value="${amigo.id}">👤 ${escapeHtml(amigo.nombre)} (${escapeHtml(amigo.rol)})</option>`;
                    });
                } else {
                    amigosHtml += '<option disabled>No tienes amigos aún. Agrega amigos primero.</option>';
                }
                amigosHtml += '</select><small style="color:#666;">Mantén presionada Ctrl (Windows) o Cmd (Mac) para seleccionar múltiples amigos</small></div>';

                let cancionesHtml = '<div class="form-group"><label>🎵 Seleccionar Canciones (puedes seleccionar múltiples)</label><select id="cancionesSelect" multiple class="form-control">';
                if (canciones && canciones.length > 0) {
                    canciones.forEach(cancion => {
                        cancionesHtml += `<option value="${cancion.id}">🎵 ${escapeHtml(cancion.titulo)} - ${escapeHtml(cancion.artista || 'Tradicional')} (${escapeHtml(cancion.tono || 'G')})</option>`;
                    });
                } else {
                    cancionesHtml += '<option disabled>No hay canciones registradas. Agrega canciones primero.</option>';
                }
                cancionesHtml += '</select><small style="color:#666;">Mantén presionada Ctrl/Cmd para seleccionar múltiples canciones. Luego usa "Ordenar Setlist" para organizarlas.</small>';
                cancionesHtml += '<button type="button" class="btn-submit" onclick="ordenarCancionesDesdeSelect()" style="margin-top:10px; background:#48bb78;">🎼 Ordenar Setlist</button></div>';

                mostrarModal('📅 Crear Evento Colaborativo', `
                    <form id="formEventoCompleto">
                        <div class="form-group"><label>🎯 Nombre *</label><input type="text" id="nombre" required></div>
                        <div class="form-group"><label>📆 Fecha *</label><input type="date" id="fecha" required></div>
                        <div class="form-group"><label>⏰ Hora *</label><input type="time" id="hora" required></div>
                        <div class="form-group"><label>📍 Lugar</label><input type="text" id="lugar"></div>
                        <div class="form-group"><label>📝 Descripción</label><textarea id="descripcion" rows="3"></textarea></div>
                        ${amigosHtml}
                        ${cancionesHtml}
                        <button type="submit" class="btn-submit">✅ Crear Evento</button>
                    </form>
                `);
                document.getElementById('formEventoCompleto').onsubmit = async (e) => {
                    e.preventDefault();
                    const invitadosSelect = document.getElementById('invitadosSelect');
                    const invitados = invitadosSelect ? Array.from(invitadosSelect.selectedOptions).map(opt => opt.value) : [];
                    const cancionesSelect = document.getElementById('cancionesSelect');
                    const cancionesIds = Array.from(cancionesSelect.selectedOptions).map(opt => opt.value);
                    if (cancionesIds.length === 0) { alert('Selecciona al menos una canción'); return; }
                    const fd = new FormData();
                    fd.append('action', 'addEventWithDetails');
                    fd.append('nombre', document.getElementById('nombre').value);
                    fd.append('fecha', document.getElementById('fecha').value);
                    fd.append('hora', document.getElementById('hora').value);
                    fd.append('lugar', document.getElementById('lugar').value);
                    fd.append('descripcion', document.getElementById('descripcion').value);
                    fd.append('invitados', JSON.stringify(invitados));
                    fd.append('canciones', JSON.stringify(cancionesIds));
                    const res = await fetch('actions.php', { method: 'POST', body: fd });
                    const result = await res.json();
                    alert(result.message);
                    if (result.success) { cerrarModal(); actualizarNotificacionesEventos(); }
                };
            } catch (error) { alert('Error: ' + error.message); }
        }

        // Variables para almacenar las canciones seleccionadas temporalmente
        let cancionesSeleccionadasTemp = [];

        function ordenarCancionesDesdeSelect() {
            const select = document.getElementById('cancionesSelect');
            if (!select) {
                alert('Primero selecciona las canciones que quieres ordenar');
                return;
            }
            
            const selectedOptions = Array.from(select.selectedOptions);
            if (selectedOptions.length === 0) { 
                alert('Selecciona al menos una canción (Ctrl+Click para múltiples)'); 
                return; 
            }
            
            cancionesSeleccionadasTemp = selectedOptions.map(opt => ({ 
                id: opt.value, 
                titulo: opt.text.replace('🎵 ', '').split(' - ')[0] 
            }));
            
            let itemsHtml = '';
            cancionesSeleccionadasTemp.forEach((cancion, idx) => {
                itemsHtml += `
                    <div class="orden-item" data-id="${cancion.id}" style="display: flex; gap: 10px; margin-bottom: 10px; padding: 12px; background: #f5f5f5; border-radius: 10px; align-items: center;">
                        <span style="font-weight: bold; width: 35px; color: #667eea;">${idx + 1}.</span>
                        <span style="flex: 1; font-weight: 500;">${escapeHtml(cancion.titulo)}</span>
                        <button type="button" class="btn-move-up" style="background: #667eea; border: none; padding: 6px 12px; border-radius: 6px; cursor: pointer; color: white;">▲</button>
                        <button type="button" class="btn-move-down" style="background: #667eea; border: none; padding: 6px 12px; border-radius: 6px; cursor: pointer; color: white;">▼</button>
                    </div>
                `;
            });
            
            const modalContent = `
                <div style="margin-bottom: 15px;">
                    <p>🎼 Usa los botones ▲▼ para ordenar el setlist:</p>
                </div>
                <div id="ordenContainer" style="max-height: 300px; overflow: auto; margin-bottom: 15px;">
                    ${itemsHtml}
                </div>
                <button id="btnGuardarOrden" class="btn-submit" style="background: #48bb78;">💾 Guardar Orden del Setlist</button>
            `;
            
            mostrarModal('🎼 Ordenar Setlist', modalContent);
            
            setTimeout(() => {
                document.querySelectorAll('.btn-move-up').forEach(btn => {
                    btn.onclick = function(e) {
                        e.preventDefault();
                        const item = this.parentElement;
                        const container = document.getElementById('ordenContainer');
                        if (!container) return;
                        const items = Array.from(container.children);
                        const index = items.indexOf(item);
                        if (index > 0) {
                            container.insertBefore(item, items[index - 1]);
                            const nuevosItems = Array.from(container.children);
                            nuevosItems.forEach((el, newIdx) => {
                                const span = el.querySelector('span:first-child');
                                if (span) span.textContent = `${newIdx + 1}.`;
                            });
                        }
                    };
                });
                
                document.querySelectorAll('.btn-move-down').forEach(btn => {
                    btn.onclick = function(e) {
                        e.preventDefault();
                        const item = this.parentElement;
                        const container = document.getElementById('ordenContainer');
                        if (!container) return;
                        const items = Array.from(container.children);
                        const index = items.indexOf(item);
                        if (index < items.length - 1) {
                            container.insertBefore(items[index + 1], item);
                            const nuevosItems = Array.from(container.children);
                            nuevosItems.forEach((el, newIdx) => {
                                const span = el.querySelector('span:first-child');
                                if (span) span.textContent = `${newIdx + 1}.`;
                            });
                        }
                    };
                });
                
                const btnGuardar = document.getElementById('btnGuardarOrden');
                if (btnGuardar) {
                    btnGuardar.onclick = function() {
                        const container = document.getElementById('ordenContainer');
                        if (!container) { alert('Error'); return; }
                        const ordenDivs = container.querySelectorAll('.orden-item');
                        if (ordenDivs.length === 0) { alert('No hay canciones'); return; }
                        const nuevoOrden = [];
                        ordenDivs.forEach(div => {
                            const id = div.getAttribute('data-id');
                            if (id) nuevoOrden.push(id);
                        });
                        const select = document.getElementById('cancionesSelect');
                        if (!select) { alert('Error'); return; }
                        const todasLasOpciones = Array.from(select.options);
                        const opcionesNoSeleccionadas = todasLasOpciones.filter(opt => !nuevoOrden.includes(opt.value));
                        select.innerHTML = '';
                        nuevoOrden.forEach(val => {
                            const opt = todasLasOpciones.find(o => o.value === val);
                            if (opt) select.appendChild(opt.cloneNode(true));
                        });
                        opcionesNoSeleccionadas.forEach(opt => select.appendChild(opt.cloneNode(true)));
                        for (let i = 0; i < select.options.length; i++) {
                            if (nuevoOrden.includes(select.options[i].value)) {
                                select.options[i].selected = true;
                            }
                        }
                        cerrarModal();
                        alert('✅ Orden del setlist guardado correctamente');
                    };
                }
            }, 100);
        }

        async function verEventos() {
            const content = document.getElementById('amigosContent');
            content.innerHTML = '<div class="loading">Cargando eventos...</div>';
            try {
                const res = await fetch('actions.php?action=getEventosConDetalles');
                const eventos = await res.json();
                if (!eventos || eventos.length === 0) {
                    content.innerHTML = '<div class="empty-state">🎉 No hay eventos programados</div>';
                    return;
                }
                let html = '<div style="max-height:500px; overflow-y:auto;">';
                for (const e of eventos) {
                    const fecha = new Date(e.fecha);
                    const fechaFormateada = fecha.toLocaleDateString('es-ES', { year:'numeric', month:'long', day:'numeric' });
                    const horaFormateada = e.hora ? e.hora.substring(0,5) : '00:00';
                    html += `<div class="evento-card"><div style="display:flex; justify-content:space-between; flex-wrap:wrap; gap:10px; margin-bottom:15px;"><h3 class="evento-titulo">🎯 ${escapeHtml(e.nombre)}</h3><div>${e.canciones?.length ? `<span class="badge badge-canciones">🎵 ${e.canciones.length} canciones</span>` : ''}${e.invitados?.length ? `<span class="badge badge-invitados">👥 ${e.invitados.length} invitados</span>` : ''}</div></div><div class="evento-detalles"><div class="evento-detail"><span>📅</span><div><div class="evento-detail-label">Fecha</div><div>${fechaFormateada}</div></div></div><div class="evento-detail"><span>⏰</span><div><div class="evento-detail-label">Hora</div><div>${horaFormateada} hrs</div></div></div>${e.lugar ? `<div class="evento-detail"><span>📍</span><div><div class="evento-detail-label">Lugar</div><div>${escapeHtml(e.lugar)}</div></div></div>` : ''}<div class="evento-detail"><span>👤</span><div><div class="evento-detail-label">Creador</div><div>${escapeHtml(e.creador_nombre)}</div></div></div></div>${e.descripcion ? `<div class="evento-descripcion">📝 ${escapeHtml(e.descripcion)}</div>` : ''}<div style="display:flex; gap:10px; flex-wrap:wrap;"><button class="btn-amistad" style="background:#667eea;" onclick="verEventoCompleto(${e.id})">📋 Ver Detalles</button>${e.canciones?.length ? `<button class="btn-amistad" style="background:#48bb78;" onclick="modoCanciones(${e.id})">🎵 Modo Alabanza</button>` : ''}<button class="btn-amistad btn-editar" onclick="editarEvento(${e.id})">✏️ Editar</button><button class="btn-amistad btn-eliminar" onclick="eliminarEvento(${e.id})">🗑️ Eliminar</button></div></div>`;
                }
                html += '</div>';
                content.innerHTML = html;
                document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
                document.querySelectorAll('.tab')[3]?.classList.add('active');
            } catch (error) {
                content.innerHTML = `<div class="empty-state">❌ Error: ${error.message}</div>`;
            }
        }

        async function editarEvento(id) {
            try {
                const [eventoRes, cancionesRes] = await Promise.all([
                    fetch(`actions.php?action=getEventoCompleto&id=${id}`),
                    fetch('actions.php?action=getSongs')
                ]);
                const evento = await eventoRes.json();
                const todasCanciones = await cancionesRes.json();
                if (!evento) { alert('Evento no encontrado'); return; }
                let cancionesHtml = '<div class="form-group"><label>🎵 Canciones del Setlist</label><select id="cancionesSelect" multiple class="form-control">';
                todasCanciones.forEach(cancion => {
                    const isSelected = evento.canciones?.some(c => c.id === cancion.id);
                    cancionesHtml += `<option value="${cancion.id}" ${isSelected ? 'selected' : ''}>🎵 ${escapeHtml(cancion.titulo)} - ${escapeHtml(cancion.artista || 'Tradicional')} (${escapeHtml(cancion.tono || 'G')})</option>`;
                });
                cancionesHtml += '</select><small style="color:#666;">Mantén presionada Ctrl/Cmd para seleccionar múltiples canciones</small></div>';
                mostrarModal('✏️ Editar Evento', `
                    <form id="formEditarEvento">
                        <div class="form-group"><label>🎯 Nombre *</label><input type="text" id="nombre" value="${escapeHtml(evento.nombre)}" required></div>
                        <div class="form-group"><label>📆 Fecha *</label><input type="date" id="fecha" value="${evento.fecha}" required></div>
                        <div class="form-group"><label>⏰ Hora *</label><input type="time" id="hora" value="${evento.hora}" required></div>
                        <div class="form-group"><label>📍 Lugar</label><input type="text" id="lugar" value="${escapeHtml(evento.lugar || '')}"></div>
                        <div class="form-group"><label>📝 Descripción</label><textarea id="descripcion" rows="3">${escapeHtml(evento.descripcion || '')}</textarea></div>
                        ${cancionesHtml}
                        <button type="submit" class="btn-submit">💾 Guardar Cambios</button>
                    </form>
                `);
                document.getElementById('formEditarEvento').onsubmit = async (e) => {
                    e.preventDefault();
                    const cancionesSelect = document.getElementById('cancionesSelect');
                    const cancionesIds = Array.from(cancionesSelect.selectedOptions).map(opt => opt.value);
                    const fd = new FormData();
                    fd.append('action', 'updateEvent');
                    fd.append('id', id);
                    fd.append('nombre', document.getElementById('nombre').value);
                    fd.append('fecha', document.getElementById('fecha').value);
                    fd.append('hora', document.getElementById('hora').value);
                    fd.append('lugar', document.getElementById('lugar').value);
                    fd.append('descripcion', document.getElementById('descripcion').value);
                    fd.append('canciones', JSON.stringify(cancionesIds));
                    const res = await fetch('actions.php', { method: 'POST', body: fd });
                    const result = await res.json();
                    alert(result.message);
                    if (result.success) { cerrarModal(); verEventos(); }
                };
            } catch (error) { alert('Error: ' + error.message); }
        }

        async function eliminarEvento(id) {
            if (confirm('¿Estás seguro de eliminar este evento? Esta acción no se puede deshacer.')) {
                const fd = new FormData();
                fd.append('action', 'deleteEvent');
                fd.append('id', id);
                const res = await fetch('actions.php', { method: 'POST', body: fd });
                const result = await res.json();
                alert(result.message);
                if (result.success) { verEventos(); verCalendario(); }
            }
        }

        async function verEventoCompleto(id) {
            const res = await fetch(`actions.php?action=getEventoCompleto&id=${id}`);
            const evento = await res.json();
            if (!evento) { alert('Evento no encontrado'); return; }
            const fecha = new Date(evento.fecha);
            const fechaFormateada = fecha.toLocaleDateString('es-ES', { year:'numeric', month:'long', day:'numeric' });
            const horaFormateada = evento.hora ? evento.hora.substring(0,5) : '00:00';
            
            let invitadosHtml = '<div style="max-height:200px; overflow:auto;">';
            if (evento.invitados?.length) {
                evento.invitados.forEach(i => {
                    const estadoIcon = i.estado === 'confirmado' ? '✅' : (i.estado === 'rechazado' ? '❌' : '⏳');
                    invitadosHtml += `<div style="padding:8px; border-bottom:1px solid #eee;">👤 ${escapeHtml(i.nombre)} <span style="color:${i.estado === 'confirmado' ? 'green' : 'orange'}">${estadoIcon} ${i.estado}</span></div>`;
                });
            } else { invitadosHtml += '<div style="padding:10px; color:#999;">No hay invitados</div>'; }
            invitadosHtml += '</div>';
            
            let cancionesHtml = '<div style="max-height:300px; overflow:auto;">';
            if (evento.canciones?.length) {
                evento.canciones.forEach((c, idx) => {
                    cancionesHtml += `<div style="background:#f5f5f5; padding:12px; margin-bottom:10px; border-radius:10px;"><div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px;"><div><strong>${idx+1}. ${escapeHtml(c.titulo)}</strong><br><small>🎤 ${escapeHtml(c.artista || 'Tradicional')} | 🎼 ${escapeHtml(c.tono || 'G')}</small></div><button class="btn-amistad" style="background:#667eea; padding:5px 12px;" onclick="verLetraCompleta(${c.id})">📖 Ver Letra</button></div></div>`;
                });
            } else { cancionesHtml += '<div style="padding:10px; color:#999;">No hay canciones asignadas</div>'; }
            cancionesHtml += '</div>';
            
            mostrarModal(`📋 ${escapeHtml(evento.nombre)}`, `
                <div><h3>${escapeHtml(evento.nombre)}</h3><div style="margin:15px 0;"><div>📅 ${fechaFormateada}</div><div>⏰ ${horaFormateada} hrs</div><div>📍 ${escapeHtml(evento.lugar || 'No especificado')}</div><div>👤 Creador: ${escapeHtml(evento.creador_nombre)}</div></div>${evento.descripcion ? `<div>📝 ${escapeHtml(evento.descripcion)}</div>` : ''}</div>
                <div style="margin:15px 0;"><h4>👥 Invitados (${evento.invitados?.length || 0})</h4>${invitadosHtml}</div>
                <div style="margin:15px 0;"><h4>🎵 Setlist (${evento.canciones?.length || 0})</h4>${cancionesHtml}</div>
                <div style="display:flex; gap:10px;"><button class="btn-submit" onclick="modoCanciones(${evento.id})">🎤 Modo Alabanza</button><button class="btn-submit" onclick="editarEvento(${evento.id})" style="background:#ecc94b;">✏️ Editar</button><button class="btn-submit" onclick="eliminarEvento(${evento.id})" style="background:#e53e3e;">🗑️ Eliminar</button></div>
            `);
        }

        function modoCanciones(id) { window.open(`evento_pantalla_completa.php?id=${id}`, '_blank'); }

        async function verLetraCompleta(id) {
            const res = await fetch(`actions.php?action=getSong&id=${id}`);
            const c = await res.json();
            mostrarModal(`📖 ${c.titulo}`, `<div style="background:#f5f5f5; padding:20px; border-radius:10px; white-space:pre-wrap; max-height:400px; overflow-y:auto;">${c.letra || 'Sin letra registrada'}</div>`);
        }

        // ============ CANCIONES ============
        async function gestionarCanciones() {
            mostrarModal('🎵 Gestionar Canciones', '<div class="loading">Cargando...</div>');
            try {
                const res = await fetch('actions.php?action=getSongs');
                const canciones = await res.json();
                if (!canciones || canciones.length === 0) {
                    document.getElementById('modalBody').innerHTML = `<div class="empty-state">No hay canciones</div><button class="btn-submit" onclick="agregarCancion()">➕ Agregar</button>`;
                    return;
                }
                let html = `<button class="btn-submit" onclick="agregarCancion()" style="margin-bottom:20px">➕ Agregar Canción</button><div style="max-height:500px; overflow:auto;">`;
                for (const c of canciones) {
                    html += `
                        <div style="border:1px solid #e0e0e0; border-radius:15px; padding:15px; margin-bottom:10px;">
                            <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px;">
                                <div>
                                    <h3 style="color:#667eea; margin:0;">🎵 ${escapeHtml(c.titulo)}</h3>
                                    <div style="margin-top:5px;">🎤 ${escapeHtml(c.artista || 'Desconocido')} | 🎼 ${escapeHtml(c.tono || 'Sin tono')}</div>
                                </div>
                                <div style="display:flex; gap:8px;">
                                    <button class="btn-amistad" style="background:#667eea; padding:8px 15px;" onclick="verLetra(${c.id})">📖 Ver</button>
                                    <button class="btn-amistad btn-editar" style="background:#ecc94b; color:#333; padding:8px 15px;" onclick="editarCancion(${c.id})">✏️ Editar</button>
                                    <button class="btn-amistad btn-eliminar" style="background:#e53e3e; padding:8px 15px;" onclick="eliminarCancion(${c.id})">🗑️ Eliminar</button>
                                </div>
                            </div>
                        </div>
                    `;
                }
                html += '</div>';
                document.getElementById('modalBody').innerHTML = html;
            } catch (error) {
                document.getElementById('modalBody').innerHTML = `<div class="empty-state">❌ Error: ${error.message}</div>`;
            }
        }

        async function verCanciones() {
            mostrarModal('🎵 Canciones Disponibles', '<div class="loading">Cargando...</div>');
            try {
                const res = await fetch('actions.php?action=getSongs');
                const canciones = await res.json();
                if (!canciones || canciones.length === 0) {
                    document.getElementById('modalBody').innerHTML = '<div class="empty-state">No hay canciones</div>';
                    return;
                }
                let html = '<div style="max-height:500px; overflow:auto;">';
                for (const c of canciones) {
                    html += `<div style="border:1px solid #e0e0e0; border-radius:15px; padding:15px; margin-bottom:10px;"><h3 style="color:#667eea;">🎵 ${escapeHtml(c.titulo)}</h3><div>🎤 ${escapeHtml(c.artista || 'Desconocido')} | 🎼 ${escapeHtml(c.tono || 'Sin tono')}</div><button class="btn-amistad" style="background:#667eea; margin-top:10px;" onclick="verLetra(${c.id})">📖 Ver Letra</button></div>`;
                }
                html += '</div>';
                document.getElementById('modalBody').innerHTML = html;
            } catch (error) {
                document.getElementById('modalBody').innerHTML = `<div class="empty-state">❌ Error: ${error.message}</div>`;
            }
        }

        function agregarCancion() {
            mostrarModal('➕ Agregar Canción', `
                <form id="formCancion">
                    <div class="form-group"><label>🎵 Título</label><input type="text" id="titulo" required></div>
                    <div class="form-group"><label>🎤 Artista</label><input type="text" id="artista"></div>
                    <div class="form-group"><label>🎼 Tono</label><input type="text" id="tono"></div>
                    <div class="form-group"><label>📝 Letra</label><textarea id="letra" rows="8"></textarea></div>
                    <button type="submit" class="btn-submit">💾 Guardar</button>
                </form>
            `);
            document.getElementById('formCancion').onsubmit = async (e) => {
                e.preventDefault();
                const res = await fetch('actions.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        action: 'addSong',
                        data: {
                            titulo: document.getElementById('titulo').value,
                            artista: document.getElementById('artista').value,
                            tono: document.getElementById('tono').value,
                            letra: document.getElementById('letra').value
                        }
                    })
                });
                const result = await res.json();
                alert(result.message);
                if (result.success) { cerrarModal(); gestionarCanciones(); }
            };
        }

        async function verLetra(id) {
            const res = await fetch(`actions.php?action=getSong&id=${id}`);
            const c = await res.json();
            mostrarModal(`📖 ${c.titulo}`, `<div style="background:#f5f5f5; padding:20px; border-radius:10px; white-space:pre-wrap; max-height:400px; overflow-y:auto;">${c.letra || 'Sin letra registrada'}</div>`);
        }

        async function editarCancion(id) {
            const res = await fetch(`actions.php?action=getSong&id=${id}`);
            const c = await res.json();
            mostrarModal(`✏️ Editar Canción`, `
                <form id="formEditarCancion">
                    <div class="form-group"><label>🎵 Título</label><input type="text" id="titulo" value="${escapeHtml(c.titulo)}" required></div>
                    <div class="form-group"><label>🎤 Artista</label><input type="text" id="artista" value="${escapeHtml(c.artista || '')}"></div>
                    <div class="form-group"><label>🎼 Tono</label><input type="text" id="tono" value="${escapeHtml(c.tono || '')}"></div>
                    <div class="form-group"><label>📝 Letra</label><textarea id="letra" rows="10">${escapeHtml(c.letra || '')}</textarea></div>
                    <button type="submit" class="btn-submit">💾 Guardar Cambios</button>
                </form>
            `);
            document.getElementById('formEditarCancion').onsubmit = async (e) => {
                e.preventDefault();
                const res = await fetch('actions.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        action: 'updateSong',
                        data: {
                            id: id,
                            titulo: document.getElementById('titulo').value,
                            artista: document.getElementById('artista').value,
                            tono: document.getElementById('tono').value,
                            letra: document.getElementById('letra').value
                        }
                    })
                });
                const result = await res.json();
                alert(result.message);
                if (result.success) { cerrarModal(); gestionarCanciones(); }
            };
        }

        async function eliminarCancion(id) {
            if (confirm('¿Estás seguro de eliminar esta canción? Esta acción no se puede deshacer.')) {
                const res = await fetch('actions.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ action: 'deleteSong', data: { id } })
                });
                const result = await res.json();
                alert(result.message);
                if (result.success) gestionarCanciones();
            }
        }

        // ============ PERFIL ============
        async function miPerfil() {
            mostrarModal('👤 Mi Perfil', '<div class="loading">Cargando...</div>');
            const res = await fetch(`actions.php?action=getProfile&username=${encodeURIComponent(username)}`);
            const perfil = await res.json();
            document.getElementById('modalBody').innerHTML = `
                <div style="text-align:center;"><img src="${perfil.imagen || 'https://ui-avatars.com/api/?name=' + encodeURIComponent(username) + '&background=667eea&color=fff&size=120'}" style="width:120px; height:120px; border-radius:50%; margin-bottom:15px;"></div>
                <form id="formPerfil">
                    <div class="form-group"><label>📧 Email</label><input type="email" id="email" value="${perfil.email || ''}"></div>
                    <div class="form-group"><label>📱 Teléfono</label><input type="text" id="telefono" value="${perfil.telefono || ''}"></div>
                    <div class="form-group"><label>ℹ️ Información</label><textarea id="informacion" rows="4">${perfil.informacion || ''}</textarea></div>
                    <button type="submit" class="btn-submit">💾 Actualizar</button>
                </form>
            `;
            document.getElementById('formPerfil').onsubmit = async (e) => {
                e.preventDefault();
                const res = await fetch('actions.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        action: 'updateProfile',
                        data: {
                            email: document.getElementById('email').value,
                            telefono: document.getElementById('telefono').value,
                            informacion: document.getElementById('informacion').value
                        },
                        username: username
                    })
                });
                const result = await res.json();
                alert(result.message);
                if (result.success) cerrarModal();
            };
        }

        // Inicializar
        function iniciarNotificaciones() {
            actualizarNotificaciones();
            notificacionInterval = setInterval(actualizarNotificaciones, 30000);
            actualizarNotificacionesEventos();
            notificacionEventosInterval = setInterval(actualizarNotificacionesEventos, 30000);
        }

        cargarCards();
        cargarMisAmigos();
        iniciarNotificaciones();

        window.addEventListener('beforeunload', () => {
            if (notificacionInterval) clearInterval(notificacionInterval);
            if (notificacionEventosInterval) clearInterval(notificacionEventosInterval);
        });
    </script>
</body>
</html>
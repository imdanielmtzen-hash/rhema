<?php
session_start();
if (!isset($_SESSION['username'])) {
    header('Location: index.html');
    exit();
}
require_once 'config.php';
$conn = Database::getConnection();

// Obtener todas las canciones
$stmt = $conn->query("SELECT * FROM canciones ORDER BY titulo");
$canciones = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestionar Canciones - Grupo de Alabanza</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', sans-serif; background: #f5f5f5; padding: 20px; }
        .container { max-width: 1200px; margin: 0 auto; background: white; border-radius: 15px; padding: 30px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h1 { color: #667eea; margin-bottom: 20px; }
        .btn { padding: 10px 20px; border: none; border-radius: 8px; cursor: pointer; font-size: 14px; margin: 5px; }
        .btn-primary { background: #667eea; color: white; }
        .btn-success { background: #48bb78; color: white; }
        .btn-warning { background: #ecc94b; color: #333; }
        .btn-danger { background: #e53e3e; color: white; }
        .btn-secondary { background: #a0aec0; color: white; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #e0e0e0; }
        th { background: #f5f5f5; }
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 1000;
        }
        .modal-content {
            background: white;
            margin: 50px auto;
            padding: 30px;
            border-radius: 15px;
            max-width: 600px;
            width: 90%;
        }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; font-weight: 500; }
        .form-group input, .form-group textarea {
            width: 100%;
            padding: 10px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
        }
        .form-group textarea { resize: vertical; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .volver { background: #667eea; color: white; padding: 10px 20px; text-decoration: none; border-radius: 8px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🎵 Gestionar Canciones</h1>
            <a href="dashboard.php" class="volver">← Volver al Dashboard</a>
        </div>
        
        <button class="btn btn-primary" onclick="mostrarAgregar()">➕ Agregar Canción</button>
        
        <table id="tablaCanciones">
            <thead>
                <tr><th>Título</th><th>Artista</th><th>Tono</th><th>Acciones</th></tr>
            </thead>
            <tbody>
                <?php foreach($canciones as $cancion): ?>
                <tr>
                    <td><strong><?= htmlspecialchars($cancion['titulo']) ?></strong></td>
                    <td><?= htmlspecialchars($cancion['artista'] ?? '-') ?></td>
                    <td><?= htmlspecialchars($cancion['tono'] ?? '-') ?></td>
                    <td>
                        <button class="btn btn-success" onclick="verLetra(<?= $cancion['id'] ?>)">📖 Ver</button>
                        <button class="btn btn-warning" onclick="editarCancion(<?= $cancion['id'] ?>)">✏️ Editar</button>
                        <button class="btn btn-danger" onclick="eliminarCancion(<?= $cancion['id'] ?>)">🗑️ Eliminar</button>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if(empty($canciones)): ?>
                <tr><td colspan="4" style="text-align:center">No hay canciones registradas</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    
    <div id="modal" class="modal">
        <div class="modal-content">
            <div id="modalContent"></div>
        </div>
    </div>
    
    <script>
        function cerrarModal() {
            document.getElementById('modal').style.display = 'none';
        }
        
        function mostrarModal(html) {
            document.getElementById('modalContent').innerHTML = html;
            document.getElementById('modal').style.display = 'block';
        }
        
        function mostrarAgregar() {
            mostrarModal(`
                <h2>➕ Agregar Canción</h2>
                <form id="formCancion">
                    <div class="form-group">
                        <label>Título *</label>
                        <input type="text" id="titulo" required>
                    </div>
                    <div class="form-group">
                        <label>Artista</label>
                        <input type="text" id="artista">
                    </div>
                    <div class="form-group">
                        <label>Tono</label>
                        <input type="text" id="tono" placeholder="Ej: G, C, Am">
                    </div>
                    <div class="form-group">
                        <label>Letra</label>
                        <textarea id="letra" rows="8" placeholder="Escribe la letra de la canción..."></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">💾 Guardar</button>
                    <button type="button" class="btn btn-secondary" onclick="cerrarModal()">Cancelar</button>
                </form>
            `);
            
            document.getElementById('formCancion').onsubmit = async (e) => {
                e.preventDefault();
                const formData = new FormData();
                formData.append('action', 'agregar');
                formData.append('titulo', document.getElementById('titulo').value);
                formData.append('artista', document.getElementById('artista').value);
                formData.append('tono', document.getElementById('tono').value);
                formData.append('letra', document.getElementById('letra').value);
                
                const response = await fetch('canciones_action.php', {
                    method: 'POST',
                    body: formData
                });
                const result = await response.json();
                alert(result.message);
                if (result.success) location.reload();
            };
        }
        
        async function verLetra(id) {
            const response = await fetch(`canciones_action.php?id=${id}`);
            const cancion = await response.json();
            
            mostrarModal(`
                <h2>📖 ${cancion.titulo}</h2>
                <p><strong>Artista:</strong> ${cancion.artista || 'Desconocido'}</p>
                <p><strong>Tono:</strong> ${cancion.tono || 'No especificado'}</p>
                <div style="background:#f5f5f5; padding:20px; border-radius:10px; margin:20px 0; white-space:pre-wrap; max-height:400px; overflow-y:auto;">
                    ${cancion.letra || 'Sin letra registrada'}
                </div>
                <button class="btn btn-secondary" onclick="cerrarModal()">Cerrar</button>
            `);
        }
        
        async function editarCancion(id) {
            const response = await fetch(`canciones_action.php?id=${id}`);
            const cancion = await response.json();
            
            mostrarModal(`
                <h2>✏️ Editar: ${cancion.titulo}</h2>
                <form id="formEditar">
                    <div class="form-group">
                        <label>Título *</label>
                        <input type="text" id="titulo" value="${cancion.titulo.replace(/"/g, '&quot;')}" required>
                    </div>
                    <div class="form-group">
                        <label>Artista</label>
                        <input type="text" id="artista" value="${cancion.artista || ''}">
                    </div>
                    <div class="form-group">
                        <label>Tono</label>
                        <input type="text" id="tono" value="${cancion.tono || ''}">
                    </div>
                    <div class="form-group">
                        <label>Letra</label>
                        <textarea id="letra" rows="8">${cancion.letra || ''}</textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">💾 Guardar Cambios</button>
                    <button type="button" class="btn btn-secondary" onclick="cerrarModal()">Cancelar</button>
                </form>
            `);
            
            document.getElementById('formEditar').onsubmit = async (e) => {
                e.preventDefault();
                const formData = new FormData();
                formData.append('action', 'editar');
                formData.append('id', id);
                formData.append('titulo', document.getElementById('titulo').value);
                formData.append('artista', document.getElementById('artista').value);
                formData.append('tono', document.getElementById('tono').value);
                formData.append('letra', document.getElementById('letra').value);
                
                const response = await fetch('canciones_action.php', {
                    method: 'POST',
                    body: formData
                });
                const result = await response.json();
                alert(result.message);
                if (result.success) location.reload();
            };
        }
        
        async function eliminarCancion(id) {
            if (confirm('¿Eliminar esta canción?')) {
                const formData = new FormData();
                formData.append('action', 'eliminar');
                formData.append('id', id);
                
                const response = await fetch('canciones_action.php', {
                    method: 'POST',
                    body: formData
                });
                const result = await response.json();
                alert(result.message);
                if (result.success) location.reload();
            }
        }
    </script>
</body>
</html>
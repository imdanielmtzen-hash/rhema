<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['username'])) {
    echo json_encode(['error' => 'No autorizado']);
    exit();
}

require_once 'config.php';
$conn = Database::getConnection();

$stmt = $conn->prepare("SELECT id FROM usuarios WHERE nombre = ?");
$stmt->execute([$_SESSION['username']]);
$usuario_actual_id = $stmt->fetchColumn();

$action = $_POST['action'] ?? $_GET['action'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    try {
        if ($action === 'buscar_usuarios') {
            $busqueda = $_GET['q'] ?? '';
            $stmt = $conn->prepare("
                SELECT id, nombre, rol, 
                    (SELECT COUNT(*) FROM solicitudes_amistad WHERE usuario_id = ? AND amigo_id = u.id AND estado = 'pendiente') as solicitud_enviada,
                    (SELECT COUNT(*) FROM solicitudes_amistad WHERE amigo_id = ? AND usuario_id = u.id AND estado = 'pendiente') as solicitud_recibida,
                    (SELECT COUNT(*) FROM amigos WHERE (usuario_id = ? AND amigo_id = u.id) OR (amigo_id = ? AND usuario_id = u.id)) as ya_son_amigos
                FROM usuarios u 
                WHERE u.nombre LIKE ? AND u.id != ?
                LIMIT 10
            ");
            $stmt->execute([$usuario_actual_id, $usuario_actual_id, $usuario_actual_id, $usuario_actual_id, "%$busqueda%", $usuario_actual_id]);
            echo json_encode($stmt->fetchAll());
            
        } elseif ($action === 'solicitudes_pendientes') {
            $stmt = $conn->prepare("
                SELECT s.*, u.nombre as solicitante_nombre, p.imagen as solicitante_foto
                FROM solicitudes_amistad s
                JOIN usuarios u ON s.usuario_id = u.id
                LEFT JOIN perfiles p ON u.id = p.usuario_id
                WHERE s.amigo_id = ? AND s.estado = 'pendiente'
                ORDER BY s.created_at DESC
            ");
            $stmt->execute([$usuario_actual_id]);
            echo json_encode($stmt->fetchAll());
            
        } elseif ($action === 'mis_amigos') {
            $stmt = $conn->prepare("
                SELECT DISTINCT u.id, u.nombre, u.rol, p.imagen
                FROM amigos a
                INNER JOIN usuarios u ON (a.amigo_id = u.id OR a.usuario_id = u.id)
                LEFT JOIN perfiles p ON u.id = p.usuario_id
                WHERE (a.usuario_id = ? OR a.amigo_id = ?) AND u.id != ?
                GROUP BY u.id
                ORDER BY u.nombre
            ");
            $stmt->execute([$usuario_actual_id, $usuario_actual_id, $usuario_actual_id]);
            echo json_encode($stmt->fetchAll());
            
        } elseif ($action === 'notificaciones_no_leidas') {
            $stmt = $conn->prepare("SELECT COUNT(*) as total FROM solicitudes_amistad WHERE amigo_id = ? AND estado = 'pendiente' AND leida = 0");
            $stmt->execute([$usuario_actual_id]);
            echo json_encode(['total' => $stmt->fetchColumn()]);
            
        } elseif ($action === 'notificaciones_eventos') {
            $stmt = $conn->prepare("SELECT COUNT(*) as total FROM evento_invitados WHERE usuario_id = ? AND estado = 'pendiente' AND leida = 0");
            $stmt->execute([$usuario_actual_id]);
            echo json_encode(['total' => $stmt->fetchColumn()]);
            
        } elseif ($action === 'mis_invitaciones') {
            $stmt = $conn->prepare("
                SELECT ei.*, e.nombre as evento_nombre, e.fecha, e.hora, e.lugar, u.nombre as creador_nombre
                FROM evento_invitados ei
                JOIN eventos e ON ei.evento_id = e.id
                JOIN usuarios u ON e.created_by = u.id
                WHERE ei.usuario_id = ? AND ei.estado = 'pendiente'
                ORDER BY e.fecha ASC
            ");
            $stmt->execute([$usuario_actual_id]);
            echo json_encode($stmt->fetchAll());
            
        } else {
            echo json_encode([]);
        }
    } catch (PDOException $e) {
        echo json_encode(['error' => $e->getMessage()]);
    }
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if ($action === 'enviar_solicitud') {
            $amigo_id = $_POST['amigo_id'] ?? 0;
            $stmt = $conn->prepare("SELECT COUNT(*) FROM solicitudes_amistad WHERE usuario_id = ? AND amigo_id = ?");
            $stmt->execute([$usuario_actual_id, $amigo_id]);
            if ($stmt->fetchColumn() > 0) {
                echo json_encode(['success' => false, 'message' => 'Ya enviaste una solicitud']);
                exit();
            }
            $stmt = $conn->prepare("INSERT INTO solicitudes_amistad (usuario_id, amigo_id, estado) VALUES (?, ?, 'pendiente')");
            $stmt->execute([$usuario_actual_id, $amigo_id]);
            echo json_encode(['success' => true, 'message' => 'Solicitud enviada']);
            
        } elseif ($action === 'responder_solicitud') {
            $solicitud_id = $_POST['solicitud_id'] ?? 0;
            $respuesta = $_POST['respuesta'] ?? '';
            
            $conn->beginTransaction();
            $stmt = $conn->prepare("UPDATE solicitudes_amistad SET estado = ? WHERE id = ? AND amigo_id = ?");
            $stmt->execute([$respuesta, $solicitud_id, $usuario_actual_id]);
            
            if ($respuesta === 'aceptada') {
                $stmt = $conn->prepare("SELECT usuario_id, amigo_id FROM solicitudes_amistad WHERE id = ?");
                $stmt->execute([$solicitud_id]);
                $solicitud = $stmt->fetch();
                $stmt = $conn->prepare("INSERT INTO amigos (usuario_id, amigo_id) VALUES (?, ?), (?, ?)");
                $stmt->execute([$solicitud['usuario_id'], $solicitud['amigo_id'], $solicitud['amigo_id'], $solicitud['usuario_id']]);
            }
            $conn->commit();
            echo json_encode(['success' => true, 'message' => $respuesta === 'aceptada' ? 'Amigo agregado' : 'Solicitud rechazada']);
            
        } elseif ($action === 'marcar_leidas') {
            $stmt = $conn->prepare("UPDATE solicitudes_amistad SET leida = 1 WHERE amigo_id = ? AND estado = 'pendiente'");
            $stmt->execute([$usuario_actual_id]);
            echo json_encode(['success' => true]);
            
        } elseif ($action === 'marcar_leidas_eventos') {
            $stmt = $conn->prepare("UPDATE evento_invitados SET leida = 1 WHERE usuario_id = ? AND estado = 'pendiente'");
            $stmt->execute([$usuario_actual_id]);
            echo json_encode(['success' => true]);
            
        } elseif ($action === 'responder_invitacion') {
            $invitacion_id = $_POST['invitacion_id'] ?? 0;
            $respuesta = $_POST['respuesta'] ?? '';
            $stmt = $conn->prepare("UPDATE evento_invitados SET estado = ? WHERE id = ? AND usuario_id = ?");
            $stmt->execute([$respuesta, $invitacion_id, $usuario_actual_id]);
            echo json_encode(['success' => true, 'message' => $respuesta === 'confirmado' ? 'Asistencia confirmada' : 'Asistencia rechazada']);
            
        } else {
            echo json_encode(['success' => false, 'message' => 'Acción no válida']);
        }
    } catch (PDOException $e) {
        if (isset($conn) && $conn->inTransaction()) $conn->rollBack();
        echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
    }
    exit();
}

echo json_encode(['error' => 'Método no permitido']);
?>
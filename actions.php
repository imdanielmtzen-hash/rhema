<?php
session_start();
header('Content-Type: application/json');
error_reporting(E_ALL);
ini_set('display_errors', 0);

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST');
header('Access-Control-Allow-Headers: Content-Type');

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'grupo_alabanza');

try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
} catch (PDOException $e) {
    echo json_encode(['error' => 'Error de conexión: ' . $e->getMessage()]);
    exit();
}

$usuario_actual_id = null;
if (isset($_SESSION['username'])) {
    $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE nombre = ?");
    $stmt->execute([$_SESSION['username']]);
    $usuario_actual_id = $stmt->fetchColumn();
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $action = $_GET['action'] ?? '';

    try {
        if ($action === 'getSongs') {
            $stmt = $pdo->query("SELECT * FROM canciones ORDER BY titulo");
            echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC) ?: []);

        } elseif ($action === 'getSong') {
            $id = $_GET['id'] ?? 0;
            $stmt = $pdo->prepare("SELECT * FROM canciones WHERE id = ?");
            $stmt->execute([$id]);
            echo json_encode($stmt->fetch(PDO::FETCH_ASSOC) ?: []);

        } elseif ($action === 'getEvents') {
            $stmt = $pdo->query("SELECT * FROM eventos ORDER BY fecha DESC");
            echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC) ?: []);

        } elseif ($action === 'getMisAmigos') {
            if (!$usuario_actual_id) {
                echo json_encode([]);
                exit();
            }
            $stmt = $pdo->prepare("
                SELECT DISTINCT u.id, u.nombre, u.rol, p.imagen
                FROM amigos a
                INNER JOIN usuarios u ON (a.amigo_id = u.id OR a.usuario_id = u.id)
                LEFT JOIN perfiles p ON u.id = p.usuario_id
                WHERE (a.usuario_id = ? OR a.amigo_id = ?) AND u.id != ?
                GROUP BY u.id
                ORDER BY u.nombre
            ");
            $stmt->execute([$usuario_actual_id, $usuario_actual_id, $usuario_actual_id]);
            echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC) ?: []);

        } elseif ($action === 'getProfile') {
            $username = $_GET['username'] ?? '';
            $stmt = $pdo->prepare("SELECT p.* FROM usuarios u LEFT JOIN perfiles p ON u.id = p.usuario_id WHERE u.nombre = ?");
            $stmt->execute([$username]);
            echo json_encode($stmt->fetch(PDO::FETCH_ASSOC) ?: []);

        } elseif ($action === 'getEventosConDetalles') {
            if (!$usuario_actual_id) {
                echo json_encode([]);
                exit();
            }
            $stmt = $pdo->prepare("
                SELECT DISTINCT e.*, u.nombre as creador_nombre,
                (SELECT COUNT(*) FROM evento_invitados WHERE evento_id = e.id AND estado = 'confirmado') as confirmados
                FROM eventos e
                LEFT JOIN usuarios u ON e.created_by = u.id
                LEFT JOIN evento_invitados ei ON e.id = ei.evento_id
                WHERE e.created_by = ? OR ei.usuario_id = ?
                ORDER BY e.fecha DESC, e.hora DESC
            ");
            $stmt->execute([$usuario_actual_id, $usuario_actual_id]);
            $eventos = $stmt->fetchAll(PDO::FETCH_ASSOC);

            foreach ($eventos as &$evento) {
                $stmt = $pdo->prepare("
                    SELECT u.id, u.nombre, u.rol, ei.estado, p.imagen
                    FROM evento_invitados ei
                    JOIN usuarios u ON ei.usuario_id = u.id
                    LEFT JOIN perfiles p ON u.id = p.usuario_id
                    WHERE ei.evento_id = ?
                ");
                $stmt->execute([$evento['id']]);
                $evento['invitados'] = $stmt->fetchAll(PDO::FETCH_ASSOC);

                $stmt = $pdo->prepare("
                    SELECT c.*, ec.orden
                    FROM evento_canciones ec
                    JOIN canciones c ON ec.cancion_id = c.id
                    WHERE ec.evento_id = ?
                    ORDER BY ec.orden
                ");
                $stmt->execute([$evento['id']]);
                $evento['canciones'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
            }
            echo json_encode($eventos);

        } elseif ($action === 'getEventoCompleto') {
            $evento_id = $_GET['id'] ?? 0;
            $stmt = $pdo->prepare("
                SELECT e.*, u.nombre as creador_nombre
                FROM eventos e
                JOIN usuarios u ON e.created_by = u.id
                WHERE e.id = ?
            ");
            $stmt->execute([$evento_id]);
            $evento = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($evento) {
                $stmt = $pdo->prepare("
                    SELECT u.id, u.nombre, u.rol, ei.estado, p.imagen
                    FROM evento_invitados ei
                    JOIN usuarios u ON ei.usuario_id = u.id
                    LEFT JOIN perfiles p ON u.id = p.usuario_id
                    WHERE ei.evento_id = ?
                ");
                $stmt->execute([$evento_id]);
                $evento['invitados'] = $stmt->fetchAll(PDO::FETCH_ASSOC);

                $stmt = $pdo->prepare("
                    SELECT c.*, ec.orden
                    FROM evento_canciones ec
                    JOIN canciones c ON ec.cancion_id = c.id
                    WHERE ec.evento_id = ?
                    ORDER BY ec.orden
                ");
                $stmt->execute([$evento_id]);
                $evento['canciones'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
            }
            echo json_encode($evento ?: []);

        } else {
            echo json_encode([]);
        }
    } catch (PDOException $e) {
        echo json_encode(['error' => $e->getMessage()]);
    }
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_SESSION['username'])) {
        echo json_encode(['success' => false, 'message' => 'No autorizado']);
        exit();
    }

    $contentType = $_SERVER['CONTENT_TYPE'] ?? '';
    if (strpos($contentType, 'application/json') !== false) {
        $input = json_decode(file_get_contents('php://input'), true);
        $action = $input['action'] ?? '';
        $data = $input['data'] ?? [];
    } else {
        $action = $_POST['action'] ?? '';
        $data = $_POST;
    }

    $username = $data['username'] ?? $_SESSION['username'];

    try {
        switch ($action) {
            case 'updateEvent':
                $stmt = $pdo->prepare("UPDATE eventos SET nombre = ?, fecha = ?, hora = ?, lugar = ?, descripcion = ? WHERE id = ? AND created_by = ?");
                $stmt->execute([
                    $data['nombre'],
                    $data['fecha'],
                    $data['hora'],
                    $data['lugar'] ?? '',
                    $data['descripcion'] ?? '',
                    $data['id'],
                    $usuario_actual_id
                ]);
                echo json_encode(['success' => true, 'message' => 'Evento actualizado']);
                break;

            case 'deleteEvent':
                // Eliminar primero las relaciones
                $pdo->prepare("DELETE FROM evento_invitados WHERE evento_id = ?")->execute([$data['id']]);
                $pdo->prepare("DELETE FROM evento_canciones WHERE evento_id = ?")->execute([$data['id']]);
                $stmt = $pdo->prepare("DELETE FROM eventos WHERE id = ? AND created_by = ?");
                $stmt->execute([$data['id'], $usuario_actual_id]);
                echo json_encode(['success' => true, 'message' => 'Evento eliminado']);
                break;

            case 'getEventoParaEditar':
                $stmt = $pdo->prepare("SELECT * FROM eventos WHERE id = ? AND created_by = ?");
                $stmt->execute([$data['id'], $usuario_actual_id]);
                echo json_encode($stmt->fetch(PDO::FETCH_ASSOC) ?: []);
                break;
            case 'addSong':
                $stmt = $pdo->prepare("INSERT INTO canciones (titulo, artista, tono, letra) VALUES (?, ?, ?, ?)");
                $stmt->execute([
                    $data['titulo'],
                    $data['artista'] ?? '',
                    $data['tono'] ?? '',
                    $data['letra'] ?? ''
                ]);
                echo json_encode(['success' => true, 'message' => 'Canción agregada']);
                break;
            case 'addUser':
                $stmt = $pdo->prepare("SELECT COUNT(*) FROM usuarios WHERE nombre = ?");
                $stmt->execute([$data['nombre']]);
                if ($stmt->fetchColumn() > 0) {
                    echo json_encode(['success' => false, 'message' => 'El usuario ya existe']);
                    break;
                }
                $hash = password_hash($data['clave'], PASSWORD_DEFAULT);
                $pdo->beginTransaction();
                $stmt = $pdo->prepare("INSERT INTO usuarios (nombre, clave, rol) VALUES (?, ?, ?)");
                $stmt->execute([$data['nombre'], $hash, $data['rol']]);
                $newUserId = $pdo->lastInsertId();
                $stmt = $pdo->prepare("INSERT INTO perfiles (usuario_id) VALUES (?)");
                $stmt->execute([$newUserId]);
                $pdo->commit();
                echo json_encode(['success' => true, 'message' => 'Usuario creado']);
                break;
            case 'updateSong':
                $stmt = $pdo->prepare("UPDATE canciones SET titulo = ?, artista = ?, tono = ?, letra = ? WHERE id = ?");
                $stmt->execute([
                    $data['titulo'],
                    $data['artista'] ?? '',
                    $data['tono'] ?? '',
                    $data['letra'] ?? '',
                    $data['id']
                ]);
                echo json_encode(['success' => true, 'message' => 'Canción actualizada']);
                break;

            case 'deleteSong':
                $stmt = $pdo->prepare("DELETE FROM canciones WHERE id = ?");
                $stmt->execute([$data['id']]);
                echo json_encode(['success' => true, 'message' => 'Canción eliminada']);
                break;

            case 'updateProfile':
                $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE nombre = ?");
                $stmt->execute([$username]);
                $userId = $stmt->fetchColumn();
                $stmt = $pdo->prepare("UPDATE perfiles SET email = ?, telefono = ?, informacion = ? WHERE usuario_id = ?");
                $stmt->execute([
                    $data['email'] ?? '',
                    $data['telefono'] ?? '',
                    $data['informacion'] ?? '',
                    $userId
                ]);
                echo json_encode(['success' => true, 'message' => 'Perfil actualizado']);
                break;

            case 'addEventWithDetails':
                $userId = $usuario_actual_id;
                $pdo->beginTransaction();

                $stmt = $pdo->prepare("INSERT INTO eventos (nombre, fecha, hora, lugar, descripcion, created_by) VALUES (?, ?, ?, ?, ?, ?)");
                $stmt->execute([
                    $data['nombre'],
                    $data['fecha'],
                    $data['hora'],
                    $data['lugar'] ?? '',
                    $data['descripcion'] ?? '',
                    $userId
                ]);

                $eventoId = $pdo->lastInsertId();

                $invitados = json_decode($data['invitados'] ?? '[]', true);
                if (is_array($invitados) && count($invitados) > 0) {
                    $stmt = $pdo->prepare("INSERT INTO evento_invitados (evento_id, usuario_id) VALUES (?, ?)");
                    foreach ($invitados as $invitadoId) {
                        $stmt->execute([$eventoId, $invitadoId]);
                    }
                }

                $canciones = json_decode($data['canciones'] ?? '[]', true);
                if (is_array($canciones) && count($canciones) > 0) {
                    $stmt = $pdo->prepare("INSERT INTO evento_canciones (evento_id, cancion_id, orden) VALUES (?, ?, ?)");
                    foreach ($canciones as $index => $cancionId) {
                        $stmt->execute([$eventoId, $cancionId, $index]);
                    }
                }

                $pdo->commit();
                echo json_encode(['success' => true, 'message' => 'Evento creado']);
                break;

            default:
                echo json_encode(['success' => false, 'message' => 'Acción no válida']);
        }
    } catch (PDOException $e) {
        if (isset($pdo) && $pdo->inTransaction())
            $pdo->rollBack();
        echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
    }
    exit();
}

echo json_encode(['error' => 'Método no permitido']);
?>
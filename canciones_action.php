<?php
session_start();
if (!isset($_SESSION['username'])) {
    echo json_encode(['success' => false, 'message' => 'No autorizado']);
    exit();
}

require_once 'config.php';
$conn = Database::getConnection();

// GET: Obtener una canción
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['id'])) {
    $stmt = $conn->prepare("SELECT * FROM canciones WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    echo json_encode($stmt->fetch());
    exit();
}

// POST: Agregar, editar o eliminar
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    switch($action) {
        case 'agregar':
            $stmt = $conn->prepare("INSERT INTO canciones (titulo, artista, tono, letra) VALUES (?, ?, ?, ?)");
            $stmt->execute([$_POST['titulo'], $_POST['artista'], $_POST['tono'], $_POST['letra']]);
            echo json_encode(['success' => true, 'message' => 'Canción agregada']);
            break;
            
        case 'editar':
            $stmt = $conn->prepare("UPDATE canciones SET titulo = ?, artista = ?, tono = ?, letra = ? WHERE id = ?");
            $stmt->execute([$_POST['titulo'], $_POST['artista'], $_POST['tono'], $_POST['letra'], $_POST['id']]);
            echo json_encode(['success' => true, 'message' => 'Canción actualizada']);
            break;
            
        case 'eliminar':
            $stmt = $conn->prepare("DELETE FROM canciones WHERE id = ?");
            $stmt->execute([$_POST['id']]);
            echo json_encode(['success' => true, 'message' => 'Canción eliminada']);
            break;
            
        default:
            echo json_encode(['success' => false, 'message' => 'Acción no válida']);
    }
    exit();
}
?>

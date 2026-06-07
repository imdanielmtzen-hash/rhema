<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['username'])) {
    echo json_encode(['success' => false, 'message' => 'No autorizado']);
    exit();
}

require_once 'config.php';

$uploadDir = 'uploads/';
if (!file_exists($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
    $extension = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
    $nombreArchivo = 'user_' . $_SESSION['username'] . '_' . time() . '.' . $extension;
    $rutaCompleta = $uploadDir . $nombreArchivo;
    
    if (move_uploaded_file($_FILES['foto']['tmp_name'], $rutaCompleta)) {
        $conn = Database::getConnection();
        $stmt = $conn->prepare("SELECT id FROM usuarios WHERE nombre = ?");
        $stmt->execute([$_SESSION['username']]);
        $userId = $stmt->fetchColumn();
        
        $stmt = $conn->prepare("UPDATE perfiles SET imagen = ? WHERE usuario_id = ?");
        $stmt->execute([$rutaCompleta, $userId]);
        
        echo json_encode(['success' => true, 'message' => 'Foto actualizada']);
        exit();
    }
}

echo json_encode(['success' => false, 'message' => 'Error al subir foto']);
?>
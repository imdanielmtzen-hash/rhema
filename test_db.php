<?php
require_once 'config.php';

try {
    $conn = Database::getConnection();
    echo "✅ Conexión exitosa a la base de datos<br>";
    
    // Verificar usuarios
    $stmt = $conn->query("SELECT COUNT(*) as total FROM usuarios");
    $result = $stmt->fetch();
    echo "📊 Total de usuarios: " . $result['total'] . "<br>";
    
    // Mostrar usuarios
    $stmt = $conn->query("SELECT nombre, rol FROM usuarios");
    $usuarios = $stmt->fetchAll();
    echo "<h3>Usuarios registrados:</h3>";
    echo "<ul>";
    foreach ($usuarios as $usuario) {
        echo "<li>" . $usuario['nombre'] . " - " . $usuario['rol'] . "</li>";
    }
    echo "</ul>";
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage();
}
?>
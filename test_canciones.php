<?php
session_start();
if (!isset($_SESSION['username'])) {
    $_SESSION['username'] = 'Daniel';
    $_SESSION['role'] = 'Administrador';
}

require_once 'config.php';

echo "<h1>Diagnóstico de Canciones</h1>";

try {
    $conn = Database::getConnection();
    
    // Verificar si la tabla existe
    $stmt = $conn->query("SHOW TABLES LIKE 'canciones'");
    if ($stmt->rowCount() == 0) {
        echo "<p style='color:red'>❌ La tabla 'canciones' NO existe. Creándola...</p>";
        $conn->exec("
            CREATE TABLE IF NOT EXISTS canciones (
                id INT PRIMARY KEY AUTO_INCREMENT,
                titulo VARCHAR(200) NOT NULL,
                artista VARCHAR(100),
                tono VARCHAR(10),
                letra TEXT,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )
        ");
        echo "<p style='color:green'>✅ Tabla 'canciones' creada</p>";
        
        // Insertar canciones de ejemplo
        $conn->exec("
            INSERT INTO canciones (titulo, artista, tono, letra) VALUES 
            ('Como el ciervo', 'Hillsong', 'G', 'Como el ciervo busca las aguas...'),
            ('Digno es el Cordero', 'Marcos Witt', 'C', 'Digno, digno es el Cordero...'),
            ('Ven Espíritu Ven', 'Marco Barrientos', 'D', 'Ven Espíritu, ven...')
        ");
        echo "<p style='color:green'>✅ Canciones de ejemplo insertadas</p>";
    } else {
        echo "<p style='color:green'>✅ La tabla 'canciones' existe</p>";
    }
    
    // Contar canciones
    $stmt = $conn->query("SELECT COUNT(*) as total FROM canciones");
    $total = $stmt->fetch()['total'];
    echo "<p>📊 Total de canciones: $total</p>";
    
    // Mostrar canciones
    $stmt = $conn->query("SELECT * FROM canciones");
    $canciones = $stmt->fetchAll();
    
    echo "<h2>Lista de canciones:</h2>";
    echo "<table border='1' cellpadding='10'>";
    echo "<tr><th>ID</th><th>Título</th><th>Artista</th><th>Tono</th></tr>";
    foreach ($canciones as $c) {
        echo "<tr>";
        echo "<td>{$c['id']}</td>";
        echo "<td>{$c['titulo']}</td>";
        echo "<td>{$c['artista']}</td>";
        echo "<td>{$c['tono']}</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    // Probar la API
    echo "<h2>Probando API (actions.php?action=getSongs):</h2>";
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, 'http://localhost/grupo_alabanza/actions.php?action=getSongs');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $response = curl_exec($ch);
    curl_close($ch);
    
    echo "<p>Respuesta de la API:</p>";
    echo "<pre>" . htmlspecialchars($response) . "</pre>";
    
    $data = json_decode($response, true);
    if ($data) {
        echo "<p style='color:green'>✅ La API devuelve " . count($data) . " canciones</p>";
    } else {
        echo "<p style='color:red'>❌ La API no devuelve JSON válido</p>";
    }
    
} catch (PDOException $e) {
    echo "<p style='color:red'>Error: " . $e->getMessage() . "</p>";
}
?>
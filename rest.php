<?php
$pdo = new PDO("mysql:host=localhost", "root", "");
$pdo->exec("CREATE DATABASE IF NOT EXISTS grupo_alabanza");
$pdo->exec("USE grupo_alabanza");

$pdo->exec("
    DROP TABLE IF EXISTS canciones;
    DROP TABLE IF EXISTS eventos;
    DROP TABLE IF EXISTS perfiles;
    DROP TABLE IF EXISTS usuarios;
");

$pdo->exec("
    CREATE TABLE usuarios (
        id INT PRIMARY KEY AUTO_INCREMENT,
        nombre VARCHAR(100) UNIQUE NOT NULL,
        clave VARCHAR(255) NOT NULL,
        rol VARCHAR(50) DEFAULT 'Miembro'
    );
    
    CREATE TABLE perfiles (
        id INT PRIMARY KEY AUTO_INCREMENT,
        usuario_id INT UNIQUE NOT NULL,
        imagen TEXT,
        informacion TEXT,
        telefono VARCHAR(20),
        email VARCHAR(100)
    );
");

$password = 'Admin2026!';
$hash = password_hash($password, PASSWORD_DEFAULT);

$stmt = $pdo->prepare("INSERT INTO usuarios (nombre, clave, rol) VALUES (?, ?, ?)");
$stmt->execute(['Daniel', $hash, 'Administrador']);
$id = $pdo->lastInsertId();

$stmt = $pdo->prepare("INSERT INTO perfiles (usuario_id, informacion) VALUES (?, ?)");
$stmt->execute([$id, 'Administrador']);

echo "✅ Instalación completada!<br>";
echo "Usuario: Daniel<br>";
echo "Contraseña: Admin2026!<br>";
echo "<a href='index.html'>Ir al Login</a>";
?>
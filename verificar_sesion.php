<?php
session_start();
echo "<h2>Información de Sesión</h2>";
echo "<pre>";
echo "Session ID: " . session_id() . "\n";
echo "Session Data: \n";
print_r($_SESSION);
echo "</pre>";

if (isset($_SESSION['username'])) {
    echo "✅ Usuario logueado: " . $_SESSION['username'];
} else {
    echo "❌ No hay sesión activa";
}
?>
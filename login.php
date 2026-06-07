<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'config.php';

class Auth {
    private $conn;
    
    public function __construct() {
        $this->conn = Database::getConnection();
    }
    
    public function login($username, $password) {
        try {
            $stmt = $this->conn->prepare("SELECT * FROM usuarios WHERE nombre = ?");
            $stmt->execute([$username]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if (!$user) {
                return ['success' => false, 'message' => 'Usuario no encontrado'];
            }
            
            if (password_verify($password, $user['clave'])) {
                // Iniciar sesión
                session_start();
                $_SESSION['username'] = $user['nombre'];
                $_SESSION['role'] = $user['rol'];
                $_SESSION['user_id'] = $user['id'];
                session_write_close(); // Guardar sesión
                
                return [
                    'success' => true,
                    'role' => $user['rol'],
                    'username' => $user['nombre']
                ];
            } else {
                return ['success' => false, 'message' => 'Contraseña incorrecta'];
            }
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Error de base de datos: ' . $e->getMessage()];
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (isset($data['username']) && isset($data['password'])) {
        $auth = new Auth();
        $result = $auth->login($data['username'], $data['password']);
        echo json_encode($result);
    } else {
        echo json_encode(['success' => false, 'message' => 'Datos incompletos']);
    }
}
?>
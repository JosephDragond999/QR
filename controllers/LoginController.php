<?php
// controllers/LoginController.php
session_start();
require_once __DIR__ . '/../config/conexion.php';
require_once __DIR__ . '/../models/Usuario.php';

header('Content-Type: application/json');

$accion = $_POST['accion'] ?? '';

switch ($accion) {
    case 'login':
        $nombre_usuario = $_POST['nombre_usuario'] ?? '';
        $clave = $_POST['clave'] ?? '';
        
        if (empty($nombre_usuario) || empty($clave)) {
            echo json_encode(['success' => false, 'mensaje' => 'Complete todos los campos']);
            exit;
        }
        
        $usuarioModel = new Usuario($pdo);
        $usuario = $usuarioModel->autenticar($nombre_usuario, $clave);
        
        if ($usuario) {
            $_SESSION['usuario_id'] = $usuario['id'];
            $_SESSION['usuario_nombre'] = $usuario['nombres'] . ' ' . $usuario['apellidos'];
            $_SESSION['usuario_rol'] = $usuario['rol_nombre'];
            $_SESSION['usuario_rol_id'] = $usuario['id_rol'];
            
            echo json_encode([
                'success' => true, 
                'mensaje' => 'Bienvenido ' . $usuario['nombres']
            ]);
        } else {
            echo json_encode([
                'success' => false, 
                'mensaje' => 'Usuario o contraseña incorrectos'
            ]);
        }
        break;
        
    case 'logout':
        session_destroy();
        echo json_encode(['success' => true]);
        break;
        
    default:
        echo json_encode(['success' => false, 'mensaje' => 'Acción no válida']);
}
?>
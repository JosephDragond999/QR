<?php
// controllers/UsuarioController.php
session_start();
require_once __DIR__ . '/../config/conexion.php';
require_once __DIR__ . '/../models/Usuario.php';
require_once __DIR__ . '/../models/roles.php';

header('Content-Type: application/json');

// Verificar sesión
if (!isset($_SESSION['usuario_id'])) {
    echo json_encode(['success' => false, 'mensaje' => 'Sesión no válida']);
    exit;
}

$accion = $_POST['accion'] ?? $_GET['accion'] ?? '';
$usuarioModel = new Usuario($pdo);

switch ($accion) {
    case 'listar':
        $usuarios = $usuarioModel->obtenerTodos();
        echo json_encode(['success' => true, 'datos' => $usuarios]);
        break;
        
    case 'obtener':
        $id = $_GET['id'] ?? 0;
        $usuario = $usuarioModel->obtenerPorId($id);
        echo json_encode(['success' => true, 'datos' => $usuario]);
        break;
        
    case 'crear':
        $datos = [
            'id_rol' => $_POST['id_rol'] ?? 0,
            'nombres' => $_POST['nombres'] ?? '',
            'apellidos' => $_POST['apellidos'] ?? '',
            'nombre_usuario' => $_POST['nombre_usuario'] ?? '',
            'correo' => $_POST['correo'] ?? '',
            'clave' => $_POST['clave'] ?? '',
            'creado_por' => $_SESSION['usuario_id']
        ];
        
        // Validaciones
        if ($usuarioModel->existeUsuario($datos['nombre_usuario'])) {
            echo json_encode(['success' => false, 'mensaje' => 'El nombre de usuario ya existe']);
            exit;
        }
        
        if ($usuarioModel->existeCorreo($datos['correo'])) {
            echo json_encode(['success' => false, 'mensaje' => 'El correo ya está registrado']);
            exit;
        }
        
        if ($usuarioModel->crear($datos)) {
            echo json_encode(['success' => true, 'mensaje' => 'Usuario creado correctamente']);
        } else {
            echo json_encode(['success' => false, 'mensaje' => 'Error al crear usuario']);
        }
        break;
        
    case 'actualizar':
        $id = $_POST['id'] ?? 0;
        $datos = [
            'id_rol' => $_POST['id_rol'] ?? 0,
            'nombres' => $_POST['nombres'] ?? '',
            'apellidos' => $_POST['apellidos'] ?? '',
            'nombre_usuario' => $_POST['nombre_usuario'] ?? '',
            'correo' => $_POST['correo'] ?? '',
            'actualizado_por' => $_SESSION['usuario_id']
        ];
        
        // Validaciones
        if ($usuarioModel->existeUsuario($datos['nombre_usuario'], $id)) {
            echo json_encode(['success' => false, 'mensaje' => 'El nombre de usuario ya existe']);
            exit;
        }
        
        if ($usuarioModel->existeCorreo($datos['correo'], $id)) {
            echo json_encode(['success' => false, 'mensaje' => 'El correo ya está registrado']);
            exit;
        }
        
        if ($usuarioModel->actualizar($id, $datos)) {
            echo json_encode(['success' => true, 'mensaje' => 'Usuario actualizado correctamente']);
        } else {
            echo json_encode(['success' => false, 'mensaje' => 'Error al actualizar usuario']);
        }
        break;
        
    case 'cambiar_clave':
        $id = $_POST['id'] ?? 0;
        $nueva_clave = $_POST['nueva_clave'] ?? '';
        
        if (strlen($nueva_clave) < 6) {
            echo json_encode(['success' => false, 'mensaje' => 'La contraseña debe tener al menos 6 caracteres']);
            exit;
        }
        
        if ($usuarioModel->cambiarClave($id, $nueva_clave)) {
            echo json_encode(['success' => true, 'mensaje' => 'Contraseña cambiada correctamente']);
        } else {
            echo json_encode(['success' => false, 'mensaje' => 'Error al cambiar contraseña']);
        }
        break;
        
    case 'cambiar_estado':
        $id = $_POST['id'] ?? 0;
        $activo = $_POST['activo'] ?? 1;
        
        if ($usuarioModel->cambiarEstado($id, $activo)) {
            echo json_encode(['success' => true, 'mensaje' => 'Estado cambiado correctamente']);
        } else {
            echo json_encode(['success' => false, 'mensaje' => 'Error al cambiar estado']);
        }
        break;
        
    case 'eliminar':
        $id = $_POST['id'] ?? 0;
        
        if ($id == $_SESSION['usuario_id']) {
            echo json_encode(['success' => false, 'mensaje' => 'No puedes eliminar tu propio usuario']);
            exit;
        }
        
        if ($usuarioModel->eliminar($id)) {
            echo json_encode(['success' => true, 'mensaje' => 'Usuario eliminado correctamente']);
        } else {
            echo json_encode(['success' => false, 'mensaje' => 'Error al eliminar usuario']);
        }
        break;
        
    case 'obtener_roles':
        $rolModel = new Rol($pdo);
        $roles = $rolModel->obtenerTodos();
        echo json_encode(['success' => true, 'datos' => $roles]);
        break;
        
    default:
        echo json_encode(['success' => false, 'mensaje' => 'Acción no válida']);
}
?>
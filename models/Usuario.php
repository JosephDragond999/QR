<?php
// models/Usuario.php
class Usuario {
    private $pdo;
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    
    // Autenticar usuario
    public function autenticar($nombre_usuario, $clave) {
        $sql = "SELECT u.*, r.nombre as rol_nombre 
                FROM usuarios u 
                INNER JOIN roles r ON u.id_rol = r.id 
                WHERE u.nombre_usuario = ? AND u.activo = 1";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$nombre_usuario]);
        $usuario = $stmt->fetch();
        
        if ($usuario && password_verify($clave, $usuario['clave_hash'])) {
            unset($usuario['clave_hash']);
            return $usuario;
        }
        return false;
    }
    
    // Obtener todos los usuarios
    public function obtenerTodos() {
        $sql = "SELECT u.*, r.nombre as rol_nombre 
                FROM usuarios u 
                INNER JOIN roles r ON u.id_rol = r.id 
                ORDER BY u.id DESC";
        
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll();
    }
    
    // Obtener un usuario por ID
    public function obtenerPorId($id) {
        $sql = "SELECT u.*, r.nombre as rol_nombre 
                FROM usuarios u 
                INNER JOIN roles r ON u.id_rol = r.id 
                WHERE u.id = ?";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    // Crear usuario
    public function crear($datos) {
        $sql = "INSERT INTO usuarios (id_rol, nombres, apellidos, nombre_usuario, correo, clave_hash, creado_por) 
                VALUES (?, ?, ?, ?, ?, ?, ?)";
        
        $clave_hash = password_hash($datos['clave'], PASSWORD_DEFAULT);
        
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            $datos['id_rol'],
            $datos['nombres'],
            $datos['apellidos'],
            $datos['nombre_usuario'],
            $datos['correo'],
            $clave_hash,
            $datos['creado_por']
        ]);
    }
    
    // Actualizar usuario
    public function actualizar($id, $datos) {
        $sql = "UPDATE usuarios 
                SET id_rol = ?, nombres = ?, apellidos = ?, nombre_usuario = ?, 
                    correo = ?, actualizado_por = ?, actualizado_en = NOW() 
                WHERE id = ?";
        
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            $datos['id_rol'],
            $datos['nombres'],
            $datos['apellidos'],
            $datos['nombre_usuario'],
            $datos['correo'],
            $datos['actualizado_por'],
            $id
        ]);
    }
    
    // Cambiar contraseña
    public function cambiarClave($id, $nueva_clave) {
        $sql = "UPDATE usuarios SET clave_hash = ? WHERE id = ?";
        $clave_hash = password_hash($nueva_clave, PASSWORD_DEFAULT);
        
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$clave_hash, $id]);
    }
    
    // Cambiar estado (activo/inactivo)
    public function cambiarEstado($id, $activo) {
        $sql = "UPDATE usuarios SET activo = ? WHERE id = ?";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$activo, $id]);
    }
    
    // Eliminar usuario
    public function eliminar($id) {
        $sql = "DELETE FROM usuarios WHERE id = ?";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$id]);
    }
    
    // Verificar si existe usuario
    public function existeUsuario($nombre_usuario, $excluir_id = null) {
        $sql = "SELECT COUNT(*) FROM usuarios WHERE nombre_usuario = ?";
        if ($excluir_id) {
            $sql .= " AND id != ?";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$nombre_usuario, $excluir_id]);
        } else {
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$nombre_usuario]);
        }
        return $stmt->fetchColumn() > 0;
    }
    
    // Verificar si existe correo
    public function existeCorreo($correo, $excluir_id = null) {
        $sql = "SELECT COUNT(*) FROM usuarios WHERE correo = ?";
        if ($excluir_id) {
            $sql .= " AND id != ?";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$correo, $excluir_id]);
        } else {
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$correo]);
        }
        return $stmt->fetchColumn() > 0;
    }
}
?>
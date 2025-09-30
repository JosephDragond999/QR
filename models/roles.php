<?php
// models/roles.php
class Rol {
    private $pdo;
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    
    // Obtener todos los roles
    public function obtenerTodos() {
        $sql = "SELECT * FROM roles ORDER BY id";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll();
    }
    
    // Obtener rol por ID
    public function obtenerPorId($id) {
        $sql = "SELECT * FROM roles WHERE id = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
}
?>
<?php
// includes/header.php
if (!isset($_SESSION['usuario_id'])) {
    header('Location: ../views/login.php');
    exit;
}
?>
<header class="header">
    <div class="header-left">
        <button id="toggle-sidebar" class="btn-toggle">☰</button>
        <h2>Sistema de Asistencia Escolar</h2>
    </div>
    
    <div class="header-right">
        <span class="user-info">
            <strong><?php echo htmlspecialchars($_SESSION['usuario_nombre']); ?></strong>
            <small>(<?php echo htmlspecialchars($_SESSION['usuario_rol']); ?>)</small>
        </span>
        <a href="../logout.php" class="btn-logout" title="Cerrar Sesión">Salir</a>
    </div>
</header>
<?php
// includes/sidebar.php
?>
<aside class="sidebar" id="sidebar">
    <nav class="sidebar-nav">
        <ul>
            <li>
                <a href="#" data-section="dashboard_main" class="active">
                    <span class="icon">📊</span>
                    <span class="text">Dashboard</span>
                </a>
            </li>
            <li>
                <a href="#" data-section="estudiantes">
                    <span class="icon">👥</span>
                    <span class="text">Estudiantes</span>
                </a>
            </li>
            <li>
                <a href="#" data-section="matriculas">
                    <span class="icon">📋</span>
                    <span class="text">Matrículas</span>
                </a>
            </li>
            <li>
                <a href="#" data-section="asistencia_qr">
                    <span class="icon">📱</span>
                    <span class="text">Asistencia QR</span>
                </a>
            </li>
            <li>
                <a href="#" data-section="reportes">
                    <span class="icon">📄</span>
                    <span class="text">Reportes</span>
                </a>
            </li>
            
            <?php if ($_SESSION['usuario_rol_id'] == 1): ?>
            <li class="menu-divider"></li>
            <li>
                <a href="#" data-section="usuarios">
                    <span class="icon">👤</span>
                    <span class="text">Usuarios</span>
                </a>
            </li>
            <li>
                <a href="#" data-section="configuracion">
                    <span class="icon">⚙️</span>
                    <span class="text">Configuración</span>
                </a>
            </li>
            <?php endif; ?>
        </ul>
    </nav>
</aside>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistema de Asistencia</title>
    <link rel="stylesheet" href="../assets/css/login.css">
</head>
<body>
    <div class="login-container">
        <div class="login-box">
            <div class="login-header">
                <h1>Sistema de Asistencia</h1>
                <p>Control Escolar QR</p>
            </div>
            
            <form id="loginForm">
                <div class="form-group">
                    <label for="nombre_usuario">Usuario</label>
                    <input type="text" id="nombre_usuario" name="nombre_usuario" required autofocus>
                </div>
                
                <div class="form-group">
                    <label for="clave">Contraseña</label>
                    <input type="password" id="clave" name="clave" required>
                </div>
                
                <button type="submit" class="btn-login">Iniciar Sesión</button>
                
                <div id="mensaje" class="mensaje"></div>
            </form>
        </div>
    </div>
    
    <script src="../assets/scripts/login.js"></script>
</body>
</html>
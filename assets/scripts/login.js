document.getElementById('loginForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const formData = new FormData();
    formData.append('accion', 'login');
    formData.append('nombre_usuario', document.getElementById('nombre_usuario').value);
    formData.append('clave', document.getElementById('clave').value);
    
    const mensaje = document.getElementById('mensaje');
    mensaje.className = 'mensaje';
    mensaje.style.display = 'none';
    
    try {
        const response = await fetch('../controllers/LoginController.php', {
            method: 'POST',
            body: formData
        });
        
        const data = await response.json();
        
        if (data.success) {
            mensaje.className = 'mensaje success';
            mensaje.textContent = data.mensaje;
            mensaje.style.display = 'block';
            
            setTimeout(() => {
                window.location.href = '../views/dashboard.php';
            }, 1000);
        } else {
            mensaje.className = 'mensaje error';
            mensaje.textContent = data.mensaje;
            mensaje.style.display = 'block';
        }
    } catch (error) {
        mensaje.className = 'mensaje error';
        mensaje.textContent = 'Error de conexión';
        mensaje.style.display = 'block';
    }
});
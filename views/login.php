<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión</title>
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; background-color: #f4f7f6; }
        .login-container { background: #fff; padding: 40px; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); width: 100%; max-width: 400px; }
        h1 { text-align: center; color: #2c3e50; }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; color: #34495e; }
        input[type="email"], input[type="password"] { width: 100%; padding: 10px; border: 1px solid #bdc3c7; border-radius: 4px; box-sizing: border-box; }
        button { width: 100%; padding: 12px; background-color: #2980b9; color: white; border: none; border-radius: 4px; font-size: 1.1rem; cursor: pointer; }
        button:hover { background-color: #3498db; }
        #errorMessage { margin-top: 15px; color: red; text-align: center; }
    </style>
</head>
<body>
    <div class="login-container">
        <h1>Iniciar Sesión</h1>
        <form id="loginForm">
            <div class="form-group">
                <label for="email">Correo Electrónico:</label>
                <input type="email" id="email" name="email" required>
            </div>
            <div class="form-group">
                <label for="clave">Contraseña:</label>
                <input type="password" id="clave" name="clave" required>
            </div>
            <button type="submit">Ingresar</button>
            <div id="errorMessage"></div>
        </form>
    </div>

    <script>
    document.getElementById('loginForm').addEventListener('submit', function(event) {
        event.preventDefault();

        const form = event.target;
        const data = {
            email: form.email.value,
            clave: form.clave.value
        };

        const errorDiv = document.getElementById('errorMessage');
        errorDiv.textContent = '';

        // Llamamos al endpoint de la API para autenticar
        fetch('http://localhost/educarrecreacion6/api/usuarios/?action=login', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(data)
        })
        .then(response => {
            if (!response.ok) {
                return response.json().then(err => { throw new Error(err.message || 'Credenciales incorrectas') });
            }
            return response.json();
        })
        .then(result => {
            // ✨ ¡ÉXITO! Guardamos el token en el almacenamiento local del navegador
            if (result.token) {
                localStorage.setItem('jwt_token', result.token);
                // Redirigimos al usuario a la página de creación de órdenes
                window.location.href = 'formulario_orden.php';
            } else {
                throw new Error('No se recibió un token.');
            }
        })
        .catch(error => {
            console.error('Error de login:', error);
            errorDiv.textContent = error.message;
        });
    });
    </script>
</body>
</html>

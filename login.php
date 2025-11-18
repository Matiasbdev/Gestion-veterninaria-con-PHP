<?php
session_start();

// Si el usuario ya está logueado, redirigir al dashboard
if (isset($_SESSION['usuario_id'])) {
    header("Location: dashboard.php");
    exit();
}

$mensajeError = "";

// Procesar el formulario de login
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    require_once 'conexion.php';
    
    $email = $_POST['email'];
    $contrasena = $_POST['contrasena'];
    
    // Validar credenciales
    $usuario = validarCredenciales($email, $contrasena);
    
    if ($usuario) {
        // Iniciar sesión
        $_SESSION['usuario_id'] = $usuario['idCliente'];
        $_SESSION['nombre_usuario'] = $usuario['nombre'] . ' ' . $usuario['apellido'];
        $_SESSION['email_usuario'] = $email;
        
        // Redirigir al dashboard
        header("Location: dashboard.php");
        exit();
    } else {
        $mensajeError = "Credenciales incorrectas. Por favor, intente nuevamente.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - Clínica Veterinaria</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <div class="contenedor-login">
        <div class="encabezado-login">
            <h1>Veterinaria Huellitas</h1>
            <p>Bienvenido,inicie sesion</p>
        </div>
        
        <div class="cuerpo-login">
            <?php if (!empty($mensajeError)): ?>
            <div class="mensaje-error" id="mensaje-error">
                <?php echo $mensajeError; ?>
            </div>
            <script>
                document.getElementById('mensaje-error').style.display = 'block';
            </script>
            <?php endif; ?>
            
            <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
                <div class="grupo-formulario">
                    <label for="email">Correo Electrónico</label>
                    <input type="email" id="email" name="email" required>
                </div>
                
                <div class="grupo-formulario">
                    <label for="contrasena">Contraseña</label>
                    <input type="password" id="contrasena" name="contrasena" required>
                </div>
                
                <button type="submit" class="boton-login">Iniciar Sesión</button>
                <!-- Agrega esto después del formulario de login en login.php -->
<!-- Agrega esto después del formulario de login en login.php -->
<div style="text-align: center; margin-top: 20px;">
    <a href="registro.php">¿No tienes cuenta? Regístrate aquí</a>
</div>
</div>
            </form>
        </div>
        
        
    </div>
</body>
</html>
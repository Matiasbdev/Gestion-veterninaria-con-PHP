<?php
session_start();

// Si el usuario ya está logueado, redirigir al dashboard
if (isset($_SESSION['usuario_id'])) {
    header("Location: dashboard.php");
    exit();
}

require_once 'conexion.php';

$mensajeError = "";
$mensajeExito = "";

// Procesar el formulario de registro
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = trim($_POST['nombre']);
    $apellido = trim($_POST['apellido']);
    $email = trim($_POST['email']);
    $contrasena = $_POST['contrasena'];
    $confirmar_contrasena = $_POST['confirmar_contrasena'];
    
    // Validaciones básicas
    if (empty($nombre) || empty($apellido) || empty($email) || empty($contrasena)) {
        $mensajeError = "Todos los campos son obligatorios.";
    } elseif ($contrasena !== $confirmar_contrasena) {
        $mensajeError = "Las contraseñas no coinciden.";
    } elseif (strlen($contrasena) < 6) {
        $mensajeError = "La contraseña debe tener al menos 6 caracteres.";
    } else {
        // Verificar si el email ya existe
        $conexionBD = new ConexionBaseDatos();
        $conexion = $conexionBD->obtenerConexion();
        
        $consulta = $conexion->prepare("SELECT idCliente FROM clientes WHERE email = ?");
        $consulta->bind_param("s", $email);
        $consulta->execute();
        $resultado = $consulta->get_result();
        
        if ($resultado->num_rows > 0) {
            $mensajeError = "El email ya está registrado.";
        } else {
            // Hash de la contraseña
            $contrasena_hash = password_hash($contrasena, PASSWORD_DEFAULT);
            
            // Insertar nuevo cliente
            $insertar = $conexion->prepare("INSERT INTO clientes (nombre, apellido, email, contrasena) VALUES (?, ?, ?, ?)");
            $insertar->bind_param("ssss", $nombre, $apellido, $email, $contrasena_hash);
            
            if ($insertar->execute()) {
                $mensajeExito = "Registro exitoso. Ahora puede iniciar sesión.";
                // Limpiar los campos
                $nombre = $apellido = $email = "";
            } else {
                $mensajeError = "Error al registrar el usuario. Intente nuevamente.";
            }
        }
        
        $conexionBD->cerrarConexion();
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro - Veterinaria Huellitas</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <div class="contenedor-login">
        <div class="encabezado-login">
            <h1>Clínica Veterinaria</h1>
            <p>Crear una nueva cuenta</p>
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
            
            <?php if (!empty($mensajeExito)): ?>
            <div class="mensaje-exito" id="mensaje-exito">
                <?php echo $mensajeExito; ?>
            </div>
            <script>
                document.getElementById('mensaje-exito').style.display = 'block';
            </script>
            <?php endif; ?>
            
            <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
                <div class="grupo-formulario">
                    <label for="nombre">Nombre</label>
                    <input type="text" id="nombre" name="nombre" value="<?php echo isset($nombre) ? $nombre : ''; ?>" required>
                </div>
                
                <div class="grupo-formulario">
                    <label for="apellido">Apellido</label>
                    <input type="text" id="apellido" name="apellido" value="<?php echo isset($apellido) ? $apellido : ''; ?>" required>
                </div>
                
                <div class="grupo-formulario">
                    <label for="email">Correo Electrónico</label>
                    <input type="email" id="email" name="email" value="<?php echo isset($email) ? $email : ''; ?>" required>
                </div>
                
                <div class="grupo-formulario">
                    <label for="contrasena">Contraseña</label>
                    <input type="password" id="contrasena" name="contrasena" required>
                </div>
                
                <div class="grupo-formulario">
                    <label for="confirmar_contrasena">Confirmar Contraseña</label>
                    <input type="password" id="confirmar_contrasena" name="confirmar_contrasena" required>
                </div>
                
                <button type="submit" class="boton-login">Registrarse</button>
            </form>
            
            <div style="text-align: center; margin-top: 20px;">
                <a href="login.php" style="color: var(--violeta-primario);">¿Ya tienes cuenta? Inicia sesión</a>
            </div>
        </div>
        
        <div class="pie-login">
            <p>Veterinaria Huellitas &copy; <?php echo date('Y'); ?></p>
        </div>
    </div>
</body>
</html>
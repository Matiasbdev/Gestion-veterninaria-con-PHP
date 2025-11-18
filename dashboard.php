<?php
session_start();

// Verificar si el usuario está logueado
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit();
}

require_once 'conexion.php';
$conexionBD = new ConexionBaseDatos();
$conexion = $conexionBD->obtenerConexion();

// Obtener información del cliente
$idCliente = $_SESSION['usuario_id'];
$consultaCliente = $conexion->prepare("SELECT * FROM clientes WHERE idCliente = ?");
$consultaCliente->bind_param("i", $idCliente);
$consultaCliente->execute();
$cliente = $consultaCliente->get_result()->fetch_assoc();

// Obtener mascotas del cliente
$consultaMascotas = $conexion->prepare("
    SELECT p.*, e.nombreEspecie, r.nombreRaza 
    FROM pacientes p 
    JOIN especies e ON p.idEspecie = e.idEspecie 
    LEFT JOIN razas r ON p.idRaza = r.idRaza 
    WHERE p.idCliente = ?
");
$consultaMascotas->bind_param("i", $idCliente);
$consultaMascotas->execute();
$mascotas = $consultaMascotas->get_result();

// Obtener historial médico
$consultaHistorial = $conexion->prepare("
    SELECT h.*, m.nombre, m.apellido 
    FROM historiaclinica h 
    JOIN medicos m ON h.idMedico = m.idMedico 
    WHERE h.idPaciente IN (SELECT idPaciente FROM pacientes WHERE idCliente = ?)
    ORDER BY h.fechaAtencion DESC
    LIMIT 5
");
$consultaHistorial->bind_param("i", $idCliente);
$consultaHistorial->execute();
$historial = $consultaHistorial->get_result();

$conexionBD->cerrarConexion();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Clínica Veterinaria</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <div class="contenedor-dashboard">
        <div class="encabezado-dashboard">
            <h1>Bienvenido, <?php echo $_SESSION['nombre_usuario']; ?></h1>
            <div style="margin-bottom: 20px;">
    <a href="registro.php" style="background-color: var(--violeta-claro); color: white; padding: 10px 15px; border-radius: 5px; text-decoration: none;">Registrar Nuevo Cliente</a>
</div>
            <a href="logout.php" class="boton-salir">Cerrar Sesión</a>
        </div>
        
        <div class="cuerpo-dashboard">
            <div class="tarjeta-bienvenida">
                <h2>Información del Cliente</h2>
                <p><strong>Nombre:</strong> <?php echo $cliente['nombre'] . ' ' . $cliente['apellido']; ?></p>
                <p><strong>Email:</strong> <?php echo $cliente['email']; ?></p>
                
            </div>
            
            <h2>Mis Mascotas</h2>
            <?php if ($mascotas->num_rows > 0): ?>
                <div class="tarjetas-info">
                    <?php while($mascota = $mascotas->fetch_assoc()): ?>
                    <div class="tarjeta">
                        <h3><?php echo $mascota['nombre']; ?></h3>
                        <p><?php echo $mascota['nombreEspecie']; ?></p>
                        <?php if ($mascota['nombreRaza']): ?>
                            <p><?php echo $mascota['nombreRaza']; ?></p>
                        <?php endif; ?>
                        <?php if ($mascota['fechaNacimiento']): ?>
                            <p>Nacimiento: <?php echo date('d/m/Y', strtotime($mascota['fechaNacimiento'])); ?></p>
                        <?php endif; ?>
                    </div>
                    <?php endwhile; ?>
                </div>
            <?php else: ?>
                <p>No tiene mascotas registradas.</p>
            <?php endif; ?>
            
            <h2>Historial Clínico Reciente</h2>
            <?php if ($historial->num_rows > 0): ?>
                <table style="width: 100%; border-collapse: collapse; margin-top: 20px;">
                    <thead>
                        <tr style="background-color: var(--violeta-primario); color: white;">
                            <th style="padding: 10px; text-align: left;">Fecha</th>
                            <th style="padding: 10px; text-align: left;">Médico</th>
                            <th style="padding: 10px; text-align: left;">Motivo</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($atencion = $historial->fetch_assoc()): ?>
                        <tr style="border-bottom: 1px solid var(--violeta-claro);">
                            <td style="padding: 10px;"><?php echo date('d/m/Y', strtotime($atencion['fechaAtencion'])); ?></td>
                            <td style="padding: 10px;"><?php echo $atencion['nombre'] . ' ' . $atencion['apellido']; ?></td>
                            <td style="padding: 10px;"><?php echo $atencion['motivo']; ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>No hay historial clínico disponible.</p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
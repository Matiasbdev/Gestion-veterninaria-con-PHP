<?php
// Configuración de conexión a la base de datos para XAMPP
define('SERVIDOR', 'localhost');
define('USUARIO', 'root');  // Usuario por defecto de XAMPP
define('CONTRASENA', '');   // Contraseña por defecto (vacía)
define('BASEDATOS', 'veterinaria');  // Nombre de tu base de datos

class ConexionBaseDatos {
    private $conexion;
    
    public function __construct() {
        $this->conectar();
    }
    
    private function conectar() {
        try {
            $this->conexion = new mysqli(SERVIDOR, USUARIO, CONTRASENA, BASEDATOS);
            
            if ($this->conexion->connect_error) {
                throw new Exception("Error de conexión: " . $this->conexion->connect_error);
            }
            
            $this->conexion->set_charset("utf8");
            
        } catch (Exception $e) {
            die("Error al conectar con la base de datos: " . $e->getMessage());
        }
    }
    
    public function obtenerConexion() {
        return $this->conexion;
    }
    
    public function cerrarConexion() {
        if ($this->conexion) {
            $this->conexion->close();
        }
    }
}

// Función para validar credenciales
function validarCredenciales($email, $contrasena) {
    try {
        $conexionBD = new ConexionBaseDatos();
        $conexion = $conexionBD->obtenerConexion();
        
        // Preparar consulta para obtener el usuario por email
        $consulta = $conexion->prepare("SELECT idCliente, nombre, apellido, contrasena FROM clientes WHERE email = ?");
        $consulta->bind_param("s", $email);
        $consulta->execute();
        $resultado = $consulta->get_result();
        
        if ($fila = $resultado->fetch_assoc()) {
            // Verificar la contraseña
            if (password_verify($contrasena, $fila['contrasena'])) {
                // Contraseña correcta, devolver los datos del cliente (sin la contraseña)
                return [
                    'idCliente' => $fila['idCliente'],
                    'nombre' => $fila['nombre'],
                    'apellido' => $fila['apellido']
                ];
            }
        }
        
        return false;
        
    } catch (Exception $e) {
        error_log("Error en validarCredenciales: " . $e->getMessage());
        return false;
    }
}
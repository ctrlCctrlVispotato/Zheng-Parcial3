<?php

/**
 * Clase Conexion - Maneja la conexión y operaciones con la base de datos MySQL usando PDO
 * 
 * Esta clase proporciona una interfaz simplificada para realizar operaciones CRUD
 * en una base de datos MySQL utilizando la extensión PDO de PHP.
 */
class Conexion {
    // Propiedades privadas para la configuración de la base de datos
    private $host = "localhost";        // Servidor de la base de datos
    private $usuario = "root";          // Usuario de la base de datos
    private $password = "";             // Contraseña del usuario (vacía por defecto en XAMPP)
    private $base_datos = "parcial3";   // Nombre de la base de datos a utilizar
    private $conexion;                  // Objeto PDO para la conexión activa

    /**
     * Constructor de la clase - Establece la conexión con la base de datos
     * 
     * Intenta conectarse a la base de datos MySQL usando PDO y configura
     * el modo de error para que lance excepciones en caso de fallos.
     * 
     * @throws PDOException Si la conexión a la base de datos falla
     */
    public function __construct() {
        try {
            // Crear nueva instancia de PDO para conectarse a MySQL
            $this->conexion = new PDO(
                "mysql:host={$this->host};dbname={$this->base_datos};charset=utf8mb4",
                $this->usuario,
                $this->password
            );
            
            // Configurar PDO para que lance excepciones en errores
            $this->conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
            // Para depuración (descomentar si es necesario)
            // echo "Conexión exitosa a la base de datos.<br>";
            
        } catch (PDOException $e) {
            // Terminar la ejecución y mostrar error si la conexión falla
            die("Error de conexión a la base de datos: " . $e->getMessage());
        }
    }

    /**
     * Obtiene el objeto de conexión PDO
     * 
     * @return PDO Objeto de conexión PDO activo
     */
    public function getConexion() {
        return $this->conexion;
    }

    /**
     * Ejecuta una consulta SQL con parámetros opcionales
     * 
     * Prepara y ejecuta una consulta SQL usando sentencias preparadas
     * para prevenir inyecciones SQL.
     * 
     * @param string $sql Consulta SQL a ejecutar
     * @param array $parametros Array asociativo de parámetros para la consulta
     * @return PDOStatement Objeto statement con el resultado de la consulta
     * @throws PDOException Si la ejecución de la consulta falla
     */
    public function ejecutarConsulta($sql, $parametros = []) {
        try {
            // Preparar la consulta SQL
            $stmt = $this->conexion->prepare($sql);
            
            // Ejecutar la consulta con los parámetros proporcionados
            $stmt->execute($parametros);
            
            return $stmt;
            
        } catch (PDOException $e) {
            die("Error al ejecutar la consulta: " . $e->getMessage());
        }
    }

    /**
     * Obtiene una sola fila de resultados de una consulta
     * Ejecuta una consulta y retorna la primera fila como array asociativo
     * @param string $sql Consulta SQL a ejecutar
     * @param array $parametros Array asociativo de parámetros para la consulta
     * @return array|null Array asociativo con la fila o null si no hay resultados
     */
    public function obtenerFila($sql, $parametros = []) {
        $stmt = $this->ejecutarConsulta($sql, $parametros);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Obtiene todas las filas de resultados de una consulta
     * 
     * Ejecuta una consulta y retorna todas las filas como array de arrays asociativos
     * 
     * @param string $sql Consulta SQL a ejecutar
     * @param array $parametros Array asociativo de parámetros para la consulta
     * @return array Array de arrays asociativos con todas las filas
     */
    public function obtenerFilas($sql, $parametros = []) {
        $stmt = $this->ejecutarConsulta($sql, $parametros);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Cierra la conexión a la base de datos
     * 
     * Libera los recursos de la conexión PDO asignando null al objeto
     */
    public function cerrarConexion() {
        $this->conexion = null;
    }
}

?>
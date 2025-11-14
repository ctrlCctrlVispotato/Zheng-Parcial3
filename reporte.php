<?php
/**
 * Página de Reporte de Inscriptores
 * Muestra una tabla con todos los inscriptores registrados en el sistema,
 * incluyendo sus datos personales, contacto, intereses y fecha de registro.
 */

// Incluir la clase de conexión a la base de datos
require_once 'Conexion.php';

// Crear instancia de conexión y obtener el objeto PDO
$conexion_obj = new Conexion();
$conn = $conexion_obj->getConexion();

// Consulta SQL para obtener todos los inscriptores con sus datos completos
$sql = "SELECT
            i.nombre,
            i.apellido,
            i.edad,
            i.sexo,
            p.nombre_pais AS pais,
            i.nacionalidad,
            i.correo,        
            i.celular,       
            GROUP_CONCAT(DISTINCT a.nombre_area SEPARATOR ', ') AS intereses,
            i.observaciones,
            i.fecha_registro
        FROM
            inscriptores i
        INNER JOIN
            paises p ON i.id_pais = p.id_pais
        LEFT JOIN
            inscriptor_areas ia ON i.id_inscriptor = ia.id_inscriptor
        LEFT JOIN
            areas_interes a ON ia.id_area = a.id_area
        GROUP BY
            i.id_inscriptor
        ORDER BY
            i.fecha_registro DESC";  // Ordenar por fecha más reciente primero

// Ejecutar consulta y obtener todos los resultados
$inscriptores = $conexion_obj->obtenerFilas($sql);

// Cerrar la conexión a la base de datos para liberar recursos
$conexion_obj->cerrarConexion();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reporte de Inscriptores</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container" style="max-width: 95%;"> <!-- Contenedor principal con ancho ampliado para mejor visualización de la tabla -->
        <h1>Reporte de Inscriptores</h1>

        <?php if (count($inscriptores) > 0): ?>
            <!-- Contenedor para la tabla con scroll horizontal si es necesario -->
            <div class="report-table-wrapper">
                <table class="report-table">
                    <thead>
                        <tr>
                            <!-- Encabezados de la tabla -->
                            <th>Nombre</th>
                            <th>Apellido</th>
                            <th>Edad</th>
                            <th>Sexo</th>
                            <th>País</th>
                            <th>Nacionalidad</th>
                            <th>Correo</th>        <!-- Columna NUEVA: Correo electrónico -->
                            <th>Celular</th>       <!-- Columna NUEVA: Número de celular -->
                            <th>Intereses</th>
                            <th>Observaciones</th>
                            <th>Fecha Registro</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($inscriptores as $inscriptor): ?>
                            <!-- Fila para cada inscriptor -->
                            <tr>
                                <!-- Datos del inscriptor con sanitización para seguridad XSS -->
                                <td><?php echo htmlspecialchars($inscriptor['nombre']); ?></td>
                                <td><?php echo htmlspecialchars($inscriptor['apellido']); ?></td>
                                <td><?php echo htmlspecialchars($inscriptor['edad']); ?></td>
                                <td><?php echo htmlspecialchars($inscriptor['sexo']); ?></td>
                                <td><?php echo htmlspecialchars($inscriptor['pais']); ?></td>
                                <td><?php echo htmlspecialchars($inscriptor['nacionalidad']); ?></td>
                                <td><?php echo htmlspecialchars($inscriptor['correo']); ?></td>   <!-- Mostrar correo -->
                                <td><?php echo htmlspecialchars($inscriptor['celular']); ?></td>  <!-- Mostrar celular -->
                                <td><?php echo htmlspecialchars($inscriptor['intereses']); ?></td>
                                <td><?php echo htmlspecialchars($inscriptor['observaciones']); ?></td>
                                <td><?php echo htmlspecialchars($inscriptor['fecha_registro']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <!-- Mensaje que se muestra cuando no hay inscriptores registrados -->
            <p>No hay inscriptores registrados aún.</p>
        <?php endif; ?>

        <!-- Enlace para volver al formulario de inscripción -->
        <p><a href="index.php">Volver al formulario</a></p>

        <!-- Pie de página -->
        <footer>
            <p>&copy; <?php echo date("Y"); ?> iTECH. All rights reserved. Contacto: info@itech.com</p>
        </footer>
    </div>
</body>
</html>
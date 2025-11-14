<?php
/**
 * Procesamiento de Formulario de Inscripción
 * Este script maneja el envío del formulario de inscripción, validando los datos,
 * insertándolos en la base de datos y mostrando mensajes de confirmación o error.
 */

require_once 'Conexion.php';

// Inicialización de variables para mostrar en la respuesta
$nombre_inscriptor = "";
$apellido_inscriptor = "";
$mensaje_titulo = "";
$mensaje_cuerpo = "";
$enlaces_adicionales = "";

// Verificar que el formulario fue enviado por método POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $errores = [];

    // 1. Validar y sanear los datos del formulario
    $nombre = trim($_POST['nombre'] ?? '');
    $apellido = trim($_POST['apellido'] ?? '');
    $edad = filter_var($_POST['edad'] ?? '', FILTER_VALIDATE_INT);
    $sexo = trim($_POST['sexo'] ?? '');
    $id_pais = filter_var($_POST['pais'] ?? '', FILTER_VALIDATE_INT);
    $nacionalidad = trim($_POST['nacionalidad'] ?? '');
    $email = trim($_POST['correo'] ?? '');        // NUEVO: Campo de correo electrónico
    $celular = trim($_POST['celular'] ?? '');     // NUEVO: Campo de número celular
    $intereses = $_POST['intereses'] ?? [];
    $observaciones = trim($_POST['observaciones'] ?? '');

    // Validaciones específicas para cada campo
    if (empty($nombre)) { 
        $errores[] = "El nombre es obligatorio."; 
    }
    if (empty($apellido)) { 
        $errores[] = "El apellido es obligatorio."; 
    }
    if ($edad === false || $edad < 1) { 
        $errores[] = "La edad debe ser un número entero positivo."; 
    }
    if (!in_array(strtoupper($sexo), ['M', 'F'])) { 
        $errores[] = "El sexo es inválido."; 
    }
    if ($id_pais === false || $id_pais <= 0) {
        $errores[] = "Debe seleccionar un país.";
    } else {
        // Verificar que el país existe en la base de datos
        $conexion_obj_temp = new Conexion();
        $sql_pais = "SELECT id_pais FROM paises WHERE id_pais = :id_pais";
        $pais_existente = $conexion_obj_temp->obtenerFila($sql_pais, ['id_pais' => $id_pais]);
        if (!$pais_existente) { 
            $errores[] = "El país seleccionado no es válido."; 
        }
        $conexion_obj_temp->cerrarConexion();
    }
    if (empty($nacionalidad)) { 
        $errores[] = "La nacionalidad es obligatoria."; 
    }

    // NUEVAS VALIDACIONES PARA CORREO Y CELULAR
    if (empty($email)) { 
        $errores[] = "El correo electrónico es obligatorio."; 
    }
    else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) { 
        $errores[] = "El formato del correo electrónico es inválido."; 
    }

    if (empty($celular)) { 
        $errores[] = "El número de celular es obligatorio."; 
    }
    else if (!preg_match('/^[0-9]{7,15}$/', $celular)) { 
        $errores[] = "El número de celular debe contener entre 7 y 15 dígitos numéricos."; 
    }
    // FIN NUEVAS VALIDACIONES

    // Si hay errores, mostrarlos al usuario
    if (!empty($errores)) {
        $mensaje_titulo = "¡Errores en el formulario!";
        $mensaje_cuerpo = "<ul>";
        foreach ($errores as $error) {
            $mensaje_cuerpo .= "<li>" . htmlspecialchars($error) . "</li>";
        }
        $mensaje_cuerpo .= "</ul>";
        $enlaces_adicionales = "<p><a href='index.php'>Volver al formulario</a></p>";

    } else {
        // Formatear nombres (primera letra mayúscula, resto minúsculas)
        $nombre_inscriptor = ucfirst(strtolower($nombre));
        $apellido_inscriptor = ucfirst(strtolower($apellido));

        // Conexión a la base de datos para insertar los datos
        $conexion_obj = new Conexion();
        $conn = $conexion_obj->getConexion();

        try {
            // Iniciar transacción para asegurar la integridad de los datos
            $conn->beginTransaction();

            // Insertar datos principales del inscriptor
            $sql_inscriptor = "INSERT INTO inscriptores (nombre, apellido, edad, sexo, id_pais, nacionalidad, correo, celular, observaciones) 
                                VALUES (:nombre, :apellido, :edad, :sexo, :id_pais, :nacionalidad, :correo, :celular, :observaciones)";
            
            $stmt_inscriptor = $conn->prepare($sql_inscriptor);
            $stmt_inscriptor->execute([
                ':nombre' => $nombre_inscriptor,
                ':apellido' => $apellido_inscriptor,
                ':edad' => $edad,
                ':sexo' => strtoupper($sexo),
                ':id_pais' => $id_pais,
                ':nacionalidad' => $nacionalidad,
                ':correo' => $email,          
                ':celular' => $celular,        
                ':observaciones' => $observaciones
            ]);

            // Obtener el ID del inscriptor recién insertado
            $id_inscriptor = $conn->lastInsertId();

            // Insertar los intereses seleccionados en la tabla inscriptor_areas
            if (!empty($intereses)) {
                $sql_intereses = "INSERT INTO inscriptor_areas (id_inscriptor, id_area) VALUES (:id_inscriptor, :id_area)";
                $stmt_intereses = $conn->prepare($sql_intereses);

                foreach ($intereses as $interes_nombre) {
                    // Primero, verifica si el área de interés ya existe en la tabla areas_interes
                    $sql_get_area_id = "SELECT id_area FROM areas_interes WHERE nombre_area = :nombre_area";
                    $area_data = $conexion_obj->obtenerFila($sql_get_area_id, ['nombre_area' => $interes_nombre]);

                    if (!$area_data) {
                        // Si no existe, insertarla primero
                        $sql_insert_area = "INSERT INTO areas_interes (nombre_area) VALUES (:nombre_area)";
                        $stmt_insert_area = $conn->prepare($sql_insert_area);
                        $stmt_insert_area->execute([':nombre_area' => $interes_nombre]);
                        $id_area = $conn->lastInsertId();
                    } else {
                        $id_area = $area_data['id_area'];
                    }

                    // Insertar la relación entre inscriptor y área de interés
                    $stmt_intereses->execute([
                        ':id_inscriptor' => $id_inscriptor,
                        ':id_area' => $id_area
                    ]);
                }
            }

            // Confirmar la transacción si todo salió bien
            $conn->commit();
            
            // Mensaje de éxito
            $mensaje_titulo = "¡Registro exitoso!";
            $mensaje_cuerpo = "<p>Gracias por registrarte, " . htmlspecialchars($nombre_inscriptor) . " " . htmlspecialchars($apellido_inscriptor) . ".</p>";
            $enlaces_adicionales = "
                <p><a href='reporte.php'>Ver reporte de inscriptores</a></p>
                <p><a href='index.php'>Volver al formulario</a></p>
            ";

        } catch (PDOException $e) {
            // Revertir la transacción en caso de error
            $conn->rollBack();
            $mensaje_titulo = "Error en el registro";
            $mensaje_cuerpo = "<p>Ocurrió un error al guardar los datos: " . htmlspecialchars($e->getMessage()) . "</p>";
            $enlaces_adicionales = "<p><a href='index.php'>Volver al formulario</a></p>";
        } finally {
            // Cerrar la conexión a la base de datos
            $conexion_obj->cerrarConexion();
        }
    }
} else {
    // Si no es método POST, redirigir al formulario
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($mensaje_titulo); ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1><?php echo htmlspecialchars($mensaje_titulo); ?></h1>
        <?php echo $mensaje_cuerpo; ?>
        <?php echo $enlaces_adicionales; ?>

        <footer>
            <p>&copy; <?php echo date("Y"); ?> iTECH. All rights reserved. Contacto: info@itech.com</p>
        </footer>
    </div>
</body>
</html>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario de Registro</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Registro de Evento</h1>
        <form action="procesar.php" method="POST">

            <!-- Grupo de Nombre y Apellido -->
            <div class="form-group-inline">
                <div class="form-field">
                    <label for="nombre">Nombre:</label>
                    <input type="text" id="nombre" name="nombre" required>
                </div>
                <div class="form-field">
                    <label for="apellido">Apellido:</label>
                    <input type="text" id="apellido" name="apellido" required>
                </div>
            </div>

            <!-- Grupo de Edad y Sexo -->
            <div class="form-group-inline">
                <div class="form-field">
                    <label for="edad">Edad:</label>
                    <input type="number" id="edad" name="edad" required min="1">
                </div>
                <div class="form-field">
                    <label>Sexo:</label>
                    <div class="radio-group">
                        <input type="radio" id="sexo_m" name="sexo" value="M" required>
                        <label for="sexo_m">Masculino</label>
                        <input type="radio" id="sexo_f" name="sexo" value="F">
                        <label for="sexo_f">Femenino</label>
                    </div>
                </div>
            </div>

            <!-- Grupo de País de Residencia y Nacionalidad -->
            <div class="form-group-inline">
                <div class="form-field">
                    <label for="pais">País de Residencia:</label>
                    <select id="pais" name="pais" required>
                        <option value="">Selecciona un país</option>
                        <option value="1">Alemania</option>
                        <option value="2">Francia</option>
                        <option value="3">Inglaterra</option>
                        <option value="4">Grecia</option>
                        <option value="5">Italia</option>
                    </select>
                </div>
                <div class="form-field">
                    <label for="nacionalidad">Nacionalidad:</label>
                    <input type="text" id="nacionalidad" name="nacionalidad" required>
                </div>
            </div>

            <!-- NUEVOS CAMPOS: Correo y Celular -->
            <div class="form-group-inline">
                <div class="form-field">
                    <label for="correo">Correo Electrónico:</label>
                    <input type="email" id="correo" name="correo" required>
                </div>
                <div class="form-field">
                    <label for="celular">Número de Celular:</label>
                    <input type="tel" id="celular" name="celular" pattern="[0-9]{7,15}" title="Introduce un número de teléfono válido (7 a 15 dígitos)" required>
                </div>
            </div>
            <!-- FIN DE NUEVOS CAMPOS -->

            <!-- Temas Tecnológicos de Interés -->
            <div class="form-group">
                <label>Temas Tecnológicos de Interés:</label>
                <div class="checkbox-group">
                    <input type="checkbox" id="redes" name="intereses[]" value="Redes y telecomunicaciones">
                    <label for="redes">Redes y telecomunicaciones</label>
                    <input type="checkbox" id="bigdata" name="intereses[]" value="Big Data y análisis de datos">
                    <label for="bigdata">Big Data y análisis de datos</label>
                    <input type="checkbox" id="sistemas" name="intereses[]" value="Diseño y creación de sistemas">
                    <label for="sistemas">Diseño y creación de sistemas</label>
                    <input type="checkbox" id="nanotech" name="intereses[]" value="Nanotecnología">
                    <label for="nanotech">Nanotecnología</label>
                </div>
            </div>

            <!-- Observaciones o Consulta sobre el evento -->
            <div class="form-group">
                <label for="observaciones">Observaciones/Consulta:</label>
                <textarea id="observaciones" name="observaciones" rows="4"></textarea>
            </div>

            <button type="submit">Enviar Registro</button>
        </form>

        <footer>
            <p>&copy; <?php echo date("Y"); ?> iTECH. All rights reserved. Contacto: info@itech.com</p>
        </footer>
    </div>
</body>
</html>
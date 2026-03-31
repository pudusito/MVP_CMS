
<!-- ------------------------------------------------------------------------------------------------------------
     --------------------------------------------- INICIO formulario .PHP ---------------------------------------
     ------------------------------------------------------------------------------------------------------------ -->

<!-- ------------------------
     -- INICIO CONEXION BD --
     ------------------------ -->
    <?php
        // Establece la conexión a la base de datos de editor_elemento
       $mysqli = new mysqli('localhost', 'user', 'contrasena', 'bd_name');

        // Establecer el charset a utf8mb4
        $mysqli->set_charset("utf8mb4");
    ?>
<!-- ---------------------
     -- FIN CONEXION BD --
     --------------------- -->

    <!DOCTYPE html>
    <html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <!-- titulo de la pagina -->
        <title>Tecsol - Formulario</title>
    
        <!-- Llama al archivo CSS --> 
        <link rel="stylesheet" href="css/programa/contacto/contacto_contenido/formulario.css">
    </head>
    
    
    <body>

    <!-- TITULO CONSULTAS PHP -->

        <!-- etiqueta php: consulta para enviar el formulario a la base de datos y a un correo electrónico -->
        <?php
            $executed = false;

            $error = '';
            $exito = '';

            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $nombre_apellido = trim($_POST['nombre_apellido'] ?? '');
                $email = trim($_POST['email'] ?? '');
                $mensaje = trim($_POST['mensaje'] ?? '');

                // Validación mínima antes de intentar insertar (evita inserciones vacías o con formato de email incorrecto)
                if ($nombre_apellido !== '' && $email !== '' && filter_var($email, FILTER_VALIDATE_EMAIL)) {

                    // Si el mensaje está vacío, insertamos NULL en la base de datos
                    if ($mensaje === '') {
                        $stmt = $mysqli->prepare("INSERT INTO formulario_contacto (nombre_apellido, email, mensaje) VALUES (?, ?, NULL)");
                        if ($stmt) {
                            $stmt->bind_param("ss", $nombre_apellido, $email);
                            $executed = $stmt->execute() ? true : false;
                            $stmt->close();
                        }

                    // Si el mensaje no está vacío, lo insertamos normalmente
                    } else {
                        $stmt = $mysqli->prepare("INSERT INTO formulario_contacto (nombre_apellido, email, mensaje) VALUES (?, ?, ?)");
                        if ($stmt) {
                            $stmt->bind_param("sss", $nombre_apellido, $email, $mensaje);
                            $executed = $stmt->execute() ? true : false;
                            $stmt->close();
                        }
                    }
                }
            }

            // Si la inserción en BD tuvo éxito.
            if (!empty($executed)) {

                // Limpieza de datos para el correo electrónico (para evitar inyección de encabezados)
                $clean_email = preg_replace("/[\r\n]+/", '', filter_var($email, FILTER_SANITIZE_EMAIL));
                $clean_name  = preg_replace("/[\r\n]+/", '', $nombre_apellido);

                // aqui modificamos el correo electrónico de destino
                $to = "administracion@tecsolspa.cl";


                $subject = "Mensaje de contacto desde el formulario de Tecsol";
                $body  = "Nombre y Apellido: $clean_name\n";
                $body .= "Correo Electrónico: $clean_email\n\n";
                $body .= "Mensaje:\n" . ($mensaje !== '' ? $mensaje : "(sin mensaje)") . "\n";

                $from = "no-reply@itred.cl";
                $headers  = "From: $from\r\n";
                $headers .= "Reply-To: $clean_email\r\n";
                $headers .= "X-Mailer: PHP/" . phpversion();

                if (mail($to, $subject, $body, $headers)) {
                    $exito = '¡Gracias por contactarnos! Hemos recibido tu contacto, nos comunicaremos contigo a la brevedad.';
                } else {
                    $error = 'No se pudo enviar el formulario, inténtalo nuevamente.';
                }
            }
        ?>

    <!-- TITULO MINIMODAL EXITO -->

        <!-- etiqueta php: mensaje de modal exito al enviar -->
        <?php if (!empty($exito)): ?>

            <div class="modal exito_contenedor">
                <div class="modal_exito_contenido">
                    <span class="modal_exito_cerrar">&times;</span>
                    <p><?php echo htmlspecialchars($exito); ?></p>
                </div>
            </div>

        <?php endif; ?>

    
    <!-- TITULO MINIMODAL ERROR -->

        <!-- etiqueta php: mensaje de modal error al enviar -->
        <?php if (!empty($error)): ?>

            <div class="modal error_contenedor">
                <div class="modal_error_contenido">
                    <span class="modal_error_cerrar">&times;</span>
                    <p><?php echo htmlspecialchars($error); ?></p>
                </div>
            </div>

        <?php endif; ?>
        


        <!-- TITULO FORMULARIO DE CONTACTO -->

            <!-- div contenedor para el formulario necesario para posicionar los elementos interiores -->
            <div class="formulario_contenedor">

                <!-- formulario de contacto -->
                <form class="formulario_contacto" id="formularioContacto" method="post">

                    <!-- titulo del formulario -->
                    <h2 class="formulario_titulo">COMPLETE EL FORMULARIO DE CONTACTO CON SUS DATOS</h2>

                    <!-- titulo de la casilla input 1 -->
                    <label for="nombre_apellido">Nombre y apellido</label>
                    <!-- casilla input para agregar datos -->
                    <input type="text" id="nombre_apellido" name="nombre_apellido" required autocomplete="off">

                    <!-- titulo de la casilla input 2 -->
                    <label for="email">Correo electrónico</label>
                    <!-- casilla input para agregar datos -->
                    <input type="email" id="email" name="email" required autocomplete="off">

                    <!-- titulo de la casilla input 3 -->
                    <label for="mensaje">Mensaje</label>
                    <!-- casilla textarea para agregar datos -->
                    <textarea id="mensaje" name="mensaje" rows="8"></textarea>

                    <!-- boton para enviar el formulario -->
                    <button type="submit" class="formulario_boton" id="botonEnviar">Enviar</button>

                </form>

            </div>

        <!-- Llama al archivo JS -->
        <script src="js/programa/contacto/contacto_contenido/formulario.js"></script>

    </body>
    
    
    </html>

<!-- -------------------------------
     -- INICIO CIERRE CONEXION BD --
     ------------------------------- -->
    <!-- <?php 
        // $mysqli->close();
    ?> -->
<!-- ----------------------------
     -- FIN CIERRE CONEXION BD --
     ---------------------------- -->	

<!-- ------------------------------------------------------------------------------------------------------------
    ---------------------------------------------- FIN formulario .PHP ------------------------------------------
    ------------------------------------------------------------------------------------------------------------- -->

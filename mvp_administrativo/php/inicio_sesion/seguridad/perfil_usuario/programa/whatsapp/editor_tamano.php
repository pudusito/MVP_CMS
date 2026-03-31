
<!-- ---------------------------------------------------------------------------------------------------------------
     ---------------------------------------------- INICIO editor_tamano .PHP --------------------------------------
     --------------------------------------------------------------------------------------------------------------- -->

<!-- ------------------------
     -- INICIO CONEXION BD --
     ------------------------ -->

<?php
    // crear conexión MySQL (host, usuario, contraseña, base de datos)
    $mysqli = new mysqli('localhost', 'user', 'contrasena', 'bd_name');

    // definir charset a utf8mb4 (tildes, emojis, caracteres especiales)
    $mysqli->set_charset("utf8mb4");
?>

<!-- ---------------------
     -- FIN CONEXION BD --
     --------------------- -->

<!DOCTYPE html>
<html lang="es">

<head>

    <!-- configuración de codificación del documento HTML -->
    <meta charset="UTF-8">

    <!-- configuración responsive para móviles -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- título de la pestaña del navegador -->
    <title>Editor Tamaño</title>

    <!-- TITULO CARGA DE ESTILOS -->

        <!-- carga CSS del editor tamaño con anti-caché -->
        <link rel="stylesheet" href="/css/inicio_sesion/seguridad/perfil_usuario/programa/whatsapp/editor_tamano.css">

</head>

<!-- TITULO BODY -->
<body>

<?php
    // TITULO VALORES POR DEFECTO

        // definir valores por defecto (mismos que maneja whatsapp1.php)
        $tamano_boton_whatsapp         = 56;   // tamaño del botón flotante
        $tamano_logotipo_boton         = 58;   // tamaño del logo dentro del botón flotante
        $tamano_logotipo_chat          = 34;   // tamaño del logo en el encabezado del chat
        $tamano_ancho_chat             = 280;  // ancho del contenedor principal del chat (ventana_whatsapp)
        $tamano_relleno_encabezado     = 10;   // padding vertical del encabezado (encabezado_ventana)
        $tamano_alto_chat              = 180;  // alto del contenedor del chat (ventana_whatsapp)
        $tamano_boton_cerrar           = 21;   // tamaño del botón cerrar (X)
        $fondo_ventana_chat_zoom       = 100;  // zoom de la imagen de fondo del chat

    // TITULO OBTENCIÓN DE CONFIGURACIÓN (BD)

        // preparar consulta para leer tamaños guardados desde la tabla whatsapp1 (id=1)
        if ($sentencia_consulta = $mysqli->prepare("
            SELECT
                tam_boton,
                tam_logo_boton,
                tam_logo_chat,
                tam_chat_ancho,
                tam_header_padding,
                tam_chat_alto,
                tam_cerrar,
                fondo_ventana_chat_zoom
            FROM whatsapp1
            WHERE id = 1
            LIMIT 1
        ")) {

            // ejecutar la consulta preparada
            $sentencia_consulta->execute();

            // obtener resultado de la consulta
            $resultado_consulta = $sentencia_consulta->get_result();

            // obtener la fila (array asociativo) con los tamaños guardados
            $fila_tamanos = $resultado_consulta->fetch_assoc();

            // si existe una fila, sobreescribir los valores por defecto
            if ($fila_tamanos) {

                // si viene tam_boton, convertirlo a int y asignarlo
                if (isset($fila_tamanos["tam_boton"]))          $tamano_boton_whatsapp     = (int)$fila_tamanos["tam_boton"];

                // si viene tam_logo_boton, convertirlo a int y asignarlo
                if (isset($fila_tamanos["tam_logo_boton"]))     $tamano_logotipo_boton     = (int)$fila_tamanos["tam_logo_boton"];

                // si viene tam_logo_chat, convertirlo a int y asignarlo
                if (isset($fila_tamanos["tam_logo_chat"]))      $tamano_logotipo_chat      = (int)$fila_tamanos["tam_logo_chat"];

                // si viene tam_chat_ancho, convertirlo a int y asignarlo
                if (isset($fila_tamanos["tam_chat_ancho"]))     $tamano_ancho_chat         = (int)$fila_tamanos["tam_chat_ancho"];

                // si viene tam_header_padding, convertirlo a int y asignarlo
                if (isset($fila_tamanos["tam_header_padding"])) $tamano_relleno_encabezado = (int)$fila_tamanos["tam_header_padding"];

                // si viene tam_chat_alto, convertirlo a int y asignarlo
                if (isset($fila_tamanos["tam_chat_alto"]))      $tamano_alto_chat          = (int)$fila_tamanos["tam_chat_alto"];

                // si viene tam_cerrar, convertirlo a int y asignarlo
                if (isset($fila_tamanos["tam_cerrar"]))         $tamano_boton_cerrar       = (int)$fila_tamanos["tam_cerrar"];

                // si viene fondo_ventana_chat_zoom, convertirlo a int y asignarlo
                if (isset($fila_tamanos["fondo_ventana_chat_zoom"])) $fondo_ventana_chat_zoom = (int)$fila_tamanos["fondo_ventana_chat_zoom"];
            }

            // cerrar statement para liberar recursos
            $sentencia_consulta->close();
        }
?>

<!-- TITULO CONTENEDOR PRINCIPAL EDITOR TAMAÑO -->

    <!-- contenedor principal del editor -->
    <div class="contenedor_editor_tamano_whatsapp">

        <!-- TITULO ENCABEZADO DEL EDITOR -->

            <!-- encabezado del módulo -->
            <div class="titulo_editor_tamano_whatsapp">
                <p>EDITOR DE TAMAÑO</p>
            </div>

        <!-- TITULO CONTROLES DE TAMAÑO (SELECTOR + SLIDERS) -->

            <!-- contenedor de todos los controles -->
            <div class="bloque_controles_tamano_whatsapp">

                <!-- TITULO SELECTOR DE OBJETO A EDITAR -->

                    <!-- etiqueta del selector -->
                    <label class="etiqueta_selector_tamano_whatsapp" for="selector_tamano_objetivo">¿Qué quieres cambiar?</label>

                    <!-- selector principal -->
                    <select class="selector_tamano_whatsapp" id="selector_tamano_objetivo">
                        <option value="tam_boton">Tamaño botón flotante</option>
                        <option value="tam_logo_boton">Tamaño logo botón</option>
                        <option value="tam_logo_chat">Tamaño logo chat</option>
                        <option value="tam_chat_ancho">Ancho del Chat</option>
                        <option value="tam_header_padding">Alto del Titulo</option>
                        <option value="tam_chat_alto">Alto del Chat</option>

                        <!-- opción especial: solo se mostrará si existe una imagen de fondo activa en el cuerpo del chat -->
                        <option value="fondo_ventana_chat_zoom" hidden>Zoom imagen de fondo</option>

                        <option value="tam_cerrar">Tamaño botón cerrar (X)</option>
                    </select>

                <!-- TITULO SLIDERS -->

                    <!-- grupo tam_boton (solo input numérico + rango permitido) -->
                    <div class="grupo_selector_tamano" data-campo="tam_boton">

                        <div class="valor_tamano_whatsapp">
                            <input type="number" class="input_tamano_whatsapp" id="numero_tamano_boton_iframe" min="40" max="90" step="1" value="<?= (int)$tamano_boton_whatsapp ?>">
                            <span class="texto_pixeles_whatsapp">px</span>
                        </div>

                        <!-- texto informativo: muestra el rango permitido -->
                        <div class="rango_tamano_whatsapp">Rango permitido: 40-90 px</div>

                    </div>

                    <!-- grupo tam_logo_boton (solo input numérico + rango permitido) -->
                    <div class="grupo_selector_tamano" data-campo="tam_logo_boton">

                        <div class="valor_tamano_whatsapp">
                            <input type="number" class="input_tamano_whatsapp" id="numero_tamano_logotipo_boton_iframe" min="24" max="110" step="1" value="<?= (int)$tamano_logotipo_boton ?>">
                            <span class="texto_pixeles_whatsapp">px</span>
                        </div>

                        <!-- texto informativo: muestra el rango permitido -->
                        <div class="rango_tamano_whatsapp">Rango permitido: 24-110 px</div>

                    </div>

                    <!-- grupo tam_logo_chat (solo input numérico + rango permitido) -->
                    <div class="grupo_selector_tamano" data-campo="tam_logo_chat">

                        <div class="valor_tamano_whatsapp">
                            <input type="number" class="input_tamano_whatsapp" id="numero_tamano_logotipo_chat_iframe" min="18" max="70" step="1" value="<?= (int)$tamano_logotipo_chat ?>">
                            <span class="texto_pixeles_whatsapp">px</span>
                        </div>

                        <!-- texto informativo: muestra el rango permitido -->
                        <div class="rango_tamano_whatsapp">Rango permitido: 18-70 px</div>

                    </div>

                    <!-- grupo tam_chat_ancho (solo input numérico + rango permitido) -->
                    <div class="grupo_selector_tamano" data-campo="tam_chat_ancho">

                        <div class="valor_tamano_whatsapp">
                            <input type="number" class="input_tamano_whatsapp" id="numero_tamano_ancho_chat_iframe" min="220" max="420" step="1" value="<?= (int)$tamano_ancho_chat ?>">
                            <span class="texto_pixeles_whatsapp">px</span>
                        </div>

                        <!-- texto informativo: muestra el rango permitido -->
                        <div class="rango_tamano_whatsapp">Rango permitido: 220-420 px</div>

                    </div>

                    <!-- grupo tam_header_padding (solo input numérico + rango permitido) -->
                    <div class="grupo_selector_tamano" data-campo="tam_header_padding">

                        <div class="valor_tamano_whatsapp">
                            <input type="number" class="input_tamano_whatsapp" id="numero_tamano_relleno_encabezado_iframe" min="6" max="26" step="1" value="<?= (int)$tamano_relleno_encabezado ?>">
                            <span class="texto_pixeles_whatsapp">px</span>
                        </div>

                        <!-- texto informativo: muestra el rango permitido -->
                        <div class="rango_tamano_whatsapp">Rango permitido: 6-26 px</div>

                    </div>

                    <!-- grupo tam_chat_alto (solo input numérico + rango permitido) -->
                    <div class="grupo_selector_tamano" data-campo="tam_chat_alto">

                        <div class="valor_tamano_whatsapp">
                            <input type="number" class="input_tamano_whatsapp" id="numero_tamano_alto_chat_iframe" min="160" max="300" step="1" value="<?= (int)$tamano_alto_chat ?>">
                            <span class="texto_pixeles_whatsapp">px</span>
                        </div>

                        <!-- texto informativo: muestra el rango permitido -->
                        <div class="rango_tamano_whatsapp">Rango permitido: 160-300 px</div>

                    </div>

                    <!-- grupo fondo_ventana_chat_zoom (solo input numérico + rango permitido) -->
                    <div class="grupo_selector_tamano grupo_selector_tamano_oculto" data-campo="fondo_ventana_chat_zoom" id="grupo_zoom_fondo_ventana_chat">

                        <div class="valor_tamano_whatsapp">
                            <input
                                type="number"
                                class="input_tamano_whatsapp"
                                id="numero_zoom_fondo_ventana_chat_iframe"
                                min="40"
                                max="220"
                                step="1"
                                value="<?= (int)$fondo_ventana_chat_zoom ?>"
                            >
                            <span class="texto_pixeles_whatsapp">%</span>
                        </div>

                        <div class="rango_tamano_whatsapp">Rango permitido: 40-220 %</div>

                    </div>

                    <!-- grupo tam_cerrar (solo input numérico + rango permitido) -->
                    <div class="grupo_selector_tamano" data-campo="tam_cerrar">

                        <div class="valor_tamano_whatsapp">
                            <input type="number" class="input_tamano_whatsapp" id="numero_tamano_boton_cerrar_iframe" min="16" max="30" step="1" value="<?= (int)$tamano_boton_cerrar ?>">
                            <span class="texto_pixeles_whatsapp">px</span>
                        </div>

                        <!-- texto informativo: muestra el rango permitido -->
                        <div class="rango_tamano_whatsapp">Rango permitido: 16-30 px</div>

                    </div>

            </div>

    </div>

<!-- TITULO VARIABLES PARA JAVASCRIPT -->

<script>

    // objeto global con valores iniciales para el JS
    window.tamano_inicial_whatsapp = {

        // estos valores se pasan desde PHP a JS para que el editor tenga los tamaños actuales al cargar
        tam_boton: <?= json_encode((int)$tamano_boton_whatsapp) ?>,
        tam_logo_boton: <?= json_encode((int)$tamano_logotipo_boton) ?>,
        tam_logo_chat: <?= json_encode((int)$tamano_logotipo_chat) ?>,
        tam_chat_ancho: <?= json_encode((int)$tamano_ancho_chat) ?>,
        tam_header_padding: <?= json_encode((int)$tamano_relleno_encabezado) ?>,
        tam_chat_alto: <?= json_encode((int)$tamano_alto_chat) ?>,
        tam_cerrar: <?= json_encode((int)$tamano_boton_cerrar) ?>,
        fondo_ventana_chat_zoom: <?= json_encode((int)$fondo_ventana_chat_zoom) ?>

    };

</script>

<!-- TITULO CARGA DE JAVASCRIPT -->

    <!-- carga JS del editor tamaño -->
    <script src="/js/inicio_sesion/seguridad/perfil_usuario/programa/whatsapp/editor_tamano.js"></script>

</body>
</html>

<!-- -------------------------------
     -- INICIO CIERRE CONEXION BD --
     ------------------------------- -->

<?php
    // if (isset($mysqli)) {
    //     $mysqli->close();
    // }
?>

<!-- ----------------------------
     -- FIN CIERRE CONEXION BD --
     ---------------------------- -->

<!-- ---------------------------------------------------------------------------------------------------------------
     ------------------------------------- FIN ITred Spa editor_tamano .PHP ----------------------------------------
     --------------------------------------------------------------------------------------------------------------- -->

<!--
Sitio Web Creado por ITred Spa.
Direccion: Guido Reni #4190
Pedro Aguirre Cerda - Santiago - Chile
contacto@itred.cl o itred.spa@gmail.com
https://www.itred.cl
Creado, Programado y Diseñado por ITred Spa.
BPPJ
-->
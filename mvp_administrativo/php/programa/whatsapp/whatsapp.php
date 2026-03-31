
<!-- ------------------------------------------------------------------------------------------------------------
     ----------------------------------------------- INICIO whatsapp .PHP ---------------------------------------
     ------------------------------------------------------------------------------------------------------------ -->

<!-- ------------------------
     -- INICIO CONEXION BD --
     ------------------------ -->
<?php
    // Crea la conexión a la base de datos (servidor, usuario, clave, base de datos)
    $mysqli = new mysqli('localhost', 'user', 'contrasena', 'bd_name');

    // Establece el charset a utf8mb4 (soporta emojis y caracteres especiales)
    $mysqli->set_charset("utf8mb4");
?>
<!-- ---------------------
     -- FIN CONEXION BD --
     --------------------- -->

<!DOCTYPE html>
<html lang="es">

<head>

    <!-- Define codificación de caracteres -->
    <meta charset="UTF-8">

    <!-- Permite responsive en móviles -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- título de la página -->
    <title>WhatsApp</title>

    <!-- Llama al archivo CSS del módulo whatsapp -->
    <link rel="stylesheet" href="css/programa/whatsapp/whatsapp.css">

</head>

<body>

<!-- TITULO OBTENCIÓN DE DATOS -->

<?php
    // Prepara la consulta SQL para traer toda la configuración desde la tabla whatsapp1
    $sentencia_consulta = $mysqli->prepare("
        SELECT *
        FROM whatsapp
        WHERE id = 1
        LIMIT 1
    ");

    // Ejecuta la consulta preparada
    $sentencia_consulta->execute();

    // Obtiene el resultado de la consulta
    $resultado_consulta = $sentencia_consulta->get_result();

    // Convierte el resultado en arreglo asociativo (o arreglo vacío si no existe)
    $configuracion_whatsapp = $resultado_consulta->fetch_assoc() ?: [];

    // Cierra la sentencia de consulta
    $sentencia_consulta->close();
?>

<!-- TITULO LOGOS (FALLBACKS) -->

<?php
    // Define un logo por defecto por si la BD no trae logo
    $ruta_logotipo_respaldo = "imagenes/programa/whatsapp/whatsapp_icon.png";

    // Si existe logo en la BD lo usa, si no usa el fallback
    $ruta_logotipo_chat = !empty($configuracion_whatsapp["logo_chat"])
        ? $configuracion_whatsapp["logo_chat"]
        : $ruta_logotipo_respaldo;

    // Si existe imagen redonda en la BD la usa, si no reutiliza el logo principal
    $ruta_imagen_redonda = !empty($configuracion_whatsapp["imagen_redonda"])
        ? $configuracion_whatsapp["imagen_redonda"]
        : $ruta_logotipo_chat;
?>

<!-- TITULO VALORES POR DEFECTO -->

<?php
    // Define valores base para evitar errores si algún campo no existe o viene vacío
    $configuracion_whatsapp["telefono"] = $configuracion_whatsapp["telefono"] ?? "";
    $configuracion_whatsapp["texto_boton"] = $configuracion_whatsapp["texto_boton"] ?? "TECSOL";
    $configuracion_whatsapp["titulo_chat"] = $configuracion_whatsapp["titulo_chat"] ?? "WhatsApp";
    $configuracion_whatsapp["mensaje"] = $configuracion_whatsapp["mensaje"] ?? "Hola 👋";
    $configuracion_whatsapp["texto_boton_chat"] = $configuracion_whatsapp["texto_boton_chat"] ?? "Abrir Chat";

    // Define estilos inline por defecto
    $configuracion_whatsapp["style_texto_boton"] = trim($configuracion_whatsapp["style_texto_boton"] ?? "");
    $configuracion_whatsapp["style_titulo_chat"] = trim($configuracion_whatsapp["style_titulo_chat"] ?? "");
    $configuracion_whatsapp["style_mensaje"] = trim($configuracion_whatsapp["style_mensaje"] ?? "");
    $configuracion_whatsapp["style_texto_boton_chat"] = trim($configuracion_whatsapp["style_texto_boton_chat"] ?? "");

    // Define colores por defecto
    $configuracion_whatsapp["color"] = $configuracion_whatsapp["color"] ?? "#25D366";
    $configuracion_whatsapp["color_fondo_ventana"] = $configuracion_whatsapp["color_fondo_ventana"] ?? "#f0f0f0";
    $configuracion_whatsapp["color_burbuja"] = $configuracion_whatsapp["color_burbuja"] ?? "#e1ffc7";
    $configuracion_whatsapp["color_boton_chat"] = $configuracion_whatsapp["color_boton_chat"] ?? "#25D366";
    $configuracion_whatsapp["color_qr"] = $configuracion_whatsapp["color_qr"] ?? "#25D366";
    $configuracion_whatsapp["color_texto_boton"] = $configuracion_whatsapp["color_texto_boton"] ?? "#ffffff";
    $configuracion_whatsapp["color_texto_mensaje"] = $configuracion_whatsapp["color_texto_mensaje"] ?? "#111111";
    $configuracion_whatsapp["color_texto_flotante"] = $configuracion_whatsapp["color_texto_flotante"] ?? "#1f1d1d";
    $configuracion_whatsapp["color_titulo_chat"] = $configuracion_whatsapp["color_titulo_chat"] ?? "#ffffff";
    $configuracion_whatsapp["color_cerrar_fondo"] = $configuracion_whatsapp["color_cerrar_fondo"] ?? "#b3cce5";

    // Define tamaños por defecto (convertidos a entero)
    $configuracion_whatsapp["tam_boton"] = (int)($configuracion_whatsapp["tam_boton"] ?? 56);
    $configuracion_whatsapp["tam_logo_boton"] = (int)($configuracion_whatsapp["tam_logo_boton"] ?? 58);
    $configuracion_whatsapp["tam_logo_chat"] = (int)($configuracion_whatsapp["tam_logo_chat"] ?? 34);
    $configuracion_whatsapp["tam_texto_flotante"] = (int)($configuracion_whatsapp["tam_texto_flotante"] ?? 14);
    $configuracion_whatsapp["tam_titulo_chat"] = (int)($configuracion_whatsapp["tam_titulo_chat"] ?? 14);
    $configuracion_whatsapp["tam_mensaje"] = (int)($configuracion_whatsapp["tam_mensaje"] ?? 17);
    $configuracion_whatsapp["tam_chat_ancho"] = (int)($configuracion_whatsapp["tam_chat_ancho"] ?? 280);
    $configuracion_whatsapp["tam_header_padding"] = (int)($configuracion_whatsapp["tam_header_padding"] ?? 10);
    $configuracion_whatsapp["tam_chat_alto"] = (int)($configuracion_whatsapp["tam_chat_alto"] ?? 180);

    // Define tamaño del botón cerrar con límites mínimos y máximos
    $configuracion_whatsapp["tam_cerrar"] = max(16, min(30, (int)($configuracion_whatsapp["tam_cerrar"] ?? 21)));

    // Define animación por defecto
    $configuracion_whatsapp["anim_boton"] = $configuracion_whatsapp["anim_boton"] ?? "ninguna";

    // Define configuración por defecto para la imagen de fondo del cuerpo del chat
    $configuracion_whatsapp["fondo_ventana_chat_imagen"] = $configuracion_whatsapp["fondo_ventana_chat_imagen"] ?? "";
    $configuracion_whatsapp["fondo_ventana_chat_imagen_activa"] = (int)($configuracion_whatsapp["fondo_ventana_chat_imagen_activa"] ?? 0);
    $configuracion_whatsapp["fondo_ventana_chat_posicion_x"] = (int)($configuracion_whatsapp["fondo_ventana_chat_posicion_x"] ?? 50);
    $configuracion_whatsapp["fondo_ventana_chat_posicion_y"] = (int)($configuracion_whatsapp["fondo_ventana_chat_posicion_y"] ?? 50);
    $configuracion_whatsapp["fondo_ventana_chat_zoom"] = (int)($configuracion_whatsapp["fondo_ventana_chat_zoom"] ?? 100);
?>

<!-- TITULO VARIABLES CSS (CONFIG DESDE BD) -->

<style>
    :root{

        /* color principal del módulo whatsapp */
        --whatsapp_color_principal: <?= htmlspecialchars($configuracion_whatsapp["color"] ?? "#25D366") ?>;

        /* color de fondo de la ventana del chat */
        --whatsapp_color_fondo_ventana: <?= htmlspecialchars($configuracion_whatsapp["color_fondo_ventana"] ?? "#f0f0f0") ?>;

        /* color de la burbuja del mensaje */
        --whatsapp_color_fondo_burbuja: <?= htmlspecialchars($configuracion_whatsapp["color_burbuja"] ?? "#e1ffc7") ?>;

        /* color del botón abrir chat */
        --whatsapp_color_boton_chat: <?= htmlspecialchars($configuracion_whatsapp["color_boton_chat"] ?? "#25D366") ?>;

        /* color del código QR */
        --whatsapp_color_codigo_qr: <?= htmlspecialchars($configuracion_whatsapp["color_qr"] ?? "#25D366") ?>;

        /* color del texto dentro del botón abrir chat */
        --whatsapp_color_texto_boton_chat: <?= htmlspecialchars($configuracion_whatsapp["color_texto_boton"] ?? "#ffffff") ?>;

        /* color del texto del mensaje dentro del chat */
        --whatsapp_color_texto_mensaje: <?= htmlspecialchars($configuracion_whatsapp["color_texto_mensaje"] ?? "#111111") ?>;

        /* color del texto flotante */
        --whatsapp_color_texto_flotante: <?= htmlspecialchars($configuracion_whatsapp["color_texto_flotante"] ?? "#1f1d1d") ?>;

        /* color del título del chat */
        --whatsapp_color_titulo_chat: <?= htmlspecialchars($configuracion_whatsapp["color_titulo_chat"] ?? "#ffffff") ?>;

        /* posición horizontal de la imagen de fondo del chat */
        --whatsapp_fondo_ventana_chat_posicion_x: <?= (int)($configuracion_whatsapp["fondo_ventana_chat_posicion_x"] ?? 50) ?>%;

        /* posición vertical de la imagen de fondo del chat */
        --whatsapp_fondo_ventana_chat_posicion_y: <?= (int)($configuracion_whatsapp["fondo_ventana_chat_posicion_y"] ?? 50) ?>%;

        /* zoom de la imagen de fondo del chat */
        --whatsapp_fondo_ventana_chat_zoom: <?= (int)($configuracion_whatsapp["fondo_ventana_chat_zoom"] ?? 100) ?>%;

        /* tamaño del botón flotante */
        --whatsapp_tamano_boton: <?= (int)($configuracion_whatsapp["tam_boton"] ?? 56) ?>px;

        /* tamaño del logo dentro del botón flotante */
        --whatsapp_tamano_logotipo_boton: <?= (int)($configuracion_whatsapp["tam_logo_boton"] ?? 58) ?>px;

        /* tamaño del logo dentro del chat */
        --whatsapp_tamano_logotipo_chat: <?= (int)($configuracion_whatsapp["tam_logo_chat"] ?? 34) ?>px;

        /* tamaño del texto flotante */
        --whatsapp_tamano_texto_flotante: <?= (int)($configuracion_whatsapp["tam_texto_flotante"] ?? 14) ?>px;

        /* tamaño del título del chat */
        --whatsapp_tamano_titulo_chat: <?= (int)($configuracion_whatsapp["tam_titulo_chat"] ?? 14) ?>px;

        /* tamaño del mensaje dentro del chat */
        --whatsapp_tamano_mensaje: <?= (int)($configuracion_whatsapp["tam_mensaje"] ?? 17) ?>px;

        /* ancho del chat */
        --whatsapp_tamano_ancho_chat: <?= (int)($configuracion_whatsapp["tam_chat_ancho"] ?? 280) ?>px;

        /* padding del encabezado del chat */
        --whatsapp_tamano_relleno_encabezado: <?= (int)($configuracion_whatsapp["tam_header_padding"] ?? 10) ?>px;

        /* alto del chat */
        --whatsapp_tamano_alto_chat: <?= (int)($configuracion_whatsapp["tam_chat_alto"] ?? 180) ?>px;

        /* color de fondo del botón cerrar */
        --whatsapp_color_fondo_boton_cerrar: <?= htmlspecialchars($configuracion_whatsapp["color_cerrar_fondo"] ?? "#b3cce5") ?>;

        /* tamaño del botón cerrar */
        --whatsapp_tamano_boton_cerrar: <?= max(16, min(30, (int)($configuracion_whatsapp["tam_cerrar"] ?? 21))) ?>px;
    }
</style>

<!-- TITULO INTERFAZ VISUAL WHATSAPP -->

<section id="whatsapp">

    <!-- contenedor principal del botón flotante -->
    <div class="whatsapp_float">

        <!-- fondo del texto flotante -->
        <div class="fondo-texto-flotante" id="fondo_texto_flotante">

            <!-- texto flotante configurable desde la base de datos -->
            <span
                id="texto_boton_flotante"
                style="<?= htmlspecialchars($configuracion_whatsapp["style_texto_boton"] ?? "") ?>"
            >
                <?= htmlspecialchars($configuracion_whatsapp["texto_boton"] ?? "TECSOL") ?>
            </span>

        </div>

        <!-- botón flotante que abre la ventana del chat -->
        <button
            class="boton_whatsapp flotante"
            id="abrir_whatsapp"
            type="button"
        >
            <!-- icono del botón flotante -->
            <img
                id="icono_boton_whatsapp"
                src="<?= htmlspecialchars($ruta_logotipo_chat) ?>"
                alt="WhatsApp"
            >
        </button>

    </div>

    <!-- TITULO VENTANA QR -->

    <!-- ventana emergente que muestra el código QR -->
    <div class="ventana_codigo_qr" id="ventana_codigo_qr">

        <!-- cuerpo interno de la ventana QR -->
        <div class="ventana_qr_cuerpo">

            <!-- imagen del QR que se genera dinámicamente desde JS -->
            <img
                class="imagen_codigo_qr"
                id="imagen_codigo_qr_vista_previa"
                alt="QR WhatsApp"
            >

        </div>

        <!-- flecha visual de la ventana QR -->
        <span class="qr_flecha"></span>

    </div>

    <!-- TITULO VENTANA PRINCIPAL DEL CHAT -->

    <!-- contenedor principal de la ventana del chat -->
    <div class="ventana_whatsapp" id="ventana_whatsapp">

        <!-- encabezado superior del chat -->
        <div class="encabezado_ventana">

            <!-- logo redondo del encabezado -->
            <img
                class="logo_whatsapp"
                id="logotipo_chat"
                src="<?= htmlspecialchars($ruta_imagen_redonda) ?>"
                alt="WhatsApp"
            >

            <!-- título del chat -->
            <span
                id="titulo_chat"
                style="<?= htmlspecialchars($configuracion_whatsapp["style_titulo_chat"] ?? "") ?>"
            >
                <?= htmlspecialchars($configuracion_whatsapp["titulo_chat"] ?? "WhatsApp") ?>
            </span>

            <!-- botón cerrar ventana -->
            <button
                class="cerrar_ventana"
                id="cerrar_whatsapp"
                type="button"
            >
                &times;
            </button>

        </div>

        <!-- cuerpo principal del chat -->
        <div
            class="cuerpo_ventana"
            id="cuerpo_ventana_chat"
        >

            <!-- burbuja del mensaje -->
            <div
                class="burbuja_mensaje bot"
                id="burbuja_chat"
            >
                <!-- texto del mensaje -->
                <span
                    id="mensaje_whatsapp"
                    style="<?= htmlspecialchars($configuracion_whatsapp["style_mensaje"] ?? "") ?>"
                >
                    <?= htmlspecialchars($configuracion_whatsapp["mensaje"] ?? "Hola 👋") ?>
                </span>
            </div>

            <!-- contenedor del botón abrir chat -->
            <div class="contenedor_boton">

                <!-- enlace que abre WhatsApp real -->
                <a
                    id="abrir_chat"
                    class="abrir_chat"
                    href="#"
                    target="_blank"
                    style="<?= htmlspecialchars($configuracion_whatsapp["style_texto_boton_chat"] ?? "") ?>"
                >
                    <!-- texto interno del botón -->
                    <span class="texto_interno_boton_chat_whatsapp">
                        <?= htmlspecialchars($configuracion_whatsapp["texto_boton_chat"] ?? "Abrir Chat") ?>
                    </span>
                </a>

            </div>

        </div>

    </div>

</section>

<!-- TITULO CONFIGURACION PARA JAVASCRIPT -->

<script>

    // Configuración pública simplificada para scripts que usen este objeto
    window.configuracion_whatsapp = {

        // datos principales del módulo
        telefono: <?= json_encode($configuracion_whatsapp["telefono"] ?? "") ?>,
        mensaje: <?= json_encode($configuracion_whatsapp["mensaje"] ?? "Hola 👋") ?>,
        animacion_boton: <?= json_encode($configuracion_whatsapp["anim_boton"] ?? "ninguna") ?>,

        // configuración de imagen de fondo del cuerpo del chat
        fondo_ventana_chat_imagen: <?= json_encode($configuracion_whatsapp["fondo_ventana_chat_imagen"] ?? "") ?>,
        fondo_ventana_chat_imagen_activa: <?= (int)($configuracion_whatsapp["fondo_ventana_chat_imagen_activa"] ?? 0) ?>,
        fondo_ventana_chat_posicion_x: <?= (int)($configuracion_whatsapp["fondo_ventana_chat_posicion_x"] ?? 50) ?>,
        fondo_ventana_chat_posicion_y: <?= (int)($configuracion_whatsapp["fondo_ventana_chat_posicion_y"] ?? 50) ?>,
        fondo_ventana_chat_zoom: <?= (int)($configuracion_whatsapp["fondo_ventana_chat_zoom"] ?? 100) ?>
    };

    // Configuración completa que también puede usar whatsapp.js
    window.WHATSAPP_CONFIG = {

        // datos básicos del módulo
        telefono: <?= json_encode($configuracion_whatsapp["telefono"] ?? "") ?>,
        mensaje: <?= json_encode($configuracion_whatsapp["mensaje"] ?? "Hola 👋") ?>,
        anim_boton: <?= json_encode($configuracion_whatsapp["anim_boton"] ?? "ninguna") ?>,

        // configuración de imagen de fondo del chat
        fondo_ventana_chat_imagen: <?= json_encode($configuracion_whatsapp["fondo_ventana_chat_imagen"] ?? "") ?>,
        fondo_ventana_chat_imagen_activa: <?= (int)($configuracion_whatsapp["fondo_ventana_chat_imagen_activa"] ?? 0) ?>,
        fondo_ventana_chat_posicion_x: <?= (int)($configuracion_whatsapp["fondo_ventana_chat_posicion_x"] ?? 50) ?>,
        fondo_ventana_chat_posicion_y: <?= (int)($configuracion_whatsapp["fondo_ventana_chat_posicion_y"] ?? 50) ?>,
        fondo_ventana_chat_zoom: <?= (int)($configuracion_whatsapp["fondo_ventana_chat_zoom"] ?? 100) ?>,

        // colores del módulo
        theme: {
            color: <?= json_encode($configuracion_whatsapp["color"] ?? "#25D366") ?>,
            color_fondo_ventana: <?= json_encode($configuracion_whatsapp["color_fondo_ventana"] ?? "#f0f0f0") ?>,
            color_burbuja: <?= json_encode($configuracion_whatsapp["color_burbuja"] ?? "#e1ffc7") ?>,
            color_boton_chat: <?= json_encode($configuracion_whatsapp["color_boton_chat"] ?? "#25D366") ?>,
            color_qr: <?= json_encode($configuracion_whatsapp["color_qr"] ?? "#25D366") ?>,
            color_texto_boton: <?= json_encode($configuracion_whatsapp["color_texto_boton"] ?? "#ffffff") ?>,
            color_texto_mensaje: <?= json_encode($configuracion_whatsapp["color_texto_mensaje"] ?? "#111111") ?>,
            color_texto_flotante: <?= json_encode($configuracion_whatsapp["color_texto_flotante"] ?? "#1f1d1d") ?>,
            color_titulo_chat: <?= json_encode($configuracion_whatsapp["color_titulo_chat"] ?? "#ffffff") ?>,
            color_cerrar_fondo: <?= json_encode($configuracion_whatsapp["color_cerrar_fondo"] ?? "#b3cce5") ?>
        },

        // tamaños configurables
        size: {
            tam_boton: <?= json_encode((int)($configuracion_whatsapp["tam_boton"] ?? 56)) ?>,
            tam_logo_boton: <?= json_encode((int)($configuracion_whatsapp["tam_logo_boton"] ?? 58)) ?>,
            tam_logo_chat: <?= json_encode((int)($configuracion_whatsapp["tam_logo_chat"] ?? 34)) ?>,
            tam_texto_flotante: <?= json_encode((int)($configuracion_whatsapp["tam_texto_flotante"] ?? 14)) ?>,
            tam_titulo_chat: <?= json_encode((int)($configuracion_whatsapp["tam_titulo_chat"] ?? 14)) ?>,
            tam_mensaje: <?= json_encode((int)($configuracion_whatsapp["tam_mensaje"] ?? 17)) ?>,
            tam_chat_ancho: <?= json_encode((int)($configuracion_whatsapp["tam_chat_ancho"] ?? 280)) ?>,
            tam_header_padding: <?= json_encode((int)($configuracion_whatsapp["tam_header_padding"] ?? 10)) ?>,
            tam_chat_alto: <?= json_encode((int)($configuracion_whatsapp["tam_chat_alto"] ?? 180)) ?>,
            tam_cerrar: <?= json_encode(max(16, min(30, (int)($configuracion_whatsapp["tam_cerrar"] ?? 21)))) ?>
        }
    };

</script>

<!-- TITULO ARCHIVO JAVASCRIPT -->

<script src="js/programa/whatsapp/whatsapp.js"></script>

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

<!-- ------------------------------------------------------------------------------------------------------------
     ----------------------------------------------- FIN whatsapp .PHP ------------------------------------------
     ------------------------------------------------------------------------------------------------------------ -->

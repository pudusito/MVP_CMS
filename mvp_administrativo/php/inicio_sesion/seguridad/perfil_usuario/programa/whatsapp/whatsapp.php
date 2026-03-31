
<!-- ------------------------------------------------------------------------------------------------------------
     ----------------------------------------------- INICIO whatsapp .PHP ---------------------------------------
     ------------------------------------------------------------------------------------------------------------ -->

<!-- ------------------------
     -- INICIO CONEXION BD --
     ------------------------ -->

<?php
    // Establece la conexión a la base de datos para cargar la configuración
    $mysqli = new mysqli('localhost', 'user', 'contrasena', 'bd_name');

    // Establece el charset utf8mb4 para soportar caracteres especiales
    $mysqli->set_charset("utf8mb4");
?>

<!-- ---------------------
     -- FIN CONEXION BD --
     --------------------- -->

<!DOCTYPE html>
<html lang="es">

<head>

    <!-- Define codificación UTF-8 -->
    <meta charset="UTF-8">

    <!-- Define viewport para responsive -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Título de la pestaña del navegador -->
    <title>Editor WhatsApp</title>

    <!-- CSS del editor admin -->
    <link rel="stylesheet" href="/css/inicio_sesion/seguridad/perfil_usuario/programa/whatsapp/whatsapp.css">

    <!-- CSS visual del whatsapp real -->
    <link rel="stylesheet" href="/css/programa/whatsapp/whatsapp.css">

</head>

<!-- TITULO BODY -->
<body>

<?php

    /* TITULO CONFIGURACIÓN BASE */

        // Inicia buffer de salida si no existe (evita que salga HTML/espacios)
        if (!ob_get_level()) { ob_start(); }

        // Verifica si la solicitud actual es POST (solo en POST se guarda)
        if (($_SERVER["REQUEST_METHOD"] ?? "") === "POST") {

            // Obtiene la acción enviada por POST
            $accion_solicitada = $_POST["accion"] ?? "";

            // Si la acción no es guardar, responder error y terminar
            if ($accion_solicitada !== "guardar") {

                while (ob_get_level()) {
                    @ob_end_clean();
                }

                echo "Acción inválida";
                exit;
            }

            // Verifica si la función subir_imagen no existe (evita redeclaración)
            if (!function_exists("subir_imagen")) {

                // Función para subir archivos de imagen y retornar ruta final
                function subir_imagen($clave_archivo, $ruta_destino_relativa) {

                    // Verifica que el archivo exista en $_FILES
                    if (!isset($_FILES[$clave_archivo])) {

                        // Retorna error si el archivo no llegó
                        return [false, "No llegó el archivo ($clave_archivo)"];
                    }

                    // Verifica estado de error del upload
                    if ($_FILES[$clave_archivo]['error'] !== UPLOAD_ERR_OK) {

                        // Retorna error de upload con código
                        return [false, "Error upload ($clave_archivo): " . $_FILES[$clave_archivo]['error']];
                    }

                    // Lista de MIME types permitidos
                    $tipos_permitidos = ['image/png','image/jpeg','image/webp','image/gif'];

                    // Ruta temporal del archivo subido
                    $ruta_temporal_archivo = $_FILES[$clave_archivo]['tmp_name'];

                    // Detecta MIME real del archivo (más seguro que confiar solo en extensión)
                    $tipo_mime_archivo = @mime_content_type($ruta_temporal_archivo);

                    // Verifica MIME válido y permitido
                    if (!$tipo_mime_archivo || !in_array($tipo_mime_archivo, $tipos_permitidos, true)) {

                        // Retorna error claro si el MIME no está permitido
                        return [false, "MIME no permitido: " . ($tipo_mime_archivo ?: "desconocido")];
                    }

                    // Obtiene la extensión original del archivo
                    $extension_archivo = pathinfo($_FILES[$clave_archivo]['name'], PATHINFO_EXTENSION);

                    // Limpia extensión para evitar caracteres extraños
                    $extension_archivo = strtolower(preg_replace('/[^a-z0-9]/i','', $extension_archivo));

                    // Si no hay extensión, usa png por defecto
                    if ($extension_archivo === "") $extension_archivo = "png";

                    // Construye la ruta absoluta del destino usando DOCUMENT_ROOT
                    $ruta_destino_absoluta = rtrim($_SERVER['DOCUMENT_ROOT'], "/") . $ruta_destino_relativa;

                    // Si la carpeta no existe, intenta crearla
                    if (!is_dir($ruta_destino_absoluta)) {
                        @mkdir($ruta_destino_absoluta, 0775, true);
                    }

                    // Genera nombre único para el archivo (fileKey + fecha + random)
                    $nombre_archivo_generado = $clave_archivo . "_" . date("Ymd_His") . "_" . mt_rand(1000,9999) . "." . $extension_archivo;

                    // Arma ruta absoluta final (servidor)
                    $ruta_destino_final_absoluta = rtrim($ruta_destino_absoluta, "/\\") . DIRECTORY_SEPARATOR . $nombre_archivo_generado;

                    // Arma ruta relativa final (para guardar en BD)
                    $ruta_destino_final_relativa = rtrim($ruta_destino_relativa, "/") . "/" . $nombre_archivo_generado;

                    // Mueve el archivo desde tmp al destino final
                    if (!move_uploaded_file($ruta_temporal_archivo, $ruta_destino_final_absoluta)) {

                        // Retorna error si no se pudo mover (permisos o ruta)
                        return [false, "No se pudo mover archivo a destino (permisos/ruta)"];
                    }

                    // Retorna ok y ruta relativa lista para usar/guardar
                    return [true, $ruta_destino_final_relativa];
                }
            }

            // Verifica si la función eliminar_archivo_whatsapp no existe
            if (!function_exists("eliminar_archivo_whatsapp")) {

                // Elimina un archivo físico solo si está dentro de la carpeta permitida
                function eliminar_archivo_whatsapp($ruta_relativa_archivo, $ruta_carpeta_permitida_relativa) {

                    // limpiar ruta
                    $ruta_relativa_archivo = trim((string)$ruta_relativa_archivo);
                    $ruta_carpeta_permitida_relativa = trim((string)$ruta_carpeta_permitida_relativa);

                    // si no hay ruta, no hace nada
                    if ($ruta_relativa_archivo === "") {
                        return false;
                    }

                    // ruta absoluta del archivo
                    $ruta_absoluta_archivo = rtrim($_SERVER["DOCUMENT_ROOT"], "/") . $ruta_relativa_archivo;

                    // ruta absoluta de la carpeta permitida
                    $ruta_absoluta_carpeta_permitida = rtrim($_SERVER["DOCUMENT_ROOT"], "/") . $ruta_carpeta_permitida_relativa;

                    // normalizar con realpath si existe
                    $ruta_real_archivo = realpath($ruta_absoluta_archivo);
                    $ruta_real_carpeta = realpath($ruta_absoluta_carpeta_permitida);

                    // si no existe archivo o carpeta, salir
                    if (!$ruta_real_archivo || !$ruta_real_carpeta) {
                        return false;
                    }

                    // seguridad: solo borrar si está dentro de la carpeta permitida
                    if (strpos($ruta_real_archivo, $ruta_real_carpeta) !== 0) {
                        return false;
                    }

                    // borrar archivo si existe físicamente
                    if (is_file($ruta_real_archivo)) {
                        return @unlink($ruta_real_archivo);
                    }

                    return false;
                }
            }

            // Verifica si la función son_rutas_distintas_whatsapp no existe
            if (!function_exists("son_rutas_distintas_whatsapp")) {

                // compara dos rutas relativas de forma simple
                function son_rutas_distintas_whatsapp($ruta_uno, $ruta_dos) {

                    // normalizar
                    $ruta_uno = trim((string)$ruta_uno);
                    $ruta_dos = trim((string)$ruta_dos);

                    // comparar
                    return $ruta_uno !== $ruta_dos;
                }
            }

            // obtener desde BD la ruta actualmente guardada del fondo
            $ruta_fondo_guardada_bd = "";

            // prepara consulta para obtener la ruta actual del fondo de ventana chat
            $sentencia_fondo_actual = $mysqli->prepare("
                SELECT fondo_ventana_chat_imagen
                FROM whatsapp
                WHERE id = 1
                LIMIT 1
            ");

            // ejecuta consulta y obtiene resultado para fondo actual (si la preparación fue exitosa)
            if ($sentencia_fondo_actual) {
                $sentencia_fondo_actual->execute();
                $resultado_fondo_actual = $sentencia_fondo_actual->get_result();
                $fila_fondo_actual = $resultado_fondo_actual ? $resultado_fondo_actual->fetch_assoc() : null;
                $ruta_fondo_guardada_bd = trim((string)($fila_fondo_actual["fondo_ventana_chat_imagen"] ?? ""));
                $sentencia_fondo_actual->close();
            }

            // Obtiene teléfono desde POST (limpia espacios)
            $telefono_whatsapp = trim($_POST["telefono"] ?? "");

            // Obtiene textos configurables del editor
            $texto_boton_flotante = trim($_POST["texto_boton"] ?? "TECSOL");
            $texto_titulo_chat = trim($_POST["titulo_chat"] ?? "WhatsApp");
            $texto_mensaje_chat = trim($_POST["mensaje"] ?? "Hola 👋");
            $texto_boton_chat = trim($_POST["texto_boton_chat"] ?? "Abrir chat");

            // Obtiene estilos en línea configurables (si se usan desde el editor)
            $estilo_texto_boton_flotante = trim($_POST["style_texto_boton"] ?? "");
            $estilo_titulo_chat = trim($_POST["style_titulo_chat"] ?? "");
            $estilo_mensaje_chat = trim($_POST["style_mensaje"] ?? "");
            $estilo_texto_boton_chat = trim($_POST["style_texto_boton_chat"] ?? "");

            // Obtiene colores configurables
            $color_principal_whatsapp = trim($_POST["color"] ?? "#25D366");
            $color_fondo_ventana_chat = trim($_POST["color_fondo_ventana"] ?? "#f0f0f0");
            $color_fondo_burbuja_chat = trim($_POST["color_burbuja"] ?? "#25D366");
            $color_boton_chat = trim($_POST["color_boton_chat"] ?? "#25D366");
            $color_codigo_qr = trim($_POST["color_qr"] ?? "#000000");
            $color_fondo_boton_cerrar = trim($_POST["color_cerrar_fondo"] ?? "#b3cce5");

            // Obtiene colores de textos configurables
            $color_texto_boton_chat = trim($_POST["color_texto_boton"] ?? "#ffffff");
            $color_texto_mensaje_chat = trim($_POST["color_texto_mensaje"] ?? "#111111");
            $color_texto_flotante = trim($_POST["color_texto_flotante"] ?? "#1f1d1d");
            $color_titulo_chat = trim($_POST["color_titulo_chat"] ?? "#ffffff");

            // Obtiene tamaños configurables (convertidos a int)
            $tamano_boton_whatsapp = (int)($_POST["tam_boton"] ?? 56);
            $tamano_logotipo_boton = (int)($_POST["tam_logo_boton"] ?? 58);
            $tamano_logotipo_chat = (int)($_POST["tam_logo_chat"] ?? 34);
            $tamano_texto_flotante = (int)($_POST["tam_texto_flotante"] ?? 14);
            $tamano_titulo_chat = (int)($_POST["tam_titulo_chat"] ?? 14);
            $tamano_mensaje_chat = (int)($_POST["tam_mensaje"] ?? 17);
            $tamano_ancho_chat = (int)($_POST["tam_chat_ancho"] ?? 280);
            $tamano_relleno_encabezado = (int)($_POST["tam_header_padding"] ?? 10);
            $tamano_alto_chat = (int)($_POST["tam_chat_alto"] ?? 180);
            $tamano_boton_cerrar = max(16, min(30, (int)($_POST["tam_cerrar"] ?? 21)));

            // Obtiene animación configurada del botón
            $animacion_boton = trim($_POST["anim_boton"] ?? "ninguna");

            // Obtiene rutas actuales de imágenes (por si no se suben nuevas)
            $ruta_actual_logotipo_chat = trim($_POST["logo_chat_actual"] ?? "");
            $ruta_actual_imagen_redonda = trim($_POST["imagen_redonda_actual"] ?? "");
            $ruta_actual_fondo_ventana_chat = trim($_POST["fondo_ventana_chat_imagen_actual"] ?? "");

            // Obtiene configuración del fondo de ventana chat
            $fondo_ventana_chat_imagen_activa = (int)($_POST["fondo_ventana_chat_imagen_activa"] ?? 0);
            $fondo_ventana_chat_posicion_x = (int)($_POST["fondo_ventana_chat_posicion_x"] ?? 50);
            $fondo_ventana_chat_posicion_y = (int)($_POST["fondo_ventana_chat_posicion_y"] ?? 50);
            $fondo_ventana_chat_zoom = (int)($_POST["fondo_ventana_chat_zoom"] ?? 100);

            // Define carpeta de subida relativa
            $carpeta_subidas_relativa = "/imagenes/inicio_sesion/seguridad/perfil_usuario/programa/whatsapp/nuevas_fotos";

            // Intenta subir nuevo logo del chat (si llegó archivo)
            [$subida_logotipo_correcta, $ruta_logotipo_subida] = subir_imagen("logo_chat_file", $carpeta_subidas_relativa);

            // Si se subió correctamente, reemplaza el logo actual
            if ($subida_logotipo_correcta && $ruta_logotipo_subida !== "") $ruta_actual_logotipo_chat = $ruta_logotipo_subida;

            // Intenta subir nueva imagen redonda (si llegó archivo)
            [$subida_imagen_redonda_correcta, $ruta_imagen_redonda_subida] = subir_imagen("imagen_redonda_file", $carpeta_subidas_relativa);

            // Si se subió correctamente, reemplaza la imagen redonda actual
            if ($subida_imagen_redonda_correcta && $ruta_imagen_redonda_subida !== "") $ruta_actual_imagen_redonda = $ruta_imagen_redonda_subida;

            // Intenta subir nueva imagen de fondo de la ventana chat (si llegó archivo)
            [$subida_fondo_ventana_chat_correcta, $ruta_fondo_ventana_chat_subida] = subir_imagen("fondo_ventana_chat_file", $carpeta_subidas_relativa);

            // Si el archivo llegó pero falló la subida, responder error real
            if (
                // si el archivo llegó pero no se subió correctamente, responder error específico (evita confusión con "no llegó el archivo")
                isset($_FILES["fondo_ventana_chat_file"]) &&

                // si el error no es "no se subió ningún archivo" (UPLOAD_ERR_NO_FILE), entonces sí hubo un intento de subida que falló por otro motivo
                ($_FILES["fondo_ventana_chat_file"]["error"] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE &&

                // y la subida no fue correcta, entonces responder error específico
                !$subida_fondo_ventana_chat_correcta
            ) {
                // limpiar cualquier salida previa
                while (ob_get_level()) {
                    @ob_end_clean();
                }

                // Responde error específico si el archivo llegó pero no se subió correctamente
                echo "Error fondo ventana chat: " . ($ruta_fondo_ventana_chat_subida ?: "archivo inválido o no permitido");
                exit;
            }

            // Si se subió correctamente, reemplaza la ruta actual del fondo
            if ($subida_fondo_ventana_chat_correcta && $ruta_fondo_ventana_chat_subida !== "") {

                // si había una imagen anterior distinta, borrarla físicamente
                if (
                    $ruta_fondo_guardada_bd !== "" &&
                    son_rutas_distintas_whatsapp($ruta_fondo_guardada_bd, $ruta_fondo_ventana_chat_subida)
                ) {
                    eliminar_archivo_whatsapp($ruta_fondo_guardada_bd, $carpeta_subidas_relativa);
                }

                // guardar nueva ruta como actual
                $ruta_actual_fondo_ventana_chat = $ruta_fondo_ventana_chat_subida;

                // activar fondo
                $fondo_ventana_chat_imagen_activa = 1;
            }

            // Si no hay ruta real de fondo, forzar desactivado para no guardar estado inconsistente
            if ($ruta_actual_fondo_ventana_chat === "") {
                $fondo_ventana_chat_imagen_activa = 0;
            }

            // Si el fondo quedó desactivado, borrar la imagen anterior y vaciar la ruta
            if ($fondo_ventana_chat_imagen_activa !== 1) {

                // si había una imagen anterior guardada, borrarla físicamente
                if ($ruta_fondo_guardada_bd !== "") {
                    eliminar_archivo_whatsapp($ruta_fondo_guardada_bd, $carpeta_subidas_relativa);
                }

                // vaciar ruta en BD
                $ruta_actual_fondo_ventana_chat = "";
            }

            // SQL UPDATE para guardar toda la configuración (fila id = 1)
            $consulta_actualizacion = "
                UPDATE whatsapp SET
                    telefono = ?,
                    texto_boton = ?,
                    logo_chat = ?,
                    imagen_redonda = ?,
                    titulo_chat = ?,
                    mensaje = ?,
                    texto_boton_chat = ?,

                    style_texto_boton = ?,
                    style_titulo_chat = ?,
                    style_mensaje = ?,
                    style_texto_boton_chat = ?,

                    color = ?,
                    color_fondo_ventana = ?,
                    color_burbuja = ?,
                    color_boton_chat = ?,
                    color_qr = ?,
                    color_texto_boton = ?,
                    color_texto_mensaje = ?,
                    color_texto_flotante = ?,
                    color_titulo_chat = ?,
                    color_cerrar_fondo = ?,

                    tam_boton = ?,
                    tam_logo_boton = ?,
                    tam_logo_chat = ?,
                    tam_texto_flotante = ?,
                    tam_titulo_chat = ?,
                    tam_mensaje = ?,
                    tam_chat_ancho = ?,
                    tam_header_padding = ?,
                    tam_chat_alto = ?,
                    tam_cerrar = ?,
                    anim_boton = ?,
                    fondo_ventana_chat_imagen = ?,
                    fondo_ventana_chat_imagen_activa = ?,
                    fondo_ventana_chat_posicion_x = ?,
                    fondo_ventana_chat_posicion_y = ?,
                    fondo_ventana_chat_zoom = ?
                WHERE id = 1
                LIMIT 1
            ";

            // Prepara el statement para evitar inyección SQL
            $sentencia_guardado = $mysqli->prepare($consulta_actualizacion);

            // Verifica si la preparación del statement fue exitosa
            if (!$sentencia_guardado) {

                // limpiar cualquier salida previa
                while (ob_get_level()) {
                    @ob_end_clean();
                }

                // Responde error si no se pudo preparar la consulta
                echo "Error al guardar";
                exit;
            }

            // Define tipos para bind_param
            $tipos_parametros = "sssssssssssssssssssssiiiiiiiiiissiiii";

            // Asocia parámetros al statement en el orden exacto del SQL
            $asociacion_parametros_correcta = $sentencia_guardado->bind_param(
                $tipos_parametros,

                $telefono_whatsapp,
                $texto_boton_flotante,
                $ruta_actual_logotipo_chat,
                $ruta_actual_imagen_redonda,
                $texto_titulo_chat,
                $texto_mensaje_chat,
                $texto_boton_chat,

                $estilo_texto_boton_flotante,
                $estilo_titulo_chat,
                $estilo_mensaje_chat,
                $estilo_texto_boton_chat,

                $color_principal_whatsapp,
                $color_fondo_ventana_chat,
                $color_fondo_burbuja_chat,
                $color_boton_chat,
                $color_codigo_qr,
                $color_texto_boton_chat,
                $color_texto_mensaje_chat,
                $color_texto_flotante,
                $color_titulo_chat,
                $color_fondo_boton_cerrar,

                $tamano_boton_whatsapp,
                $tamano_logotipo_boton,
                $tamano_logotipo_chat,
                $tamano_texto_flotante,
                $tamano_titulo_chat,
                $tamano_mensaje_chat,
                $tamano_ancho_chat,
                $tamano_relleno_encabezado,
                $tamano_alto_chat,
                $tamano_boton_cerrar,

                $animacion_boton,
                $ruta_actual_fondo_ventana_chat,
                $fondo_ventana_chat_imagen_activa,
                $fondo_ventana_chat_posicion_x,
                $fondo_ventana_chat_posicion_y,
                $fondo_ventana_chat_zoom
            );

            // Verifica si la asociación de parámetros fue exitosa
            if (!$asociacion_parametros_correcta) {

                // limpiar cualquier salida previa
                while (ob_get_level()) {
                    @ob_end_clean();
                }

                // Responde error si no se pudieron asociar los parámetros
                echo "Error al guardar";
                exit;
            }

            // Ejecuta el statement y verifica si fue exitoso
            if (!$sentencia_guardado->execute()) {

                // limpiar cualquier salida previa
                while (ob_get_level()) {
                    @ob_end_clean();
                }

                // Responde error si no se pudo ejecutar la consulta
                echo "Error al guardar";
                exit;
            }

            // Cierra statement
            $sentencia_guardado->close();

            // Cierra conexión de guardado
            $mysqli->close();

            // limpiar cualquier salida previa
			while (ob_get_level()) {
				@ob_end_clean();
			}

            // Responde OK
            echo "Guardado correctamente";
            exit;
        }
?>

<!-- TITULO OBTENCIÓN DE DATOS -->

    <?php

        // Prepara consulta para obtener la configuración guardada (id 1)
        $sentencia_consulta = $mysqli->prepare("
            SELECT *
            FROM whatsapp
            WHERE id = 1
            LIMIT 1
        ");

        // Ejecuta la consulta
        $sentencia_consulta->execute();

        // Obtiene el resultado de la consulta
        $resultado_consulta = $sentencia_consulta->get_result();

        // Guarda la configuración en array (o array vacío si no hay fila)
        $configuracion_whatsapp = $resultado_consulta->fetch_assoc() ?: [];

    ?>

<!-- TITULO LOGOS (FALLBACKS) -->

    <?php

        // Define logo por defecto si no existe en la base de datos
        $ruta_logotipo_respaldo = "/imagenes/programa/whatsapp/whatsapp_icon.png";

        // Usa el logo guardado en BD o usa el fallback
        $ruta_logotipo_chat = !empty($configuracion_whatsapp["logo_chat"]) ? $configuracion_whatsapp["logo_chat"] : $ruta_logotipo_respaldo;

        // Usa imagen redonda guardada o reutiliza logo principal
        $ruta_imagen_redonda = !empty($configuracion_whatsapp["imagen_redonda"]) ? $configuracion_whatsapp["imagen_redonda"] : $ruta_logotipo_chat;

    ?>

<!-- TITULO VALORES POR DEFECTO -->

    <?php

        // Define valores base para evitar undefined al usar el editor
        $configuracion_whatsapp["telefono"] = $configuracion_whatsapp["telefono"] ?? "";
        $configuracion_whatsapp["texto_boton"] = $configuracion_whatsapp["texto_boton"] ?? "TECSOL";
        $configuracion_whatsapp["titulo_chat"] = $configuracion_whatsapp["titulo_chat"] ?? "WhatsApp";
        $configuracion_whatsapp["mensaje"] = $configuracion_whatsapp["mensaje"] ?? "Hola 👋";
        $configuracion_whatsapp["texto_boton_chat"] = $configuracion_whatsapp["texto_boton_chat"] ?? "Abrir Chat";

        // Define colores por defecto si faltan
        $configuracion_whatsapp["color"] = $configuracion_whatsapp["color"] ?? "#25D366";
        $configuracion_whatsapp["color_fondo_ventana"] = $configuracion_whatsapp["color_fondo_ventana"] ?? "#f0f0f0";
        $configuracion_whatsapp["color_burbuja"] = $configuracion_whatsapp["color_burbuja"] ?? "#25D366";
        $configuracion_whatsapp["color_boton_chat"] = $configuracion_whatsapp["color_boton_chat"] ?? "#25D366";
        $configuracion_whatsapp["color_texto_boton"] = $configuracion_whatsapp["color_texto_boton"] ?? "#ffffff";
        $configuracion_whatsapp["color_qr"] = $configuracion_whatsapp["color_qr"] ?? "#000000";
        $configuracion_whatsapp["color_texto_mensaje"]  = $configuracion_whatsapp["color_texto_mensaje"] ?? "#111111";
        $configuracion_whatsapp["color_texto_flotante"] = $configuracion_whatsapp["color_texto_flotante"] ?? "#1f1d1d";
        $configuracion_whatsapp["color_titulo_chat"]    = $configuracion_whatsapp["color_titulo_chat"] ?? "#ffffff";

        // estilos inline por defecto
        $configuracion_whatsapp["style_texto_boton"]      = $configuracion_whatsapp["style_texto_boton"] ?? "";
        $configuracion_whatsapp["style_titulo_chat"]      = $configuracion_whatsapp["style_titulo_chat"] ?? "";
        $configuracion_whatsapp["style_mensaje"]          = $configuracion_whatsapp["style_mensaje"] ?? "";
        $configuracion_whatsapp["style_texto_boton_chat"] = $configuracion_whatsapp["style_texto_boton_chat"] ?? "";

        // Define configuración por defecto para imagen de fondo de la ventana del chat
        $configuracion_whatsapp["fondo_ventana_chat_imagen"] = $configuracion_whatsapp["fondo_ventana_chat_imagen"] ?? "";
        $configuracion_whatsapp["fondo_ventana_chat_imagen_activa"] = (int)($configuracion_whatsapp["fondo_ventana_chat_imagen_activa"] ?? 0);
        $configuracion_whatsapp["fondo_ventana_chat_posicion_x"] = (int)($configuracion_whatsapp["fondo_ventana_chat_posicion_x"] ?? 50);
        $configuracion_whatsapp["fondo_ventana_chat_posicion_y"] = (int)($configuracion_whatsapp["fondo_ventana_chat_posicion_y"] ?? 50);
        $configuracion_whatsapp["fondo_ventana_chat_zoom"] = (int)($configuracion_whatsapp["fondo_ventana_chat_zoom"] ?? 100);

        // Define tamaños por defecto (convertidos a int)
        $configuracion_whatsapp["tam_boton"] = (int)($configuracion_whatsapp["tam_boton"] ?? 56);
        $configuracion_whatsapp["tam_logo_boton"] = (int)($configuracion_whatsapp["tam_logo_boton"] ?? 58);
        $configuracion_whatsapp["tam_logo_chat"] = (int)($configuracion_whatsapp["tam_logo_chat"] ?? 34);
        $configuracion_whatsapp["tam_texto_flotante"] = (int)($configuracion_whatsapp["tam_texto_flotante"] ?? 14);
        $configuracion_whatsapp["tam_titulo_chat"] = (int)($configuracion_whatsapp["tam_titulo_chat"] ?? 14);
        $configuracion_whatsapp["tam_mensaje"] = (int)($configuracion_whatsapp["tam_mensaje"] ?? 17);
        $configuracion_whatsapp["tam_chat_ancho"] = (int)($configuracion_whatsapp["tam_chat_ancho"] ?? 280);
        $configuracion_whatsapp["tam_header_padding"] = (int)($configuracion_whatsapp["tam_header_padding"] ?? 10);
        $configuracion_whatsapp["tam_chat_alto"] = (int)($configuracion_whatsapp["tam_chat_alto"] ?? 180);

        // Define colores de botón cerrar por defecto
        $configuracion_whatsapp["color_cerrar_fondo"] = $configuracion_whatsapp["color_cerrar_fondo"] ?? "#b3cce5";
        $configuracion_whatsapp["tam_cerrar"] = max(16, min(30, (int)($configuracion_whatsapp["tam_cerrar"] ?? 21)));

        // Define animación por defecto
        $configuracion_whatsapp["anim_boton"] = $configuracion_whatsapp["anim_boton"] ?? "ninguna";
    ?>

<!-- TITULO VARIABLES CSS (CONFIG DESDE BD) -->

    <style>
        :root{

            /* colores configurables del whatsapp (desde BD) */
            --whatsapp_color_principal: <?= htmlspecialchars($configuracion_whatsapp["color"] ?? "#25D366") ?>;
            --whatsapp_color_fondo_ventana: <?= htmlspecialchars($configuracion_whatsapp["color_fondo_ventana"] ?? "#f0f0f0") ?>;
            --whatsapp_color_fondo_burbuja: <?= htmlspecialchars($configuracion_whatsapp["color_burbuja"] ?? "#e1ffc7") ?>;
            --whatsapp_color_boton_chat: <?= htmlspecialchars($configuracion_whatsapp["color_boton_chat"] ?? "#25D366") ?>;
            --whatsapp_color_codigo_qr: <?= htmlspecialchars($configuracion_whatsapp["color_qr"] ?? "#25D366") ?>;

            /* colores de textos configurables */
            --whatsapp_color_texto_boton_chat: <?= htmlspecialchars($configuracion_whatsapp["color_texto_boton"] ?? "#ffffff") ?>;
            --whatsapp_color_texto_mensaje: <?= htmlspecialchars($configuracion_whatsapp["color_texto_mensaje"] ?? "#111111") ?>;
            --whatsapp_color_texto_flotante: <?= htmlspecialchars($configuracion_whatsapp["color_texto_flotante"] ?? "#1f1d1d") ?>;
            --whatsapp_color_titulo_chat: <?= htmlspecialchars($configuracion_whatsapp["color_titulo_chat"] ?? "#ffffff") ?>;

            /* configuración de imagen de fondo para la ventana del chat */
            --whatsapp_fondo_ventana_chat_posicion_x: <?= (int)($configuracion_whatsapp["fondo_ventana_chat_posicion_x"] ?? 50) ?>%;
            --whatsapp_fondo_ventana_chat_posicion_y: <?= (int)($configuracion_whatsapp["fondo_ventana_chat_posicion_y"] ?? 50) ?>%;
            --whatsapp_fondo_ventana_chat_zoom: <?= (int)($configuracion_whatsapp["fondo_ventana_chat_zoom"] ?? 100) ?>%;

            /* tamaños configurables desde el editor */
            --whatsapp_tamano_boton: <?= (int)($configuracion_whatsapp["tam_boton"] ?? 56) ?>px;
            --whatsapp_tamano_logotipo_boton: <?= (int)($configuracion_whatsapp["tam_logo_boton"] ?? 58) ?>px;
            --whatsapp_tamano_logotipo_chat: <?= (int)($configuracion_whatsapp["tam_logo_chat"] ?? 34) ?>px;
            --whatsapp_tamano_texto_flotante: <?= (int)($configuracion_whatsapp["tam_texto_flotante"] ?? 14) ?>px;
            --whatsapp_tamano_titulo_chat: <?= (int)($configuracion_whatsapp["tam_titulo_chat"] ?? 14) ?>px;
            --whatsapp_tamano_mensaje: <?= (int)($configuracion_whatsapp["tam_mensaje"] ?? 17) ?>px;
            --whatsapp_tamano_ancho_chat: <?= (int)($configuracion_whatsapp["tam_chat_ancho"] ?? 280) ?>px;
            --whatsapp_tamano_relleno_encabezado: <?= (int)($configuracion_whatsapp["tam_header_padding"] ?? 10) ?>px;
            --whatsapp_tamano_alto_chat: <?= (int)($configuracion_whatsapp["tam_chat_alto"] ?? 180) ?>px;

            /* colores y tamaños del botón cerrar (X) configurables desde el editor */
            --whatsapp_color_fondo_boton_cerrar: <?= htmlspecialchars($configuracion_whatsapp["color_cerrar_fondo"] ?? "#b3cce5") ?>;
            --whatsapp_tamano_boton_cerrar: <?= max(16, min(30, (int)($configuracion_whatsapp["tam_cerrar"] ?? 21))) ?>px;
        }
    </style>

<!-- TITULO INTERFAZ DEL EDITOR (CARDS + PREVIEW) -->

<section class="editor_whatsapp">

    <!-- TITULO BARRA SUPERIOR (EDITORES + GUARDADO) -->
    <div class="barra_superior_editor_whatsapp">

        <!-- Área de editores: cada card carga un módulo dentro de un iframe -->
        <div class="barra_tarjetas_editor_whatsapp">

            <!-- Editor TEXTO (se abre por defecto con clase abierta) -->
            <div class="caja_tarjeta_editor_whatsapp caja_tarjeta_editor_whatsapp_abierta" data_tarjeta_editor="texto">
                <button class="cabecera_tarjeta_editor_whatsapp" type="button">
                    <span class="titulo_tarjeta_editor_whatsapp">TEXTO</span>
                </button>

                <!-- Iframe del módulo TEXTO (cache busting con time() para evitar versiones antiguas) -->
                <div class="cuerpo_tarjeta_editor_whatsapp cuerpo_tarjeta_editor_whatsapp_iframe">
                    <iframe
                        class="iframe_editor_texto_whatsapp"
                        id="iframe_editor_texto"
                        src="/php/inicio_sesion/seguridad/perfil_usuario/programa/whatsapp/editor_texto.php"
                        loading="lazy"
                        scrolling="no"
                    ></iframe>
                </div>
            </div>

            <!-- Editor COLOR -->
            <div class="caja_tarjeta_editor_whatsapp" data_tarjeta_editor="color">
                <button class="cabecera_tarjeta_editor_whatsapp" type="button">
                    <span class="titulo_tarjeta_editor_whatsapp">COLOR</span>
                </button>

                <!-- Iframe del módulo COLOR -->
                <div class="cuerpo_tarjeta_editor_whatsapp cuerpo_tarjeta_editor_whatsapp_iframe">
                    <iframe
                        class="iframe_editor_color_whatsapp"
                        id="iframe_editor_color"
                        src="/php/inicio_sesion/seguridad/perfil_usuario/programa/whatsapp/editor_color.php"
                        loading="lazy"
                        scrolling="no"
                    ></iframe>
                </div>
            </div>

            <!-- Editor IMAGEN -->
            <div class="caja_tarjeta_editor_whatsapp" data_tarjeta_editor="imagen">
                <button class="cabecera_tarjeta_editor_whatsapp" type="button">
                    <span class="titulo_tarjeta_editor_whatsapp">IMAGEN</span>
                </button>

                <!-- Iframe del módulo IMAGEN -->
                <div class="cuerpo_tarjeta_editor_whatsapp cuerpo_tarjeta_editor_whatsapp_iframe">
                    <iframe
                        class="iframe_editor_imagen_whatsapp"
                        id="iframe_editor_imagen"
                        src="/php/inicio_sesion/seguridad/perfil_usuario/programa/whatsapp/editor_imagen.php"
                        loading="lazy"
                        scrolling="no"
                    ></iframe>
                </div>
            </div>

            <!-- Editor ANIMACIÓN -->
            <div class="caja_tarjeta_editor_whatsapp" data_tarjeta_editor="animacion">
                <button class="cabecera_tarjeta_editor_whatsapp" type="button">
                    <span class="titulo_tarjeta_editor_whatsapp">ANIMACIÓN</span>
                </button>

                <!-- Iframe del módulo ANIMACIÓN -->
                <div class="cuerpo_tarjeta_editor_whatsapp cuerpo_tarjeta_editor_whatsapp_iframe">
                    <iframe
                        class="iframe_editor_animacion_whatsapp"
                        id="iframe_editor_animacion"
                        src="/php/inicio_sesion/seguridad/perfil_usuario/programa/whatsapp/editor_animacion.php"
                        loading="lazy"
                        scrolling="no"
                    ></iframe>
                </div>
            </div>

            <!-- Editor TAMAÑO -->
            <div class="caja_tarjeta_editor_whatsapp" data_tarjeta_editor="tamano">
                <button class="cabecera_tarjeta_editor_whatsapp" type="button">
                    <span class="titulo_tarjeta_editor_whatsapp">TAMAÑO</span>
                </button>

                <!-- Iframe del módulo TAMAÑO -->
                <div class="cuerpo_tarjeta_editor_whatsapp cuerpo_tarjeta_editor_whatsapp_iframe">
                    <iframe
                        class="iframe_editor_tamano_whatsapp"
                        id="iframe_editor_tamano"
                        src="/php/inicio_sesion/seguridad/perfil_usuario/programa/whatsapp/editor_tamano.php"
                        loading="lazy"
                        scrolling="no"
                    ></iframe>
                </div>
            </div>

        </div>

        <!-- Acciones del editor (guardar + estado visual) -->
        <div class="acciones_superiores_editor_whatsapp">
            <div class="acciones_superiores_editor_whatsapp_internas">

                <!-- Botón principal: lo usa el JS para disparar el guardado -->
                <button class="boton_editor_whatsapp boton_editor_whatsapp_guardar boton_editor_whatsapp_guardar_superior" id="boton_guardar_cambios" type="button">
                    Guardar Cambios
                </button>

                <!-- Estado: lo actualiza el JS (guardando/ok/error) -->
                <span class="estado_editor_whatsapp estado_editor_whatsapp_superior" id="estado_guardado_cambios">- - -</span>

            </div>
        </div>

    </div>

    <!-- Inputs ocultos: el JS usa estas rutas para previsualizar/restaurar logos sin recargar -->
    <input type="hidden" id="ruta_actual_logotipo_chat" value="<?= htmlspecialchars($ruta_logotipo_chat) ?>">
    <input type="hidden" id="ruta_actual_imagen_redonda" value="<?= htmlspecialchars($ruta_imagen_redonda) ?>">
    <input type="hidden" id="ruta_original_logotipo_chat" value="<?= htmlspecialchars($ruta_logotipo_respaldo) ?>">
    <input type="hidden" id="ruta_original_imagen_redonda" value="<?= htmlspecialchars($ruta_logotipo_respaldo) ?>">

    <!-- Input oculto para la ruta de la imagen de fondo de la ventana del chat (si se usa) -->
    <input type="hidden" id="ruta_actual_fondo_ventana_chat" value="<?= htmlspecialchars($configuracion_whatsapp["fondo_ventana_chat_imagen"] ?? "") ?>">

    <!-- TITULO VISTA PREVIA (WHATSAPP REAL) -->
    <main class="vista_previa_whatsapp vista_previa_whatsapp_centrada">

        <!-- Widget WhatsApp de preview (usa variables CSS + config desde BD) -->
        <section id="whatsapp" class="contenedor_integrado_whatsapp">

            <!-- contenedor principal del botón flotante de WhatsApp -->
            <div class="whatsapp_float" data_bloque_whatsapp="contenedor_flotante">

                <!-- fondo del texto flotante (burbuja que aparece junto al botón) -->
                <div class="fondo-texto-flotante" id="fondo_texto_boton_flotante" data_bloque_whatsapp="fondo_texto_flotante">

                    <!-- texto del botón flotante (editable desde el editor) -->    
                    <span
                        id="texto_boton_flotante"
                        data_texto_whatsapp="texto_boton_flotante"
                        style="<?= htmlspecialchars($configuracion_whatsapp["style_texto_boton"] ?? "") ?>"
                    >
                        <!-- texto visible del botón (desde BD o valor por defecto) -->
                        <?= htmlspecialchars($configuracion_whatsapp["texto_boton"] ?? "TECSOL") ?>
                    </span>

                </div>

                <!-- botón flotante que abre la ventana del chat -->
                <button
                    class="boton_whatsapp flotante"
                    id="abrir_whatsapp"
                    type="button"
                    data_bloque_whatsapp="boton_flotante"
                >
                    <!-- icono del botón (logo de WhatsApp configurable) -->
                    <img
                        id="icono_boton_whatsapp"
                        data_bloque_whatsapp="icono_flotante"
                        src="<?= htmlspecialchars($ruta_logotipo_chat) ?>"
                        alt="WhatsApp"
                    >
                </button>

            </div>

            <!-- Ventana QR (se muestra como tooltip/preview de QR, controlado por JS) -->
            <div class="ventana_codigo_qr" id="ventana_codigo_qr" data_bloque_whatsapp="ventana_codigo_qr">

                <!-- cuerpo interno de la ventana QR -->
                <div class="ventana_qr_cuerpo" data_bloque_whatsapp="cuerpo_codigo_qr">

                    <!-- imagen del código QR (se carga dinámicamente con JS) -->
                    <img
                        class="imagen_codigo_qr"
                        id="imagen_codigo_qr_vista_previa"
                        data_bloque_whatsapp="imagen_codigo_qr"
                        alt="QR WhatsApp"
                    >

                </div>

                <!-- flecha visual que apunta hacia el botón o elemento relacionado -->
                <span
                    class="qr_flecha"
                    data_bloque_whatsapp="flecha_codigo_qr"
                ></span>

            </div>

            <!-- contenedor principal de la ventana del chat de WhatsApp -->
            <div class="ventana_whatsapp" id="ventana_whatsapp" data_bloque_whatsapp="ventana_chat">

                <!-- encabezado superior del chat (logo + título + botón cerrar) -->
                <div class="encabezado_ventana" data_bloque_whatsapp="fondo_encabezado">

                    <!-- logo redondo del chat (configurable desde base de datos) -->
                    <img
                        class="logo_whatsapp"
                        id="logotipo_chat"
                        data_bloque_whatsapp="logotipo_encabezado"
                        src="<?= htmlspecialchars($ruta_imagen_redonda) ?>"
                        alt="WhatsApp"
                    >

                    <!-- título del chat (editable desde el editor) -->
                    <span
                        id="titulo_chat"
                        data_texto_whatsapp="titulo_chat"
                        style="<?= htmlspecialchars($configuracion_whatsapp["style_titulo_chat"] ?? "") ?>"
                    >
                        <!-- texto del título desde BD o valor por defecto -->
                        <?= htmlspecialchars($configuracion_whatsapp["titulo_chat"] ?? "WhatsApp") ?>
                    </span>

                    <!-- botón para cerrar la ventana del chat -->
                    <button
                        class="cerrar_ventana"
                        id="cerrar_whatsapp"
                        type="button"
                        data_bloque_whatsapp="boton_cerrar_encabezado"
                    >
                        <!-- símbolo de cierre -->
                        &times;
                    </button>

                </div>

                <!-- cuerpo principal del chat (mensajes + botón de acción) -->
                <div class="cuerpo_ventana" id="cuerpo_ventana_chat" data_bloque_whatsapp="cuerpo_chat">

                    <!-- burbuja del mensaje automático del bot -->
                    <div
                        class="burbuja_mensaje bot"
                        id="burbuja_chat"
                        data_bloque_whatsapp="burbuja_mensaje_uno"
                    >

                        <!-- texto del mensaje (editable desde el editor) -->
                        <span
                            id="mensaje_whatsapp"
                            data_texto_whatsapp="mensaje_whatsapp"
                            style="<?= htmlspecialchars($configuracion_whatsapp["style_mensaje"] ?? "") ?>"
                        >
                            <!-- contenido del mensaje desde BD o valor por defecto -->
                            <?= htmlspecialchars($configuracion_whatsapp["mensaje"] ?? "Hola 👋") ?>
                        </span>

                    </div>

                    <!-- contenedor del botón que abre WhatsApp real -->
                    <div class="contenedor_boton" data_bloque_whatsapp="contenedor_boton_chat">

                        <!-- enlace que abre el chat en WhatsApp (nueva pestaña) -->
                        <a
                            id="abrir_chat"
                            class="abrir_chat"
                            href="#"
                            target="_blank"
                            data_texto_whatsapp="abrir_chat"
                            style="<?= htmlspecialchars($configuracion_whatsapp["style_texto_boton_chat"] ?? "") ?>"
                        >
                            <!-- el JS actualiza dinámicamente el href para incluir el teléfono y mensaje configurados -->
                            <span class="texto_interno_boton_chat_whatsapp">

                                <!-- texto del botón desde BD o valor por defecto -->
                                <?= htmlspecialchars($configuracion_whatsapp["texto_boton_chat"] ?? "Abrir Chat") ?>

                            </span>
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- MARCO DINAMICO DE SELECCION -->
        <div id="marco_seleccion_whatsapp"></div>

    </main>

</section>

<!-- TITULO SCRIPTS Y CONFIGURACION FRONTEND -->
<script>

    // Activa el modo editor en el javascript
    window.modo_editor_administrador_whatsapp = true;

</script>

<script>

    // Configuración global de WhatsApp para el frontend (desde BD o valores por defecto)
    window.configuracion_whatsapp = {

        // estos campos mínimos se usan para la funcionalidad básica de la página (teléfono, mensaje y animación del botón)
        telefono: <?= json_encode($configuracion_whatsapp["telefono"] ?? "") ?>,
        mensaje: <?= json_encode($configuracion_whatsapp["mensaje"] ?? "Hola 👋") ?>,
        animacion_boton: <?= json_encode($configuracion_whatsapp["anim_boton"] ?? "ninguna") ?>,

        // campos adicionales que pueden ser usados por el JS para funcionalidades avanzadas o futuras (colores, tamaños, estilos, imagen de fondo del chat, etc.)
        fondo_ventana_chat_imagen: <?= json_encode($configuracion_whatsapp["fondo_ventana_chat_imagen"] ?? "") ?>,
        fondo_ventana_chat_imagen_activa: <?= (int)($configuracion_whatsapp["fondo_ventana_chat_imagen_activa"] ?? 0) ?>,
        fondo_ventana_chat_posicion_x: <?= (int)($configuracion_whatsapp["fondo_ventana_chat_posicion_x"] ?? 50) ?>,
        fondo_ventana_chat_posicion_y: <?= (int)($configuracion_whatsapp["fondo_ventana_chat_posicion_y"] ?? 50) ?>,
        fondo_ventana_chat_zoom: <?= (int)($configuracion_whatsapp["fondo_ventana_chat_zoom"] ?? 100) ?>,
    };

    // Configuración detallada de WhatsApp para el editor (incluye campos adicionales que no afectan la funcionalidad básica)
    window.WHATSAPP_CONFIG = {
        
        // estos campos mínimos se usan para la funcionalidad básica de la página (teléfono, mensaje y animación del botón)
        telefono: <?= json_encode($configuracion_whatsapp["telefono"] ?? "") ?>,
        mensaje: <?= json_encode($configuracion_whatsapp["mensaje"] ?? "Hola 👋") ?>,
        anim_boton: <?= json_encode($configuracion_whatsapp["anim_boton"] ?? "ninguna") ?>,

        // campos adicionales que pueden ser usados por el JS para funcionalidades avanzadas o futuras (colores, tamaños, estilos, imagen de fondo del chat, etc.)
        fondo_ventana_chat_imagen: <?= json_encode($configuracion_whatsapp["fondo_ventana_chat_imagen"] ?? "") ?>,
        fondo_ventana_chat_imagen_activa: <?= (int)($configuracion_whatsapp["fondo_ventana_chat_imagen_activa"] ?? 0) ?>,
        fondo_ventana_chat_posicion_x: <?= (int)($configuracion_whatsapp["fondo_ventana_chat_posicion_x"] ?? 50) ?>,
        fondo_ventana_chat_posicion_y: <?= (int)($configuracion_whatsapp["fondo_ventana_chat_posicion_y"] ?? 50) ?>,
        fondo_ventana_chat_zoom: <?= (int)($configuracion_whatsapp["fondo_ventana_chat_zoom"] ?? 100) ?>
    };

</script>

<!-- JS visual whatsapp -->
<script src="/js/programa/whatsapp/whatsapp.js"></script>

<!-- JS editor admin -->
<script src="/js/inicio_sesion/seguridad/perfil_usuario/programa/whatsapp/whatsapp.js"></script>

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
     ------------------------------------------------ FIN whatsapp .PHP -----------------------------------------
     ------------------------------------------------------------------------------------------------------------ -->

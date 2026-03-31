
<!-- ---------------------------------------------------------------------------------------------------------------
     --------------------------------------------- INICIO editor_animacion .PHP ------------------------------------
     --------------------------------------------------------------------------------------------------------------- -->

<!-- ------------------------
     -- INICIO CONEXION BD --
     ------------------------ -->

<?php
    // crear conexión a la base de datos (host, usuario, contraseña, base)
    $mysqli = new mysqli('localhost', 'user', 'contrasena', 'bd_name');

    // definir charset utf8mb4 para soportar tildes, emojis y caracteres especiales
    $mysqli->set_charset("utf8mb4");
?>

<!-- ---------------------
     -- FIN CONEXION BD --
     --------------------- -->

<!DOCTYPE html>
<html lang="es">

<head>

    <!-- codificación del documento -->
    <meta charset="UTF-8">

    <!-- configuración responsive -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- título de la pestaña -->
    <title>Editor Animación</title>

    <!-- cargar CSS del editor animación (anti-caché con time()) -->
    <link rel="stylesheet" href="/css/inicio_sesion/seguridad/perfil_usuario/programa/whatsapp/editor_animacion.css">

</head>

<!-- TITULO BODY -->
<body>

<?php

    // TITULO VALORES POR DEFECTO

        // definir animación por defecto si no existe registro en la BD
        $animacion_boton_flotante = "ninguna";

        // TITULO OBTENCIÓN DE CONFIGURACIÓN (BD)

        // intentar leer configuración desde la tabla whatsapp1 (registro id=1)
        if ($stmt = $mysqli->prepare("SELECT anim_boton FROM whatsapp1 WHERE id = 1 LIMIT 1")) {

            // ejecutar consulta preparada
            $stmt->execute();

            // obtener el resultado de la consulta
            $res = $stmt->get_result();

            // obtener la fila como array asociativo
            $row = $res->fetch_assoc();

            // si viene un valor no vacío, reemplazar el valor por defecto
            if (!empty($row["anim_boton"])) {

                // asignar animación guardada en BD
                $animacion_boton_flotante = $row["anim_boton"];
            }

            // cerrar statement para liberar recursos
            $stmt->close();
        }

    ?>

    <!-- TITULO CONTENEDOR PRINCIPAL EDITOR ANIMACIÓN -->

    <!-- contenedor principal del módulo dentro del iframe -->
    <div class="contenedor_animacion">

        <!-- TITULO ENCABEZADO DEL EDITOR -->

        <!-- encabezado del editor -->
        <div class="titulo_animacion">
            <p>EDITOR DE ANIMACIÓN</p>
        </div>

        <!-- TITULO CONTROLES DE ANIMACIÓN -->

        <!-- bloque que contiene label + select + ayuda -->
        <div class="bloque_animacion">

            <!-- label descriptivo del selector -->
            <label class="label_animacion" for="selector_animacion_boton_flotante">Animación del botón flotante</label>

            <!-- selector de animación (JS escucha el change) -->
            <select class="select_animacion" id="selector_animacion_boton_flotante">

                <!-- opción sin animación -->
                <option value="ninguna" <?= $animacion_boton_flotante === "ninguna" ? "selected" : "" ?>>Ninguna</option>

                <!-- opción latido -->
                <option value="latido" <?= $animacion_boton_flotante === "latido" ? "selected" : "" ?>>Latido</option>

                <!-- opción rebote -->
                <option value="rebote" <?= $animacion_boton_flotante === "rebote" ? "selected" : "" ?>>Rebote</option>

                <!-- opción shake -->
                <option value="shake" <?= $animacion_boton_flotante === "shake" ? "selected" : "" ?>>Shake</option>

            </select>

            <!-- texto de ayuda para el usuario -->
            <div class="hint_animacion">
                Esto se aplica al botón redondo (no al chat).
            </div>

        </div>

    </div>

    <!-- TITULO VARIABLES PARA JAVASCRIPT -->

    <!-- inyectar valor inicial al JS (para cargar estado y enviar al padre al iniciar) -->
    <script>

        // guardar animación inicial en variable global
        window.animacion_inicial_boton_whatsapp = <?= json_encode($animacion_boton_flotante) ?>;

    </script>

    <!-- TITULO CARGA DE JAVASCRIPT -->

    <!-- cargar JS del editor animación (anti-caché) -->
    <script src="/js/inicio_sesion/seguridad/perfil_usuario/programa/whatsapp/editor_animacion.js"></script>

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
     ------------------------------------ FIN ITred Spa editor_animacion .PHP --------------------------------------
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
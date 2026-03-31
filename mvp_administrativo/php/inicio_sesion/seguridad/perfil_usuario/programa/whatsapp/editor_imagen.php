
<!-- ---------------------------------------------------------------------------------------------------------------
     ----------------------------------------------- INICIO editor_imagen .PHP -------------------------------------
     --------------------------------------------------------------------------------------------------------------- -->

<!-- ------------------------
     -- INICIO CONEXION BD --
     ------------------------ -->

<?php
    // crear conexión a la base de datos
    $mysqli = new mysqli('localhost', 'user', 'contrasena', 'bd_name');

    // definir charset utf8mb4 para caracteres especiales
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
    <title>editor_imagen</title>

    <!-- carga CSS del editor imagen (con anti-caché) -->
    <link rel="stylesheet" href="/css/inicio_sesion/seguridad/perfil_usuario/programa/whatsapp/editor_imagen.css">

</head>

<!-- TITULO BODY -->
<body>

<!-- TITULO CONTENEDOR PRINCIPAL EDITOR DE IMAGEN -->

<div class="contenedor_principal_editor_imagen_whatsapp">

    <!-- TITULO ENCABEZADO DEL EDITOR -->

        <!-- título principal del módulo -->
        <div class="titulo_editor_imagen_whatsapp">
            <p>EDITOR DE IMAGEN</p>
        </div>

    <!-- TITULO SUBIDA LOGO BOTÓN FLOTANTE -->

        <!-- sección para subir logo del botón flotante -->
        <div class="seccion_editor_imagen_whatsapp">

            <div class="contenedor_subida_imagen_whatsapp">

                <!-- etiqueta descriptiva -->
                <label class="etiqueta_editor_imagen_whatsapp">Logo botón flotante</label>

                <div class="fila_subida_imagen_whatsapp">

                    <!-- botón personalizado para abrir selector de archivos -->
                    <button type="button" class="boton_subir_imagen_whatsapp" id="boton_elegir_logo_boton_flotante_whatsapp">

                        <!-- icono del botón -->
                        <img src="/imagenes/inicio_sesion/seguridad/perfil_usuario/programa/whatsapp/iconos_editor_color/editor_color_img3.png" alt="subir">

                        <!-- tooltip al pasar el mouse -->
                        <span class="tooltip_subir_imagen_whatsapp">Subir imagen</span>

                    </button>

                    <!-- input file oculto (se activa desde JS) -->
                    <input type="file" id="archivo_logo_boton_flotante_whatsapp" accept="image/*" style="display:none;">

                </div>

            </div>

        </div>

    <!-- TITULO SUBIDA LOGO CABECERA CHAT -->

        <!-- sección para subir logo del encabezado del chat -->
        <div class="seccion_editor_imagen_whatsapp">

            <div class="contenedor_subida_imagen_whatsapp">

                <!-- etiqueta descriptiva -->
                <label class="etiqueta_editor_imagen_whatsapp">Logo cabecera chat (redondo)</label>

                <div class="fila_subida_imagen_whatsapp">

                    <!-- botón para seleccionar imagen -->
                    <button type="button" class="boton_subir_imagen_whatsapp" id="boton_elegir_logo_cabecera_chat_whatsapp">

                        <!-- icono del botón -->
                        <img src="/imagenes/inicio_sesion/seguridad/perfil_usuario/programa/whatsapp/iconos_editor_color/editor_color_img3.png" alt="subir">

                        <!-- tooltip -->
                        <span class="tooltip_subir_imagen_whatsapp">Subir imagen</span>

                    </button>

                    <!-- input file oculto -->
                    <input type="file" id="archivo_logo_cabecera_chat_whatsapp" accept="image/*" style="display:none;">

                </div>

            </div>

        </div>


    <!-- TITULO SUBIDA FONDO VENTANA CHAT -->

        <!-- sección para subir imagen de fondo de la ventana del chat -->
        <div class="seccion_editor_imagen_whatsapp">

            <div class="contenedor_subida_imagen_whatsapp">

                <!-- etiqueta descriptiva -->
                <label class="etiqueta_editor_imagen_whatsapp">Fondo ventana chat</label>

                <div class="fila_subida_imagen_whatsapp">

                    <!-- botón para seleccionar imagen de fondo -->
                    <button type="button" class="boton_subir_imagen_whatsapp" id="boton_elegir_fondo_ventana_chat_whatsapp">

                        <!-- icono del botón -->
                        <img src="/imagenes/inicio_sesion/seguridad/perfil_usuario/programa/whatsapp/iconos_editor_color/editor_color_img3.png" alt="subir">

                        <!-- tooltip -->
                        <span class="tooltip_subir_imagen_whatsapp">Subir imagen</span>

                    </button>

                    <!-- input file oculto -->
                    <input type="file" id="archivo_fondo_ventana_chat_whatsapp" accept="image/*" style="display:none;">

                </div>

            </div>

        </div>

    <!-- TITULO ACCIONES (RESTAURAR / ORIGINALES) -->

        <!-- sección de botones de acciones -->
        <div class="seccion_editor_imagen_whatsapp">

            <div class="contenedor_acciones_imagen_whatsapp">

                <!-- botón restaurar cambios actuales -->
                <button type="button" class="boton_restaurar_imagen_whatsapp" id="boton_restaurar_cambios_imagen_whatsapp">

                    <!-- icono -->
                    <img src="/imagenes/inicio_sesion/seguridad/perfil_usuario/programa/whatsapp/iconos_editor_boton/icono_imagen_fondo.png" alt="reset">

                    <!-- texto del botón -->
                    <span class="texto_boton_accion_imagen_whatsapp">Restaurar cambios</span>

                </button>

                <!-- botón cargar iconos originales -->
                <button type="button" class="boton_originales_imagen_whatsapp" id="boton_iconos_originales_imagen_whatsapp">

                    <!-- icono original de WhatsApp -->
                    <img src="/imagenes/programa/whatsapp/whatsapp_icon.png" alt="whatsapp">

                    <!-- texto -->
                    <span class="texto_boton_accion_imagen_whatsapp">Iconos originales</span>

                </button>

            </div>

        </div>

</div>

<!-- TITULO CARGA DE JAVASCRIPT -->

<!-- carga JS del editor imagen (anti-caché) -->
<script src="/js/inicio_sesion/seguridad/perfil_usuario/programa/whatsapp/editor_imagen.js"></script>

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

<!-- ------------------------------------------------------------------------------------------------------------------
     ------------------------------------------------ FIN editor_imagen .PHP ------------------------------------------
     ------------------------------------------------------------------------------------------------------------------ -->

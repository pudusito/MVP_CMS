
<!-- ---------------------------------------------------------------------------------------------------------------
     ----------------------------------------------- INICIO editor_color .PHP --------------------------------------
     --------------------------------------------------------------------------------------------------------------- -->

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

    <title>Editor Color</title>

    <!-- Llama al archivo CSS correcto -->
    <link rel="stylesheet" href="/css/inicio_sesion/seguridad/perfil_usuario/programa/whatsapp/editor_color.css">
</head>

<!-- TITULO BODY -->
<body>

    <!-- TITULO FONDO COLOR -->
    <div class="contenedor_cambiar_fondo">

        <!-- TITULO EDITOR COLOR -->
        <div class="titulo_fondo">
            <p>EDITOR DE COLOR</p>
        </div>

        <!-- TITULO BOTON MODAL -->
         
        <!-- Contenedor que agrupa todos los botones en una sola fila -->
        <div class="fila_botones_fondo">

            <!-- Contenedor para el botón de abrir el modal de color -->
            <div class="contenedor_boton_agregar_color">
                <button id="boton_abrir_modal_color" type="button">
                    <img src="/imagenes/inicio_sesion/seguridad/perfil_usuario/programa/whatsapp/iconos_editor_color/editor_color_img1.png" alt="Rueda de color">
                </button>
                <span class="tooltiptext">Agregar color</span>
            </div>

        </div>

        <!-- TITULO SELECTOR MODO COLOR -->

        <!-- Contenedor para seleccionar si el color se aplica al texto o al fondo -->
        <div class="contenedor_selector_modo_color">
            <select id="selector_modo_color_whatsapp" class="select_modo_color">
                <option value="color">Verde principal</option>
                <option value="color_fondo_ventana">Fondo ventana</option>
                <option value="color_burbuja">Burbuja</option>
                <option value="color_boton_chat">Botón chat</option>
                <option value="color_qr">Color QR</option>
                <option value="color_texto_mensaje">Primer texto</option>
                <option value="color_texto_boton">Segundo texto</option>
                <option value="color_texto_flotante">Texto “TECSOL”</option>
                <option value="color_titulo_chat">Título del chat</option>
                <option value="color_cerrar_fondo">Fondo botón cerrar (X)</option>
            </select>
            <span class="tooltip_modo_color">Aplicar color a</span>
        </div>

        <!-- TITULO CONTENEDOR TABLA DE COLORES -->
        <div id="contenedor-colores" class="contenedor-colores">

            <!-- Tabla de colores predefinidos -->
            <table>

                <!-- Cada celda representa un color predefinido. El atributo data-color almacena el valor hexadecimal del color, y el evento onclick llama a la función para seleccionar ese color. El estilo de fondo de cada celda muestra visualmente el color que representa. -->
                <tr>
                    <td class="color" data-color="#000000" onclick="seleccionar_color_desde_celda(this)" style="background-color: #000000;"></td>
                    <td class="color" data-color="#4C0000" onclick="seleccionar_color_desde_celda(this)" style="background-color: #4C0000;"></td>
                    <td class="color" data-color="#4C2000" onclick="seleccionar_color_desde_celda(this)" style="background-color: #4C2000;"></td>
                    <td class="color" data-color="#4C4C00" onclick="seleccionar_color_desde_celda(this)" style="background-color: #4C4C00;"></td>
                    <td class="color" data-color="#003300" onclick="seleccionar_color_desde_celda(this)" style="background-color: #003300;"></td>
                    <td class="color" data-color="#004C4C" onclick="seleccionar_color_desde_celda(this)" style="background-color: #004C4C;"></td>
                    <td class="color" data-color="#00004C" onclick="seleccionar_color_desde_celda(this)" style="background-color: #00004C;"></td>
                    <td class="color" data-color="#300030" onclick="seleccionar_color_desde_celda(this)" style="background-color: #300030;"></td>
                    <td class="color" data-color="#4C0030" onclick="seleccionar_color_desde_celda(this)" style="background-color: #4C0030;"></td>
                </tr>

                <!-- Las siguientes filas siguen el mismo patrón, con diferentes colores predefinidos para que el usuario pueda elegir rápidamente. -->
                <tr>
                    <td class="color" data-color="#202020" onclick="seleccionar_color_desde_celda(this)" style="background-color: #202020;"></td>
                    <td class="color" data-color="#800000" onclick="seleccionar_color_desde_celda(this)" style="background-color: #800000;"></td>
                    <td class="color" data-color="#804000" onclick="seleccionar_color_desde_celda(this)" style="background-color: #804000;"></td>
                    <td class="color" data-color="#808000" onclick="seleccionar_color_desde_celda(this)" style="background-color: #808000;"></td>
                    <td class="color" data-color="#006600" onclick="seleccionar_color_desde_celda(this)" style="background-color: #006600;"></td>
                    <td class="color" data-color="#008080" onclick="seleccionar_color_desde_celda(this)" style="background-color: #008080;"></td>
                    <td class="color" data-color="#000080" onclick="seleccionar_color_desde_celda(this)" style="background-color: #000080;"></td>
                    <td class="color" data-color="#600060" onclick="seleccionar_color_desde_celda(this)" style="background-color: #600060;"></td>
                    <td class="color" data-color="#800060" onclick="seleccionar_color_desde_celda(this)" style="background-color: #800060;"></td>
                </tr>

                <tr>
                    <td class="color" data-color="#404040" onclick="seleccionar_color_desde_celda(this)" style="background-color: #404040;"></td>
                    <td class="color" data-color="#B00000" onclick="seleccionar_color_desde_celda(this)" style="background-color: #B00000;"></td>
                    <td class="color" data-color="#B06000" onclick="seleccionar_color_desde_celda(this)" style="background-color: #B06000;"></td>
                    <td class="color" data-color="#B0B000" onclick="seleccionar_color_desde_celda(this)" style="background-color: #B0B000;"></td>
                    <td class="color" data-color="#009900" onclick="seleccionar_color_desde_celda(this)" style="background-color: #009900;"></td>
                    <td class="color" data-color="#00B0B0" onclick="seleccionar_color_desde_celda(this)" style="background-color: #00B0B0;"></td>
                    <td class="color" data-color="#0000B0" onclick="seleccionar_color_desde_celda(this)" style="background-color: #0000B0;"></td>
                    <td class="color" data-color="#900090" onclick="seleccionar_color_desde_celda(this)" style="background-color: #900090;"></td>
                    <td class="color" data-color="#B00090" onclick="seleccionar_color_desde_celda(this)" style="background-color: #B00090;"></td>
                </tr>

                <tr>
                    <td class="color" data-color="#606060" onclick="seleccionar_color_desde_celda(this)" style="background-color: #606060;"></td>
                    <td class="color" data-color="#FF0000" onclick="seleccionar_color_desde_celda(this)" style="background-color: #FF0000;"></td>
                    <td class="color" data-color="#FF8000" onclick="seleccionar_color_desde_celda(this)" style="background-color: #FF8000;"></td>
                    <td class="color" data-color="#FFFF00" onclick="seleccionar_color_desde_celda(this)" style="background-color: #FFFF00;"></td>
                    <td class="color" data-color="#00FF00" onclick="seleccionar_color_desde_celda(this)" style="background-color: #00FF00;"></td>
                    <td class="color" data-color="#00FFFF" onclick="seleccionar_color_desde_celda(this)" style="background-color: #00FFFF;"></td>
                    <td class="color" data-color="#0000FF" onclick="seleccionar_color_desde_celda(this)" style="background-color: #0000FF;"></td>
                    <td class="color" data-color="#FF00FF" onclick="seleccionar_color_desde_celda(this)" style="background-color: #FF00FF;"></td>
                    <td class="color" data-color="#FF0080" onclick="seleccionar_color_desde_celda(this)" style="background-color: #FF0080;"></td>
                </tr>

                <tr>
                    <td class="color" data-color="#A0A0A0" onclick="seleccionar_color_desde_celda(this)" style="background-color: #A0A0A0;"></td>
                    <td class="color" data-color="#FF4040" onclick="seleccionar_color_desde_celda(this)" style="background-color: #FF4040;"></td>
                    <td class="color" data-color="#FFB040" onclick="seleccionar_color_desde_celda(this)" style="background-color: #FFB040;"></td>
                    <td class="color" data-color="#FFFF80" onclick="seleccionar_color_desde_celda(this)" style="background-color: #FFFF80;"></td>
                    <td class="color" data-color="#80FF80" onclick="seleccionar_color_desde_celda(this)" style="background-color: #80FF80;"></td>
                    <td class="color" data-color="#80FFFF" onclick="seleccionar_color_desde_celda(this)" style="background-color: #80FFFF;"></td>
                    <td class="color" data-color="#8080FF" onclick="seleccionar_color_desde_celda(this)" style="background-color: #8080FF;"></td>
                    <td class="color" data-color="#D080D0" onclick="seleccionar_color_desde_celda(this)" style="background-color: #D080D0;"></td>
                    <td class="color" data-color="#FFA0E0" onclick="seleccionar_color_desde_celda(this)" style="background-color: #FFA0E0;"></td>
                </tr>

                <tr>
                    <td class="color" data-color="#FFFFFF" onclick="seleccionar_color_desde_celda(this)" style="background-color: #FFFFFF; border: 1px solid #ccc;"></td>
                    <td class="color" data-color="#FFE0E0" onclick="seleccionar_color_desde_celda(this)" style="background-color: #FFE0E0;"></td>
                    <td class="color" data-color="#FFE8D0" onclick="seleccionar_color_desde_celda(this)" style="background-color: #FFE8D0;"></td>
                    <td class="color" data-color="#FFFFD0" onclick="seleccionar_color_desde_celda(this)" style="background-color: #FFFFD0;"></td>
                    <td class="color" data-color="#E0FFE0" onclick="seleccionar_color_desde_celda(this)" style="background-color: #E0FFE0;"></td>
                    <td class="color" data-color="#E0FFFF" onclick="seleccionar_color_desde_celda(this)" style="background-color: #E0FFFF;"></td>
                    <td class="color" data-color="#E0E0FF" onclick="seleccionar_color_desde_celda(this)" style="background-color: #E0E0FF;"></td>
                    <td class="color" data-color="#F0E0F0" onclick="seleccionar_color_desde_celda(this)" style="background-color: #F0E0F0;"></td>
                    <td class="color" data-color="#FFE0F0" onclick="seleccionar_color_desde_celda(this)" style="background-color: #FFE0F0;"></td>
                </tr>

                <!-- Fila para mostrar el color seleccionado actualmente -->
                <tr id="fila_color_seleccionado">
                    <td class="color_seleccionado" data-color="" style="background-color: transparent;"></td>
                </tr>
            </table>
        </div>

        <!-- TITULO AREA DE VISTA PREVIA -->

            <!-- Sin codigo -->

        <!-- TITULO CONTENEDOR MODAL -->

        <!-- Contenedor del modal para seleccionar un color personalizado -->
        <div id="modal_selector_color_whatsapp" class="modal">

            <div class="modal-contenido">

                <!-- Botón para cerrar el modal -->
                <span class="cerrar" id="boton_cerrar_modal_color">&times;</span>

                <!-- Contenedor principal del selector de color, con diseño flexible -->
                <div class="color-picker color-picker-flex">

                    <!-- Columna 1: SOLO el canvas -->
                    <div class="columna-canvas">

                        <!-- Área donde se muestra el selector visual de color -->
                        <canvas id="canvas_selector_color_whatsapp" width="300" height="200"></canvas>

                    </div>

                    <!-- Columna 2: Todo lo demás -->
                    <div class="columna-controles">

                        <!-- Contenedor para la vista previa y el slider de valor -->
                        <div class="contenedor_canvas_preview_slider">

                            <h3>Selector de Color</h3>

                            <!-- Vista previa del color seleccionado -->
                            <div class="preview" id="vista_previa_color_whatsapp"></div>

                            <div class="contenedor_slider">

                                <!-- Slider para ajustar el valor del color -->
                                <label>Valor <input type="range" id="slider_valor_color_whatsapp" min="0" max="100" value="100"></label>

                            </div>

                        </div>

                        <div class="contenedor_opciones_modelos_color">
                            <div>
                                <p>Hex</p>

                                <!-- Campo para ver o ingresar el color en formato hexadecimal -->
                                <input type="text" id="campo_valor_hexadecimal_color">
                            </div>
                        </div>

                        <!-- Contenedor para los botones de aceptar y cancelar -->
                        <div class="contenedor_botones_aceptar_cancelar">
                            <button id="boton_aceptar_color" onclick="agregar_color_personalizado()">Aceptar</button>
                            <button id="boton_cancelar_color">Cancelar</button>
                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <!-- Script para sincronizar la selección de texto con el padre -->
    <script>

        // Sincronizar window.selectedTextoText desde el iframe padre
        if (window.parent && window.parent.selectedTextoText) {
            window.selectedTextoText = window.parent.selectedTextoText;
        }

        // Escuchar cambios en la selección desde el padre
        window.addEventListener('message', function(event) {
            if (event.data && event.data.type === 'selection-changed') {
                window.selectedTextoText = event.data.element;
            }
        });

        // También intentar obtener desde parent window
        Object.defineProperty(window, 'selectedTextoText', {
            get: function() {
                return window.parent?.selectedTextoText || window._selectedTextoText;
            },
            set: function(value) {
                window._selectedTextoText = value;
            }
        });

    </script>

    <!-- TITULO CARGA DE JAVASCRIPT -->

    <!-- Llama al archivo JS correcto -->
    <script src="/js/inicio_sesion/seguridad/perfil_usuario/programa/whatsapp/editor_color.js"></script>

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
     ------------------------------------------------ FIN editor_color .PHP -------------------------------------------
     ------------------------------------------------------------------------------------------------------------------ -->


<!-- ---------------------------------------------------------------------------------------------------------------
     ----------------------------------------------- INICIO editor_texto .PHP --------------------------------------
     --------------------------------------------------------------------------------------------------------------- -->

<!-- ------------------------
     -- INICIO CONEXION BD --
     ------------------------ -->

<?php
    // Establece la conexión a la base de datos principal del sistema
    $mysqli = new mysqli('localhost', 'user', 'contrasena', 'bd_name');

    // Establece el charset a utf8mb4 para soportar tildes, emojis y caracteres especiales
    $mysqli->set_charset("utf8mb4");
?>

<!-- ---------------------
     -- FIN CONEXION BD --
     --------------------- -->

<!DOCTYPE html>
<html lang="es">
<head>

    <!-- Configuración de codificación del documento HTML -->
    <meta charset="UTF-8">

    <!-- Configuración responsive para dispositivos móviles -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Título interno de la pestaña del navegador -->
    <title>editor_texto</title>

    <!-- Llama al archivo CSS del editor de texto (con parámetro anti-caché) -->
    <link rel="stylesheet" href="/css/inicio_sesion/seguridad/perfil_usuario/programa/whatsapp/editor_texto.css">

    <!-- Carga fuentes personalizadas desde endpoint/servicio de fuentes (con parámetro anti-caché) -->
    <link rel="stylesheet" href="/fuentes/fuentes_whatsapp">

</head>

<!-- TITULO BODY -->
<body>

    <!-- TITULO CONTENEDOR PRINCIPAL EDITOR DE TEXTO -->

    <!-- Contenedor principal del editor (tarjeta principal dentro del iframe) -->
    <div class="contenedor_principal_editor_texto_whatsapp">

        <!-- TITULO ENCABEZADO DEL EDITOR -->

        <!-- Encabezado visible que identifica el módulo dentro del panel -->
        <div class="titulo_editor_texto_whatsapp">

            <!-- Texto del título -->
            <p> EDITOR DE TEXTO </p>

        </div>

        <!-- TITULO HERRAMIENTAS DE TIPOGRAFÍA -->

        <!-- Sección: selector de tipo de fuente -->
        <div class="seccion_editor_texto_whatsapp">

            <!-- Contenedor del selector de fuentes -->
            <div class="contenedor_selector_fuente_whatsapp">

                <!-- Selector de familia tipográfica -->
                <select id="selector_familia_fuente_whatsapp">

                    <!-- Fuentes web seguras -->
                    <option value="Arial">Arial</option>
                    <option value="Arial Black">Arial Black</option>
                    <option value="Courier New">Courier New</option>
                    <option value="Georgia">Georgia</option>
                    <option value="Times New Roman">Times New Roman</option>
                    <option value="Verdana">Verdana</option>

                    <!-- Fuentes modernas comunes -->
                    <option value="Century Gothic">Century Gothic</option>
                    <option value="Futura">Futura</option>
                    <option value="Gill Sans">Gill Sans</option>
                    <option value="Lucida Sans Unicode">Lucida Sans</option>

                    <!-- Sans-serif modernas -->
                    <option value="Helvetica">Helvetica</option>
                    <option value="Tahoma">Tahoma</option>
                    <option value="Trebuchet MS">Trebuchet MS</option>
                    <option value="Calibri">Calibri</option>
                    <option value="Segoe UI">Segoe UI</option>
                    <option value="Roboto">Roboto</option>
                    <option value="Open Sans">Open Sans</option>

                    <!-- Serif -->
                    <option value="Garamond">Garamond</option>
                    <option value="Palatino Linotype">Palatino</option>
                    <option value="Book Antiqua">Book Antiqua</option>
                    <option value="Baskerville">Baskerville</option>

                    <!-- Monoespaciadas -->
                    <option value="Consolas">Consolas</option>
                    <option value="Lucida Console">Lucida Console</option>
                    <option value="Monaco">Monaco</option>

                    <!-- Decorativas -->
                    <option value="Impact">Impact</option>
                    <option value="Comic Sans MS">Comic Sans</option>
                    <option value="Papyrus">Papyrus</option>
                    <option value="Copperplate">Copperplate</option>

                    <!-- Fuentes para código -->
                    <option value="Source Code Pro">Source Code Pro</option>
                    <option value="Courier">Courier</option>
                    <option value="Inconsolata">Inconsolata</option>

                </select>

                <!-- Tooltip informativo del selector -->
                <span class="tooltip_selector_fuente_whatsapp">Tipo de Fuente</span>

            </div>

        </div>

        <!-- Sección: tamaño de texto -->
        <div class="seccion_editor_texto_whatsapp">

            <!-- Contenedor del control de tamaño -->
            <div class="contenedor_tamano_texto_whatsapp">

                <!-- Contenedor para tooltip/label del tamaño -->
                <div class="contenedor_tooltip_tamano_texto_whatsapp">

                    <!-- Label que refleja el valor actual (se actualiza desde JS) -->
                    <label id="etiqueta_tamano_fuente_whatsapp" for="campo_tamano_fuente_whatsapp" class="etiqueta_visual_tamano_texto_whatsapp">14</label>

                    <!-- Input numérico para cambiar tamaño de fuente -->
                    <input id="campo_tamano_fuente_whatsapp" type="number" class="input_tamano_texto_whatsapp" list="lista_tamano_fuente_whatsapp" min="8" max="96" step="1" />

                    <!-- Lista de sugerencias rápidas para tamaños comunes -->
                    <datalist id="lista_tamano_fuente_whatsapp">
                        <option value="8"></option>
                        <option value="9"></option>
                        <option value="10"></option>
                        <option value="11"></option>
                        <option value="12"></option>
                        <option value="14"></option>
                        <option value="18"></option>
                        <option value="24"></option>
                        <option value="30"></option>
                        <option value="36"></option>
                        <option value="48"></option>
                        <option value="60"></option>
                        <option value="72"></option>
                        <option value="96"></option>
                    </datalist>

                    <!-- Tooltip del control de tamaño -->
                    <span class="tooltip_tamano_letra_whatsapp">Tamaño de letra</span>

                </div>

            </div>

        </div>

        <!-- Sección: transformar texto (mayúsculas/minúsculas/capitalize) -->
        <div class="seccion_editor_texto_whatsapp">

            <!-- Contenedor del selector de transformación -->
            <div class="contenedor_transformacion_texto_whatsapp">

                <!-- Contenedor tooltip del selector -->
                <div class="contenedor_tooltip_transformacion_texto_whatsapp">

                    <!-- Selector de transformación del texto -->
                    <select id="selector_transformacion_texto_whatsapp" class="selector_transformacion_texto_whatsapp">
                        <option value="none">Normal</option>
                        <option value="uppercase">Mayus. AA</option>
                        <option value="lowercase">Minus. aa</option>
                        <option value="capitalize">Cap. Aa</option>
                    </select>

                    <!-- Tooltip del selector -->
                    <span class="tooltip_transformacion_texto_whatsapp">Selecciona tipo de letra</span>

                </div>

            </div>

        </div>

        <!-- TITULO ACCIONES DE CONTENIDO -->

        <!-- Sección: cargar una fuente personalizada -->
        <div class="seccion_editor_texto_whatsapp">

            <!-- Contenedor del botón de carga -->
            <div class="contenedor_agregar_fuente_whatsapp">

                <!-- Botón que dispara el input file desde JS -->
                <button type="button" id="boton_agregar_fuente_whatsapp" class="boton_agregar_fuente_whatsapp">
                    <img src="/imagenes/inicio_sesion/seguridad/perfil_usuario/programa/whatsapp/iconos_editor_texto/icono_agregar_fuente.png" alt="icono_agregar_fuente">
                    <span class="tooltip_agregar_fuente_whatsapp">Carga una fuente</span>
                </button>

                <!-- Input oculto para seleccionar el archivo de fuente -->
                <input type="file" id="archivo_fuente_whatsapp" accept=".ttf,.woff,.woff2" style="display: none;">

            </div>

        </div>

        <!-- Sección: crear hipervínculo -->
        <div class="seccion_editor_texto_whatsapp">

            <!-- Contenedor del botón hipervínculo -->
            <div class="contenedor_crear_hipervinculo_whatsapp">

                <!-- Botón que abre lógica/acción de hipervínculo en JS -->
                <button type="button" id="boton_hipervinculo_whatsapp" class="boton_hipervinculo_whatsapp">
                    <img src="/imagenes/inicio_sesion/seguridad/perfil_usuario/programa/whatsapp/iconos_editor_texto/icono_hipervinculo.png" alt="icono_hipervinculo">
                    <span class="tooltip_agregar_hipervinculo_whatsapp">Crea un hipervinculo</span>
                </button>

            </div>

        </div>

        <!-- Sección: estilos rápidos (negrita/italic/subrayado) -->
        <div class="seccion_editor_texto_whatsapp">

            <!-- Acción: negrita -->
            <div class="contenedor_boton_negrita_whatsapp">

                <button type="button" id="boton_negrita_whatsapp" class="boton_negrita_whatsapp">
                    <img src="/imagenes/inicio_sesion/seguridad/perfil_usuario/programa/whatsapp/iconos_editor_texto/icono_texto_negrita.png" alt="icono_negrita">
                    <span class="tooltip_negrita_whatsapp">Texto en negrita</span>
                </button>

            </div>

            <!-- Acción: cursiva -->
            <div class="contenedor_boton_cursiva_whatsapp">

                <button type="button" id="boton_cursiva_whatsapp" class="boton_cursiva_whatsapp">
                    <img src="/imagenes/inicio_sesion/seguridad/perfil_usuario/programa/whatsapp/iconos_editor_texto/icono_texto_italic.png" alt="icono_italic">
                    <span class="tooltip_cursiva_whatsapp">Texto en italic</span>
                </button>

            </div>

            <!-- Acción: subrayado -->
            <div class="contenedor_boton_subrayado_whatsapp">

                <button type="button" id="boton_subrayado_whatsapp" class="boton_subrayado_whatsapp">
                    <img src="/imagenes/inicio_sesion/seguridad/perfil_usuario/programa/whatsapp/iconos_editor_texto/icono_texto_subrayado.png" alt="icono_subrayado">
                    <span class="tooltip_subrayado_whatsapp">Texto subrayado</span>
                </button>

            </div>

        </div>

        <!-- Sección: alineación de texto -->
        <div class="seccion_editor_texto_whatsapp">

            <!-- Acción: alinear a la izquierda -->
            <div class="contenedor_alinear_texto_izquierda_whatsapp">

                <button type="button" id="boton_alinear_izquierda_whatsapp" class="boton_alinear_izquierda_whatsapp">
                    <img src="/imagenes/inicio_sesion/seguridad/perfil_usuario/programa/whatsapp/iconos_editor_texto/icono_alinear_texto_izquierda.png" alt="icono_alinear_izquierda">
                    <span class="tooltip_alinear_izquierda_whatsapp">Alinear a la izquierda</span>
                </button>

            </div>

            <!-- Acción: centrar -->
            <div class="contenedor_centrar_texto_whatsapp">

                <button type="button" id="boton_alinear_centro_whatsapp" class="boton_alinear_centro_whatsapp">
                    <img src="/imagenes/inicio_sesion/seguridad/perfil_usuario/programa/whatsapp/iconos_editor_texto/icono_centrar_texto.png" alt="icono_centrar_texto">
                    <span class="tooltip_alinear_centro_whatsapp">Centrar</span>
                </button>

            </div>

            <!-- Acción: alinear a la derecha -->
            <div class="contenedor_alinear_texto_derecha_whatsapp">

                <button type="button" id="boton_alinear_derecha_whatsapp" class="boton_alinear_derecha_whatsapp">
                    <img src="/imagenes/inicio_sesion/seguridad/perfil_usuario/programa/whatsapp/iconos_editor_texto/icono_alinear_texto_derecha.png" alt="icono_alinear_derecha">
                    <span class="tooltip_alinear_derecha_whatsapp">Alinear a la derecha</span>
                </button>

            </div>

            <!-- Acción: justificar -->
            <div class="contenedor_justificar_texto_whatsapp">

                <button type="button" id="boton_alinear_justificado_whatsapp" class="boton_alinear_justificado_whatsapp">
                    <img src="/imagenes/inicio_sesion/seguridad/perfil_usuario/programa/whatsapp/iconos_editor_texto/icono_justificar_texto.png" alt="icono_justificar_texto">
                    <span class="tooltip_alinear_justificado_whatsapp">Justificar</span>
                </button>

            </div>

        </div>

        <!-- Sección: viñetas -->
        <div class="seccion_editor_texto_whatsapp">

            <!-- Contenedor de viñetas -->
            <div class="contenedor_vinetas_texto_whatsapp">

                <!-- Botón principal para alternar/activar viñetas -->
                <button type="button" id="boton_vinetas_whatsapp" class="boton_vinetas_whatsapp">
                    <img src="/imagenes/inicio_sesion/seguridad/perfil_usuario/programa/whatsapp/iconos_editor_texto/icono_vinnetas_texto.png" alt="icono_vinneta">
                    <span class="tooltip_vinetas_whatsapp">Añadir viñeta</span>
                </button>

                <!-- Selector del tipo de viñeta (lo interpreta el JS) -->
                <select id="selector_tipo_vineta_whatsapp">
                    <option value="none">Sin viñeta</option>
                    <option value="disc">● Clásica</option>
                    <option value="circle">○ Círculo</option>
                    <option value="square">■ Cuadrado</option>
                    <option value="box">▪ Caja</option>
                    <option value="hollowBox">□ Caja vacía</option>
                    <option value="dash">- Guión</option>
                    <option value="arrow">➤ Flecha</option>
                    <option value="arrow2">→ Flecha simple</option>
                    <option value="check">✓ Check</option>
                    <option value="star">★ Estrella</option>
                    <option value="diamond">❖ Diamantes</option>
                    <option value="diamondAlt">♦ Diamante</option>
                </select>

            </div>

        </div>

        <!-- TITULO CONTROL DE ESTADO DEL EDITOR -->

        <!-- Sección: toggle habilitar/deshabilitar el editor -->
        <div class="seccion_editor_texto_whatsapp">

            <!-- Contenedor del switch -->
            <div class="contenedor_toggle_editor_texto_whatsapp">

                <!-- Input checkbox (estado real) -->
                <input type="checkbox" id="interruptor_habilitado_editor_texto_whatsapp" class="input_toggle_editor_texto_whatsapp">

                <!-- Label visual del toggle (estilo switch) -->
                <label for="interruptor_habilitado_editor_texto_whatsapp" class="etiqueta_toggle_editor_texto_whatsapp">

                    <!-- Tooltip del toggle -->
                    <span class="tooltip_toggle_editor_texto_whatsapp">Habilitar</span>

                </label>

            </div>

        </div>

    </div>

    <!-- TITULO CARGA DE JAVASCRIPT -->

    <!-- Llama al JS del editor de texto (con parámetro anti-caché) -->
    <script src="/js/inicio_sesion/seguridad/perfil_usuario/programa/whatsapp/editor_texto.js"></script>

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
     ------------------------------------------------ FIN editor_texto .PHP -------------------------------------------
     ------------------------------------------------------------------------------------------------------------------ -->

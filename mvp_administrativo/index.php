<!--               _     
                  | |
 _ __   _   _   __| | _   _
|  _ \ | | | | / _  || | | |
| |_) || |_| || (_| || |_| |
|  __/  \__ _| \__ _| \__ _|
| |
| | Created, Programmed and Designed by:
|_| @Benjamin Maldonado
    benjaminmaldonadobarrales@gmail.com
    https://pudu-dev.vercel.app/
-->

<!-- ------------------------------------------------------------------------------------------------------------
     ----------------------------------------------- INICIO index .PHP ------------------------------------------
     ------------------------------------------------------------------------------------------------------------ -->

<!-- ------------------------
-- INICIO CONEXION BD --
------------------------ -->
    <?php
        // Establece la conexión a la base de datos de tecsol_bd
       $mysqli = new mysqli('localhost', 'user', 'contrasena', 'bd_name');

        // Establecer el charset a utf8mb4
        $mysqli->set_charset("utf8mb4");
    ?>
<!-- ---------------------
-- FIN CONEXION BD --
--------------------- -->

    <!-- etiqueta de apertura html -->
    <!DOCTYPE html>
    <!-- idioma de la pagina -->
    <html lang="es">

    <!-- etiqueta apertura cabecera html -->
    <head>
        <!-- tipo de idioma de teclado -->
        <meta charset="UTF-8">
        <!-- configuracion de vista en navegador -->
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <!-- titulo de la pagina -->
        <title>Tecsol</title>
        <!-- Fuentes -->
        <link rel="stylesheet" href="fuentes/fuentes_google/fuentes.css" title="Fuentes_Google">
        <!-- Llama al archivo css -->
         <link rel="stylesheet" href="css/programa/index/index.css?v=<?php echo filemtime($_SERVER['DOCUMENT_ROOT'].'/css/programa/index/index.css'); ?>">
    <!-- etiqueta de cierre cabecera html -->
    </head>

    <!-- etiqueta apertura body-->
    <body>
        
        <!-- TITULO CONFIGURACIONES GLOBALES -->

            <!-- etiqueta php: inicia sesión si se recarga la pagina -->
            <?php
                // Iniciar sesión    
                session_start();
            ?>

        <!-- TITULO VERSIONADO -->

            <!-- versiona automáticamente los CSS y JS de toda la página, útil tanto en desarrollo como en producción:
                    Evita que el navegador use archivos en caché cuando: modificas CSS o JS sin necesidad de Ctrl + F5.  -->
            <!-- etiqueta php: Mini motor de procesamiento de HTML dinámico, agrega ?v=timestamp usando filemtime() para evitar problemas de caché -->
            <?php
            // Todo el HTML generado después de esta línea se guarda en memoria, en vez de enviarse inmediatamente al navegador.
            // Inicia el buffer de salida.
            ob_start(function ($html) {


                // BLOQUE 1: VERSIONADO DE CSS

                // Busca todas las etiquetas <link> que contengan archivos .css y ejecuta una función por cada coincidencia encontrada.
                $html = preg_replace_callback(

                    // Expresión regular que detecta: <link ... href="archivo.css" ...>
                    '/<link\s+[^>]*href=["\']([^"\']+\.css)["\'][^>]*>/i',

                    // Función que se ejecuta por cada <link> encontrado
                    function ($matches) {

                        // $matches[1] contiene SOLO la ruta del archivo CSS
                        $ruta = $matches[1];

                        // Si la ruta comienza con "http" significa que es un archivo externo (CDN) o si ya tiene version, no se modifica para evitar agregar ?v=timestamp a archivos externos o que ya tienen version, 
                        if (str_starts_with($ruta, 'http') || str_contains($ruta, '?v=')) {
                            return $matches[0];
                        }
                        // Construye la ruta física real en el servidor DOCUMENT_ROOT = carpeta raíz del proyecto
                        $rutaFisica = $_SERVER['DOCUMENT_ROOT'] . '/' . ltrim($ruta, '/');

                        // Verifica que el archivo realmente exista en el servidor
                        if (file_exists($rutaFisica)) {

                            // Obtiene la fecha de última modificación del archivo (timestamp numérico)
                            $version = filemtime($rutaFisica);

                            // Reemplaza la ruta original por: // archivo.css?v=timestamp
                            return str_replace(
                                $ruta,
                                $ruta . '?v=' . $version,
                                $matches[0]
                            );
                        }

                        // Si el archivo no existe, devuelve el link original sin modificar
                        return $matches[0];
                    },

                    // Aplica todo lo anterior sobre el HTML completo
                    $html
                );


                // BLOQUE 2: VERSIONADO DE JS

                // Busca todas las etiquetas <script> que contengan archivos .js
                $html = preg_replace_callback(

                    // Expresión regular que detecta: <script ... src="archivo.js" ...>
                    '/<script[^>]+src=["\']([^"\']+\.js)["\'][^>]*>/i',

                    // Función que se ejecuta por cada <script> encontrado
                    function ($matches) {

                        // $matches[1] contiene solo la ruta del archivo JS
                        $ruta = $matches[1];

                        // Si es un script externo (CDN), no se modifica
                        if (str_starts_with($ruta, 'http')) {
                            return $matches[0];
                        }

                        // Construye la ruta física real en el servidor
                        $rutaFisica = $_SERVER['DOCUMENT_ROOT'] . '/' . ltrim($ruta, '/');

                        // Verifica si el archivo existe
                        if (file_exists($rutaFisica)) {

                            // Obtiene la fecha de última modificación
                            $version = filemtime($rutaFisica);

                            // Agrega ?v=timestamp al archivo JS
                            return str_replace(
                                $ruta,
                                $ruta . '?v=' . $version,
                                $matches[0]
                            );
                        }

                        // Si no existe el archivo, no se modifica
                        return $matches[0];
                    },

                    // Aplica el reemplazo sobre el HTML completo
                    $html
                );


                // Devuelve el HTML ya modificado, Este será el HTML final enviado al navegador
                return $html;
            });
            ?>


        <!-- TITULO INCLUDES DE LA PAGINA -->

            <!-- etiqueta php: para incluir pagina inicio y incluir a travez del menu_cabecera -->
            <?php	
                // Obtiene el parámetro 'pagina' de la URL, y si no encuentra una pagina, redirecciona a 'inicio'
                $pagina = isset($_GET['pagina']) ? $_GET['pagina'] : 'inicio';

                // Lista de páginas permitidas
                $rutas = [
                    'inicio'        => 'php/programa/inicio/inicio.php',
                    'productos'     => 'php/programa/productos/productos.php',
                    'empresa'       => 'php/programa/empresa/empresa.php',
                    'contacto'      => 'php/programa/contacto/contacto.php',
                    'inicio_sesion' => 'php/inicio_sesion/inicio_sesion.php',
                    'programa'      => 'php/inicio_sesion/seguridad/perfil_usuario/programa/programa.php'
                ];
                
                // Verificar si existe en la lista
                if (array_key_exists($pagina, $rutas)) {
                
                    // Verificar que el archivo exista físicamente
                    if (file_exists($rutas[$pagina])) {
                        // Incluir el archivo correspondiente a la página solicitada
                        include $rutas[$pagina];
                    } else {
                        // Si el archivo no existe, incluir la página de inicio por defecto
                        include 'php/programa/inicio/inicio.php';
                    }
                
                } else {
                    // Si la página no está en la lista, incluir la página de error por defecto ( puede ser una página de error personalizada en lugar de inicio )
                    include 'php/programa/inicio/inicio.php';
                }
            ?>


        <!-- Llama al archivo JS -->
        <script src="js/programa/index/index.js"></script>


        <?php ob_end_flush(); ?>

    <!-- etiqueta de cierre body -->
    </body>


    <!-- etiqueta de cierre html -->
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
    ------------------------------------------------ FIN index .PHP ---------------------------------------------
    ------------------------------------------------------------------------------------------------------------- -->

<!--               _     
                  | |
 _ __   _   _   __| | _   _
|  _ \ | | | | / _  || | | |
| |_) || |_| || (_| || |_| |
|  __/  \__ _| \__ _| \__ _|
| |
| | Creado, Programado y Diseñado por:
|_| @Benjamin Maldonado
    benjaminmaldonadobarrales@gmail.com
    https://pudu-dev.vercel.app/
-->
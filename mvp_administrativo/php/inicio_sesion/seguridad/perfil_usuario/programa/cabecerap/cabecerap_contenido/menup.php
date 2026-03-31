
<!-- ------------------------------------------------------------------------------------------------------------
     ----------------------------------------------- INICIO menup .PHP ------------------------------------------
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
        <title>Tecsol - Cabecera Menup </title>
    
        <!-- Llama al archivo CSS --> 
        <link rel="stylesheet" href="css/inicio_sesion/seguridad/perfil_usuario/programa/cabecerap/cabecerap_contenido/menup.css">
    </head>
    
    
    <body>

        <!-- TITULO LLAMADO A LOS MODULOS -->

            <!-- etiqueta php: La variable $modulo obtiene el valor del parámetro modulo de la URL. Según ese valor, el código agrega la clase activo al botón correspondiente -->
            <?php
                /* Obtener el módulo solicitado, por defecto 'subir_marcas' */
                $modulo = isset($_GET['modulo']) ? $_GET['modulo'] : 'subir_marcas';

                /* Array con los nombres de los módulos */
                $nombres = [
                    'subir_marcas'     => 'Subir Marcas Manual',
                    'subir_producto'   => 'Subir Productos Manual',
                    'carga_masiva'     => 'Carga Masiva de Productos',
                    'redes_sociales'   => 'Redes Sociales',
                    'whatsapp'         => 'WhatsApp'
                ];
            ?>


        <!-- TITULO MENU DE NAVEGACION PROGRAMA -->

            <!-- menu de navegacion con activo dinamico para recargar la pagina, permite que el botón del módulo actual se muestre resaltado (activo) usando CSS, indicando visualmente en qué sección está el usuario. -->
            <nav class="cabecerap_menu_navegacion">

                <!-- Recorre la lista de módulos permitidos y genera un enlace para cada uno -->
                <?php foreach ($permitidos as $key): ?>

                    <!--  Genera un enlace para cada módulo, agregando la clase 'activo' si es el módulo actual -->
                    <a class="cabecerap_boton_<?php echo array_search($key, array_keys($nombres)) + 1; ?> <?php echo ($modulo == $key) ? 'activo' : ''; ?>"
                       href="index.php?pagina=programa&modulo=<?php echo $key; ?>" id="boton_<?php echo $key; ?>">

                       <!-- Imprime el nombre del módulo correspondiente al enlace -->
                        <?php echo $nombres[$key]; ?>
                    </a>

                <?php endforeach; ?>

            </nav>


        
        <!-- Llama al archivo JS -->
        <script src="js/inicio_sesion/seguridad/perfil_usuario/programa/cabecerap/cabecerap_contenido/menup.js"></script>
          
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
    ----------------------------------------------- FIN  menup .PHP ---------------------------------------------
    ------------------------------------------------------------------------------------------------------------- -->

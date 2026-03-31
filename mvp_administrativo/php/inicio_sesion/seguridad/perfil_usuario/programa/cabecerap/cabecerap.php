
<!-- ------------------------------------------------------------------------------------------------------------
     ----------------------------------------------- INICIO cabecerap .PHP --------------------------------------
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
        <title>Tecsol - Cabecera Programa </title>
    
        <!-- Llama al archivo CSS --> 
        <link rel="stylesheet" href="css/inicio_sesion/seguridad/perfil_usuario/programa/cabecerap/cabecerap.css">
    </head>
    
    
    <body>

        <!-- TITULO LLAMADO A LOS PHP CABECERAP -->

            <!-- clase header contenedora para posicionar y espaciar los elementos -->
            <header class="cabecerap_contenedor">
                

                    <!-- boton volver -->
                    <?php
                        include 'php/inicio_sesion/seguridad/perfil_usuario/programa/cabecerap/cabecerap_contenido/volver.php';
                    ?>   

                    <!-- titulo + logo -->
                    <?php
                        include 'php/inicio_sesion/seguridad/perfil_usuario/programa/cabecerap/cabecerap_contenido/titulo.php';
                    ?>

                    <!-- boton cerrar sesion -->
                    <?php
                        include 'php/inicio_sesion/seguridad/perfil_usuario/programa/cabecerap/cabecerap_contenido/cerrar_sesion.php';
                    ?>
                    
                    <!-- menu de navegacion -->
                    <?php
                        include 'php/inicio_sesion/seguridad/perfil_usuario/programa/cabecerap/cabecerap_contenido/menup.php';
                    ?>
        



            </header>



        <!-- Llama al archivo JS -->
        <script src="js/inicio_sesion/seguridad/perfil_usuario/programa/cabecerap/cabecerap.js"></script>
          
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
    ------------------------------------------------ FIN cabecerap .PHP -----------------------------------------
    ------------------------------------------------------------------------------------------------------------- -->

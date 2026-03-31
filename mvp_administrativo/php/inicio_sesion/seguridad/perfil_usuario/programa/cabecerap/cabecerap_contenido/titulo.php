
<!-- ------------------------------------------------------------------------------------------------------------
     ----------------------------------------------- INICIO titulo .PHP -----------------------------------------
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
        <link rel="stylesheet" href="css/inicio_sesion/seguridad/perfil_usuario/programa/cabecerap/cabecerap_contenido/titulo.css">
    </head>
    
    
    <body>
            
        <!-- TITULO MARCO CONTENEDOR TITULO -->

            <!-- contenedor para el titulo y su logo -->
            <div class="cabecerap_titulo_contenedor">
    
                <!-- TITULO TITULO CABECERA -->

                    <!-- clase titulo para el titulo de la cabecera -->
                    <h1 class="cabecerap_titulo">Panel Administrativo</h1>  


                <!-- TITULO LOGO CABECERA -->

                     <!-- clase icono para el logo de la cabecera -->
                    <img class="cabecerap_logo" src="imagenes/inicio_sesion/seguridad/perfil_usuario/programa/cabecerap/cabecerap_contenido/cabecera_logo.png">

            </div>




        <!-- Llama al archivo JS -->
        <script src="js/inicio_sesion/seguridad/perfil_usuario/programa/cabecerap/cabecerap_contenido/titulo.js"></script>
          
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
    ------------------------------------------------ FIN titulo .PHP --------------------------------------------
    ------------------------------------------------------------------------------------------------------------- -->

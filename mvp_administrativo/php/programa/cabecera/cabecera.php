
<!-- ------------------------------------------------------------------------------------------------------------
     ----------------------------------------------- INICIO cabecera .PHP ---------------------------------------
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
        <title>Tecsol - Cabecera</title>
    
        <!-- Llama al archivo CSS --> 
        <link rel="stylesheet" href="css/programa/cabecera/cabecera.css">
    </head>
    
    
    <body>

        <!-- etiqueta php: incluye el inicio de sesion -->
        <?php 
            /* Llama al archivo login_cabecera.php */
            include "cabecera_contenido/inicio_sesion_cabecera.php"; 
        ?> 

        <!-- TITULO CABECERA -->

            <!-- clase header contenedora para posicionar y espaciar los elementos -->
            <header class="cabecera_contenedor">

                        <!-- etiqueta php para incluir logo_cabecera.php -->
                        <?php 
                            /* Llama al archivo logo_cabecera.php */
                            include "cabecera_contenido/logo_cabecera.php";
                        ?>

                        <!-- etiqueta php para incluir menu_cabecera.php -->
                        <?php 
                            /* Llama al archivo menu_cabecera.php */
                            include "cabecera_contenido/menu_cabecera.php";
                        ?>   

            </header>



        <!-- Llama al archivo JS -->
        <script src="js/programa/cabecera/cabecera.js"></script>
          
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
    ------------------------------------------------ FIN cabecera .PHP ------------------------------------------
    ------------------------------------------------------------------------------------------------------------- -->

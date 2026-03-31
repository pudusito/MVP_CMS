
<!-- ------------------------------------------------------------------------------------------------------------
     ----------------------------------------------- INICIO pie_pagina .PHP -------------------------------------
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
        <title>Tecsol - Pie Pagina</title>
        <!-- Llama al archivo CSS --> 
        <link rel="stylesheet" href="css/programa/pie_pagina/pie_pagina.css">
    </head>


    <body>
                
        <!-- TITULO PIE PAGINA -->

            <!-- contenedor para dividir los elementos interiores -->
            <footer class="pie_contenedor">

                <!-- etiqueta php: Llama al archivo logo_pie.php -->
                <?php
                    include 'pie_pagina_contenido/logo_pie.php';
                ?>

                <!-- etiqueta php: Llama al archivo contacto_pie.php -->
                <?php
                    include 'pie_pagina_contenido/contacto_pie.php';
                ?>

                <!-- etiqueta php: Llama al archivo productos_pie.php -->
                <?php
                    include 'pie_pagina_contenido/productos_pie.php';
                ?>

                <!-- etiqueta php: Llama al archivo menu_pie.php -->
                <?php
                    include 'pie_pagina_contenido/menu_pie.php';
                ?>    

                <?php
                    include 'pie_pagina_contenido/creditos_pie.php';
                ?>
   
            </footer>


        <!-- Llama al archivo JS -->
        <script src="js/programa/pie_pagina/pie_pagina.js"></script>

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
    ------------------------------------------------ FIN pie_pagina .PHP ----------------------------------------
    ------------------------------------------------------------------------------------------------------------- -->

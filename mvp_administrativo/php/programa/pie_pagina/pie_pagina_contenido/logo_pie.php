
<!-- ------------------------------------------------------------------------------------------------------------
     ----------------------------------------------- INICIO logo_pie .PHP ---------------------------------------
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
        <title>Tecsol - Logo Pie</title>
        <!-- Llama al archivo CSS --> 
        <link rel="stylesheet" href="css/programa/pie_pagina/pie_pagina_contenido/logo_pie.css">
    </head>


    <body>

        <!-- TITULO LOGO -->
                
            <!-- imagen con link e identificador de referencia al logo -->
            <img class="pie_logo" src="imagenes/programa/pie_pagina/pie_pagina_logo.png" alt="Logo" />


        <!-- Llama al archivo JS -->
        <script src="js/programa/pie_pagina/pie_pagina_contenido/logo_pie.js"></script>
        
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
    ------------------------------------------------ FIN logo_pie .PHP ------------------------------------------
    ------------------------------------------------------------------------------------------------------------- -->

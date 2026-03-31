
<!-- ------------------------------------------------------------------------------------------------------------
     ----------------------------------------------- INICIO creditos_pie .PHP -----------------------------------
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
        <title>Tecsol - Creditos Pie</title>
        <!-- Llama al archivo CSS --> 
        <link rel="stylesheet" href="css/programa/pie_pagina/pie_pagina_contenido/creditos_pie.css">
    </head>


    <body>

        <!-- TITULO CREDITOS DESARROLLADOR -->

            <!-- parrafo con año actual -->
            <div class="pie_creditos">


            <!-- TITULO CREADO POR DESARROLLADOR -->

                <!--simbolo compañia y etiqueta php que contiene la fecha actual -->
                <div class="titulo"> &copy; Sitio Web Creado Por ITred Spa. <?php echo date("Y"); ?> </div>


            <!-- TITULO PAGINA WEB DESARROLLADOR -->

                <!-- referencia a la pagina del desarrollador -->
                <a class="enlace_pagina" href="https://www.itred.cl">www.ITred.cl</a>


            <!-- TITULO EMAIL DESARROLLADOR -->

                <!-- referencia al email del desarrollador -->
                <a class="enlace_email" href="mailto:contacto@itred.cl">contacto@itred.cl</a>


            <!-- TITULO TELEFONO DESARROLLADOR -->

                <!-- referencia al telefono del desarrollador -->
                <a class="enlace_telefono" href="tel:+56972425072">(+56) 9 7242 5972</a> 
                
            </div>

    


        <!-- Llama al archivo JS -->
        <script src="js/programa/pie_pagina/pie_pagina_contenido/creditos_pie.js"></script>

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
    ------------------------------------------------ FIN creditos_pie .PHP --------------------------------------
    ------------------------------------------------------------------------------------------------------------- -->

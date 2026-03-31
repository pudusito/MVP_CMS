
<!-- ------------------------------------------------------------------------------------------------------------
     ----------------------------------------------- INICIO menu_pie .PHP ---------------------------------------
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
        <title>Tecsol - Menu Pie</title>
        <!-- Llama al archivo CSS --> 
        <link rel="stylesheet" href="css/programa/pie_pagina/pie_pagina_contenido/menu_pie.css">
    </head>


    <body>

        <!-- TITULO MENU DE NAVEGACION INFERIOR -->

            <!-- contenedor para posicionar y separar los elementos interiores -->
            <nav class="menupie_contenedor">
                
                <!-- TITULO TITULO NAVEGACION INFERIOR -->
    
                    <!-- titulo -->
                    <h2 class="menupie_titulo">TECSOL</h2>
    
                <!-- TITULO ENLACE INICIO -->
                    <!-- boton con referencia a inicio-->
                    <a class="enlace_inicio" href="#inicio">Inicio</a>
    
    
                <!-- TITULO ENLACE EMPRESA -->
    
                    <!-- boton con referencia a empresa -->
                    <a class="enlace_empresa" href="#empresa">Empresa</a>
    
                <!-- TITULO ENLACE CONTACTO -->
    
                    <!-- boton con referencia a contacto -->
                    <a class="enlace_contacto" href="#contacto">Contacto</a>

            </nav>




        <!-- Llama al archivo JS -->
        <script src="js/programa/pie_pagina/pie_pagina_contenido/menu_pie.js"></script>
        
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
    ------------------------------------------------ FIN menu_pie .PHP ------------------------------------------
    ------------------------------------------------------------------------------------------------------------- -->

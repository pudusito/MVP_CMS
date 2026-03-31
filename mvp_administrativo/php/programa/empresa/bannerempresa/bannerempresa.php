
<!-- ------------------------------------------------------------------------------------------------------------
     ------------------------------------- INICIO bannerempresa .PHP -----------------------------------------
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
        <title>Tecsol - Banner Empresa</title>
        <!-- Llama al archivo CSS --> 
        <link rel="stylesheet" href="css/programa/empresa/bannerempresa/bannerempresa.css">
    </head>


    <body>

        <!-- TITULO BANNER EMPRESA -->

            <!-- div para posicionar las imagenes -->
            <div class="empresa_imagen">

                <!-- imagen banner empresa -->
                <img src="imagenes/programa/empresa/empresa_contenido/banner_empresa.jpg" alt="Banner Empresa" class="banner_empresa">

                <!-- imagen lineas decorativas -->
                <img src="imagenes/programa/empresa/empresa_contenido/lineas.svg" alt="Lineas Decorativas" class="lineas">
            </div>


            <!-- titulo principal -->
            <h1 class="empresa_titulo">EMPRESA</h1>


            
        <!-- Llama al archivo JS -->
        <script src="js/programa/empresa/bannerempresa/bannerempresa.js"></script>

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
    ------------------------------------------- FIN bannerempresa .PHP ------------------------------------------
    ------------------------------------------------------------------------------------------------------------- -->

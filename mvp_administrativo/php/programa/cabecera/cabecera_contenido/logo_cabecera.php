
<!-- ------------------------------------------------------------------------------------------------------------
     ------------------------------------- INICIO ITred Spa logo_cabecera .PHP ----------------------------------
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
        <title>Tecsol - Logo Cabecera</title>
        <!-- Llama al archivo CSS --> 
        <link rel="stylesheet" href="css/programa/cabecera/cabecera_contenido/logo_cabecera.css">
    </head>
    
    
    <body>
        
        <!-- TITULO LOGO -->
         
            <!-- marco del logo : posiciona los elementos interiores-->
            <div class="logo"> 
    
                <!-- referencia a inicio: se invocara en index -->
                <a href="index.php"> 

                     <!-- imagen logo: img con clase para redimencionar la imagen, ruta desde src e identificador web con alt-->
                    <img src="imagenes/programa/cabecera/cabecera_logo.png" alt="Logo">
                
                </a>

            </div>

    

        <!-- Llama al archivo JS -->
        <script src="js/programa/cabecera/cabecera_contenido/logo_cabecera.js"></script>
    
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
    ------------------------------------------------ FIN logo_cabecera .PHP -------------------------------------
    ------------------------------------------------------------------------------------------------------------- -->

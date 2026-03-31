
<!-- ------------------------------------------------------------------------------------------------------------
     ----------------------------------------------------- INICIO Somos .PHP ------------------------------------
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
        <title>Tecsol - Somos</title>
        <!-- Llama al archivo CSS --> 
        <link rel="stylesheet" href="css/programa/inicio/inicio_contenido/somos.css">
    </head>


    <body>

        <!-- TITULO CONTENEDOR SOMOS -->

            <!-- marco para separar los elementos interiores en dos bloques-->
            <div class="somos_marco">


            <!-- TITULO IMAGEN SOMOS-->

                <!-- imagen para primer bloque -->
                <img class="somos_imagen" src="imagenes/programa/inicio/inicio_contenido/somos.png" alt="Somos Tecsol">
 

            <!-- TITULO BLOQUE TEXTO SOMOS -->

                <!-- texto para segundo bloque necesario para aplicar espaciado respecto a la imagen y estilos generales al texto -->
                <div class="somos_texto">

                    <!-- TITULO TITULO SOMOS -->

                        <!-- titulo de segundo bloque -->
                        <h2 class="somos_titulo">SOMOS IMPORTADORES DE LAS PRINCIPALES MARCAS DEL MERCADO</h2>


                    <!-- TITULO PARRAFO SOMOS -->

                        <!-- parrafo de segundo bloque -->
                        <p class="somos_parrafo">
                            Nos dedicamos a cumplir con sus pedidos y requerimientos de manera ágil y eficiente, 
                            asegurando que su empresa pueda mantenerse operativa en todo momento. 
                            Con un enfoque especializado en instrumentación industrial, 
                            en TECSOL nos destacamos por nuestra capacidad para ofrecer soluciones precisas y confiables.
                        </p>

                </div>
                
            </div>


        <!-- Llama al archivo JS -->
        <script src="js/programa/inicio/inicio_contenido/somos.js"></script>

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
    ------------------------------------------------------ FIN Somos .PHP ---------------------------------------
    ------------------------------------------------------------------------------------------------------------- -->

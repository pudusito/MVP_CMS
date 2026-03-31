
<!-- ------------------------------------------------------------------------------------------------------------
     ---------------------------------------------- INICIO empresa .PHP -----------------------------------------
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
        <title>Tecsol - Datos</title>
        <!-- Llama al archivo CSS --> 
        <link rel="stylesheet" href="css/programa/contacto/contacto_contenido/datos.css">
    </head>


    <body>

        <!-- TITULO PARRAFO CONTACTO -->

            <!-- clase contenedora para el texto de datos de contacto -->
            <div class="datos_text">

                <!-- parrafo descriptivo -->
                <p>
                    Estamos a su disposición para ofrecerle nuestra vasta experiencia en soluciones de instrumentación industrial, 
                    asegurando que sus proyectos se desarrollen de manera eficiente y precisa. Nos encontramos convenientemente ubicados en la comuna de Puente Alto, 
                    invitándole a visitarnos en nuestras instalaciones para conocer más sobre cómo podemos ayudarle. 
                    Para obtener información adicional, le animamos a llenar nuestro formulario de contacto o a contactarnos directamente. 
                    Estaremos encantados de proporcionarle asesoramiento personalizado y responder a todas sus consultas. Su satisfacción y éxito son nuestra prioridad. 
                </p>
            </div>



        <!-- Llama al archivo JS -->
        <script src="js/programa/contacto/contacto_contenido/datos.js"></script>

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
    ----------------------------------------------- FIN empresa .PHP --------------------------------------------
    ------------------------------------------------------------------------------------------------------------- -->

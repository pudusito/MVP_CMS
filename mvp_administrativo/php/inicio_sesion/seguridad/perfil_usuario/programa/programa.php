
<!-- ------------------------------------------------------------------------------------------------------------
     ----------------------------------------------- INICIO programa .PHP ---------------------------------------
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
        <title>Tecsol - Programa</title>
        <!-- Llama al archivo CSS --> 
        <link rel="stylesheet" href="css/inicio_sesion/seguridad/perfil_usuario/programa/programa.css">
    </head>


    <body>
            <!-- etiqueta php: verifica si la sesion esta iniciada -->
            <?php
                session_start();
                // Verificar si el usuario ha iniciado sesión
                if (!isset($_SESSION['usuario'])) {
                    
                    /* si no ha iniciado, redireccionar al inicio de sesion */
                    header("Location: ../../../../../index.php?pagina=inicio_sesion");
                    exit();
                }
            ?>

            <!-- etiqueta php: verifica que usuario inicio sesion y muestra las vistas segun el usuario -->
            <?php
                include 'php/inicio_sesion/seguridad/perfil_usuario/perfil_usuario.php';
            ?>


            <!-- cabecera : etiqueta php -->
            <?php
                /* Llama al archivo cabecera.php con DIR necesario para que reciba el path base */
                include 'php/inicio_sesion/seguridad/perfil_usuario/programa/cabecerap/cabecerap.php';
            ?>


        <!-- TITULO CONTENIDO PROGRAMA -->

            <!-- clase contenedora para mostrar dinamicamente cada php dependiendo donde clickiemos en la cabecera -->
                <section class="programa_contenedor">

                    <!-- etiqueta php: incluye el modulo segun el menu de navegacion -->
                    <?php
                        // Verificar si el módulo solicitado está en la lista de permitidos
                        if (in_array($modulo, $permitidos)) {

                            // Incluir el módulo solicitado
                            include "php/inicio_sesion/seguridad/perfil_usuario/programa/$modulo/$modulo.php";
                        }
                    ?>

                </section>
  


        <!-- Llama al archivo JS -->
        <script src="js/inicio_sesion/seguridad/perfil_usuario/programa/programa.js"></script>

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
    ------------------------------------------------ FIN programa .PHP ------------------------------------------
    ------------------------------------------------------------------------------------------------------------- -->

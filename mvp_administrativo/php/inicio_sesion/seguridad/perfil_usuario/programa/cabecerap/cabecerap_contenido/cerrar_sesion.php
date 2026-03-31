
<!-- ------------------------------------------------------------------------------------------------------------
     ----------------------------------------------- INICIO cerrar_sesion .PHP ----------------------------------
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
        <title>Tecsol - Cabecera Programa </title>
    
        <!-- Llama al archivo CSS --> 
        <link rel="stylesheet" href="css/inicio_sesion/seguridad/perfil_usuario/programa/cabecerap/cabecerap_contenido/cerrar_sesion.css">
    </head>
    
    
    <body>
        
        <!-- etiqueta php: -->
        <?php
            // Inicia la sesión si no está iniciada
            if (session_status() === PHP_SESSION_NONE) {
                session_start();
            }

            // Obtener nombre de usuario de la sesión
            $usuario = isset($_SESSION['usuario']) ? $_SESSION['usuario'] : null;
        ?>


        <?php
            // Si se recibe la petición de cierre de sesión, destruye la sesión y redirige
            if (isset($_GET['cerrar_sesion'])) {

                // Limpiar todas las variables de sesión
                session_unset();

                // Destruir la sesión
                session_destroy();

                /* limpia el cache antes de redirigir para evitar que quede una sesion abierta */
                header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
                header("Pragma: no-cache");
                header("Expires: 0");

                /* redireccionar al inicio de sesion */
                header("Location: ../../../../../index.php?pagina=inicio_sesion&sesion_cerrada");
                exit();
            }
        ?>
 
        <!-- TITULO BOTON CERRAR SESION -->

            <!-- boton cerrar sesion -->
            <button class="cabecerap_boton_cerrar_sesion" onclick="window.location.href='index.php?pagina=programa&cerrar_sesion'">
                Cerrar Sesión </br>
                        <!-- cuenta activa -->
                <span class="texto_sesion_activa">
                    <?php echo $usuario ? htmlspecialchars($usuario) : ''; ?>
                </span>
            </button>




        <!-- Llama al archivo JS -->
        <script src="js/inicio_sesion/seguridad/perfil_usuario/programa/cabecerap/cabecerap_contenido/cerrar_sesion.js"></script>
          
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
    ------------------------------------------------ FIN cerrar_sesion .PHP -------------------------------------
    ------------------------------------------------------------------------------------------------------------- -->

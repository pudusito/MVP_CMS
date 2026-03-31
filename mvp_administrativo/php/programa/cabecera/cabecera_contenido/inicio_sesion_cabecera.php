
<!-- ------------------------------------------------------------------------------------------------------------
     ------------------------------------- INICIO inicio_sesion_cabecera .PHP -----------------------------------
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
        <title>Tecsol - Inicio Sesión Cabecera</title>
    
        <!-- Llama al archivo CSS --> 
        <link rel="stylesheet" href="css/programa/cabecera/cabecera_contenido/inicio_sesion_cabecera.css">
    </head>
    
    
    <body>

        <!-- etiqueta php: obtener el nombre del usuario de la sesión -->
        <?php
            // Verificar si el usuario ha iniciado sesión y obtener su nombre
            $usuario = isset($_SESSION['usuario']) ? $_SESSION['usuario'] : null;
            
            // Define la URL de destino según el estado de la sesión
            $destino = $usuario ? 'index.php?pagina=programa' : 'index.php?pagina=inicio_sesion';
        ?>

        <!-- TITULO INICIO SESION CABECERA -->

            <!-- nav con clase contenedora para posicionar y separar los elementos interiores -->
            <nav class="inicio_sesion_menu_superior">

                <!-- enlace boton que lleva al inicio de sesion -->
                <a class="boton_inicio_sesion" id="inicio_sesion" href="<?php echo $destino; ?>">

                    <!-- icono imagen del boton -->
                    <img class="icono_inicio_sesion" src="imagenes/programa/cabecera/inicio_sesion_cabecera.png" alt="Icono inicio_sesion">

                    <!-- texto del boton -->
                    <span class="texto_inicio_sesion">

                        <!-- mostrar nombre del usuario o texto de inicio de sesión -->
                        <?php echo $usuario ? htmlspecialchars($usuario) : 'Iniciar Sesión'; ?>

                    </span>

                </a>
            
            </nav>

        
        <!-- Llama al archivo JS -->
        <script src="js/programa/cabecera/cabecera_contenido/inicio_sesion_cabecera.js"></script>
          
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
    ------------------------------------------ FIN inicio_sesion_cabecera .PHP ----------------------------------
    ------------------------------------------------------------------------------------------------------------- -->

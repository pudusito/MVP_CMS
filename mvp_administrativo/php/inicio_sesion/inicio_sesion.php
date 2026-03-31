
<!-- ------------------------------------------------------------------------------------------------------------
     ----------------------------------------------- INICIO inicio_sesion .PHP ----------------------------------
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
        <title>Tecsol - inicio_sesion</title>
    
        <!-- Llama al archivo CSS --> 
        <link rel="stylesheet" href="css/inicio_sesion/inicio_sesion.css">
    </head>
    
    
    <body>

        <!-- TITULO CONTENEDOR INICIO DE SESION -->

            <!-- Formulario de inicio_sesion -->
            <div class="contenedor_inicio_sesion">

            <!-- TITULO MARCO FORMULARIO INICIO SESION -->
                <?php $ruta = "php/inicio_sesion/seguridad/seguridad.php"; ?>

                <!-- caja con formulario inicio de sesion -->
                <form class="formulario_inicio_sesion" method="post" action="<?php echo $ruta; ?>">


                <!-- TITULO LOGO INICIO SESION -->

                    <!-- imagen del logo para inicio sesion -->
                    <img class="logo_inicio_sesion" src="imagenes/inicio_sesion/inicio_sesion_logo.png" alt="Logo Tecsol">


                <!-- TITULO TITULO INICIO SESION -->

                    <!-- titulo para inicio sesion -->
                    <h2 class="titulo_inicio_sesion">Iniciar Sesión</h2>


                <!-- TITULO INPUTS INICIO SESION-->

                    <!-- contenedor para separar los elementos interiores -->
                    <div class="input_group">

                        <!-- titulo usuario -->
                        <label class="label_usuario" for="usuario">Usuario</label>
                        
                        <!-- caja input para ingresar al usuario -->
                        <input class="input_usuario" type="text" id="usuario" name="usuario" required>
                    </div>

                    <!-- contenedor para separar los elementos interiores -->
                    <div class="input_group">

                        <!-- titulo contraseña -->
                        <label class="label_contrasena" for="contrasena">Contraseña</label>

                        <!-- caja input para ingresar la contraseña -->
                        <input class="input_contrasena" type="password" id="contrasena" name="contrasena" required>
                    </div>


                <!-- TITULO BOTON INICIAR SESION -->

                    <!-- boton para iniciar sesion -->
                    <button class="boton_inicio_sesion" type="submit">Ingresar</button>

                    <!-- etiqueta php: muestra un mensaje de error si la contraseña es incorrecta -->
                    <?php if (isset($_GET['reintentar'])): ?>

                        <!-- contenedor para el mensaje de error -->
                        <div class="error_inicio_sesion">
                            Usuario o contraseña incorrectos.
                        </div>
                    <?php endif; ?>


                </form>


            <!-- TITULO BOTON VOLVER A INICIO -->

                <!-- boton volver inicio -->
                <nav class="volver_inicio">

                    <!-- referencia al index -->
                    <a class="boton_volver_inicio" href="index.php">

                        <!-- texto para el boton -->
                        <p class="texto_volver_inicio">Volver</p>

                    </a>
                </nav>

                
            <!-- TITULO MENSAJE SESION CERRADA -->

                <!-- etiqueta php: muestra un mensaje de sesion cerrada si se ha cerrado la sesión correctamente -->
                <?php if (isset($_GET['sesion_cerrada'])): ?>

                    <!-- contenedor minimodal cerrar sesion -->
                    <div class="mensaje_sesion_cerrada_modal">

                        <!-- contenido del mensaje de sesion cerrada -->
                        <div class="mensaje_sesion_cerrada_contenido">

                            <!-- botón de cierre -->
                            <span class="modal_exito_sesion_cerrada" id="cerrarModalExitoSesionCerrada">
                                &times;
                            </span>
                            
                            Sesión cerrada con éxito.
                        </div>

                    </div>
                    
                <?php endif; ?>



            </div>
            

            
        <!-- Llama al archivo JS -->
        <script src="js/inicio_sesion/inicio_sesion.js"></script>
          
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
    ------------------------------------------------ FIN inicio_sesion .PHP -------------------------------------
    ------------------------------------------------------------------------------------------------------------- -->

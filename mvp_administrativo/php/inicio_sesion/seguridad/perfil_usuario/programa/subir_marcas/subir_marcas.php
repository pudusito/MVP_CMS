
<!-- ------------------------------------------------------------------------------------------------------------
     ----------------------------------------------- INICIO subir_marcas .PHP -----------------------------------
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
        <title>Tecsol - Subir Marcas</title>
        <!-- Llama al archivo CSS --> 
        <link rel="stylesheet" href="css/inicio_sesion/seguridad/perfil_usuario/programa/subir_marcas/subir_marcas.css">
    </head>


    <body>

            <!--  etiqueta php: obtiene la seccion activa desde la URL -->
            <?php
                /* Obtiene la sección activa desde la URL, si no está presente, se asigna null */
                $seccion = $_GET['seccion'] ?? null;
            ?>


        <!-- TITULO MODULO SUBIR MARCAS SECCION BOTONES -->

            <!-- contenedor de los botones de las secciones -->
            <div class="seccion_botones_marca" id="seccionBotonesMarca">


            <!-- TITULO BOTON SECCION AGREGAR MARCA -->

                <!-- boton con referencia a su seccion, con etiqueta php para saber si esta activo -->
                <a href="index.php?pagina=programa&modulo=subir_marcas&seccion=agregar" 
                   class="seccion_agregar_marca_boton<?php echo ($seccion === 'agregar') ? ' activo' : ''; ?>" 
                   id="seccionAgregarMarcas"
                   >Agregar Marcas</br>

                   <!-- imagen -->
                   <img src="imagenes/inicio_sesion/seguridad/perfil_usuario/programa/subir_marcas/agregar.png">
                </a>
            
            <!-- TITULO BOTON SECCION MODIFICAR MARCA -->

                <!-- boton con referencia a su seccion, con etiqueta php para saber si esta activo -->
                <a href="index.php?pagina=programa&modulo=subir_marcas&seccion=modificar" 
                   class="seccion_modificar_marca_boton<?php echo ($seccion === 'modificar') ? ' activo' : ''; ?>" 
                   id="seccionModificarMarcas"
                   >Modificar Marcas</br>

                   <!-- imagen -->
                   <img src="imagenes/inicio_sesion/seguridad/perfil_usuario/programa/subir_marcas/modificar.png">
                </a>

            <!-- TITULO BOTON SECCION SELECCIONAR MARCAS -->

                <!-- boton con referencia a su seccion, con etiqueta php para saber si esta activo -->
                <a href="index.php?pagina=programa&modulo=subir_marcas&seccion=seleccionar" 
                   class="seccion_seleccionar_marca_boton<?php echo ($seccion === 'seleccionar') ? ' activo' : ''; ?>" 
                   id="seccionSeleccionarMarcas"
                   >Seleccionar Marcas</br>

                   <!-- imagen -->
                   <img src="imagenes/inicio_sesion/seguridad/perfil_usuario/programa/subir_marcas/seleccionar.png">
                </a>

            </div>

            
            <!-- etiqueta php:  verifica la seccion activa para mostrar el titulo correspondiente -->
            <?php if ($seccion === 'agregar'): ?>

                <!-- titulo se la seccion agregar marca -->
                <h1 class="seccion_agregar_marca_titulo" id="tituloAgregarMarca">Agregar Marca</h1>


            <!-- etiqueta php:  verifica la seccion activa para mostrar el titulo correspondiente -->
            <?php elseif ($seccion === 'modificar'): ?>

                <!-- titulo de la seccion modificar marcas-->
                <h1 class="seccion_modificar_marca_titulo" id="tituloModificarMarca">Modificar Marca</h1>

    
            <!-- etiqueta php:  verifica la seccion activa para mostrar el titulo correspondiente -->
            <?php elseif ($seccion === 'seleccionar'): ?>

                <!-- titulo de la seccion seleccionar marcas -->
                <h1 class="seccion_seleccionar_marca_titulo" id="tituloSeleccionarMarca">Seleccionar Marcas Pagina Principal</h1>
            
            <!-- Fin de etiqueta if, Si no es ninguna de las secciones anteriores, no muestra ningún titulo -->
            <?php endif; ?>


            <!-- etiqueta php: incluye el contenido segun seccion activa -->
            <?php 
                // Solo incluye el archivo si se ha hecho clic en algún botón (es decir, si seccion está en la URL)
                if (isset($_GET['seccion'])) {
                    // si la seccion esta en la url
                    if ($_GET['seccion'] === 'agregar') {
                        // incluye el archivo de agregar marcas
                        include 'agregar_marcas.php';
                    // si la seccion esta en la url
                    } elseif ($_GET['seccion'] === 'seleccionar') {
                        // incluye el archivo de seleccionar marcas
                        include 'seleccionar_marcas.php';
                    // si la seccion esta en la url
                    } elseif ($_GET['seccion'] === 'modificar') {
                        // incluye el archivo de modificar marcas
                        include 'modificar_marcas.php';
                    }
                }
            ?>




        <!-- Llama al archivo JS -->
        <script src="js/inicio_sesion/seguridad/perfil_usuario/programa/subir_marcas/subir_marcas.js"></script>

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
    ------------------------------------------------ FIN subir_marcas .PHP --------------------------------------
    ------------------------------------------------------------------------------------------------------------- -->


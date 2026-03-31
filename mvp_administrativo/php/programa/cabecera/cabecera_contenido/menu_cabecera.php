
<!-- ------------------------------------------------------------------------------------------------------------
     ----------------------------------------------- INICIO menu_cabecera .PHP ----------------------------------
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
        <title>Tecsol - Menu Cabecera</title>
        <!-- Llama al archivo CSS --> 
        <link rel="stylesheet" href="css/programa/cabecera/cabecera_contenido/menu_cabecera.css">
    </head>


    <body> 

        <!-- etiqueta php: -READ- consulta para obtener marcas seleccionadas -->
        <?php
            // consulta query para obtener las marcas seleccionadas y sus datos asociados (nombre e imagen)
            $sql = "
                SELECT ms.item, m.nombre, m.imagen
                FROM marcas_seleccionadas ms
                JOIN marcas m ON ms.marca_id = m.id
                ORDER BY ms.id ASC
            ";

            // ejecuta la consulta
            $result = $mysqli->query($sql);
            // guarda los resultados en un array para su uso posterior en el menú
            $marcas = [];
            // verifica si la consulta fue exitosa y si hay resultados
            while ($row = $result->fetch_assoc()) {
                // agrega cada marca al array de marcas
                $marcas[] = $row;
            }
        ?>
            

            <!-- TITULO NAVEGACION MENU PC-->

                <!-- clase contenedora de menu para darle estilos visuales -->
                <nav class="navegacion">


                <!-- TITULO BOTON INICIO PC -->

                    <!-- boton de inicio con metodo get  -->
                    <form method="get">

                        <!-- boton inicio -->
                        <button type="submit" class="botonpc_inicio" id="boton_inicio" name="pagina" value="inicio">INICIO</button>
                    </form>


                <!-- TITULO BOTON PRODUCTOS PC -->

                    <!-- contenedor para el botón desplegable productos -->
                    <div class="productos_menu">

                        <!-- Botón productos con flecha incluida -->
                        <button type="button" class="botonpc_productos" id="boton_productos" name="pagina" value="productos">
                            PRODUCTOS <span class="arrow">&#9660;</span>
                        </button>
                        
                    <!-- TITULO BOTONES PRODUCTOS SUBMENU PC -->

                        <!-- submenu de navegacion -->
                        <div class="submenu_pc">

                            <!-- etiqueta php: genera dinamicamente los botones de el submenu pc (recorre el array marcas) -->
                            <?php foreach ($marcas as $marca): ?>

                                <!-- enlace a la página de productos para cada marca -->
                                <a class="enlacepc_empresa" href="?pagina=productos&item=<?php echo urlencode($marca['nombre']); ?>">

                                    <!-- imagen de la marca -->
                                    <img class="icono_empresa" src="<?php echo htmlspecialchars($marca['imagen']); ?>">

                                    <!-- nombre de la marca -->
                                    <p class="parrafo_empresa"><?php echo htmlspecialchars($marca['nombre']); ?></p>
                                </a>

                            <?php endforeach; ?>

                        </div>
                            

                    </div>


                <!-- TITULO BOTON EMPRESA PC -->

                    <!-- boton de empresa con metodo get  -->
                    <form method="get">

                        <!-- boton empresa -->
                        <button type="submit" class="botonpc_empresa" id="boton_empresa" name="pagina" value="empresa">EMPRESA</button>

                    </form>


                <!-- TITULO BOTON CONTACTO PC -->

                    <!-- boton de contacto con metodo get  -->
                    <form method="get">

                        <!-- boton contacto -->
                        <button type="submit" class="botonpc_contacto" id="boton_contacto" name="pagina" value="contacto">CONTACTO</button>

                    </form>


                </nav>


            <!-- TITULO ICONO AMBURGUESA -->

                <!-- clase para estilo visual de menu de amburguesa: necesario para que el menu quede relativo y no absolute -->
                <div class="menu_amburguesa" id="menu_amburguesa">
                    <div class="bar1"></div>
                    <div class="bar2"></div>
                    <div class="bar3"></div>
                </div>


            <!-- TITULO NAVEGACION MOVIL-->
             
                <!-- clase contenedora de menu nav -->
                <nav class="navegacion_amburguesa">

                <!-- TITULO BOTON INICIO MOVIL -->

                    <!-- boton formulario con metodo get  -->
                    <form method="get">

                        <!-- boton inicio -->
                        <button type="submit" class="botonmovil_inicio" id="boton_inicio" name="pagina" value="inicio">INICIO</button>

                    </form>

                <!-- TITULO BOTON PRODUCTOS MOVIL -->

                    <!-- boton formulario con metodo get  -->
                    <div class="boton_productos">

                        <!-- Botón productos con flecha incluida -->
                        <button type="button" class="botonmovil_productos" onclick="activarSubmenu(this)" id="boton_productos">
                            PRODUCTOS<span class="arrow">&#9660;</span>
                        </button>

                    <!-- TITULO BOTONES PRODUCTOS SUBMENU MOVIL -->

                        <!-- submenu de navegacion -->
                        <div class="submenu">

                                <!-- etiqueta php: genera dinamicamente los enlaces de el submenu movil (recorre el array marcas) -->
                                <?php foreach ($marcas as $marca): ?>

                                    <!-- botones con enlace de las marcas generados dinamicamente -->
                                    <a class="enlacemovil_empresa" href="?pagina=productos&item=<?php echo urlencode($marca['nombre']); ?>">

                                        <!-- nombre de la marca -->
                                        <?php echo htmlspecialchars($marca['nombre']); ?>
                                    </a>
                                <?php endforeach; ?>

                        </div>

                    </div>


                <!-- TITULO BOTON EMPRESA MOVIL -->

                    <!-- boton formulario con metodo get  -->
                    <form method="get">

                        <!-- boton empresa -->
                        <button type="submit" class="botonmovil_empresa" id="boton_empresa" name="pagina" value="empresa">
                            EMPRESA
                        </button>

                    </form>


                <!-- TITULO BOTON CONTACTO MOVIL -->

                    <!-- boton formulario con metodo get  -->
                    <form method="get">

                        <!-- boton contacto -->
                        <button type="submit" class="botonmovil_contacto" id="boton_contacto" name="pagina" value="contacto">
                            CONTACTO
                        </button>

                    </form>


                </nav>



        <!-- Llama al archivo JS -->
        <script src="js/programa/cabecera/cabecera_contenido/menu_cabecera.js"></script>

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
    ------------------------------------------------ FIN menu_cabecera .PHP -------------------------------------
    ------------------------------------------------------------------------------------------------------------- -->



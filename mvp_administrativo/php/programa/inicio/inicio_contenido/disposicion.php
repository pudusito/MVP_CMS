
<!-- ------------------------------------------------------------------------------------------------------------
     ----------------------------------------------- INICIO Disposicion .PHP ------------------------------------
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
        <title>Tecsol - Disposicion</title>
        <!-- Llama al archivo CSS --> 
        <link rel="stylesheet" href="css/programa/inicio/inicio_contenido/disposicion.css">
    </head>


    <body>  

        <!-- TITULO DISPOSICION EMPRESAS -->

            <!-- clase contenedora necesaria para separar el titulo y dejarlo en una linea solo -->
            <div class="disposicion_contenedor">


                <!-- TITULO TITULO CAJA DE EMPRESAS -->

                    <!-- titulo de la seccion de empresas -->
                    <h1 class="disposicion_titulo">EMPRESAS A SU DISPOSICIÓN</h1>


                <!-- TITULO CAJAS DE EMPRESAS -->

                    <!-- clase para contener las cajas -->
                    <div class="disposicion_items_contenedor">
                        
                        <!-- etiqueta php: muestra las marcas seleccionadas -->
                        <?php
                            /* Consulta todas las marcas seleccionadas y sus datos */
                            $stmt = $mysqli->prepare("
                                SELECT ms.item, m.nombre, m.imagen
                                FROM marcas_seleccionadas ms
                                JOIN marcas m ON ms.marca_id = m.id
                                ORDER BY CAST(SUBSTRING_INDEX(ms.item, '_', -1) AS UNSIGNED) ASC
                                LIMIT 6
                            ");

                            /* ejecuta la consulta */
                            $stmt->execute();

                            /* obtiene el resultado */
                            $result = $stmt->get_result();
                            
                            /* cuenta el número de cajas */
                            $numero_cajas = 0;
                            
                            /* obtiene los datos de la tabla */
                            while ($row = $result->fetch_assoc()) {

                                /* ajusta aqui y el limit de la consulta para mostrar mas marcas */
                                if ($numero_cajas++ >= 6) break;
                            
                                /* asigna el valor item de la tabla marcas_seleccionadas a una variable */
                                $marca = $row['item'];
                                /* asigna el valor nombre de la tabla marcas a una variable */
                                $titulo = $row['nombre'];
                                /* asigna el valor imagen de la tabla marcas a una variable */
                                $img = $row['imagen'];
            
                                echo '<div class="caja_contenedora">
                                        <div class="subtitulo">
                                            <h2>' . htmlspecialchars($titulo) . '</h2>
                                        </div>
                                        <div class="imagen">
                                            <img src="' . htmlspecialchars($img) . '" alt="' . htmlspecialchars($titulo) . '" class="logo_' . htmlspecialchars($item) . '">
                                        </div>
                                        <div class="boton">
                                            <a class="ver_mas" href="?pagina=productos&item=' . urlencode($titulo) . '">Ver más</a>
                                        </div>
                                    </div>';
                            }
                            /* cierra la coneccion */
                            $stmt->close();
                        ?>

                    </div>

                </div>
            </div>
                


        <!-- Llama al archivo JS -->
        <script src="js/programa/inicio/inicio_contenido/disposicion.js"></script>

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
    ------------------------------------------------ FIN Disposicion .PHP ---------------------------------------
    ------------------------------------------------------------------------------------------------------------- -->

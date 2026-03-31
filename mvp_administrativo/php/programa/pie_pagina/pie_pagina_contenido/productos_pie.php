
<!-- ------------------------------------------------------------------------------------------------------------
     ------------------------------------------ INICIO productos_pie .PHP ---------------------------------------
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
        <title>Tecsol - Productos Pie</title>
        <!-- Llama al archivo CSS --> 
        <link rel="stylesheet" href="css/programa/pie_pagina/pie_pagina_contenido/productos_pie.css">
    </head>


    <body>
            <!-- etiqueta php:  -->
            <?php
            // Consulta todas las marcas seleccionadas y sus datos
            $sql = "
                SELECT m.nombre
                FROM marcas_seleccionadas ms
                JOIN marcas m ON ms.marca_id = m.id
                ORDER BY ms.id ASC
            ";

            // Ejecuta la consulta y obtiene los resultados
            $result = $mysqli->query($sql);
            ?>

        <!-- TITULO MENU DE NAVEGACION INFERIOR PRODUCTOS -->

            <!-- contenedor navegable para botones -->
            <nav class="productospie_contenedor">

                <!-- titulo para productos pie -->
                <h2 class="productospie_titulo">PRODUCTOS</h2>

                <!-- etiqueta php: si la consulta devuelve resultados, recorre los resultados y muestra los enlaces -->
                <?php while ($row = $result->fetch_assoc()): ?>
                
                <!-- TITULO ENLACES -->

                    <!-- botones con enlaces para diriguir a los productos de la marca seleccionada -->
                    <a class="enlace_pie" href="?pagina=productos&item=<?php echo urlencode($row['nombre']); ?>">

                       <!-- nombre del producto -->
                        <?php echo htmlspecialchars($row['nombre']); ?>
                    </a>

                <?php endwhile; ?>
            </nav>




        <!-- Llama al archivo JS -->
        <script src="js/programa/pie_pagina/pie_pagina_contenido/productos_pie.js"></script>
        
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
    ------------------------------------------- FIN productos_pie .PHP ------------------------------------------
    ------------------------------------------------------------------------------------------------------------- -->

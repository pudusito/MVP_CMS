
<!-- ------------------------------------------------------------------------------------------------------------
     -------------------------------------------- INICIO productos .PHP -----------------------------------------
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
        <title>Tecsol - Productos</title>
        <!-- Llama al archivo CSS --> 
        <link rel="stylesheet" href="css/programa/productos/productos.css">
    </head>


    <body>

        <!-- TITULO LLAMADO A LOS PHP -->

                        <!-- etiqueta php: redes sociales -->
            <?php
                /* llama al archivo redes sociales, este incluye whatsapp. */
                include 'php/programa/redes_sociales/redes_sociales.php';
            ?>

            <!-- etiqueta php: Botón de WhatsApp -->
			<?php 
                include "php/programa/whatsapp/whatsapp.php"; 
            ?>

            <!-- cabecera: etiqueta php -->
            <?php
                /* Llama al archivo cabecera.php con DIR necesario para que reciba el path base */
                include 'php/programa/cabecera/cabecera.php';
            ?>
            
            <!-- banner productos: etiqueta php -->
            <?php 
                include "bannerproductos/bannerproductos.php";
            ?>

            <!-- item productos: etiqueta php -->
            <?php
            if (isset($_GET['item'])) {
                $nombre_marca = trim($_GET['item']);
            
                // Consulta para obtener el marca_id a partir del nombre de la marca
                $stmt = $mysqli->prepare("
                    SELECT id as marca_id
                    FROM marcas
                    WHERE nombre = ?
                    LIMIT 1
                ");
                $stmt->bind_param("s", $nombre_marca);
                $stmt->execute();
                $result = $stmt->get_result();
            
                if ($row = $result->fetch_assoc()) {
                    $marca_id = $row['marca_id'];
            
                    // Consulta para obtener el item correspondiente en marcas_seleccionadas
                    $stmt2 = $mysqli->prepare("
                        SELECT item
                        FROM marcas_seleccionadas
                        WHERE marca_id = ?
                        LIMIT 1
                    ");
                    $stmt2->bind_param("i", $marca_id);
                    $stmt2->execute();
                    $result2 = $stmt2->get_result();
            
                    if ($row2 = $result2->fetch_assoc()) {
                        $item_file = $row2['item'];
                        include "item/{$item_file}.php";
                    } else {
                        echo "<p>Producto no encontrado.</p>";
                    }
                    $stmt2->close();
                } else {
                    echo "<p>Producto no encontrado.</p>";
                }
                $stmt->close();
            }
            ?> 
            <!-- pie de pagina : etiqueta php -->
            <?php
                /* Llama al archivo pie_pagina.php con DIR necesario para que reciba el path base */
                include 'php/programa/pie_pagina/pie_pagina.php';
            ?>


        <!-- TITULO BOTONES SUBIR/BAJAR PAGINA -->

            <!-- Botón ir arriba -->
            <button class="boton_arriba" id="botonArriba">↑</button>
            <!-- Botón ir abajo -->
            <button class="boton_abajo" id="botonAbajo">↓</button>





        <!-- Llama al archivo JS -->
        <script src="js/programa/productos/productos.js"></script>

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
    --------------------------------------------- FIN productos .PHP --------------------------------------------
    ------------------------------------------------------------------------------------------------------------- -->


<!-- ------------------------------------------------------------------------------------------------------------
     ---------------------------------------- INICIO bannerproductos .PHP ---------------------------------------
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
        <title>Tecsol - BannerProductos</title>
        <!-- Llama al archivo CSS --> 
        <link rel="stylesheet" href="css/programa/productos/bannerproductos/bannerproductos.css">
    </head>


    <body>
        <!-- TITULO BANNER PRODUCTOS -->

            <!-- div para posicionar las imagenes -->
            <div class="producto_imagen">

                <!-- imagen banner productos -->
                <img src="imagenes/programa/productos/bannerproductos/banner_productos.jpg" alt="Banner Productos" class="banner_producto">

                <!-- imagen lineas decorativas -->
                <img src="imagenes/programa/productos/bannerproductos/lineas.svg" alt="Lineas decorativas" class="lineas">

            </div>


        <!-- Funcion para variar el titulo dependiendo el item obtenido por GET (es decir php dentro de carpeta item) -->
            <?php
                $item = isset($_GET['item']) ? $_GET['item'] : '';

                $stmt2 = $mysqli->prepare("
                    SELECT nombre 
                    FROM marcas
                    WHERE nombre = ?
                    LIMIT 1
                ");
                $stmt2->bind_param("s", $item);
                $stmt2->execute();
                $result2 = $stmt2->get_result();

                if ($row2 = $result2->fetch_assoc()) {
                    $titulo = "Productos " . $row2['nombre'];
                }
                
                $stmt2->close();
                
            ?>   

                    <!-- TITULO TITULO PRINCIPAL PRODUCTOS -->
            <h1 class="producto_titulo"><?php echo htmlspecialchars($titulo); ?></h1>


        <!-- Llama al archivo JS -->
        <script src="js/programa/productos/bannerproductos/bannerproductos.js"></script>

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
    ----------------------------------------- FIN bannerproductos .PHP ------------------------------------------
    ------------------------------------------------------------------------------------------------------------- -->

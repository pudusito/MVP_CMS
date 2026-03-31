
<!-- ------------------------------------------------------------------------------------------------------------
     ----------------------------------------------- INICIO modificar_producto .PHP -----------------------------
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
        <title>Tecsol - Modificar Producto </title>
    
        <!-- Llama al archivo CSS --> 
        <link rel="stylesheet" href="css/inicio_sesion/seguridad/perfil_usuario/programa/subir_producto/modificar_producto.css">
    </head>
    
    
    <body>

        <!-- TITULO CONSULTAS PHP CRUD -->

            <!-- etiqueta php: -READ- Consulta para obtener marcas válidas y productos, filtrando por marca si corresponde --> 
            <?php
                // Array para almacenar marcas válidas
                $marcas_validas = [];

                // Consulta para obtener marcas válidas
                $result_marcas = $mysqli->query("SELECT id, nombre FROM marcas ORDER BY id ASC");
                
                // Almacena las marcas válidas en el array
                while ($row = $result_marcas->fetch_assoc()) {
                    $marcas_validas[$row['id']] = $row['nombre'];
                }

                // Verifica si se ha enviado una marca válida por POST, si no, se asigna la primera marca válida por defecto
                if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['marca']) && isset($marcas_validas[(int)$_POST['marca']])) {
                    // Marca enviada por POST es válida, se asigna a la variable $marca
                    $marca = (int)$_POST['marca'];
                    // Marca seleccionada
                    } else {
                    // (por defecto: 1)
                    $marca = 1;
                }
                
                // Consulta productos + nombre de la marca, filtrando por marca si corresponde
                $stmt = $mysqli->prepare("
                    SELECT 
                        productos.id,
                        productos.marca_id,
                        marcas.nombre AS marca_nombre,
                        productos.codigo,
                        productos.titulo,
                        productos.subtitulo,
                        productos.imagen,
                        productos.descripcion,
                        productos.creado_en,
                        productos.tabla
                    FROM productos
                    INNER JOIN marcas ON productos.marca_id = marcas.id
                    WHERE productos.marca_id = ?
                    ORDER BY productos.id ASC
                ");

                // Vincula el parámetro de marca y ejecuta la consulta
                $stmt->bind_param("i", $marca);
                // Ejecuta la consulta y obtiene el resultado
                $stmt->execute();
                // Obtiene el resultado de la consulta
                $result = $stmt->get_result();
            ?>

            
            <!-- etiqueta php: -READ- Consulta para obtener productos válidos para el dropdown -->
            <?php
                // Array para almacenar productos válidos para el dropdown
                $productos_validos = [];
                // Consulta para obtener productos válidos para el dropdown, si el resultado de la consulta anterior tiene filas, se almacenan en el array productos_validos
                if ($result && $result->num_rows > 0) {
                    // Almacena los productos válidos en el array
                    while ($row = $result->fetch_assoc()) {
                        // Almacena el id y titulo del producto en el array productos_validos
                        $productos_validos[$row['id']] = $row['titulo'];
                    }
                    // Reinicia el puntero del resultado para poder usarlo después
                    $result->data_seek(0);
                }
            ?>


            <!-- etiqueta php: -UPDATE- actualiza los productos en la base de datos -->
            <?php
                // Verifica si se ha enviado el formulario de actualización
                if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accion']) && $_POST['accion'] === 'actualizar' && isset($_POST['producto_id'])) {
                    $id = (int)$_POST['producto_id'];
                    $codigo = $_POST['codigo'];
                    $titulo = $_POST['titulo'];
                    $subtitulo = $_POST['subtitulo'];
            
                    $ruta_imagen_defecto = 'imagenes/inicio_sesion/seguridad/perfil_usuario/programa/subir_producto/agregar_img.png';
            
                    // Recupera las imágenes actuales (del input oculto)
                    $imagenes = [];
                    if (isset($_POST['imagenes_actuales'])) {
                        $imagenes = preg_split('/\s*,\s*|\R+/', $_POST['imagenes_actuales']);
                        $imagenes = array_filter(array_map('trim', $imagenes));
                        $imagenes = array_filter($imagenes, function ($img) use ($ruta_imagen_defecto) {
                            return $img !== '' && $img !== $ruta_imagen_defecto;
                        });
                        $imagenes = array_values($imagenes);
                    }
            
                    // Directorios de subida (ruta web y ruta física)
                    $upload_dir_web = 'imagenes/programa/productos/item/';
                    $upload_dir_fs = dirname(__DIR__, 6) . DIRECTORY_SEPARATOR . 'imagenes' . DIRECTORY_SEPARATOR . 'programa' . DIRECTORY_SEPARATOR . 'productos' . DIRECTORY_SEPARATOR . 'item' . DIRECTORY_SEPARATOR;
            
                    if (!is_dir($upload_dir_fs)) {
                        @mkdir($upload_dir_fs, 0755, true);
                    }
            
                    $error_subida = false;
            
                    // Procesa nuevas imágenes subidas y las añade al final, evitando duplicados
                    if (isset($_FILES['imagenes']) && is_array($_FILES['imagenes']['tmp_name'])) {
                        foreach ($_FILES['imagenes']['tmp_name'] as $key => $tmp_name) {
                            $upload_error = $_FILES['imagenes']['error'][$key] ?? UPLOAD_ERR_NO_FILE;
            
                            if ($upload_error !== UPLOAD_ERR_OK) {
                                if ($upload_error !== UPLOAD_ERR_NO_FILE) {
                                    $error_subida = true;
                                }
                                continue;
                            }
            
                            $nombre_original = $_FILES['imagenes']['name'][$key] ?? '';
                            $filename = preg_replace('/[^A-Za-z0-9._-]/', '_', basename($nombre_original));
            
                            if ($filename === '' || $filename === '.' || $filename === '..') {
                                $error_subida = true;
                                continue;
                            }
            
                            $ruta_web = $upload_dir_web . $filename;
                            $ruta_fs = $upload_dir_fs . $filename;
            
                            if (move_uploaded_file($tmp_name, $ruta_fs)) {
                                if (!in_array($ruta_web, $imagenes, true)) {
                                    $imagenes[] = $ruta_web;
                                }
                            } else {
                                $error_subida = true;
                            }
                        }
                    }
            
                    if ($error_subida) {
                        header("Location: index.php?pagina=programa&modulo=subir_producto&seccion=modificar&error_guardar");
                        exit;
                    }
            
                    // Si no hay imágenes reales, guarda NULL
                    $imagenes_str = !empty($imagenes) ? implode(",\n", $imagenes) : null;
            
                    $descripcion = $_POST['descripcion'];
                    $tabla = $_POST['tabla'] ?? '';
                    $tabla = str_replace(array("\r\n", "\r"), "\n", $tabla);
                    $mostrar_tabla = isset($_POST['mostrar_tabla']) ? 1 : 0;
                    $creado_en = $mysqli->real_escape_string($_POST['creado_en'] ?? '');
            
                    // Recupera los datos actuales de la base de datos para comparar
                    $stmt_check = $mysqli->prepare("SELECT codigo, titulo, subtitulo, imagen, descripcion, tabla, mostrar_tabla FROM productos WHERE id=?");
                    $stmt_check->bind_param("i", $id);
                    $stmt_check->execute();
                    $stmt_check->bind_result($codigo_bd, $titulo_bd, $subtitulo_bd, $imagen_bd, $descripcion_bd, $tabla_bd, $mostrar_tabla_bd);
                    $stmt_check->fetch();
                    $stmt_check->close();
            
                    // Compara todos los campos relevantes
                    if (
                        $imagenes_str !== $imagen_bd ||
                        $codigo !== $codigo_bd ||
                        $titulo !== $titulo_bd ||
                        $subtitulo !== $subtitulo_bd ||
                        $descripcion !== $descripcion_bd ||
                        $tabla !== $tabla_bd ||
                        $mostrar_tabla != $mostrar_tabla_bd
                    ) {
                        // Ejecuta el UPDATE solo si hay cambios
                        $stmt = $mysqli->prepare("UPDATE productos SET codigo=?, titulo=?, subtitulo=?, imagen=?, descripcion=?, tabla=?, mostrar_tabla=? WHERE id=?");
                        $stmt->bind_param("ssssssii", $codigo, $titulo, $subtitulo, $imagenes_str, $descripcion, $tabla, $mostrar_tabla, $id);
            
                        if ($stmt->execute()) {
                            header("Location: index.php?pagina=programa&modulo=subir_producto&seccion=modificar&exito_guardar");
                            exit;
                        } else {
                            header("Location: index.php?pagina=programa&modulo=subir_producto&seccion=modificar&error_guardar");
                            exit;
                        }
                    } else {
                        // No hay cambios reales
                        header("Location: index.php?pagina=programa&modulo=subir_producto&seccion=modificar&error_guardar");
                        exit;
                    }
                }
            ?>


            <!-- etiqueta php: -DELETE- elimina el producto seleccionado -->
             <?php
                /* Verifica si se ha enviado el formulario de eliminación, si se ha enviado, se elimina el producto de la base de datos */
                if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accion']) && $_POST['accion'] === 'eliminar' && isset($_POST['producto_id'])) {
                    /* obtiene el id del producto */
                    $id = (int)$_POST['producto_id'];
                    /* prepara la consulta */
                    $stmt = $mysqli->prepare("DELETE FROM productos WHERE id=?");
                    /* vincula el parámetro */
                    $stmt->bind_param("i", $id);
                    /* ejecuta la consulta */
                    $stmt->execute();
                    /* verifica si la consulta afectó filas, si tiene mas de 0 filas afectadas */
                    if ($stmt->affected_rows > 0) {
                        /* redirecciona a la misma página con un parámetro de éxito en la URL para mostrar el minimodal de éxito al eliminar el producto */
                        header("Location: index.php?pagina=programa&modulo=subir_producto&seccion=modificar&exito_eliminar");
                        /* Detiene la ejecución del script después de redireccionar para evitar que se ejecute código adicional */
                        exit;
                    /* si no se afectaron filas */
                    } else {
                        /* redirecciona a la misma pagina con un parametro de error en la URL para mostrar el minimodal de error al eliminar el producto */
                        header("Location: index.php?pagina=programa&modulo=subir_producto&seccion=modificar&error_eliminar");
                        exit;
                    }
                }
             ?>

        
        <!-- TITULO SECCION MODIFICAR PRODUCTOS -->

            <section class="modificar_producto_seccion" id="modificarProductoSeccion">

                <!-- TITULO FILTRAR PRODUCTOS -->

                    <!-- contenedor que posiciona los filtros -->
                    <form method="POST" name="filtrosMarca" class=filtros_marca id="filtrosMarca">
                        <input type="hidden" name="trigger" id="filtrosTrigger" value="">

                    <!-- TITULO FILTRO POR CODIGO -->

                        <!-- form para seleccionar las marcas disponisbles desde la bd -->
                        <div class="buscar_codigo">

                        <!-- TITULO FILTRO LABEL CODIGO -->

                            <!-- texto label para buscar el codigo -->
                            <label for="buscarCodigoInput" class="buscar_codigo_label">Buscar Código:</label>

                            <!-- etiqueta php modificar: -READ- busca un producto por su codigo -->
                            <?php
                                // obtiene el codigo enviado por POST o GET, si no se ha enviado, se asigna una cadena vacía
                                $codigo = $_POST['codigo'] ?? '';
                                // obtiene el producto correspondiente al codigo ingresado, si el codigo no es vacío, se realiza la consulta a la base de datos para obtener el producto con ese codigo, si se encuentra, se almacena en la variable $producto, si no se encuentra, $producto queda como un array vacío
                                $producto = [];
                
                                // si encontramos un codigo no vacío, buscamos el producto correspondiente en la base de datos
                                if (!empty($codigo)) {
                
                                    // prepara la consulta para buscar el producto por su codigo, limitando a 1 resultado
                                    $stmt = $mysqli->prepare("SELECT * FROM productos WHERE codigo = ? LIMIT 1");
                                    // vincula el parámetro del codigo a la consulta
                                    $stmt->bind_param("s", $codigo);
                                    // ejecuta la consulta
                                    $stmt->execute();
                                    // obtiene el resultado de la consulta
                                    $resultado = $stmt->get_result();
                
                                    // si el resultado tiene filas
                                    if ($resultado->num_rows > 0) {
                                        // almacena el producto encontrado en la variable $producto
                                        $producto = $resultado->fetch_assoc();
                                    }
                                }
                            ?>

                        <!-- TITULO FILTRO INPUT CODIGO -->

                            <!-- input para buscar el codigo del producto, con value para mantener el valor ingresado despues de enviar el formulario -->
                            <input type="text" class="input_codigo" id="buscarCodigoInput" name="codigo" placeholder="Ingresar código ..." 
                                value="<?php echo htmlspecialchars($codigo); ?>" />

                        <!-- TITULO FILTRO CODIGO BOTON BUSCAR -->

                            <!-- boton buscar que envia una peticion para buscar los productos en la bd -->
                            <button type="submit" class="boton_buscar_codigo" id="buscarCodigoBoton">
                                Buscar
                            </button>
                        </div>


                    <!-- TITULO FILTRO POR MARCA -->

                        <!-- form para seleccionar las marcas disponisbles desde la bd -->
                        <div class="buscar_marca">

                        <!-- TITULO FILTRO LABEL MARCA -->

                            <!-- texto label para el selector de marca -->
                            <label for="marca" class="buscar_marca_label">Buscar Marca: </label>

                        <!-- TITULO FILTRO SELECTOR MARCA -->

                            <!-- ventana desplegable selector de marca -->
                            <select class="buscar_marca_selector" id="marca" name="marca">

                                <!-- opción para agregar nueva marca -->
                                <option class="agregar_marca_desplegable" id="agregarMarcaDesplegable" value="agregar_marca">
                                    ➕ Agregar nueva marca
                                </option>

                                <!-- etiqueta php: consulta para seleccionar la marca y editar los productos segun la marca seleccionada -->
                                <?php
                                    // obtener marca enviada (POST/GET) o valor por defecto
                                    $marca = '';
                                    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['marca'])) {
                                        $marca = $_POST['marca'];
                                    } elseif (isset($_GET['marca'])) {
                                        $marca = $_GET['marca'];
                                    }

                                    // al renderizar el select
                                    foreach ($marcas_validas as $key => $nombre) {
                                        $sel = ((string)$marca === (string)$key) ? ' selected="selected"' : '';
                                        echo '<option value="'.htmlspecialchars($key).'"'.$sel.'>'.htmlspecialchars($nombre).'</option>';
                                    }
                                ?>
                            </select>
                        </div>

                        
                    <!-- TITULO FILTRO POR PRODUCTO  -->

                        <!-- form para seleccionar los productos disponisbles desde la bd -->
                        <div class="buscar_producto_contenedor"  id="buscarProductoContenedor">

                        <!-- TITULO LABEL FILTRO BUSCAR -->

                            <!-- texto label para el selector de marca -->
                            <label for="producto" class="buscar_producto_label" id="buscarProductoLabel">Buscar Producto: </label>

                        <!-- TITULO SELECTOR DESPLEGABLE BUSCAR -->

                            <!-- ventana desplegable selector de marca -->
                            <select class="buscar_producto_selector" id="producto" name="producto">
                                
                                <option hidden selected value="">Productos Disponibles</option>

                                <option class="agregar_producto_desplegable" id="agregar_producto_desplegable" value="agregar_producto">
                                    ➕ Agregar nuevo producto
                                </option>

                                <!-- etiqueta php: consulta para mostrar los productos segun la marca seleccionada previamente, al seleccionar un producto, se cargan los datos en el modal -->
                                <?php
                                    $trigger = $_POST['trigger'] ?? $_GET['trigger'] ?? '';
                                    $producto = $producto ?? [];
                                    $producto_sel = '';
                                    
                                    // Carga producto SOLO si el trigger viene como 'producto'
                                    if ($trigger === 'producto') {
                                        $producto_sel = $_POST['producto'] ?? $_GET['producto'] ?? '';
                                        if ($producto_sel !== '' && is_numeric($producto_sel)) {
                                            $stmt = $mysqli->prepare("SELECT * FROM productos WHERE id = ? LIMIT 1");
                                            if ($stmt) {
                                                $id = (int)$producto_sel;
                                                $stmt->bind_param('i', $id);
                                                $stmt->execute();
                                                $res = $stmt->get_result();
                                                if ($res && $res->num_rows) {
                                                    $producto = $res->fetch_assoc();
                                                    // no sobrescribimos $marca si ya viene cargada
                                                    if (empty($marca) && isset($producto['marca_id'])) {
                                                        $marca = (string)$producto['marca_id'];
                                                    }
                                                }
                                                $stmt->close();
                                            }
                                        }
                                    }
                                    
                                    // (mantén aquí tu búsqueda por código si existe; esa lógica puede dejarse como está)
                                    
                                    // Cargar productos ligados a la marca (si $marca está definida)
                                    $productos_validos = [];
                                    if (!empty($marca) && $marca !== 'agregar_marca' && is_numeric($marca)) {
                                        $mid = (int)$marca;
                                        $stmt = $mysqli->prepare("SELECT id, titulo FROM productos WHERE marca_id = ? ORDER BY titulo LIMIT 100");
                                        if ($stmt) {
                                            $stmt->bind_param('i', $mid);
                                            $stmt->execute();
                                            $res = $stmt->get_result();
                                            while ($row = $res->fetch_assoc()) {
                                                $productos_validos[$row['id']] = $row['titulo'];
                                            }
                                            $stmt->close();
                                        }
                                    }
                                    
                                    // Decidir si abrir modal (abrir en cambios de marca o producto)
                                    $open_modal = ($trigger === 'marca' || $trigger === 'producto') || (!empty($producto) && isset($producto['id']));
                                ?>
                                


                                <?php
                                    if (!empty($productos_validos)) {
                                        foreach ($productos_validos as $key => $nombre) {
                                            $sel = ((string)$producto_sel === (string)$key) ? ' selected="selected"' : '';
                                            echo '<option value="'.htmlspecialchars($key).'"'.$sel.'>'.htmlspecialchars($nombre).'</option>';
                                        }
                                    } else {
                                        echo '<option disabled>No hay productos para esta marca</option>';
                                    }
                                ?>
                            </select>

                        </div>

                    </form>

            <!-- TITULO SECCION MODIFICAR PRODUCTO -->

                <!-- clase contenedora para diferenciar de seccion -->
                <div class="modificar_producto_contenedor" id="modificarProductoContenedor">


                <!-- TITULO CAJA ULTIMO PRODUCTO MODIFICADO -->

                    <div class="ultima_caja_agregada" id="ultimaCajaAgregada">


                        <!-- etiqueta php: Caja con consulta de el último producto agregado -->
                        <?php
                            // Si hay producto seleccionado, usa sus datos; si no, usa valores por defecto
                            $caja_id = isset($producto['id']) ? (int)$producto['id'] : '';
                            $caja_titulo = isset($producto['titulo']) && $producto['titulo'] !== '' ? htmlspecialchars($producto['titulo']) : 'Sin producto seleccionado';
                            $caja_subtitulo = isset($producto['subtitulo']) ? htmlspecialchars($producto['subtitulo']) : '';
                            $caja_codigo = isset($producto['codigo']) ? htmlspecialchars($producto['codigo']) : '';
                            $caja_descripcion = isset($producto['descripcion']) ? htmlspecialchars($producto['descripcion']) : '';
                            $caja_ficha = isset($producto['tabla']) ? base64_encode($producto['tabla']) : '';
                            $mostrar_tabla = isset($producto['mostrar_tabla']) ? $producto['mostrar_tabla'] : '0';
                            $caja_creadoen = isset($producto['creado_en']) ? htmlspecialchars($producto['creado_en']) : '';

                            // Extrae la primera imagen del string de imágenes
                            if (isset($producto['imagen']) && $producto['imagen'] !== '') {
                                $imagenes_array = explode(",\n", $producto['imagen']);
                                $caja_img = htmlspecialchars(trim($imagenes_array[0]));
                            } else {
                                $caja_img = 'imagenes/inicio_sesion/seguridad/perfil_usuario/programa/subir_producto/agregar_img.png';
                            }

                            echo '
                                <div class="producto_caja visible" id="ultimaProductoAgregado"
                                    data-id="' . $caja_id . '"
                                    data-titulo="' . $caja_titulo . '"
                                    data-subtitulo="' . $caja_subtitulo . '"
                                    data-img="' . $caja_img . '"
                                    data-codigo="' . $caja_codigo . '"
                                    data-descripcion="' . $caja_descripcion . '"
                                    data-ficha="' . $caja_ficha . '"
                                    data-mostrar_tabla="' . $mostrar_tabla . '"
                                    data-creadoen="' . $caja_creadoen . '">
                                    <div class="producto_titulo_contenedor">
                                        <h1 class="producto_titulo">' . $caja_titulo . '</h1>
                                    </div>
                                    <div class="producto_imagen_contenedor">
                                        <img class="producto_imagen" src="' . $caja_img . '">
                                    </div>
                                    <div class="boton_caja">
                                        <button type="button" class="boton_modificar_producto" id="botonModificarProducto" onclick="abrirModalModificar()">
                                            Editar
                                        </button>
                                    </div>
                                </div>
                            ';
                        ?>

                    </div>


                <!-- TITULO MODAL MODIFICAR PRODUCTO -->

                    <!-- clase Modal para mostrar y ocultar el modal -->
                    <div class="modificar_modal" id="modificarModal">


                        <!-- TITULO BOTON CERRAR MODAL -->

                            <!-- boton para cerrar el modal -->
                            <span class="modificar_modal_cerrar">&times;</span>


                        <!-- TITULO MARCO FORMULARIO MODIFICAR PRODUCTO -->

                            <!-- clase para posicionar y separar, y darle un marco a los elementos interiores -->
                            <form method="POST" name="modificar_producto" action="index.php?pagina=programa&modulo=subir_producto&seccion=modificar" enctype="multipart/form-data"
                                class="modificar_modal_contenido" id="modificarModal_contenido">

                                <!-- input oculto para identificar el formulario de modificar producto -->
                                <input type="hidden" name="producto_id" value="<?php echo isset($producto['id']) ? $producto['id'] : ''; ?>">

                                <!-- input oculto para guardar la imagen anterior(actual) si no se modifica -->
                                <input type="hidden" name="imagen_anterior" value="<?php echo isset($producto['imagen']) ? htmlspecialchars($producto['imagen']) : ''; ?>">
                            
                                
                            <!-- TITULO MARCA DE PRODUCTO SELECCIONADO -->

                                <h1 class="modal_marca_titulo" id="modalMarcaTitulo">
                                    <?php echo isset($marca) && $marca !== '' ? htmlspecialchars($marcas_validas[$marca]) : 'Marca no seleccionada'; ?>
                                </h1>

                            <!-- TITULO CODIGO MODAL -->

                                <!-- codigo del producto -->
                                <div class="modificar_modal_codigo" id="modificarModalCodigo">


                                <!-- TITULO LABEL DEL CODIGO -->

                                    <!-- texto label identificador del codigo del producto -->
                                    <label class="codigo_label" id="codigoLabel">codigo:</label>
    
                                <!-- TITULO INPUT DEL CODIGO -->

                                    <!-- input para modificar un nuevo codigo -->
                                    <input type="text" class="codigo_modal_modificar_input" id="modificarModalCodigoInput" 
                                        value="<?php echo isset($producto['codigo']) ? htmlspecialchars($producto['codigo']) : ''; ?>" name="codigo" maxlength="10">
                                    </input>

                                </div>


                            <!-- TITULO TITULO MODAL -->

                                <!-- titulo del modal -->
                                <div class="modificar_modal_titulo" id="modificarModalTitulo">

                                <!-- TITULO LABEL DEL TITULO -->

                                    <!-- texto label identificador del titulo  del producto -->
                                    <label class="titulo_modificar_label" id="tituloLabel" for="modificarModalTituloInput">
                                        Título del producto:
                                    </label>

                                <!-- TITULO INPUT DEL TITULO -->

                                    <!-- input para modificar un nuevo titulo -->
                                    <input type="text" class="titulo_modal_modificar_input" id="modificarModalTituloInput" 
                                        value="<?php echo isset($producto['titulo']) ? htmlspecialchars($producto['titulo']) : ''; ?>" name="titulo" maxlength="19">
                                    </input>

                                </div>



                            <!-- TITULO SUBTITULO MODAL -->

                                <!-- subtitulo del modal -->
                                <div class="modificar_modal_subtitulo" id="modificarModalSubtitulo">

                                <!-- TITULO LABEL SUBTITULO -->

                                    <!-- texto label identificador del subtitulo del producto -->
                                    <label class="subtitulo_modificar_label" id="subtituloLabel" for="modificarModalSubtituloInput"> 
                                        Subtítulo del producto:
                                    </label>

                                <!-- TITULO INPUT SUBTITULO -->

                                    <!-- input para modificar un nuevo subtitulo -->
                                    <input type="text" class="subtitulo_modal_modificar_input" id="modificarModalSubtituloInput" 
                                        value="<?php echo isset($producto['subtitulo']) ? htmlspecialchars($producto['subtitulo']) : ''; ?>" name="subtitulo" maxlength="34"
                                    >

                                <!-- TITULO BOTON MAS Y MENOS SUBTITULO -->

                                    <!-- boton para mostrar Más y Ménos texto -->
                                    <button type="button" class="subtitulo_modal_modificar_mas" onclick="toggleInputSize('modificarModalSubtituloInput', this)">
                                        Más
                                    </button>
                                </div>


                            <!-- TITULO MODIFICAR IMAGENES CONTENEDOR -->

                                <!-- contenedor de la imagen del modal -->
                                <div class="modificar_modal_imagen_contenedor" id="modificarModalImagenContenedor">

                                    <!-- etiqueta php: consulta para obtener las imágenes del producto -->
                                    <?php
                                        $ruta_imagen_defecto = 'imagenes/inicio_sesion/seguridad/perfil_usuario/programa/subir_producto/agregar_img.png';

                                        // Imágenes reales para guardar/enviar
                                        $imagenes = [];
                                        if (isset($producto['imagen']) && !empty($producto['imagen'])) {
                                            $imagenes = explode(",\n", $producto['imagen']);
                                            $imagenes = array_map('trim', $imagenes);
                                            $imagenes = array_filter($imagenes, function ($img) use ($ruta_imagen_defecto) {
                                                return $img !== '' && $img !== $ruta_imagen_defecto;
                                            });
                                            $imagenes = array_values($imagenes);
                                        }

                                        // Imágenes solo para mostrar en UI
                                        $imagenes_mostrar = !empty($imagenes) ? $imagenes : [$ruta_imagen_defecto];
                                    ?>


                                    <!-- TITULO IMAGEN ACTIVA -->

                                        <!-- contenedor de la imagen activa -->
                                        <div class="imagen_activa_contenedor" id="imagenActivaContenedor">

                                            <?php foreach ($imagenes_mostrar as $idx => $img): ?>
                                            
                                                <div class="imagen_activa" style="<?php echo $idx === 0 ? '' : 'display:none;'; ?>">
                                                    
                                                    <!-- Imagen principal -->
                                                    <img class="imagen" src="<?php echo htmlspecialchars($img); ?>" alt="Imagen <?php echo $idx+1; ?>">
                                                
                                                </div>

                                            <?php endforeach; ?>
                                        
                                        </div>


                                        <div class="crud_botones_imagenes" id="crudBotonesImagenes">  

                                            <!-- boton para subir nuevas imagenes -->
                                            <button type="file" class="agregar_imagen_boton" id="modificarModalImagenInput" name="imagenes[]" accept="image/*" multiple>
                                                Agregar
                                            </button>

                                            <!-- boton para eliminar imagenes -->
                                            <button type="button" class="eliminar_imagen_boton">
                                                Eliminar
                                            </button>
                            

                                        </div>

                            

                                    <!-- TITULO CARRUSEL DE IMAGENES  -->
                                        
                                        <!--  maximo 5 imagenes a mostrar , si hay menos muestra las que existan y si no hay, oculta el carrusel -->
                                        <div class="carrusel_imagenes_contenedor" id="carruselImagenes" role="list">

                                            <!-- Botón anterior imagen -->
                                            <button type="button" class="carrusel_control anterior" onclick="cambiarImagenCarrusel(-1)">&#10094;</button>
                                            
                                            <!-- etiqueta php: genera miniaturas segun mis imagenes, 10 imagenes en total en la bd-->
                                            <?php foreach ($imagenes_mostrar as $i => $timg): ?>

                                              <!-- genera contenedores dinamicamente para las miniaturas --> 
                                              <div class="carrusel_imagen <?php echo $i===0 ? 'active' : ''; ?>" data-idx="<?php echo $i; ?>" role="listitem" tabindex="0">

                                                <!-- imagenes en miniatura -->
                                                <img class="img" src="<?php echo htmlspecialchars($timg); ?>" alt="Miniatura <?php echo $i+1; ?>">
                                              </div>

                                            <?php endforeach; ?>

                                            <!-- Botón siguiente imagen -->
                                            <button type="button" class="carrusel_control siguiente" onclick="cambiarImagenCarrusel(1)">&#10095;</button>

                                        </div>

                                                
                                    <!-- Input oculto para mantener la lista de imágenes actuales -->
                                    <input type="hidden" id="imagenesActualesInput" name="imagenes_actuales" value="<?php echo htmlspecialchars(implode(",\n", $imagenes)); ?>">

                                </div>

                                



                            <!-- TITULO SEPARADOR RESPONSIVIDAD -->

                                <!-- para posicionar la descripcion y la tabla en conjunto para responsividad al agrandar el input -->
                                <div class="modificar_modal_detalles" id="modificarModalDetalles">


                                <!-- TITULO DESCRIPCION -->

                                    <!-- clase contenedora para el texto descriptivo del modal y su boton más -->
                                    <div class="modificar_descripcion" id="modificarDescripcion">

                                    <!-- TITULO LABEL DE LA DESCRIPCION -->

                                        <!-- texto label identificador de la descripcion del producto -->
                                        <label class="descripcion_modificar_label" id="descripcionLabel" for="modificarModalDescripcionInput">
                                            Descripción del producto:
                                        </label>

                                    <!-- TITULO INPUT DE LA DESCRIPCION -->

                                        <!-- input para modificar una nueva descripcion -->
                                        <input type="text" class="descripcion_modal_modificar_input" id="modificarModalDescripcionInput" 
                                            value="<?php echo isset($producto['descripcion']) ? htmlspecialchars($producto['descripcion']) : ''; ?>" name="descripcion" maxlength="100"
                                        >

                                    <!-- TITULO BOTON MAS Y MENOS DESCRIPCION -->

                                        <!-- boton para mostrar Más y Ménos texto -->
                                        <button type="button" class="descripcion_modal_modificar_mas" onclick="toggleInputSize('modificarModalDescripcionInput', this)">
                                            Más
                                        </button>

                                    </div>


                                <!-- TITULO FICHA TECNICA -->

                                    <!-- clase contenedora para la tabla de ficha técnica -->
                                    <div class="modificar_modal_ficha_tecnica" id="modificarModalFicha">

                                    <!-- TITULO LABEL DE LA FICHA -->

                                        <!-- texto label identificador para el boton mostrar tabla -->
                                        <label class="ficha_tecnica_label" id="fichaTecnicaLabel" for="mostrarFichaTecnica">
                                            Mostrar:

                                        <!-- TITULO ACTIVAR/DESACTIVAR TABLA -->

                                            <!-- boton activar/desactivar tabla -->
                                            <input type="checkbox" class="ficha_tecnica_checkbox" id="mostrarFichaTecnica" 
                                                name="mostrar_tabla" value="1" <?php echo ($mostrar_tabla == '1') ? 'checked' : ''; ?>  >
                                            </input>
                                            <!-- salto de linea para el texto ficha tecnica -->
                                            <br/>
                                            Ficha técnica
                                        </label>

                                    <!-- TITULO TABLA FICHA TECNICA -->
                                        
                                            <!-- tabla modificar de ficha tecnica -->
                                            <table class="modificar_ficha_tecnica_tabla" id="modificarFichaTecnicaTabla" name="tabla">
                                            
                                                <!-- columnas identificadoras -->                                                            
                                                <thead>
                                                        <th>Característica</th>
                                                        <th>Valor</th>
                                                        <th>Acción</th>
                                                    </tr>
                                                </thead>

                                                <!-- contenido de la tabla -->
                                                <tbody>

                                                    <?php
                                                        // Si el producto tiene datos en la tabla
                                                        if (isset($producto['tabla']) && !empty($producto['tabla'])) {
                                                            // Separa las líneas de la tabla y luego cada línea en característica y valor
                                                            $lineas = explode("\n", $producto['tabla']);
                                                            // Recorre cada línea para mostrarla en la tabla del modal
                                                            foreach ($lineas as $linea) {
                                                                // Separa la línea en característica y valor usando el primer ":" como separador
                                                                $partes = explode(':', $linea, 2);
                                                                // Si no hay ":", asigna la línea completa a característica y deja valor vacío
                                                                $caracteristica = isset($partes[0]) ? trim($partes[0]) : '';
                                                                // si existe un valor después del ":", lo asigna a valor, si no, deja valor vacío
                                                                $valor = isset($partes[1]) ? trim($partes[1]) : '';
                                                                echo '<tr>
                                                                        <td><input type="text" name="caracteristica[]" value="'.htmlspecialchars($caracteristica).'"></td>
                                                                        <td><input type="text" name="valor[]" value="'.htmlspecialchars($valor).'"></td>
                                                                        <td><button type="button" class="eliminar-fila-btn">➖</button></td>
                                                                      </tr>';
                                                            }
                                                        // Si no hay datos, muestra una fila vacía para agregar
                                                        } else {
                                                            echo '<tr>
                                                                    <td><input type="text" name="caracteristica[]" value=""></td>
                                                                    <td><input type="text" name="valor[]" value=""></td>
                                                                    <td><button type="button" class="eliminar-fila-btn">➖</button></td>
                                                                  </tr>';
                                                        }
                                                    ?>
                                                    
                                                </tbody>                                         
                                            
                                            </table>

                                        <!-- TITULO BOTON AGREGAR MAS TABLA -->
                                        
                                            <!-- contenedor del boton agregar fila -->
                                            <div class="boton_agregar_fila_contenedor" id="botonAgregarFilaContenedor">
                                        
                                                <!-- boton mas para agregar mas filas dinamicamente -->
                                                <button type="button" class="boton_agregar_fila" id="agregarFilaFichaTecnicaModificar">➕ Agregar fila</button>
                                            </div>

                                    </div> 

                                </div>
    


                            <!-- TITULO CREADO EN MODAL -->

                                <!-- fecha de creación -->
                                <div class="creadoen_modal_modificar_contenedor" id="modificarModalCreadoenContenedor">

                                <!-- TITULO LABEL DE CREADO EN -->

                                    <!-- texto label para identificar la fecha de ingreso-->
                                    <label class="codigo_label" id="codigoLabel">creado en:</label>

                                <!-- TITULO INPUT DE CREADO EN -->

                                    <!-- fecha de ingreso solo se muestra, no la modificamos -->
                                    <input type="text" class="creadoen_modal_modificar_input" id="modificarModalCreadoEnInput" 
                                        value="<?php echo isset($producto['creado_en']) ? htmlspecialchars($producto['creado_en']) : ''; ?>" name="creado_en" disabled>
                                    </input>

                                </div>

                            <!-- TITULO BOTONES DEL MODAL -->

                                <!-- clase para posicionar interna y externamente en el modal -->
                                <div class="modificar_modal_botones" id="modificarMinimodalBotones">

                                    <!-- TITULO BOTON GUARDAR -->

                                        <!-- boton para guardar todos los datos ingresados en la base de datos -->
                                        <button type="button" class="boton_modal_guardar" id="botonModalGuardar">
                                            Guardar
                                        </button>

                                    <!-- TITULO BOTON ELIMINAR -->

                                        <!-- boton para eliminar todos los datos ingresados -->
                                        <button type="button" class="boton_modal_eliminar" id="botonModalEliminar">
                                            Eliminar
                                        </button>
                                </div>

                            </form>
                    </div>


                <!-- TITULO MINIMODAL CONFIRMAR GUARDAR PRODUCTO -->

                        <?php  $_GET['confirmar_guardar'] = $_GET['confirmar_guardar'] ?? '1'; ?>
                        <?php if (isset($_GET['confirmar_guardar'])) : $_GET['confirmar_guardar'] = '1'; ?>

                            <!-- contenedor principal del minimodal -->
                            <div class="minimodal_confirmar_guardar_contenedor" id="minimodalGuardarContenedor">

                                <!-- contenido del minimodal -->
                                <div class="minimodal_confirmar_guardar_contenido">

                                    <!-- boton cerrar minimodal -->
                                    <span class="minimodal_confirmar_guardar_cerrar" id="minimodalConfirmarGuardarCerrar">&times;</span>

                                    <!-- mensaje de confirmación -->
                                    <p class="mensaje_confirmacion_guardar" id="mensajeConfirmacionGuardar">
                                        ¿Seguro que quieres actualizar este producto?
                                    </p>

                                    <!-- boton confirmar guardar-->
                                    <button type="button" class="boton_confirmar_guardar" id="confirmarGuardarBoton">Confirmar</button>

                                    <!-- boton cancelar guardar -->
                                    <button type="button" class="boton_cancelar_guardar" id="cancelarGuardarBoton">Cancelar</button>

                                </div>

                            </div>

                        <!-- fin de etiqueta php if-->
                        <?php endif; ?>


                <!-- TITULO MINIMODAL EXITO GUARDAR PRODUCTO -->

                    <!-- etiqueta php: muestra el minimodal de exito al actualizar el producto -->
                    <?php if (isset($_GET['exito_guardar'])): ?>

                        <!-- contenedor para posicionar el modal en el viewport -->
                        <div class="minimodal_exito_guardar_contenedor" id="minimodalExitoGuardarContenedor">

                            <!-- marco contenedor para distribuir los elementos interiores -->
                            <div class="minimodal_exito_guardar_contenido">

                                <!-- botón de cierre -->
                                <span class="minimodal_exito_guardar_cerrar" id="cerrarMinimodalExitoGuardarCerrar">&times;</span>

                                <!-- mensaje de éxito -->
                                <p>Producto actualizado correctamente.</p>

                            </div>

                        </div>

                    <!-- fin de etiqueta php if -->
                    <?php endif; ?>



                <!-- TITULO MINIMODAL ERROR GUARDAR PRODUCTO -->

                    <!-- etiqueta php: muestra el minimodal de error al actualizar el producto -->
                    <?php if (isset($_GET['error_guardar'])): ?>

                        <!-- contenedor para posicionar el modal en el viewport -->
                        <div class="minimodal_error_guardar_contenedor" id="minimodalErrorGuardarContenedor">

                            <!-- marco contenedor para distribuir los elementos interiores -->
                            <div class="minimodal_error_guardar_contenido">

                                <!-- botón de cierre -->
                                <span class="minimodal_error_guardar_cerrar" id="cerrarMinimodalErrorGuardarCerrar">&times;</span>

                                <!-- mensaje de error -->
                                <p>Error al actualizar producto.</p>
                            </div>

                        </div>

                    <!-- fin de etiqueta php if -->
                    <?php endif; ?>



                <!-- TITULO MINIMODAL CONFIRMAR ELIMINAR PRODUCTO -->

                    <?php $_GET['confirmar_eliminar'] = $_GET['confirmar_eliminar'] ?? '1'; ?>
                    <?php if (isset($_GET['confirmar_eliminar'])) : $_GET['confirmar_eliminar'] = '1'; ?>

                        <!-- contenedor para posicionar el modal en el viewport -->
                        <div class="minimodal_confirmar_eliminar_contenedor" id="minimodalEliminarContenedor">

                            <!-- marco contenedor para distribuir los elementos interiores -->
                            <div class="minimodal_confirmar_eliminar_contenido">

                                <!-- botón de cierre -->
                                <span class="minimodal_confirmar_eliminar_cerrar" id="minimodalConfirmarEliminarCerrar">&times;</span>

                                <!-- mensaje de confirmacion -->
                                 <p class="mensaje_confirmacion_eliminar" id="mensajeConfirmacionEliminar">
                                    ¿Seguro que quieres eliminar este producto?
                                </p>

                                <!-- boton confirmar eliminar -->
                                <button type="button" class="boton_confirmar_eliminar" id="confirmarEliminarBoton">Confirmar</button>

                                <!-- boton cancelar eliminar -->
                                <button type="button" class="boton_cancelar_eliminar" id="cancelarEliminarBoton">Cancelar</button>

                            </div>
                            
                        </div>

                    <!-- fin de etiqueta php if-->
                    <?php endif; ?>


                <!-- TITULO MINIMODAL EXITO ELIMINAR PRODUCTO -->

                    <!-- etiqueta php: muestra el minimodal de éxito al eliminar el producto -->
                    <?php if (isset($_GET['exito_eliminar'])): ?>

                        <!-- contenedor para posicionar el modal en el viewport -->
                        <div class="minimodal_exito_eliminar_contenedor" id="minimodalExitoEliminarContenedor">

                            <!-- marco contenedor para distribuir los elementos interiores -->
                            <div class="minimodal_exito_eliminar_contenido">

                                <!-- botón de cierre -->
                                <span class="minimodal_exito_eliminar_cerrar" id="cerrarMinimodalExitoEliminarCerrar">&times;</span>

                                <!-- mensaje de éxito -->
                                <p>Producto eliminado correctamente.</p>

                            </div>

                        </div>


                    <?php endif; ?>

                    
                <!-- TITULO MINIMODAL ERROR ELIMINAR PRODUCTO -->
                    
                    <!-- etiqueta php: muestra el minimodal de error al eliminar el producto -->
                    <?php if (isset($_GET['error_eliminar'])): ?>
                        <!-- contenedor para posicionar el modal en el viewport -->
                        <div class="minimodal_error_eliminar_contenedor" id="minimodalErrorEliminarContenedor">
                            <!-- marco contenedor para distribuir los elementos interiores -->
                            <div class="minimodal_error_eliminar_contenido">
                                <!-- botón de cierre -->
                                <span class="minimodal_error_eliminar_cerrar" id="cerrarMinimodalErrorEliminarCerrar">&times;</span>
                                <!-- mensaje de error -->
                                <p>Error al eliminar producto.</p>
                            </div>
                        </div>
                    <!-- fin de etiqueta php if -->
                    <?php endif; ?>
    

                </div>

            </section>
            
              

        <!-- Llama al archivo JS -->
        <script src="js/inicio_sesion/seguridad/perfil_usuario/programa/subir_producto/modificar_producto.js"></script>
          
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
    ------------------------------------------------ FIN modificar_producto .PHP --------------------------------
    ------------------------------------------------------------------------------------------------------------- -->
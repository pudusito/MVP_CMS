
<!-- ------------------------------------------------------------------------------------------------------------
     ----------------------------------------------- INICIO agregar_producto .PHP -------------------------------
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
        <title>Tecsol - Agregar Producto </title>
    
        <!-- Llama al archivo CSS --> 
        <link rel="stylesheet" href="css/inicio_sesion/seguridad/perfil_usuario/programa/subir_producto/agregar_producto.css">
    </head>
    
    
    <body>

        <!-- TITULO CONSULTAS CRUD PHP -->

            <!-- etiqueta php: -READ- Consulta para obtener marcas válidas y productos, filtrando por marca si corresponde --> 
            <?php

                /* array para almacenar marcas válidas */
                $marcas_validas = [];

                /* consulta para obtener marcas válidas */
                $result_marcas = $mysqli->query("SELECT id, nombre FROM marcas ORDER BY id ASC");
                
                /* Almacena las marcas válidas en el array */
                while ($row = $result_marcas->fetch_assoc()) {
                    /* Almacena la marca válida en el array con su ID como clave y su nombre como valor */
                    $marcas_validas[$row['id']] = $row['nombre'];
                }

                // Verifica si se ha enviado una marca válida por POST
                if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['marca']) && isset($marcas_validas[(int)$_POST['marca']])) {
                    // obtiene la marca seleccionada desde la bd
                    $marca = (int)$_POST['marca'];
                    // si no, se asigna la primera marca válida por defecto
                    } else {
                    // Marca seleccionada (por defecto: 1)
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

                // Vincula el parámetro de marca
                $stmt->bind_param("i", $marca);
                // Ejecuta la consulta
                $stmt->execute();
                // Obtiene el resultado de la consulta
                $result = $stmt->get_result();
            ?>
            

            <!-- etiqueta php: -CREATE- consulta para crear un producto en la BD -->
            <?php
                // Variable para almacenar mensajes de error al crear un producto
                $modalErrorCrear = '';

                // Verifica si se ha enviado el formulario de agregar producto
                if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['agregar_producto'])) {
                    $marca_id = isset($_POST['marca']) ? (int)$_POST['marca'] : 1;
                    $codigo = $_POST['codigo'] ?? '';
                    $titulo = $_POST['titulo'] ?? '';
                    $subtitulo = $_POST['subtitulo'] ?? '';
                    $descripcion = $_POST['descripcion'] ?? '';
                    $creado_en = date('Y-m-d H:i:s');
                    $tabla = $_POST['tabla'] ?? '';
                    $mostrar_tabla = isset($_POST['mostrar_tabla']) ? '1' : '0';

                    // Procesar imágenes múltiples
                    $imagenes = [];
                    if (isset($_FILES['imagenes']) && is_array($_FILES['imagenes']['tmp_name'])) {
                        foreach ($_FILES['imagenes']['tmp_name'] as $key => $tmp_name) {
                            if ($_FILES['imagenes']['error'][$key] === UPLOAD_ERR_OK) {
                                $filename = basename($_FILES['imagenes']['name'][$key]);
                                // ruta de guardado
                                $ruta = 'imagenes/programa/productos/item/' . $filename;
                                if (move_uploaded_file($tmp_name, $ruta)) {
                                    $imagenes[] = $ruta;
                                } else {
                                    $modalErrorCrear = "Error al subir la imagen: $filename";
                                    break;
                                }
                            }
                        }
                    } else {
                        $modalErrorCrear = "No se proporcionó una imagen válida.";
                    }

                    // Convertir array de imágenes a string separado por comas
                    $imagenes_str = implode(",\n", $imagenes);

                    if ($codigo && $titulo && $subtitulo && $descripcion && $imagenes_str && !$modalErrorCrear) {
                        $stmt = $mysqli->prepare("INSERT INTO productos (marca_id, codigo, titulo, subtitulo, imagen, descripcion, creado_en, tabla, mostrar_tabla) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
                        $stmt->bind_param("isssssssi", $marca_id, $codigo, $titulo, $subtitulo, $imagenes_str, $descripcion, $creado_en, $tabla, $mostrar_tabla);
                        if ($stmt->execute()) {
                            $stmt->close();
                            header("Location: index.php?pagina=programa&modulo=subir_producto&seccion=agregar&exito_crear");
                            exit;
                        } else {
                            $modalErrorCrear = "Error al crear el producto.";
                        }
                    } elseif (!$codigo || !$titulo || !$subtitulo || !$descripcion) {
                        $modalErrorCrear = "Todos los campos son obligatorios.";
                    }
                }
            ?>

            <?php if (isset($_GET['exito_crear'])): ?>
                <div class="modal_exito_crear_contenedor" id="modalExitoCrearContenedor">
                    <div class="modal_exito_crear_contenido">
                        <span class="modal_exito_crear_cerrar" id="cerrarModalExitoCrearCerrar">&times;</span>
                        <p>Producto agregado correctamente.</p>
                    </div>
                </div>
            <?php endif; ?>

            
            <?php if (!empty($modalErrorCrear)): ?>
                <div class="modal_error_crear_contenedor" id="modalErrorCrearContenedor">
                    <div class="modal_error_crear_contenido">
                        <span class="modal_error_crear_cerrar" id="cerrarModalErrorCrearCerrar">&times;</span>
                        <p><?php echo htmlspecialchars($modalErrorCrear); ?></p>
                    </div>
                </div>
            <?php endif; ?>



        <!-- TITULO SECCION AGREGAR PRODUCTO -->

            <!-- clase contenedora para diferenciar de seccion -->
            <section class="agregar_producto_contenedor" id="agregarProductoContenedor">

            <!-- TITULO CAJA ULTIMO PRODUCTO AGREGADO -->

                <div class="ultima_caja_agregada" id="ultimaCajaAgregada">

                <!-- TITULO TITULO ULTIMO PRODUCTO AGREGADO -->

                    <h1 class="ultima_caja_agregada_titulo">Último producto agregado:</h1>

                    <!-- etiqueta php: Caja con consulta de el último producto agregado -->
                    <?php
                        $query_ultimo = "SELECT titulo, imagen FROM productos ORDER BY id DESC LIMIT 1";
                        $result_ultimo = $mysqli->query($query_ultimo);
                        if ($result_ultimo && $result_ultimo->num_rows > 0) {
                            $ultimo = $result_ultimo->fetch_assoc();
                            echo '
                            <div class="producto_caja visible" id="ultimaProductoAgregado">

                                <div class="producto_titulo_contenedor">
                                    <h1 class="producto_titulo">' . htmlspecialchars($ultimo['titulo']) . '</h1>
                                </div>

                                <div class="producto_imagen_contenedor">
                                    <img class="producto_imagen" src="' . htmlspecialchars($ultimo['imagen']) . '">
                                </div>

                                <div class="boton_caja">
                                    <button type="button" class="boton_agregar_producto" id="botonAgregarProducto" onclick="abrirModalAgregar()"
                                        >Agregar
                                    </button>
                                </div>
                                
                            </div>
                            ';
                        }
                    ?>
        
                </div>


            <!-- TITULO MODAL AGREGAR PRODUCTO -->

                <!-- clase Modal para mostrar y ocultar el modal -->
                <div class="agregar_modal" id="agregarModal">
                    

                    <!-- TITULO BOTON CERRAR MODAL -->
                     
                        <!-- boton para cerrar el modal -->
                        <span class="agregar_modal_cerrar">&times;</span>


                    <!-- TITULO MARCO FORMULARIO AGREGAR PRODUCTO -->
                 
                        <!-- clase para posicionar y separar, y darle un marco a los elementos interiores -->
                        <form method="POST" action="index.php?pagina=programa&modulo=subir_producto&seccion=agregar" enctype="multipart/form-data"
                            class="agregar_modal_contenido" id="agregarModal_contenido">

                            <!-- input oculto para identificar el formulario de agregar producto -->
                            <input type="hidden" name="agregar_producto" value="1">

                        
                        <!-- TITULO SELECTOR DE MARCA -->

                            <!-- contenedor de selector de marca -->
                            <div class="seleccionar_marca_contenedor" id="seleccionarMarcaContenedor">

                            <!-- TITULO LABEL SELECTOR -->

                                <!-- titulo label del selector -->
                                <label for="marca" class="buscar_marca_label">Marca: </label>

                            <!-- TITULO SELECTOR DESPLEGABLE-->

                                <!-- selector desplegable que trae las marcas desde la base de datos -->
                                <select class="selector_marca" id="marca" name="marca">

                                    <!-- opcion para redirigir a agregar nueva marca -->
                                    <option value="agregar_marca" id="agregar_marca_desplegable">➕ Agregar nueva marca</option>

                                    <!-- etiqueta php: opciones seleccionadas desde la base de datos --> 
                                    <?php
                                        foreach ($marcas_validas as $key => $nombre) {
                                            $selected = (isset($marca) && $marca === $key) ? 'selected' : '';
                                            echo "<option value=\"$key\" $selected>$nombre</option>";
                                        }
                                    ?>

                                </select>

                            </div>
                            

                        <!-- TITULO CODIGO MODAL -->

                            <!-- codigo del producto -->
                            <div class="agregar_modal_codigo" id="agregarModalCodigo">


                            <!-- TITULO LABEL DEL CODIGO -->
                             
                                <!-- texto label identificador del codigo del producto -->
                                <label class="codigo_label" id="codigoLabel">codigo:</label>
  
                            <!-- TITULO INPUT DEL CODIGO -->

                                <!-- input para agregar un nuevo codigo -->
                                <input type="text" class="codigo_modal_agregar_input" id="agregarModalCodigoInput" 
                                    placeholder="Ingrese el código" name="codigo" maxlength="10">
                                </input>

                            </div>

                        
                        <!-- TITULO TITULO MODAL -->

                            <!-- titulo del modal -->
                            <div class="agregar_modal_titulo" id="agregarModalTitulo">

                            <!-- TITULO LABEL DEL TITULO -->

                                <!-- texto label identificador del titulo  del producto -->
                                <label class="titulo_agregar_label" id="tituloLabel" for="agregarModalTituloInput">
                                    Título del producto:
                                </label>
                                
                            <!-- TITULO INPUT DEL TITULO -->

                                <!-- input para agregar un nuevo titulo -->
                                <input type="text" class="titulo_modal_agregar_input" id="agregarModalTituloInput" 
                                    placeholder="Ingrese el título" name="titulo" maxlength="19">
                                </input>

                            </div>



                        <!-- TITULO SUBTITULO MODAL -->

                            <!-- subtitulo del modal -->
                            <div class="agregar_modal_subtitulo" id="agregarModalSubtitulo">

                            <!-- TITULO LABEL SUBTITULO -->

                                <!-- texto label identificador del subtitulo del producto -->
                                <label class="subtitulo_agregar_label" id="subtituloLabel" for="agregarModalSubtituloInput"> 
                                    Subtítulo del producto:
                                </label>

                            <!-- TITULO INPUT SUBTITULO -->

                                <!-- input para agregar un nuevo subtitulo -->
                                <input type="text" class="subtitulo_modal_agregar_input" id="agregarModalSubtituloInput" 
                                    placeholder="Ingrese el subtítulo" name="subtitulo" maxlength="34"
                                >

                            <!-- TITULO BOTON MAS Y MENOS SUBTITULO -->

                                <!-- boton para mostrar Más y Ménos texto -->
                                <button type="button" class="subtitulo_modal_agregar_mas" onclick="toggleInputSize('agregarModalSubtituloInput', this)">
                                    Más
                                </button>
                            </div>


                        <!-- TITULO IMAGEN MODAL CONTENEDOR -->

                            <!-- contenedor de la imagen del modal -->
                            <div class="agregar_modal_imagen_contenedor" id="agregarModalImagenContenedor">
                                
                        
                            <!-- TITULO IMAGEN -->

                                <!-- imagen del modal -->
                                <img class="agregar_modal_imagen" id="agregarModalImg" src="imagenes/inicio_sesion/seguridad/perfil_usuario/programa/subir_producto/agregar_img.png">
                                
                            <!-- TITULO INPUT DE LA IMAGEN -->

                                <!-- input tipo archivo para agregar imagenes desde el dispositivo -->
                                <input type="file" class="agregar_modal_imagen_input" id="agregarModalImagenInput" name="imagenes[]" accept="image/*" multiple>                            
                            </div>
                        

                        <!-- TITULO SEPARADOR RESPONSIVIDAD -->

                            <!-- para posicionar la descripcion y la tabla en conjunto para responsividad al agrandar el input -->
                            <div class="agregar_modal_detalles" id="agregarModalDetalles">

                            
                            <!-- TITULO DESCRIPCION -->

                                <!-- clase contenedora para el texto descriptivo del modal y su boton más -->
                                <div class="agregar_descripcion" id="agregarDescripcion">

                                <!-- TITULO LABEL DE LA DESCRIPCION -->

                                    <!-- texto label identificador de la descripcion del producto -->
                                    <label class="descripcion_agregar_label" id="descripcionLabel" for="agregarModalDescripcionInput">
                                        Descripción del producto:
                                    </label>

                                <!-- TITULO INPUT DE LA DESCRIPCION -->

                                    <!-- input para agregar una nueva descripcion -->
                                    <input type="text" class="descripcion_modal_agregar_input" id="agregarModalDescripcionInput" 
                                        placeholder="Ingrese la descripción" name="descripcion" maxlength="100"
                                    >
                                        
                                <!-- TITULO BOTON MAS Y MENOS DESCRIPCION -->

                                    <!-- boton para mostrar Más y Ménos texto -->
                                    <button type="button" class="descripcion_modal_agregar_mas" onclick="toggleInputSize('agregarModalDescripcionInput', this)">
                                        Más
                                    </button>
                                    
                                </div>

                                
                            <!-- TITULO FICHA TECNICA -->

                                <!-- clase contenedora para la tabla de ficha técnica -->
                                <div class="agregar_modal_ficha_tecnica" id="agregarModalFicha">

                                <!-- TITULO LABEL DE LA FICHA -->

                                    <!-- texto label identificador para el boton mostrar tabla -->
                                    <label class="ficha_tecnica_label" id="fichaTecnicaLabel" for="mostrarFichaTecnica">
                                        Mostrar:

                                    <!-- TITULO ACTIVAR/DESACTIVAR TABLA -->

                                        <!-- boton activar/desactivar tabla -->
                                        <input type="checkbox" class="ficha_tecnica_checkbox" id="mostrarTabla" name="mostrar_tabla" value="1" checked>
                                        <!-- salto de linea para el texto ficha tecnica -->
                                        <br/>
                                        Ficha técnica
                                    </label>

                                <!-- TITULO TABLA FICHA TECNICA -->

                                    <!-- tabla agregar de ficha tecnica -->
                                    <table class="agregar_ficha_tecnica_tabla" id="agregarFichaTecnicaTabla" name="tabla">

                                        <!-- columnas identificadoras -->
                                        <thead>

                                            <tr>
                                                <th>Característica</th>
                                                <th>Valor</th>
                                            </tr>

                                        </thead>


                                        <!-- filas -->
                                        <tbody>

                                            <!-- fila 2 -->
                                            <tr>

                                                <!-- columna 1 -->
                                                <td>
                                                    <input type="text" name="caracteristica_modelo" value="Modelo">
                                                </td>

                                                <!-- columna 2 -->
                                                <td>
                                                    <input type="text" name="valor_modelo" value="Ejemplo 123">
                                                </td>

                                            </tr>


                                            <!-- fila 3 -->
                                            <tr>
                                                
                                                <!-- columna 1 -->
                                                <td>

                                                    <input type="text" name="caracteristica_material" value="Material">
                                                </td>

                                                <!-- columna 2 -->
                                                <td>
                                                    <input type="text" name="valor_material" value="Aluminio">
                                                </td>

                                            </tr>


                                            <!-- fila 4 -->
                                            <tr>

                                                <!-- columna 1 -->
                                                <td>
                                                    <input type="text" name="caracteristica_peso" value="Peso">
                                                </td>

                                                <!-- columna 2 -->
                                                <td>
                                                    <input type="text" name="valor_peso" value="2 kg">
                                                </td>

                                            </tr>

                                        </tbody>

                                    </table>

                                <!-- TITULO BOTON AGREGAR MAS TABLA -->
                                        
                                    <!-- contenedor para el boton, permite posicionarlo-->
                                    <div class="boton_agregar_fila_contenedor" id="botonAgregarFilaContenedor">

                                        <!-- boton mas para agregar mas filas dinamicamente -->
                                        <button type="button" class="boton_agregar_fila" id="agregarFilaFichaTecnica">➕ Agregar fila</button>
                                    </div>
                                    
                                    
                                </div> 
                                
                            </div>
   

                        <!-- TITULO CREADO EN MODAL -->

                            <!-- fecha de creación -->
                            <div class="creadoen_modal_agregar_contenedor" id="agregarModalCreadoenContenedor">

                            <!-- TITULO LABEL DE CREADO EN -->

                                <!-- texto label para identificar la fecha de ingreso-->
                                <label class="codigo_label" id="codigoLabel">creado en:</label>

                            <!-- TITULO INPUT DE CREADO EN -->
                             
                                <!-- fecha de ingreso se añade automaticamente  -->
                                <input type="text" class="creadoen_modal_agregar_input" id="agregarModalCreadoEnInput" 
                                    placeholder="Se añade al crear" name="creado_en" >
                                </input>

                            </div>

                        <!-- TITULO BOTONES DEL MODAL -->

                            <!-- clase para posicionar interna y externamente en el modal -->
                            <div class="agregar_modal_botones" id="agregarModalBotones">
                                
                                <!-- TITULO BOTON GUARDAR -->

                                    <!-- boton para guardar todos los datos ingresados en la base de datos -->
                                    <button type="submit" class="agregar_modal_guardar" id="agregarModalGuardar">
                                        Guardar
                                    </button>

                                <!-- TITULO BOTON LIMPIAR -->

                                    <!-- boton para limpiar todos los datos ingresados -->
                                    <button type="button" class="agregar_modal_limpiar" id="agregarModalLimpiar">
                                        Limpiar
                                    </button>
                            </div>
                            

                        </form>

                </div>

            </section>
       

        <!-- Llama al archivo JS -->
        <script src="js/inicio_sesion/seguridad/perfil_usuario/programa/subir_producto/agregar_producto.js"></script>
          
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
    ------------------------------------------------ FIN agregar_producto .PHP ----------------------------------
    ------------------------------------------------------------------------------------------------------------- -->

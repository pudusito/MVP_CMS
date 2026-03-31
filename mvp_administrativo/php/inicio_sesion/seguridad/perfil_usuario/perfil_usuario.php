
<!-- ------------------------------------------------------------------------------------------------------------
     --------------------------------------------------- INICIO seguridad .PHP ----------------------------------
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
        <title>Tecsol - Seguridad</title>
    
        <!-- Llama al archivo CSS --> 
        <link rel="stylesheet" href="css/inicio_sesion/seguridad/perfil_usuario/perfil_usuario.css">
    </head>
    
    
    <body> 
        
        <!-- TITULO SESION DE USUARIO -->
         
            <!-- etiqueta php: seguridad de inicio de sesion y carga dinamica de modulos -->
            <?php
                session_start();
                
                /*  Verificar si el usuario ha iniciado sesión, si esta iniciado, redireccionar al programa */
                $usuario = $_SESSION['usuario'] ?? null;

                /* lista de módulos permitidos */
                $permitidos = ['subir_marcas', 'subir_producto', 'carga_masiva', 'redes_sociales', 'whatsapp'];

                /* Obtener el módulo solicitado, por defecto 'subir_marcas' */
                $modulo = isset($_GET['modulo']) ? $_GET['modulo'] : 'subir_marcas';

                /* si el usuario es usuario_basico */
                if ($usuario == 'usuario_basico') {

                    /* solo permite X modulos */
                    $permitidos = ['subir_producto'];
                 }

                 
                /* si el usuario es usuario */
                if ($usuario == 'usuario') {

                     /* solo permite X modulos */
                    $permitidos = ['subir_marcas', 'subir_producto'];
                 }
                

                /* si el usuario es administrador */
                if ($usuario == 'administrador') {

                     /* solo permite X modulos */
                    $permitidos = ['subir_marcas', 'subir_producto', 'carga_masiva'];
                } 

                
                /* si el usuario es super_administrador */
                if ($usuario == 'super_administrador') {

                    /*  permitir todos los módulos */
                    $permitidos = ['subir_marcas', 'subir_producto', 'carga_masiva', 'redes_sociales', 'whatsapp'];
                 }

            ?>
                
            
        <!-- Llama al archivo JS -->
        <script src="js/inicio_sesion/seguridad/perfil_usuario/perfil_usuario.js"></script>
          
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
    ---------------------------------------------------- FIN seguridad .PHP -------------------------------------
    ------------------------------------------------------------------------------------------------------------- -->

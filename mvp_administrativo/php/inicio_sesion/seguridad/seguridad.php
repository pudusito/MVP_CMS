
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
        <link rel="stylesheet" href="css/inicio_sesion/seguridad/seguridad.css">
    </head>
    
    
    <body>

        <!-- TITULO VERIFICACION DE LOS DATOS -->
         
            <!-- etiqueta php: seguridad de inicio de sesion -->
            <?php
                // limita la duracion de la sesion en 1 hora
                ini_set('session.cookie_lifetime', 3600);
                // Iniciar sesión
                session_start();
                
                // Verificar si el usuario ha iniciado sesión, si esta iniciado, redireccionar al programa
                if (isset($_SESSION['usuario'])) {
                    //redirigir al programa
                    header("Location: ../../../index.php?pagina=programa");
                    // Detener la ejecución del script después de redirigir
                    exit();
                }
                
                // Verificar si se han enviado datos por POST para iniciar sesión
                if ($_SERVER["REQUEST_METHOD"] == "POST") {
                    // Escapar los datos para prevenir inyección SQL
                    $usuario = $mysqli->real_escape_string($_POST['usuario']);
                    // Escapar la contraseña para prevenir inyección SQL
                    $contrasena = $mysqli->real_escape_string($_POST['contrasena']);
                
                    // Cambia 'usuarios' por el nombre real de tu tabla y los campos correctos
                    $sql = "SELECT * FROM usuarios WHERE usuario = '$usuario' AND contrasena = '$contrasena'";
                    // Ejecutar la consulta
                    $result = $mysqli->query($sql);
                
                    // Verificar si se encontró un usuario con las credenciales proporcionadas
                    if ($result && $result->num_rows == 1) {
                        // Guardar el nombre de usuario en la sesión
                        $_SESSION['usuario'] = $usuario;
                        // Redirigir al programa después de iniciar sesión
                        header("Location: ../../../index.php?pagina=programa");
                        // Detener la ejecución del script después de redirigir
                        exit();

                    // Si las credenciales son incorrectas
                    } else {
                        // Redirigir al inicio de sesión con un mensaje de error
                        header("Location: ../../../index.php?pagina=inicio_sesion&reintentar");
                        // Detener la ejecución del script después de redirigir
                        exit(); 
                    }
                }
            ?>
    
                 
                
            
        <!-- Llama al archivo JS -->
        <script src="js/inicio_sesion/seguridad/seguridad.js"></script>
          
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

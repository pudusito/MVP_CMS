
<!-- ------------------------------------------------------------------------------------------------------------
     ------------------------------------------------ INICIO sobre .PHP -----------------------------------------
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
        <title>Tecsol - Sobre</title>
        <!-- Llama al archivo CSS --> 
        <link rel="stylesheet" href="css/programa/empresa/empresa_contenido/sobre.css">
    </head>


    <body>

        <!-- TITULO TEXTO SOBRE LA EMPRESA -->

            <div class="empresa_contenido">

                <!-- clase para el primer bloque de texto -->
                <div class="primer_texto">

                    <!-- parrafo descriptivo -->
                    <p>
                        <strong>TECSOL</strong>, una empresa líder en el campo de la instrumentación, se distingue por su compromiso con la excelencia y la innovación. 
                        Nuestra amplia plataforma de atención está integrada por ingenieros altamente cualificados, asesores técnicos especializados y vendedores expertos. 
                        A lo largo de nuestra trayectoria de constante crecimiento y desarrollo, hemos consolidado un servicio que supera las más altas exigencias de la industria, 
                        tanto a nivel nacional como internacional. Nos dedicamos no solo a proporcionar productos de calidad superior, sino también a ofrecer soluciones personalizadas 
                        que optimizan los procesos y resultados de nuestros clientes. Con un enfoque centrado en la satisfacción y el éxito de quienes confían en nuestros servicios, 
                        en TECSOL nos esforzamos continuamente por mantenernos a la vanguardia tecnológica y por establecer relaciones duraderas basadas en la confianza y el compromiso mutuo.

                    </p>
                </div>


                <!-- clase para el segundo bloque de texto -->
                <div class="segundo_texto">

                    <!-- parrafo descriptivo -->
                    <p>
                        Ofrecemos nuestros profundos conocimientos y amplia experiencia en la implementación de instrumentos en cada proceso productivo. 
                        Proporcionamos soluciones innovadoras con un compromiso absoluto hacia la responsabilidad, manteniendo siempre nuestros rigurosos estándares de calidad.
                    </p>

                    <!-- parrafo descriptivo -->
                    <p> 
                        Nuestro objetivo es consolidarnos como líderes a nivel nacional e internacional, con un crecimiento continuo basado en la calidad de nuestros productos y 
                        la satisfacción de nuestros clientes, reafirmando nuestro liderazgo en la industria y manteniendo armonía con la sociedad y el medio ambiente.
                    </p>
                </div>


                <!-- clase para el tercer bloque de texto -->
                <div class="tercer_texto">

                    <!-- subtitulo del tercer bloque de texto -->
                    <h2>¿POR QUÉ ELEGIRNOS COMO SU SOCIO ESTRATÉGICO?</h2>

                    <!-- parrafo descriptivo -->
                    <p>
                        Son pocas las empresas que poseen un conocimiento profundo de los variados procesos industriales que impulsan los sectores productivos del país. 
                        En TECSOL, destacamos por nuestro dominio especializado en válvulas e instrumentación industrial. Contamos con el conocimiento, el compromiso 
                        y la experiencia necesaria para atender sus necesidades con precisión y eficacia. 

                        Confíe en nosotros como su próximo socio estratégico, comprometido con el éxito y la excelencia en cada solución que ofrecemos. 
                        Además, en TECSOL nos distinguimos por nuestra capacidad de adaptación y nuestra habilidad para innovar continuamente, 
                        asegurando que nuestros clientes siempre obtengan las soluciones más avanzadas y adecuadas a sus requerimientos específicos. 
                        Estamos comprometidos con mantenernos a la vanguardia de las tecnologías emergentes y en proporcionar un servicio que supere las expectativas del mercado industrial.

                    </p>
                </div>


            </div>



        <!-- Llama al archivo JS -->
        <script src="js/programa/empresa/empresa_contenido/sobre.js"></script>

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
    ------------------------------------------------- FIN sobre .PHP --------------------------------------------
    ------------------------------------------------------------------------------------------------------------- -->

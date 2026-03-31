-- Sitio Web Creado por ITred Spa.
-- Direccion: Guido Reni #4190
-- Pedro Aguirre Cerda - Santiago - Chile
-- contacto@itred.cl o itred.spa@gmail.com
-- https://www.itred.cl
-- Creado, Programado y Diseñado por ITred Spa.
-- BPPJ


SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

-- 40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT;
-- 40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS;
-- 40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION;
-- 40101 SET NAMES utf8mb4;

-- -
-- Base de datos: `tecsol_bd`
-- -

CREATE DATABASE IF NOT EXISTS `tecsolsp_tecsol_bd` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci;
USE `tecsolsp_tecsol_bd`;



-- ------------------------------------------------------------------------------------------------------------ --
-- ------------------------- INICIO ITred Spa Base de Datos tecsol_bd .SQL ------------------------------------ --
-- ------------------------------------------------------------------------------------------------------------ --

-- ------------------------------------------------------------------------------------------------------------ --
--                                     Estructura Panel Administrativo                                          --
-- ------------------------------------------------------------------------------------------------------------ --

-- --------------------------------------------
-- Estructura de tabla para la tabla `index` --
-- --------------------------------------------

    -- TITULO CONFIGURACIONES GLOBALES

        -- sin campos

    -- TITULO VERSIONADO

        -- sin campos

    -- TITULO INCLUDES DE LA PAGINA

        -- sin campos


-- ----------------------------------------------------
-- Estructura de tabla para la tabla `inicio_sesion` --
-- ----------------------------------------------------

    -- TITULO CONTENEDOR INICIO DE SESION

        -- sin campos

    -- TITULO MARCO FORMULARIO INICIO SESION

        -- sin campos

    -- TITULO LOGO INICIO SESION

        -- sin campos

    -- TITULO TITULO INICIO SESION

        -- sin campos

    -- TITULO INPUTS INICIO SESION

        -- sin campos

    -- TITULO BOTON INICIAR SESION

        -- sin campos

    -- TITULO BOTON VOLVER A INICIO

        -- sin campos

    -- TITULO MENSAJE SESION CERRADA

        -- sin campos


-- ------------------------------------------------
-- Estructura de tabla para la tabla `seguridad` --
-- ------------------------------------------------

    -- TITULO VERIFICACION DE LOS DATOS

        -- sin campos


-- -----------------------------------------------------
-- Estructura de tabla para la tabla `perfil_usuario` --
-- -----------------------------------------------------

    -- TITULO SESION DE USUARIO

        CREATE TABLE `usuarios` (
          `usuario` varchar(50) NOT NULL,
          `contrasena` varchar(50) NOT NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

        INSERT INTO `usuarios` (`usuario`, `contrasena`) VALUES
        ('super_administrador', 'super_administrador'),
        ('administrador', 'administrador'),
        ('usuario', 'usuario'),
        ('usuario_basico', 'usuario_basico');


-- -----------------------------------------------
-- Estructura de tabla para la tabla `programa` --
-- -----------------------------------------------

    -- TITULO CONTENIDO PROGRAMA

        -- sin campos


-- ------------------------------------------------
-- Estructura de tabla para la tabla `cabecerap` --
-- ------------------------------------------------

    -- TITULO LLAMADO A LOS PHP CABECERAP

        -- sin campos

-- ----------------------------------------------------
-- Estructura de tabla para la tabla `cerrar_sesion` --
-- ----------------------------------------------------

    -- TITULO BOTON CERRAR SESION

        -- sin campos


-- --------------------------------------------
-- Estructura de tabla para la tabla `menup` --
-- --------------------------------------------

    -- TITULO LLAMADO A LOS MODULOS

        -- sin campos

    -- TITULO MENU DE NAVEGACION PROGRAMA

        -- sin campos


-- ---------------------------------------------
-- Estructura de tabla para la tabla `titulo` --
-- ---------------------------------------------

    -- TITULO MARCO CONTENEDOR TITULO

        -- sin campos

    -- TITULO TITULO CABECERA

        -- sin campos

    -- TITULO LOGO CABECERA

        -- sin campos


-- ---------------------------------------------
-- Estructura de tabla para la tabla `volver` --
-- ---------------------------------------------

    -- TITULO BOTON VOLVER PROGRAMA

        -- sin campos


-- ---------------------------------------------------
-- Estructura de tabla para la tabla `carga_masiva` --
-- ---------------------------------------------------

    -- TITULO PHP CONSULTA PRODUCTOS

        -- sin campos

    -- TITULO PHP CONSULTA IMAGENES

        -- sin campos

    -- TITULO CARGA MASIVA

        -- sin campos

    -- TITULO CARGA MASIVA

        -- sin campos

    -- TITULO INSTRUCCIONES PRODUCTOS

        -- sin campos

    -- TITULO INSTRUCCIONES IMAGENES

        -- sin campos


-- -----------------------------------------------------
-- Estructura de tabla para la tabla `redes_sociales` --
-- -----------------------------------------------------

    CREATE TABLE `redes_sociales` (
      `id` int(11) NOT NULL,
      `imagen_url` varchar(255) NOT NULL,
      `url_destino` varchar(255) DEFAULT '#',
      `texto_alternativo` varchar(64) DEFAULT '',
      `activo` tinyint(1) DEFAULT 1
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;


    INSERT INTO `redes_sociales` (`id`, `imagen_url`, `url_destino`, `texto_alternativo`, `activo`) VALUES
    (1, '/imagenes/programa/redes_sociales/redes_sociales_img1.png', 'https://facebook.com', 'Facebook', 1),
    (2, '/imagenes/programa/redes_sociales/redes_sociales_img2.png', 'https://instagram.com', 'Instagram', 1),
    (3, '/imagenes/programa/redes_sociales/redes_sociales_img3.png', 'https://x.com', 'Twitter', 1),
    (4, '/imagenes/programa/redes_sociales/redes_sociales_img4.png', 'https://linkedin.com/test', 'LinkedIn', 1),
    (5, '/imagenes/programa/redes_sociales/redes_sociales_img5.png', 'https://youtube.com/test', 'YouTube', 1),
    (6, '/imagenes/programa/redes_sociales/redes_sociales_img6.png', 'https://tiktok.com', 'TikTok', 1);


    ALTER TABLE `redes_sociales`
      ADD PRIMARY KEY (`id`);

    ALTER TABLE `redes_sociales`
      MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;
    COMMIT;


-- ---------------------------------------------------
-- Estructura de tabla para la tabla `subir_marcas` --
-- ---------------------------------------------------

    -- TITULO MODULO SUBIR MARCAS SECCION BOTONES

        -- sin campos

    -- TITULO BOTON SECCION AGREGAR MARCA

        -- sin campos

    -- TITULO BOTON SECCION MODIFICAR MARCA

        -- sin campos

    -- TITULO BOTON SECCION SELECCIONAR MARCA

        -- sin campos


-- -----------------------------------------------------
-- Estructura de tabla para la tabla `agregar_marcas` --
-- -----------------------------------------------------

    -- TITULO SECCION AGREGAR CAJA

        -- sin campos

    -- TITULO CONSULTAS FORMULARIO AGREGAR MARCAS

        -- sin campos

    -- TITULO MINIMODAL MENSAJE EXITO CREAR MARCA

        -- sin campos

    -- TITULO MINIMODAL MENSAJE ERROR CREAR MARCA

        -- sin campos
        
    -- TITULO FORMULARIO AGREGAR MARCAS

        CREATE TABLE `marcas` (
            `id` INT AUTO_INCREMENT PRIMARY KEY,
            `nombre` varchar(255) NOT NULL,
            `imagen` varchar(255) DEFAULT NULL,
            `descripcion` VARCHAR(500) NOT NULL
          ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

    -- TITULO AGREGAR CAJA

        -- sin campos

    -- TITULO AGREGAR NOMBRE CAJA

        -- sin campos

    -- TITULO AGREGAR IMAGEN CAJA

        -- sin campos

    -- TITULO AGREGAR DESCRIPCION CAJA

        -- sin campos

    -- TITULO AGREGAR BOTON GUARDAR CAJA

        -- sin campos


-- -------------------------------------------------------
-- Estructura de tabla para la tabla `modificar_marcas` --
-- -------------------------------------------------------

    -- TITULO SECCION MODIFICAR MARCAS

        -- sin campos

    -- TITULO BUSCADOR MARCA

        -- sin campos

    -- TITULO MINIMODAL MENSAJE ERROR BUSCAR MARCA

        -- sin campos

    -- TITULO MODIFICAR CAJA

        -- sin campos

    -- TITULO NOMBRE CAJA MODIFICAR

        -- sin campos

    -- TITULO IMAGEN CAJA MODIFICAR

        -- sin campos

    -- TITULO MODIFICAR DESCRIPCION CAJA

        -- sin campos

    -- TITULO BOTONES DE LA CAJA

        -- sin campos

    -- TITULO MODIFICAR BOTON GUARDAR MARCA

        -- sin campos

    -- TITULO MINIMODAL MENSAJE DE EXITO MODIFICAR MARCA

        -- sin campos

    -- TITULO MINIMODAL MENSAJE DE ERROR MODIFICAR MARCA

        -- sin campos

    -- TITULO MODIFICAR BOTON ELIMINAR MARCA

        -- sin campos

    -- TITULO MINIMODAL MENSAJE DE CONFIRMACION ELIMINAR MARCA

        -- sin campos

    -- TITULO MINIMODAL MENSAJE DE EXITO ELIMINAR MARCA

        -- sin campos

    -- TITULO MINIMODAL MENSAJE DE ERROR ELIMINAR MARCA

        -- sin campos



-- ---------------------------------------------------------
-- Estructura de tabla para la tabla `seleccionar_marcas` --
-- ---------------------------------------------------------

    -- TITULO CONSULTAS PHP
    
        CREATE TABLE `marcas_seleccionadas` (
            `id` INT AUTO_INCREMENT PRIMARY KEY,
            `item` VARCHAR(50) UNIQUE NOT NULL,
            `marca_id` INT NOT NULL,
            FOREIGN KEY (`marca_id`) REFERENCES `marcas`(`id`)
                ON DELETE CASCADE
                ON UPDATE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;



        INSERT INTO `marcas_seleccionadas` (`id`, `item`, `marca_id`) VALUES
        (1, 'empresa_1', 1),
        (2, 'empresa_2', 2),
        (3, 'empresa_3', 3),
        (4, 'empresa_4', 4),
        (5, 'empresa_5', 5),
        (6, 'empresa_6', 6);

    -- TITULO CAJAS DE MARCAS

        -- sin campos

    -- TITULO MINIMODAL BOTON GUARDAR

        -- sin campos


-- ------------------------------------------------------
-- Estructura de tabla para la tabla `subir_producto` --
-- ------------------------------------------------------

    -- TITULO SECCION DE BOTONES

        -- sin campos

    -- TITULO BOTON SECCION AGREGAR PRODUCTO

        -- sin campos

    -- TITULO BOTON SECCION MODIFICAR PRODUCTO

        -- sin campos

    -- TITULO TITULO SECCION AGREGAR PRODUCTO

        -- sin campos

    -- TITULO TITULO SECCION MODIFICAR PRODUCTO

        -- sin campos


-- --------------------------------------------------------
-- Estructura de tabla para la tabla `agregar_productos` --
-- --------------------------------------------------------
  
    -- TITULO CONSULTAS CRUD PHP

        CREATE TABLE `productos` (
            `id` INT AUTO_INCREMENT PRIMARY KEY,
            `marca_id` INT NOT NULL,
             FOREIGN KEY (marca_id) REFERENCES marcas(id) 
             ON DELETE CASCADE 
             ON UPDATE CASCADE,
            `codigo` varchar(255) DEFAULT NULL,
            `titulo` varchar(255) NOT NULL,
            `subtitulo` varchar(255) DEFAULT NULL,
            `imagen` varchar(255) DEFAULT NULL,
            `descripcion` text DEFAULT NULL,
            `creado_en` datetime DEFAULT NULL,
            `tabla` text DEFAULT NULL,
            `mostrar_tabla` tinyint(1) DEFAULT NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;


    -- TITULO SECCION AGREGAR PRODUCTO

        -- sin campos

    -- TITULO CAJA ULTIMO PRODUCTO AGREGADO

        -- sin campos

    -- TITULO TITULO ULTIMO PRODUCTO AGREGRADO
    
        -- sin campos

    -- TITULO MODAL AGREGAR PRODUCTO

        -- sin campos

    -- TITULO BOTON CERRAR MODAL

        -- sin campos

    -- TITULO MARCO FORMULARIO AGREGAR PRODUCTO

        -- sin campos

    -- TITULO SELECTOR DE MARCA

        -- sin campos

    -- TITULO LABEL SELECTOR

        -- sin campos

    -- TITULO SELECTOR DESPLEGABLE

        -- sin campos

    -- TITULO CODIGO MODAL

        -- sin campos

    -- TITULO LABEL DEL CODIGO

        -- sin campos

    -- TITULO INPUT DEL CODIGO

        -- sin campos

    -- TITULO TITULO MODAL

        -- sin campos

    -- TITULO LABEL DEL TITULO

        -- sin campos

    -- TITULO INPUT DEL TITULO

        -- sin campos

    -- TITULO SUBTITULO MODAL

        -- sin campos

    -- TITULO LABEL DEL SUBTITULO

        -- sin campos

    -- TITULO INPUT DEL SUBTITULO

        -- sin campos

    -- TITULO BOTON MAS Y MENOS SUBTITULO

        -- sin campos

    -- TITULO IMAGEN MODAL CONTENEDOR

        -- sin campos

    -- TITULO MODAL IMAGEN

        -- sin campos

    -- TITULO INPUT DE LA IMAGEN

        -- sin campos

    -- TITULO SEPARADOR RESPONSIVIDAD

        -- sin campos

    -- TITULO MODAL DESCRIPCION

        -- sin campos

    --TITULO INPUT DE LA DESCRIPCION

        -- sin campos

    -- TITULO BOTON MAS Y MENOS DESCRIPCION

        -- sin campos

    -- TITULO MODAL FICHA TECNICA

        -- sin campos

    -- TITULO LABEL DE LA FICHA

        -- sin campos

    -- TITULO ACTIVAR/DESACTIVAR TABLA

        -- sin campos

    -- TITULO TABLA FICHA TECNICA

        -- sin campos

    -- TITULO BOTON AGREGAR MAS TABLA

        -- sin campos

    -- TITULO CREADO EN MODAL

        -- sin campos

    -- TITULO LABEL DE CREADO EN

        -- sin campos

    -- TITULO INPUT DE CREADO EN

        -- sin campos

    -- TITULO BOTONES DEL MODAL

        -- sin campos

    -- TITULO BOTON GUARDAR

        -- sin campos

    -- TITULO BOTON LIMPIAR

        -- sin campos

    
-- ----------------------------------------------------------
-- Estructura de tabla para la tabla `modificar_productos` --
-- ----------------------------------------------------------
  
    -- TITULO CONSULTAS CRUD PHP

        -- sin campos

    -- TITULO SECCION MODIFICAR PRODUCTO

        -- sin campos

    -- TITULO FILTRAR PRODUCTOS

        -- sin campos

    -- TITULO FILTRO POR CODIGO

        -- sin campos

    -- TITULO FILTRO LABEL CODIGO

        -- sin campos

    -- TITULO INPUT CODIGO

        -- sin campos

    -- TITULO FILTRO CODIGO BOTON BUSCAR

        -- sin campos

    -- TITULO FILTRO POR MARCA

        -- sin campos

    -- TITULO FILTRO LABEL MARCA

        -- sin campos


    -- TITULO FILTRO SELECTOR MARCA

        -- sin campos

    -- TITULO FILTRO POR PRODUCTO

        -- sin campos

    -- TITULO LABEL FILTRO BUSCAR

        -- sin campos

    -- TITULO SELECTOR DESPLEGABLE BUSCAR

        -- sin campos

    -- TITULO SECCION MODIFICAR PRODUCTO

        -- sin campos

    -- TITULO CAJA ULTIMO PRODUCTO MODIFICADO

        -- sin campos

    -- TITULO MODAL MODIFICAR PRODUCTO

        -- sin campos

    -- TITULO BOTON CERRAR MODAL

        -- sin campos

    -- TITULO MARCO FORMULARIO MODIFICAR PRODUCTO

        -- sin campos

    -- TITULO MARCA DE PRODUCTOS SELECCIONADOS

        -- sin campos

    -- TITULO CODIGO MODAL

        -- sin campos

    -- TITULO LABEL DEL CODIGO

        -- sin campos

    -- TITULO INPUT DEL CODIGO

        -- sin campos

    -- TITULO TITULO MODAL

        -- sin campos

    -- TITULO LABEL DEL TITULO

        -- sin campos

    -- TITULO SUBTITULO MODAL

        -- sin campos

    -- TITULO LABEL DEL SUBTITULO

        -- sin campos

    -- TITULO INPUT DEL SUBTITULO

        -- sin campos

    -- TITULO MODIFICAR IMAGENES CONTENEDOR

        -- sin campos

    -- TITULO IMAGEN ACTIVA 

        -- sin campos

    -- TITULO CARRUSEL DE IMAGENES 

        -- sin campos

    -- TITULO SEPARADOR DE RESPONSIVIDAD

        -- sin campos

    -- TITULO DESCRIPCION

        -- sin campos

    -- TITULO LABEL DE LA DESCRIPCION

        -- sin campos

    -- TITULO INPUT DE LA DESCRIPCION

        -- sin campos

    -- TITULO BOTON MAS Y MENOS DESCRIPCION

        -- sin campos

    -- TITULO FICHA TECNICA

        -- sin campos

    -- TITULO LABEL DE LA FICHA

        -- sin campos

    -- TITULO ACTIVAR/DESACTIVAR TABLA

        -- sin campos

    -- TITULO TABLA FICHA TECNICA

        -- sin campos

    -- TITULO BOTON AGREGAR MAS TABLA

        -- sin campos

    -- TITULO CREADO EN MODAL

        -- sin campos

    -- TITULO LABEL DE CREADO EN

        -- sin campos

    -- TITULO INPUT DE CREADO EN

        -- sin campos

    -- TITULO BOTONES DEL MODAL

        -- sin campos

    -- TITULO BOTON GUARDAR

        -- sin campos

    -- TITULO BOTON ELIMINAR

        -- sin campos

    -- TITULO MINIMODAL CONFIRMAR GUARDAR PRODUCTO

        -- sin campos

    -- TITULO MINIMODAL EXITO GUARDAR PRODUCTO

        -- sin campos

    -- TITULO MINIMODAL ERROR GUARDAR PRODUCTO

        -- sin campos

    -- TITULO MINIMODAL CONFIRMAR ELIMINAR PRODUCTO

        -- sin campos

    -- TITULO MINIMODAL EXITO ELIMINAR PRODUCTO

        -- sin campos

    -- TITULO MINIMODAL ERROR ELIMINAR PRODUCTO

        -- sin campos


-- -----------------------------------------------
-- Estructura de tabla para la tabla `whatsapp` --
-- ----------------------------------------------- 

    -- TITULO BODY

        -- sin campos

    -- TITULO CONFIGURACION BASE

        -- sin campos

    -- TITULO OBTENCION DE DATOS

        CREATE TABLE `whatsapp` (
          `id` int(11) NOT NULL,
          `telefono` varchar(20) NOT NULL,
          `texto_boton` varchar(100) NOT NULL,
          `style_texto_boton` text DEFAULT NULL,
          `logo_chat` varchar(255) NOT NULL,
          `imagen_redonda` varchar(255) DEFAULT NULL,
          `titulo_chat` varchar(100) NOT NULL,
          `style_titulo_chat` text DEFAULT NULL,
          `mensaje` text NOT NULL,
          `style_mensaje` text DEFAULT NULL,
          `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
          `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
          `texto_boton_chat` varchar(80) NOT NULL DEFAULT 'Abrir chat',
          `style_texto_boton_chat` text DEFAULT NULL,
          `color` varchar(20) NOT NULL DEFAULT '#25D366',
          `color_fondo_ventana` varchar(20) NOT NULL DEFAULT '#f0f0f0',
          `color_burbuja` varchar(20) NOT NULL DEFAULT '#e1ffc7',
          `color_boton_chat` varchar(20) NOT NULL DEFAULT '#25D366',
          `color_qr` varchar(20) NOT NULL DEFAULT '#25D366',
          `color_texto_boton` varchar(20) NOT NULL DEFAULT '#ffffff',
          `tam_boton` int(11) DEFAULT 56,
          `tam_logo_boton` int(11) DEFAULT 58,
          `tam_logo_chat` int(11) DEFAULT 34,
          `tam_texto_flotante` int(11) DEFAULT 14,
          `tam_titulo_chat` int(11) DEFAULT 14,
          `tam_mensaje` int(11) DEFAULT 17,
          `anim_boton` varchar(40) DEFAULT 'ninguna',
          `color_texto_mensaje` varchar(20) NOT NULL DEFAULT '#111111',
          `color_texto_flotante` varchar(20) NOT NULL DEFAULT '#1f1d1d',
          `color_titulo_chat` varchar(20) NOT NULL DEFAULT '#ffffff',
          `tam_chat_ancho` int(11) NOT NULL DEFAULT 280,
          `tam_header_padding` int(11) NOT NULL DEFAULT 10,
          `tam_chat_alto` int(11) NOT NULL DEFAULT 360,
          `color_cerrar_fondo` varchar(20) NOT NULL DEFAULT '#b3cce5',
          `tam_cerrar` int(11) NOT NULL DEFAULT 22,
          `fondo_ventana_chat_imagen` varchar(255) DEFAULT NULL,
          `fondo_ventana_chat_imagen_activa` tinyint(1) NOT NULL DEFAULT 0,
          `fondo_ventana_chat_posicion_x` int(11) NOT NULL DEFAULT 50,
          `fondo_ventana_chat_posicion_y` int(11) NOT NULL DEFAULT 50,
          `fondo_ventana_chat_zoom` int(11) NOT NULL DEFAULT 100
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
        
        
        INSERT INTO `whatsapp` (`id`, `telefono`, `texto_boton`, `style_texto_boton`, `logo_chat`, `imagen_redonda`, `titulo_chat`, `style_titulo_chat`, `mensaje`, `style_mensaje`, `created_at`, `updated_at`, `texto_boton_chat`, `style_texto_boton_chat`, `color`, `color_fondo_ventana`, `color_burbuja`, `color_boton_chat`, `color_qr`, `color_texto_boton`, `tam_boton`, `tam_logo_boton`, `tam_logo_chat`, `tam_texto_flotante`, `tam_titulo_chat`, `tam_mensaje`, `anim_boton`, `color_texto_mensaje`, `color_texto_flotante`, `color_titulo_chat`, `tam_chat_ancho`, `tam_header_padding`, `tam_chat_alto`, `color_cerrar_fondo`, `tam_cerrar` , `fondo_ventana_chat_imagen`, `fondo_ventana_chat_imagen_activa`, `fondo_ventana_chat_posicion_x`, `fondo_ventana_chat_posicion_y`, `fondo_ventana_chat_zoom`) VALUES
        (1, '+56929309693', 'TECSOL', 'cursor: text;', 'imagenes/programa/whatsapp/whatsapp_icon.png', 'imagenes/programa/whatsapp/whatsapp_icon.png', 'Whatsapp', 'cursor: text;', 'Hola 👋', 'cursor: text; font-weight: 700;', '2026-02-03 14:56:37', '2026-03-06 15:45:00', 'Abrir Chat', 'cursor: text;', '#009900', '#f0f0f0', '#009900', '#009900', '#25d366', '#ffffff', 56, 58, 34, 14, 14, 17, 'latido', '#FFFFFF', '#000000', '#FFFFFF', 280, 10, 180, '#00B0B0', 23, '', 1, -17, 23, 129);
        
        ALTER TABLE `whatsapp`
          ADD PRIMARY KEY (`id`);
        
        ALTER TABLE `whatsapp`
          MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
        COMMIT;

    -- TITULO LOGOS (FALLBACKS)
    
        -- sin campos

    -- TITULO VALORES POR DEFECTO

        -- sin campos

    -- TITULO VARIABLES CSS

        -- sin campos

    -- TITULO INTERFAZ DEL EDITOR (CARDS + PREVIEW)

        -- sin campos

    -- TITULO BARRA SUPERIOR (EDITORES + GUARDADO)

        -- sin campos

    -- TITULO VISTA PREVIA (WHATSAPP REAL)

        -- sin campos

    -- TITULO SCRIPTS Y CONFIGURACION FRONTEND

        -- sin campos


-- -------------------------------------------------------
-- Estructura de tabla para la tabla `editor_animacion` --
-- -------------------------------------------------------   

    -- TITULO BODY

        -- sin campos

    -- TITULO VALORES POR DEFECTO

        -- sin campos

    -- TITULO OBTENCION DE CONFIGURACION (BD)

        -- sin campos

    -- TITULO CONTENEDOR PRINCIPAL EDITOR ANIMACION

        -- sin campos

    -- TITULO ENCABEZADO DEL EDITOR

        -- sin campos

    -- TITULO CONTROLES DE ANIMACION

        -- sin campos

    -- TITULO VARIABLES PARA JAVASCRIPT

        -- sin campos

    -- TITULO CARGA DE JAVASCRIPT

        -- sin campos


-- ---------------------------------------------------
-- Estructura de tabla para la tabla `editor_color` --
-- ---------------------------------------------------

    -- TITULO BODY

        -- sin campos

    -- TITULO FONDO COLOR

        -- sin campos

    -- TITULO EDITOR COLOR

        -- sin campos

    -- TITULO BOTON MODAL

        -- sin campos

    -- TITULO SELECTOR MODO COLOR

        -- sin campos

    -- TITULO CONTENEDOR TABLA DE COLORES

        -- sin campos

    -- TITULO AREA DE VISTA PREVIA

        -- sin campos

    -- TITULO CONTENEDOR MODAL

        -- sin campos

    -- TITULO CARGA DE JAVASCRIPT

        -- sin campos


-- ----------------------------------------------------
-- Estructura de tabla para la tabla `editor_imagen` --
-- ----------------------------------------------------   

    -- TITULO BODY

        -- sin campos

    -- TITULO CONTENEDOR PRINCIPAL EDITOR DE IMAGEN

        -- sin campos

    -- TITULO ENCABEZADO DEL EDITOR

        -- sin campos

    -- TITULO SUBIDA LOGO BOTON FLOTANTE

        -- sin campos

    -- TITULO SUBIDA LOGO CABECERA CHAT

        -- sin campos

    -- TITULO ACCIONES (RESTAURAR / ORIGINALES)

        -- sin campos

    -- TITULO CARGA DE JAVASCRIPT

        -- sin campos


-- ----------------------------------------------------
-- Estructura de tabla para la tabla `editor_tamano` --
-- ----------------------------------------------------

    -- TITULO CARGA DE ESTILOS

        -- sin campos

    -- TITULO BODY

        -- sin campos

    -- TITULO VALORES POR DEFECTO

        -- sin campos

    -- TITULO OBTENCION DE CONFIGURACION (BD)

        -- sin campos

    -- TITULO CONTENEDOR PRINCIPAL EDITOR DE TAMAÑO

        -- sin campos

    -- TITULO ENCABEZADO DEL EDITOR

        -- sin campos

    -- TITULO CONTROLES DE TAMAÑO (SELECTOR + SLIDERS)

        -- sin campos

    -- TITULO SELECTOR DE OBJETO A EDITAR

        -- sin campos

    -- TITULO SLIDERS

        -- sin campos

    -- TITULO VARIABLES PARA JAVASCRIPT

        -- sin campos

    -- TITULO CARGA DE JAVASCRIPT

        -- sin campos


-- ---------------------------------------------------
-- Estructura de tabla para la tabla `editor_texto` --
-- ---------------------------------------------------   

    -- TITULO BODY

        -- sin campos

    -- TITULO CONTENEDOR PRINCIPAL EDITOR DE TEXTO

        -- sin campos

    -- TITULO ENCABEZADO DEL EDITOR

        -- sin campos

    -- TITULO HERRAMIENTAS DE TIPOGRAFIA

        -- sin campos

    -- TITULO ACCIONES DE CONTENIDO

        -- sin campos

    -- TITULO CONTROL DE ESTADO DEL EDITOR

        -- sin campos

    -- TITULO CARGA DE JAVASCRIPT

        -- sin campos





-- ------------------------------------------------------------------------------------------------------------ --
--                                         Estructura Pagina Tecsol Spa.                                        --
-- ------------------------------------------------------------------------------------------------------------ --


-- -----------------------------------------------
-- Estructura de tabla para la tabla `programa` --
-- -----------------------------------------------

    -- SIN TITULO

        -- sin campos


-- -----------------------------------------------
-- Estructura de tabla para la tabla `cabecera` --
-- -----------------------------------------------

    -- TITULO CABECERA

        -- sin campos


-- -------------------------------------------------------------
-- Estructura de tabla para la tabla `inicio_sesion_cabecera` --
-- -------------------------------------------------------------

    -- TITULO INICIO SESION CAB

        -- sin campos


-- ----------------------------------------------------
-- Estructura de tabla para la tabla `logo_cabecera` --
-- ----------------------------------------------------

    -- TITULO LOGO

        -- sin campos


-- ----------------------------------------------------
-- Estructura de tabla para la tabla `menu_cabecera` --
-- ----------------------------------------------------

    -- TITULO NAVEGACION MENU PC

        -- sin campos

    -- TITULO BOTON INICIO PC

        -- sin campos

    -- TITULO BOTON PRODUCTOS PC

        -- sin campos

    -- TITULO BOTONES PRODUCTOS SUBMENU PC

        -- sin campos

    -- TITULO BOTON EMPRESA PC

        -- sin campos

    -- TITULO BOTON CONTACTO PC

        -- sin campos

    -- TITULO ICONO AMBURGUESA
    
        -- sin campos

    -- TITULO NAVEGACION MOVIL

        -- sin campos

    -- TITULO BOTON INICIO MOVIL

        -- sin campos

    -- TITULO BOTON PRODUCTOS MOVIL

        -- sin campos

    -- TITULO BOTONES PRODUCTOS SUBMENU MOVIL

        -- sin campos

    -- TITULO BOTON EMPRESA MOVIL

        -- sin campos

    -- TITULO BOTON CONTACTO MOVIL

        -- sin campos


-- -----------------------------------------------
-- Estructura de tabla para la tabla `contacto` --
-- -----------------------------------------------

    -- TITULO LLAMADOS PHP

        -- sin campos

    -- TITULO BOTONES SUBIR/BAJAR PAGINA

        -- sin campos


-- -----------------------------------------------------
-- Estructura de tabla para la tabla `bannercontacto` --
-- -----------------------------------------------------

    -- TITULO BANNER CONTACTO

        -- sin campos


-- --------------------------------------------
-- Estructura de tabla para la tabla `datos` --
-- --------------------------------------------

    -- TITULO PARRAFO CONTACTO

        -- sin campos


-- -------------------------------------------------
-- Estructura de tabla para la tabla `formulario` --
-- -------------------------------------------------

    -- TITULO CONSULTAS PHP

        CREATE TABLE `formulario_contacto` (
          `id` int(11) NOT NULL AUTO_INCREMENT, PRIMARY KEY (`id`),
          `nombre_apellido` varchar(255) NOT NULL,
          `email` varchar(255) NOT NULL,
          `mensaje` varchar(1000) DEFAULT NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

    -- TITULO MINIMODAL EXITO

        -- sin campos

    -- TITULO MINIMODAL ERROR

        -- sin campos

    -- TITULO FORMULARIO CONTACTO

        -- sin campos


-- ----------------------------------------------
-- Estructura de tabla para la tabla `empresa` --
-- ----------------------------------------------

    -- TITULO LLAMADOS A LOS PHP

        -- sin campos

    -- TITULO BOTONES SUBIR/BAJAR PAGINA

        -- sin campos


-- ----------------------------------------------------
-- Estructura de tabla para la tabla `bannerempresa` --
-- ----------------------------------------------------

    -- TITULO BANNER EMPRESA

        -- sin campos


-- --------------------------------------------
-- Estructura de tabla para la tabla `sobre` --
-- --------------------------------------------

    -- TITULO TEXTO SOBRE LA EMPRESA

        -- sin campos


-- ---------------------------------------------
-- Estructura de tabla para la tabla `index` --
-- ---------------------------------------------

    -- SIN TITULO

        -- sin campos


-- ---------------------------------------------
-- Estructura de tabla para la tabla `inicio` --
-- ---------------------------------------------

    -- TITULO CONTENIDO INICIO

        -- sin campos

    -- TITULO BOTONES SUBIR/BAJAR PAGINA

        -- sin campos


-- -----------------------------------------------
-- Estructura de tabla para la tabla `carrusel` --
-- -----------------------------------------------

    -- TITULO CARRUSEL

        -- sin campos

    -- TITULO BOTONES

        -- sin campos

    -- TITULO PAGINADOR

        -- sin campos


-- -------------------------------------------------------
-- Estructura de tabla para la tabla `seccion_imagenes` --
-- -------------------------------------------------------

    -- TITULO IMAGENES CARRUSEL

        -- sin campos


-- --------------------------------------------------
-- Estructura de tabla para la tabla `disposicion` --
-- --------------------------------------------------

    -- TITULO DISPOSICION EMPRESAS

        -- sin campos

    -- TITULO TITULO CAJA DE EMPRESAS

        -- sin campos

    -- TITULO CAJAS DE EMPRESAS

        -- sin campos


-- --------------------------------------------
-- Estructura de tabla para la tabla `somos` --
-- --------------------------------------------

    -- TITULO CONTENEDOR SOMOS

        -- sin campos

    -- TITULO IMAGEN SOMOS

        -- sin campos

    -- TITULO BLOQUE TEXTO SOMOS

        -- sin campos

    -- TITULO TITULO SOMOS

        -- sin campos

    -- TITULO PARRAFO SOMOS

        -- sin campos


-- -------------------------------------------------
-- Estructura de tabla para la tabla `pie_pagina` --
-- -------------------------------------------------

    -- TITULO PIE DE PAGINA

        -- sin campos


-- ---------------------------------------------------
-- Estructura de tabla para la tabla `contacto_pie` --
-- ---------------------------------------------------

    -- TITULO PIE CONTACTO

        -- sin campos

    -- TITULO TITULO PIE CONTACTO

        -- sin campos

    -- TITULO ENLACE TELEFONO

        -- sin campos

    -- TITULO ENLACE EMAIL

        -- sin campos


-- ---------------------------------------------------
-- Estructura de tabla para la tabla `creditos_pie` --
-- ---------------------------------------------------

    -- TITULO CREDITOS DESARROLADOR

        -- sin campos

    -- TITULO CREADO POR DESARROLADOR

        -- sin campos

    -- TITULO PAGINA WEB DESARROLADOR

        -- sin campos

    -- TITULO EMAIL DESARROLADOR

        -- sin campos

    -- TITULO TELEFONO DESARROLADOR

        -- sin campos


-- -----------------------------------------------
-- Estructura de tabla para la tabla `logo_pie` --
-- -----------------------------------------------

    -- TITULO LOGO

        -- sin campos
    

-- -----------------------------------------------
-- Estructura de tabla para la tabla `menu_pie` --
-- -----------------------------------------------

    -- TITULO MENU DE NAVEGACION INFERIOR

        -- sin campos

    -- TITULO TITULO NAVEGACION INFERIOR

        -- sin campos

    -- TITULO ENLACE INICIO

        -- sin campos

    -- TITULO ENLACE EMPRESA

        -- sin campos

    -- TITULO ENLACE CONTACTO

        -- sin campos


-- ----------------------------------------------------
-- Estructura de tabla para la tabla `productos_pie` --
-- ----------------------------------------------------

    -- TITULO MENU DE NAVEGACION INFERIOR PRODUCTOS

        -- sin campos

    -- TITULO TITULO PRODUCTOS PIE

        -- sin campos

     -- TITULO ENLACES

        -- sin campos


-- ------------------------------------------------
-- Estructura de tabla para la tabla `productos` --
-- ------------------------------------------------

    -- TITULO LLAMADO A LOS PHP

        -- sin campos

    -- TITULO BOTONES SUBIR/BAJAR PAGINA

        -- sin campos


-- ------------------------------------------------------
-- Estructura de tabla para la tabla `bannerproductos` --
-- ------------------------------------------------------

    -- TITULO BANNER PRODUCTOS
    
        -- sin campos

    -- TITULO TITULO PRINCIPAL PRODUCTOS

        -- sin campos


-- ------------------------------------------------
-- Estructura de tabla para la tabla `empresa_1` --
-- ------------------------------------------------

    -- TITULO SECCION EMPRESA 1
    
        -- sin campos

    -- TITULO TEXTO DESCRIPTIVO EMPRESA 1

        -- sin campos

    -- TITULO TITULO CAJAS EMPRESA 1

        -- sin campos

    -- TITULO CAJAS EMPRESA 1

        -- sin campos

    -- TITULO PAGINADOR

        -- sin campos

    -- TITULO MODAL EMPRESA 1

        -- sin campos

    -- TITULO MARCO MODAL EMPRESA 1

        -- sin campos

    -- TITULO BOTON CERRAR MODAL

        -- sin campos

    -- TITULO CODIGO MODAL 

        -- sin campos

    -- TITULO TITULO MODAL

        -- sin campos

    -- TITULO SUBTITULO MODAL

        -- sin campos

    -- TITULO IMAGEN MODAL

        -- sin campos

    -- TITULO DESCRIPCION MODAL

        -- sin campos

    -- TITULO TABLA FICHA TECNICA

        -- sin campos

    -- TITULO CREADO EN MODAL

        -- sin campos


-- ------------------------------------------------
-- Estructura de tabla para la tabla `empresa_2` --
-- ------------------------------------------------

    -- TITULO SECCION EMPRESA 2
    
        -- sin campos

    -- TITULO TEXTO DESCRIPTIVO EMPRESA 2

        -- sin campos

    -- TITULO TITULO CAJAS EMPRESA 2

        -- sin campos

    -- TITULO CAJAS EMPRESA 2

        -- sin campos

    -- TITULO PAGINADOR

        -- sin campos

    -- TITULO MODAL EMPRESA 2

        -- sin campos

    -- TITULO MARCO MODAL EMPRESA 2

        -- sin campos

    -- TITULO BOTON CERRAR MODAL

        -- sin campos

    -- TITULO CODIGO MODAL 

        -- sin campos

    -- TITULO TITULO MODAL

        -- sin campos

    -- TITULO SUBTITULO MODAL

        -- sin campos

    -- TITULO IMAGEN MODAL

        -- sin campos

    -- TITULO DESCRIPCION MODAL

        -- sin campos

    -- TITULO TABLA FICHA TECNICA

        -- sin campos

    -- TITULO CREADO EN MODAL

        -- sin campos


-- ------------------------------------------------
-- Estructura de tabla para la tabla `empresa_3` --
-- ------------------------------------------------

    -- TITULO SECCION EMPRESA 3
    
        -- sin campos

    -- TITULO TEXTO DESCRIPTIVO EMPRESA 3

        -- sin campos

    -- TITULO TITULO CAJAS EMPRESA 3

        -- sin campos

    -- TITULO CAJAS EMPRESA 3

        -- sin campos

    -- TITULO PAGINADOR

        -- sin campos

    -- TITULO MODAL EMPRESA 3

        -- sin campos

    -- TITULO MARCO MODAL EMPRESA 3

        -- sin campos

    -- TITULO BOTON CERRAR MODAL

        -- sin campos

    -- TITULO CODIGO MODAL 

        -- sin campos

    -- TITULO TITULO MODAL

        -- sin campos

    -- TITULO SUBTITULO MODAL

        -- sin campos

    -- TITULO IMAGEN MODAL

        -- sin campos

    -- TITULO DESCRIPCION MODAL

        -- sin campos

    -- TITULO TABLA FICHA TECNICA

        -- sin campos

    -- TITULO CREADO EN MODAL

        -- sin campos


-- ------------------------------------------------
-- Estructura de tabla para la tabla `empresa_4` --
-- ------------------------------------------------

    -- TITULO SECCION EMPRESA 4
    
        -- sin campos

    -- TITULO TEXTO DESCRIPTIVO EMPRESA 4

        -- sin campos

    -- TITULO TITULO CAJAS EMPRESA 4

        -- sin campos

    -- TITULO CAJAS EMPRESA 4

        -- sin campos

    -- TITULO PAGINADOR

        -- sin campos

    -- TITULO MODAL EMPRESA 4

        -- sin campos

    -- TITULO MARCO MODAL EMPRESA 4

        -- sin campos

    -- TITULO BOTON CERRAR MODAL

        -- sin campos

    -- TITULO CODIGO MODAL 

        -- sin campos

    -- TITULO TITULO MODAL

        -- sin campos

    -- TITULO SUBTITULO MODAL

        -- sin campos

    -- TITULO IMAGEN MODAL

        -- sin campos

    -- TITULO DESCRIPCION MODAL

        -- sin campos

    -- TITULO TABLA FICHA TECNICA

        -- sin campos

    -- TITULO CREADO EN MODAL

        -- sin campos
    

-- ------------------------------------------------
-- Estructura de tabla para la tabla `empresa_5` --
-- ------------------------------------------------

    -- TITULO SECCION EMPRESA 5
    
        -- sin campos

    -- TITULO TEXTO DESCRIPTIVO EMPRESA 5

        -- sin campos

    -- TITULO TITULO CAJAS EMPRESA 5

        -- sin campos

    -- TITULO CAJAS EMPRESA 5

        -- sin campos

    -- TITULO PAGINADOR

        -- sin campos

    -- TITULO MODAL EMPRESA 5

        -- sin campos

    -- TITULO MARCO MODAL EMPRESA 5

        -- sin campos

    -- TITULO BOTON CERRAR MODAL

        -- sin campos

    -- TITULO CODIGO MODAL 

        -- sin campos

    -- TITULO TITULO MODAL

        -- sin campos

    -- TITULO SUBTITULO MODAL

        -- sin campos

    -- TITULO IMAGEN MODAL

        -- sin campos

    -- TITULO DESCRIPCION MODAL

        -- sin campos

    -- TITULO TABLA FICHA TECNICA

        -- sin campos

    -- TITULO CREADO EN MODAL

        -- sin campos


-- ------------------------------------------------
-- Estructura de tabla para la tabla `empresa_6` --
-- ------------------------------------------------

    -- TITULO SECCION EMPRESA 6
    
        -- sin campos

    -- TITULO TEXTO DESCRIPTIVO EMPRESA 6

        -- sin campos

    -- TITULO TITULO CAJAS EMPRESA 6

        -- sin campos

    -- TITULO CAJAS EMPRESA 6

        -- sin campos

    -- TITULO PAGINADOR

        -- sin campos

    -- TITULO MODAL EMPRESA 6

        -- sin campos

    -- TITULO MARCO MODAL EMPRESA 6

        -- sin campos

    -- TITULO BOTON CERRAR MODAL

        -- sin campos

    -- TITULO CODIGO MODAL 

        -- sin campos

    -- TITULO TITULO MODAL

        -- sin campos

    -- TITULO SUBTITULO MODAL

        -- sin campos

    -- TITULO IMAGEN MODAL

        -- sin campos

    -- TITULO DESCRIPCION MODAL

        -- sin campos

    -- TITULO TABLA FICHA TECNICA

        -- sin campos

    -- TITULO CREADO EN MODAL

        -- sin campos


-- -----------------------------------------------------
-- Estructura de tabla para la tabla `redes_sociales` --
-- -----------------------------------------------------

    -- TITULO REDES SOCIALES

        -- sin campos


-- -----------------------------------------------
-- Estructura de tabla para la tabla `whatsapp` --
-- -----------------------------------------------

    -- TITULO OBTENCION DE DATOS

        -- sin campos

    -- TITULO LOGOS (FALLBACKS)
    
        -- sin campos

    -- TITULO VALORES POR DEFECTO

        -- sin campos

    -- TITULO VARIABLES CSS (CONFIG DESDE BD)

        -- sin campos

    -- TITULO INTERFAZ VISUAL WHATSAPP

        -- sin campos

    -- TITULO VENTANA QR

        -- sin campos

    -- TITULO VENTANA PRINCIPAL DEL CHAT

        -- sin campos

    -- TITULO CONFIGURACION PARA JAVASCRIPT

        -- sin campos

    -- TITULO ARCHIVO JAVASCRIPT

        -- sin campos
    



-- ------------------------------------------------------------------------------------------------------------
-- -------------------------------- FIN ITred Spa Base de Datos tecsol_bd .SQL --------------------------------
-- ------------------------------------------------------------------------------------------------------------ --

-- 40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT;
-- 40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS;
-- 40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION;


-- Sitio Web Creado por ITred Spa.
-- Direccion: Guido Reni #4190
-- Pedro Aguirre Cerda - Santiago - Chile
-- contacto@itred.cl o itred.spa@gmail.com
-- https://www.itred.cl
-- Creado, Programado y Diseñado por ITred Spa.
-- BPPJ
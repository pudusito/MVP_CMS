-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Servidor: localhost:3306
-- Tiempo de generación: 26-03-2026 a las 17:36:39
-- Versión del servidor: 10.6.22-MariaDB-cll-lve
-- Versión de PHP: 8.3.26

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `tecsolsp_tecsol_bd`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `formulario_contacto`
--

CREATE TABLE `formulario_contacto` (
  `id` int(11) NOT NULL,
  `nombre_apellido` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `mensaje` varchar(1000) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `marcas`
--

CREATE TABLE `marcas` (
  `id` int(11) NOT NULL,
  `nombre` varchar(255) NOT NULL,
  `imagen` varchar(255) DEFAULT NULL,
  `descripcion` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

--
-- Volcado de datos para la tabla `marcas`
--

INSERT INTO `marcas` (`id`, `nombre`, `imagen`, `descripcion`) VALUES
(1, 'Presion', 'imagenes/programa/inicio/inicio_contenido/logo_presion.png', 'descripcion modificada manualmente, lorem ipsum dolor sit amet, consectetur adipisscing elit. Donec a diam lectus. Sed sit amet ipsum mauris. Maecenas congue ligula ac quam viverra nec consectetur ante hendrerit. Donec et mollis dolor. Praesent et diam eget libero egestas mattis sit amet vitae augue. Nam tincidunt congue enim, ut porta lorem lacinia consectetur. Donec ut libero sed arcu vehicula ultricies a non tortor. Lorem ipsum dolor sit amet, consectetur adipiscing elit. Aenean ut gravida lo'),
(2, 'Siemens', 'imagenes/programa/inicio/inicio_contenido/logo_siemens.png', 'prueba'),
(3, 'Abb', 'imagenes/programa/inicio/inicio_contenido/logo_abb.png', ''),
(4, 'Allen', 'imagenes/programa/inicio/inicio_contenido/logo_allen.png', ''),
(5, 'Schneider', 'imagenes/programa/inicio/inicio_contenido/logo_schneider.png', ''),
(6, 'Eaton', 'imagenes/programa/inicio/inicio_contenido/logo_eaton.png', ''),
(92, 'Prueba_marca', 'imagenes/inicio_sesion/seguridad/perfil_usuario/programa/subir_marcas/albino.jpeg', 'esta es una descripcion añadida manualmente desde el panel administrativo');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `marcas_seleccionadas`
--

CREATE TABLE `marcas_seleccionadas` (
  `id` int(11) NOT NULL,
  `item` varchar(50) NOT NULL,
  `marca_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

--
-- Volcado de datos para la tabla `marcas_seleccionadas`
--

INSERT INTO `marcas_seleccionadas` (`id`, `item`, `marca_id`) VALUES
(1, 'empresa_1', 1),
(3, 'empresa_3', 3),
(4, 'empresa_4', 4),
(5, 'empresa_5', 5),
(6, 'empresa_6', 6),
(101, 'empresa_2', 2);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos`
--

CREATE TABLE `productos` (
  `id` int(11) NOT NULL,
  `marca_id` int(11) NOT NULL,
  `codigo` varchar(255) DEFAULT NULL,
  `titulo` varchar(255) NOT NULL,
  `subtitulo` varchar(255) DEFAULT NULL,
  `imagen` varchar(1000) DEFAULT NULL,
  `descripcion` text DEFAULT NULL,
  `creado_en` datetime DEFAULT NULL,
  `tabla` text DEFAULT NULL,
  `mostrar_tabla` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

--
-- Volcado de datos para la tabla `productos`
--

INSERT INTO `productos` (`id`, `marca_id`, `codigo`, `titulo`, `subtitulo`, `imagen`, `descripcion`, `creado_en`, `tabla`, `mostrar_tabla`) VALUES
(76, 1, 'test', 'test', 'test', 'imagenes/programa/productos/item/albino.jpeg', 'test', '2026-03-26 13:07:04', 'Modelo: Ejemplo 123\r\nMaterial: Aluminio\r\nPeso: 2 kg', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `redes_sociales`
--

CREATE TABLE `redes_sociales` (
  `id` int(11) NOT NULL,
  `imagen_url` varchar(255) NOT NULL,
  `url_destino` varchar(255) DEFAULT '#',
  `texto_alternativo` varchar(64) DEFAULT '',
  `activo` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

--
-- Volcado de datos para la tabla `redes_sociales`
--

INSERT INTO `redes_sociales` (`id`, `imagen_url`, `url_destino`, `texto_alternativo`, `activo`) VALUES
(1, 'imagenes/programa/redes_sociales/redes_sociales_img1.png', '', 'Facebook', 1),
(2, 'imagenes/programa/redes_sociales/redes_sociales_img2.png', '', 'Instagram', 1),
(3, 'imagenes/programa/redes_sociales/redes_sociales_img3.png', '', 'Twitter', 1),
(4, 'imagenes/programa/redes_sociales/redes_sociales_img4.png', '', 'LinkedIn', 1),
(5, 'imagenes/programa/redes_sociales/redes_sociales_img5.png', '', 'YouTube', 1),
(6, 'imagenes/programa/redes_sociales/redes_sociales_img6.png', '', 'TikTok', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `usuario` varchar(50) NOT NULL,
  `contrasena` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`usuario`, `contrasena`) VALUES
('super_administrador', 'super_administrador'),
('administrador', 'administrador'),
('usuario', 'usuario'),
('usuario_basico', 'usuario_basico');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `whatsapp`
--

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

--
-- Volcado de datos para la tabla `whatsapp`
--

INSERT INTO `whatsapp` (`id`, `telefono`, `texto_boton`, `style_texto_boton`, `logo_chat`, `imagen_redonda`, `titulo_chat`, `style_titulo_chat`, `mensaje`, `style_mensaje`, `created_at`, `updated_at`, `texto_boton_chat`, `style_texto_boton_chat`, `color`, `color_fondo_ventana`, `color_burbuja`, `color_boton_chat`, `color_qr`, `color_texto_boton`, `tam_boton`, `tam_logo_boton`, `tam_logo_chat`, `tam_texto_flotante`, `tam_titulo_chat`, `tam_mensaje`, `anim_boton`, `color_texto_mensaje`, `color_texto_flotante`, `color_titulo_chat`, `tam_chat_ancho`, `tam_header_padding`, `tam_chat_alto`, `color_cerrar_fondo`, `tam_cerrar`, `fondo_ventana_chat_imagen`, `fondo_ventana_chat_imagen_activa`, `fondo_ventana_chat_posicion_x`, `fondo_ventana_chat_posicion_y`, `fondo_ventana_chat_zoom`) VALUES
(1, '56929309693', 'TECSOL', 'cursor: text;', '/imagenes/programa/whatsapp/whatsapp_icon.png', '/imagenes/inicio_sesion/seguridad/perfil_usuario/programa/whatsapp/nuevas_fotos/imagen_redonda_file_20260321_185931_2180.png', 'Tecsol Spa.', 'cursor: text;', 'Para contactarnos has click en \"Abrir Chat\"', 'cursor: text; font-weight: 700;', '2026-02-03 17:56:37', '2026-03-21 21:59:31', 'Abrir Chat', 'cursor: text;', '#002949', '#FFFFFF', '#80FF80', '#002949', '#25d366', '#FFFFFF', 56, 58, 34, 14, 14, 17, 'ninguna', '#000000', '#B8FFC7', '#FFFFFF', 320, 10, 200, '#002949', 21, '/imagenes/inicio_sesion/seguridad/perfil_usuario/programa/whatsapp/nuevas_fotos/fondo_ventana_chat_file_20260316_144228_8619.jpg', 1, 50, 50, 100);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `formulario_contacto`
--
ALTER TABLE `formulario_contacto`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `marcas`
--
ALTER TABLE `marcas`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `marcas_seleccionadas`
--
ALTER TABLE `marcas_seleccionadas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `item` (`item`),
  ADD KEY `marca_id` (`marca_id`);

--
-- Indices de la tabla `productos`
--
ALTER TABLE `productos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `marca_id` (`marca_id`);

--
-- Indices de la tabla `redes_sociales`
--
ALTER TABLE `redes_sociales`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `whatsapp`
--
ALTER TABLE `whatsapp`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `formulario_contacto`
--
ALTER TABLE `formulario_contacto`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `marcas`
--
ALTER TABLE `marcas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=93;

--
-- AUTO_INCREMENT de la tabla `marcas_seleccionadas`
--
ALTER TABLE `marcas_seleccionadas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=112;

--
-- AUTO_INCREMENT de la tabla `productos`
--
ALTER TABLE `productos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=77;

--
-- AUTO_INCREMENT de la tabla `redes_sociales`
--
ALTER TABLE `redes_sociales`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT de la tabla `whatsapp`
--
ALTER TABLE `whatsapp`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `marcas_seleccionadas`
--
ALTER TABLE `marcas_seleccionadas`
  ADD CONSTRAINT `marcas_seleccionadas_ibfk_1` FOREIGN KEY (`marca_id`) REFERENCES `marcas` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `productos`
--
ALTER TABLE `productos`
  ADD CONSTRAINT `productos_ibfk_1` FOREIGN KEY (`marca_id`) REFERENCES `marcas` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

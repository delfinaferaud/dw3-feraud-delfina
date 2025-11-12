-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 17-07-2025 a las 01:51:01
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `dw3_feraud_delfina`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `autores`
--

CREATE TABLE `autores` (
  `autor_id` int(10) UNSIGNED NOT NULL,
  `nombre` varchar(45) NOT NULL,
  `apellido` varchar(45) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `autores`
--

INSERT INTO `autores` (`autor_id`, `nombre`, `apellido`) VALUES
(6, 'Eduardo', 'Sacheri'),
(2, 'Elena', 'Ferrante'),
(13, 'Gabriel', 'Rolón'),
(1, 'George', 'Orwell'),
(11, 'Samanta', 'Schwelbin'),
(3, 'Suzzane', 'Collins'),
(12, 'Viktor', 'Frankl');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `carritos`
--

CREATE TABLE `carritos` (
  `carrito_id` int(10) UNSIGNED NOT NULL,
  `usuario_fk` int(10) UNSIGNED NOT NULL,
  `total` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `carritos`
--

INSERT INTO `carritos` (`carrito_id`, `usuario_fk`, `total`) VALUES
(1, 10, 72500),
(2, 10, 32000),
(3, 13, 50450),
(4, 14, 109350);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `carritos_tienen_libros`
--

CREATE TABLE `carritos_tienen_libros` (
  `carrito_final_id` int(10) UNSIGNED NOT NULL,
  `libro_fk` bigint(19) UNSIGNED NOT NULL,
  `carrito_fk` int(10) UNSIGNED NOT NULL,
  `cantidad` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `carritos_tienen_libros`
--

INSERT INTO `carritos_tienen_libros` (`carrito_final_id`, `libro_fk`, `carrito_fk`, `cantidad`) VALUES
(1, 11, 1, 1),
(2, 9, 1, 1),
(3, 10, 2, 1),
(4, 15, 3, 1),
(5, 12, 3, 1),
(6, 15, 4, 2),
(7, 10, 4, 1),
(8, 12, 4, 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `generos`
--

CREATE TABLE `generos` (
  `genero_id` int(10) UNSIGNED NOT NULL,
  `genero` varchar(45) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `generos`
--

INSERT INTO `generos` (`genero_id`, `genero`) VALUES
(1, 'Ciencia ficción'),
(3, 'Distopía'),
(6, 'Fantasía'),
(7, 'Ficción moderna y contemporánea'),
(5, 'Novela'),
(2, 'Novela histórica'),
(8, 'Psicología'),
(4, 'Terror');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `libros`
--

CREATE TABLE `libros` (
  `libro_id` bigint(19) UNSIGNED NOT NULL,
  `isbn` varchar(13) NOT NULL,
  `autor_fk` int(10) UNSIGNED NOT NULL,
  `titulo` varchar(200) NOT NULL,
  `imagen` varchar(255) DEFAULT NULL,
  `sinopsis` text NOT NULL,
  `precio` double DEFAULT NULL,
  `anio_publicacion` year(4) DEFAULT NULL,
  `editorial` varchar(45) NOT NULL,
  `formato` varchar(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `libros`
--

INSERT INTO `libros` (`libro_id`, `isbn`, `autor_fk`, `titulo`, `imagen`, `sinopsis`, `precio`, `anio_publicacion`, `editorial`, `formato`) VALUES
(9, '9789878120225', 3, 'Sinsajo', '20250624014716_9789878120225.jpg', 'Katniss Everdeen ha sobrevivido dos veces a los Juegos del Hambre, pero no está a salvo. La revolución se extiende y, al parecer, todos han tenido algo que ver en el meticuloso plan, todos excepto Katniss. Aun así su papel en la batalla final es el más importante de todos. Katniss debe convertirse en el Sinsajo, en el símbolo de la rebelión… a cualquier precio. La crítica ha dicho: «El desenlace de la trilogía Los Juegos del Hambre de Collins consigue una hazaña muy poco común, la última entrega es la mejor». Publishers Weekly', 38000, '2021', 'RBA-MOLINO', 'Físico'),
(10, '9789877693898', 11, 'El buen mal', '20250624021655_9789877693898_3cb2474a-0d59-47e6-83f6-394db7d0cf01.jpg', '«Samanta Schweblin, la maestra del cuento contemporaneo latinoamericano, regresa con un libro destinado a convertirse en un clasico global. Magneticos e irresistibles. En cada uno de los cuentos de El buen mal, Samanta Schweblin nos abduce a otra dimension donde quedamos en contacto intimo con sus personajes. Encandilados por el fulgor de la inminente tragedia, vulnerables y profundamente humanos, advierten cuanto podria transformarlos la irrupcion de lo inesperado. A algunos los dejara de pie frente al dolor, a otros dialogando con la culpa y a todos atravesados por la incertidumbre. Importa saber que es verdad? Se trata, de principio a fin, de ser participes de un fenomenal artificio literario. Con inedita perspicacia, Schweblin intuye el punto de quiebre de una voluntad, la intensidad premonitoria de un temblor y la lejania que impone la ternura. Conoce la mejor de las infinitas posibilidades de una historia y el modo de encajar las piezas de una trama para dar con un gran relato que se hunda y proyecte, oscurezca e ilumine el dia a dia de la epoca y el alma de quienes la habitan. En su literatura, premiada internacionalmente, los filos entre realidad y ensueo deslumbran como los de un cuchillo.»', 32000, '2024', 'Random House', 'Físico'),
(11, '9789878121383', 3, 'Amanecer en la cosecha', '20250624021910_juegos.jpg', '«Llega la increible quinta entrega de la saga Los Juegos del Hambre! Cuando te roban todo lo que amas, queda algo por lo que luchar? Amanece el dia de los Quincuagesimos Juegos del Hambre y el miedo atenaza a los distritos de Panem. Este ao, en honor al Vasallaje de los Veinticinco, se llevaran de sus hogares al doble de tributos. En el Distrito 12, Haymitch Abernathy intenta no pensar demasiado en sus probabilidades. Lo unico que le importa es que se acabe el dia para poder estar con su chica. Cuando anuncian el nombre de Haymitch, todos sus sueos se rompen en pedazos. Lo separan de su familia y de su amada, y lo envian al Capitolio con los otros tres tributos del Distrito 12: una amiga que es casi como una hermana pequea para el, un chico obsesionado con analizar apuestas y la chica mas estirada de la ciudad. Cuando empiezan los Juegos, Haymitch comprende que en el Capitolio quieren que fracase. Sin embargo, algo dentro de el desea luchar. y que el eco de esa lucha llegue mucho mas alla de la mortifera arena.»', 34500, '2024', 'RBA-MOLINO', 'Físico'),
(12, '9788425432026', 12, 'El hombre en busca de sentido', '20250624024141_a12e0590-07de-49b1-b60d-2e2963fd90dc.jpg', 'El doctor Frankl, psiquiatra y escritor, suele preguntar a sus pacientes aquejados de múltiples padecimientos: «¿Por qué no se suicida usted?» Y muchas veces, de las respuestas extrae una orientación para la psicoterapia a aplicar: a éste, lo que le ata a la vida son los hijos; al otro, un talento, una habilidad sin explotar; a un tercero, quizás, sólo unos cuantos recuerdos que merece la pena rescatar del olvido. Tejer estas tenues hebras de vidas rotas en una urdimbre firme, coherente, significativa y responsable es el objeto con que se enfrenta la logoterapia.\r\n\r\nEn esta obra, Viktor E. Frankl explica la experiencia que le llevó al descubrimiento de la logoterapia. Prisionero, durante mucho tiempo, en los desalmados campos de concentración, él mismo sintió en su propio ser lo que significaba una existencia desnuda. ¿Cómo pudo él que todo lo había perdido, que había visto destruir todo lo que valía la pena, que padeció hambre, frío, brutalidades sin fin, que tantas veces estuvo a punto del exterminio, cómo pudo aceptar que la vida fuera digna de vivirla? El psiquiatra que personalmente ha tenido que enfrentarse a tales rigores merece que se le escuche, pues nadie como él para juzgar nuestra condición humana sabia y compasivamente. Las palabras del doctor Frankl alcanzan un temple sorprendentemente esperanzador sobre la capacidad humana de trascender sus dificultades y descubrir la verdad.', 23550, '2016', 'Herder', 'Físico'),
(15, '9789878220079', 13, 'El duelo (cuando el dolor se hace carne)', '20250717014317_9789878220079.jpg', 'Gabriel Rolón nos invita en El Duelo a transitar el camino de la pérdida, a dialogar acerca de la muerte (la propia, la de los que amamos) sin rodeos. Pero también nos pone cara a cara frente a la falta imprevista de aquello que nos sostiene anclados a la vida. La perdida de un trabajo, una pareja, un hogar, del reconocimiento de un otro y hasta de la juventud nos empujan al duelo. Y es ahí, en ese soplo en el que el dolor se hace carne y la pena se devora las palabras, donde el autor comparte su reflexión aguda, certera, siempre lúcida.', 26900, '2023', 'Booket', 'Físico');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `libros_tienen_generos`
--

CREATE TABLE `libros_tienen_generos` (
  `libro_fk` bigint(19) UNSIGNED NOT NULL,
  `genero_fk` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `libros_tienen_generos`
--

INSERT INTO `libros_tienen_generos` (`libro_fk`, `genero_fk`) VALUES
(9, 1),
(9, 3),
(10, 7),
(11, 1),
(11, 3),
(12, 8),
(15, 8);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `roles`
--

CREATE TABLE `roles` (
  `rol_id` tinyint(3) UNSIGNED NOT NULL,
  `nombre` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `roles`
--

INSERT INTO `roles` (`rol_id`, `nombre`) VALUES
(1, 'Administrador'),
(2, 'usuario');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `usuario_id` int(10) UNSIGNED NOT NULL,
  `rol_fk` tinyint(3) UNSIGNED NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`usuario_id`, `rol_fk`, `email`, `password`) VALUES
(10, 2, 'juanaperez@gmail.com', '$2y$10$kmEqxOfO3C1V/zXL1VRnpuf9H.4EnTVrZaJ0ZbTGSK3FI.eAX0EHS'),
(12, 1, 'delfi.feraud@mail.com', '$2y$10$xAQGMLowmnliLcBacYeLGOLiFTDv5QlwDvyqvhPZQdBxUj1.Kp3ha'),
(13, 2, 'hola@mail.com', '$2y$10$HzDv3uO0EJiaaD6OZNxJnexjOAGuECb3z.ZMcdeYAGwqWHydEUfrO'),
(14, 2, 'delfina.feraud@davinci.edu.ar', '$2y$10$SJEaUY3LAj8szdUxqQUSdu9q8qe26xNBAeHK8175BlEZtASnQF/rW'),
(15, 2, 'prueba@123.com', '$2y$10$YFGGEslKwKOyYbzpoXygpOpptxK3bo5BTRw7yateQ/3EEQxQMrArC');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `autores`
--
ALTER TABLE `autores`
  ADD PRIMARY KEY (`autor_id`),
  ADD UNIQUE KEY `autor_unico` (`nombre`,`apellido`);

--
-- Indices de la tabla `carritos`
--
ALTER TABLE `carritos`
  ADD PRIMARY KEY (`carrito_id`),
  ADD KEY `usuario_fk_idx` (`usuario_fk`);

--
-- Indices de la tabla `carritos_tienen_libros`
--
ALTER TABLE `carritos_tienen_libros`
  ADD PRIMARY KEY (`carrito_final_id`),
  ADD KEY `libro_fk_idx` (`libro_fk`),
  ADD KEY `carrito_fk_idx` (`carrito_fk`);

--
-- Indices de la tabla `generos`
--
ALTER TABLE `generos`
  ADD PRIMARY KEY (`genero_id`),
  ADD UNIQUE KEY `genero_unico` (`genero`);

--
-- Indices de la tabla `libros`
--
ALTER TABLE `libros`
  ADD PRIMARY KEY (`libro_id`),
  ADD UNIQUE KEY `isbn` (`isbn`),
  ADD KEY `libros_autores_fk_idx` (`autor_fk`);

--
-- Indices de la tabla `libros_tienen_generos`
--
ALTER TABLE `libros_tienen_generos`
  ADD PRIMARY KEY (`libro_fk`,`genero_fk`),
  ADD KEY `fk_libros_has_generos_generos1_idx` (`genero_fk`);

--
-- Indices de la tabla `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`rol_id`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`usuario_id`),
  ADD UNIQUE KEY `email_UNIQUE` (`email`),
  ADD KEY `fk_usuarios_roles1_idx` (`rol_fk`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `autores`
--
ALTER TABLE `autores`
  MODIFY `autor_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT de la tabla `carritos`
--
ALTER TABLE `carritos`
  MODIFY `carrito_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `carritos_tienen_libros`
--
ALTER TABLE `carritos_tienen_libros`
  MODIFY `carrito_final_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de la tabla `generos`
--
ALTER TABLE `generos`
  MODIFY `genero_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de la tabla `libros`
--
ALTER TABLE `libros`
  MODIFY `libro_id` bigint(19) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT de la tabla `roles`
--
ALTER TABLE `roles`
  MODIFY `rol_id` tinyint(3) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `usuario_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `carritos`
--
ALTER TABLE `carritos`
  ADD CONSTRAINT `usuario_fk` FOREIGN KEY (`usuario_fk`) REFERENCES `usuarios` (`usuario_id`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Filtros para la tabla `carritos_tienen_libros`
--
ALTER TABLE `carritos_tienen_libros`
  ADD CONSTRAINT `carrito_fk` FOREIGN KEY (`carrito_fk`) REFERENCES `carritos` (`carrito_id`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  ADD CONSTRAINT `libro_fk` FOREIGN KEY (`libro_fk`) REFERENCES `libros` (`libro_id`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Filtros para la tabla `libros`
--
ALTER TABLE `libros`
  ADD CONSTRAINT `libros_autores_fk` FOREIGN KEY (`autor_fk`) REFERENCES `autores` (`autor_id`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Filtros para la tabla `libros_tienen_generos`
--
ALTER TABLE `libros_tienen_generos`
  ADD CONSTRAINT `fk_libros_has_generos_generos1` FOREIGN KEY (`genero_fk`) REFERENCES `generos` (`genero_id`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  ADD CONSTRAINT `fk_libros_has_generos_libros1` FOREIGN KEY (`libro_fk`) REFERENCES `libros` (`libro_id`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Filtros para la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD CONSTRAINT `roles_fk` FOREIGN KEY (`rol_fk`) REFERENCES `roles` (`rol_id`) ON DELETE NO ACTION ON UPDATE NO ACTION;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

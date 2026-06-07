-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Jun 07, 2026 at 05:09 AM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `grupo_alabanza`
--

-- --------------------------------------------------------

--
-- Table structure for table `amigos`
--

CREATE TABLE `amigos` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `amigo_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `amigos`
--

INSERT INTO `amigos` (`id`, `usuario_id`, `amigo_id`, `created_at`) VALUES
(1, 1, 2, '2026-06-05 15:07:00'),
(2, 2, 1, '2026-06-05 15:07:00'),
(3, 1, 4, '2026-06-05 21:03:21'),
(4, 4, 1, '2026-06-05 21:03:21'),
(5, 1, 5, '2026-06-05 21:03:41'),
(6, 5, 1, '2026-06-05 21:03:41'),
(7, 1, 6, '2026-06-05 21:03:55'),
(8, 6, 1, '2026-06-05 21:03:55');

-- --------------------------------------------------------

--
-- Table structure for table `canciones`
--

CREATE TABLE `canciones` (
  `id` int(11) NOT NULL,
  `titulo` varchar(200) NOT NULL,
  `artista` varchar(100) DEFAULT NULL,
  `tono` varchar(10) DEFAULT NULL,
  `letra` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `canciones`
--

INSERT INTO `canciones` (`id`, `titulo`, `artista`, `tono`, `letra`, `created_at`) VALUES
(5, 'Como David', 'MonteSanto', 'Am', '[Intro]\nAm\n \n[Verse]\nAm                    Em       E\nAlzaré mis ojos a los montes De dónde\n      F               Am\nvendrá mi socorro Mi socorro viene de\n  Em      E                     F\nJehová Que hizo los cielos y la tierra\n             F\nNo se dormirá\n        G\nEl que guarda mi alma\n     E                Am\nPor siempre me defenderá\n G         F\nNo se cansará\n       G\nEl que guarda mi alma\nE\nDe día y de noche\nE\nDesde ahora y para siempre, Amen\n \n[Solo]\nAm\n \n[Chorus]\n       Am         C\nHaré así, como David\n    Dm                   E\nMe reiré del gigante que venga contra mí\n      Am             C\nMi alabanza, será mi arma\n        Dm                   E\nCuando levanto mis manos Él gana mis batallas\n  F               E\nY como David escribió este Salmo Ahora\n            E          F  E\nLo tomo y lo vuelvo mi canto\n \n[Verse]\nAm                    Em       E\nAlzaré mis ojos a los montes De dónde\n      F               Am\nvendrá mi socorro Mi socorro viene de\n  Em      E                     F\nJehová Que hizo los cielos y la tierra\n             F\nNo se dormirá\n        G\nEl que guarda mi alma\n     E                Am\nPor siempre me defenderá\n G         F\nNo se cansará\n       G\nEl que guarda mi alma\nE\nDe día y de noche\nE\nDesde ahora y para siempre\n \n[Chorus]\n       Am         C\nHaré así, como David\n    Dm                   E\nMe reiré del gigante que venga contra mí\n      Am             C\nMi alabanza, será mi arma\n        Dm                   E\nCuando levanto mis manos Él gana mis batallas\n  F               E\nY como David escribió este Salmo Ahora\n            E          F  E\nLo tomo y lo vuelvo mi canto\n \n[Interlude]\nAm F   Am     x2\nF E Am\n \n[Bridge]\n             Am       F       Am\nMientras le alabo Él pelea mis batallas\n             Am       F       Am\nMientras le alabo Él pelea mis batallas\n           Am            F      Am\nNo es con mis fuerzas que yo venceré Es\n      F                  E\npor Su Espíritu que tiene Poder\n \n             Am       F       Am\nMientras le alabo Él pelea mis batallas\n             Am       F       Am\nMientras le alabo Él pelea mis batallas\n           Am            F      Am\nNo es con mis fuerzas que yo venceré Es\n      F                  E\npor Su Espíritu que tiene Poder\n \n[Rap]\nAm                            C\nAlzaré mis ojos a los montes, mi Socorro\n                Dm\nviene de donde, viene de Jehová\n           E\nQue hizo los cielos, la tierra y del polvo a este hombre\nAm                      C\nSi se levanta Goliat JA Mi honda y mi\n               D\npiedra verá Ja Mi alabanza es mi arma de\nEm\nguerra A mi me protege papa\nAm                                    C\nEn la prueba estoy chill Danzo libre como\n            Dm\nDavid Así me critiquen y tilden de loco Por\nEm\ncausa de el, me haré más vil\nEm                                      C\nHay fiesta en el desierto, Ese Gigante se va\n                 D                   E\npal suelo Ese gigante se va pal suelo\n \n[Chorus]\n       Am         C\nHaré así, como David\n    Dm                   E\nMe reiré del gigante que venga contra mí\n      Am             C\nMi alabanza, será mi arma\n        Dm                   E\nCuando levanto mis manos Él gana mis batallas\n  F               E\nY como David escribió este Salmo Ahora\n            E          F  E\nLo tomo y lo vuelvo mi canto\n  F               E\nY como David escribió este Salmo Ahora\n            E          F  E\nLo tomo y lo vuelvo mi canto', '2026-06-05 01:03:46'),
(7, 'Danzando', 'Christine D´Clario y Miel San Marcos', 'Bm', '[Verso 1]\n           Bm        G\nTu palabra dice\n           D            A            Bm        G\nQue aunque pase por el fuego, no me quemaré\n     D            A              Bm        G\nY si paso por las aguas, no me ahogaré\n       D           A              Bm        G\nAunque haya oscuridad, con fe, caminaré\n        D              A\nPues Tú siempre vas conmigo\n\n\n[Verso 2]\n           Bm        G\nTu palabra dice\n       D            A            Bm        G\nNo hay justo que Tú hayas desamparado\n     D              A               Bm        G\nEres pan para el hambriento y necesitado\n      D           A           Bm        G\nEn mi mesa nunca, nunca ha faltado\n      D                A\nTú provees y no has fallado\n\n\n[Pre-Coro]\nG         F#\nYo no temeré\nG              F#\nTu promesa es fiel\n\n\n   G                  F#\n   Yo    no       temeré\n\n   G                   F#\n   Tu  promesa  es   fiel                              \n\n[Coro]\n   Bm       G        D          A\nTu yugo es fácil, ligera es Tu carga\n     Bm       G      D     A\nTe entrego mi vida y mi alabanza\n     Bm       G          D     A\nMi escudo, mi fuerza, mi seguridad\n    G               F#\nCon Cristo camino y estoy\n                      Bm    \nDanzando en cada temporada\n   A                        Bm      \n       Danzando en cada temporada           \n   A                        Bm\n       Danzando en cada temporada\n   A                        Bm\n       Danzando en cada temporada\n\n\n[Estribillo]\n                      Bm             A\n   Danzando cada Temporada\n                       Bm             A\n    Danzando cada Temporada\n\n\n[PARTE DEL RAP]\n Bm - G - D - A\n', '2026-06-05 02:46:35'),
(8, 'El borde de su Manto', 'Alvarado', 'Am', 'Tono: Am\nAm             G                   F\nSi tan solo tocare el borde de su manto\nAm              G              F\nSi tan solo pudiera ver su rostro\nAm             G                 F\nSi tan solo pudiera tocar sus manos\nC        Dm      G\nLibre seria, yo se\nAm            G                    F\nSi tan solo tocare el borde de su manto\nAm             G          F\nSi tan solo pudiera oir su voz\nContinúa después del anuncio\n\nAm            G                F\nSi tan solo pudiera acercarme a el\nC       Dm      G\nLibre seria, yo se\n\nG                 C\nPorque delante de ti\n          E            Am\nSolo soy alguien que necesita\n  G            F      C\nUn toque del maestro\n              G   F\nPara ser liberado\nG                 C\nPorque delante de ti\n           G      E     Am\nSolo soy alguien que necesita\nG                   F\nUna mirada de mi salvador\n                  G\n...Su nombre es jesús\n\nC   E  Am   G    F     C          G\nJesus, jesus, jesus, nombre sin igual\n', '2026-06-05 21:05:43'),
(9, 'No hay Lugar mas Alto | Yeshua', 'Desconocido', '', 'Chorus 1 x2\n             C/E.        F\nNo hay lugar más alto\nG\nMás grande\n                       Am\nQue estar a tus pies\n                       G/B\nQue estar a tus pies\n\n\nBridge 1\n     F                   G\nY aquí permaneceré\nC                     Am\nPostrado a tus pies\n    F.                   G \nY aquí permaneceré\n        Am\nA los pies de Cristo\n\nChorus 3.X3\nC.         D.    Em.       Bm\nYeshua aaa aaaa aaaa\n\nPuente\n\n  F                   G\nY aquí permaneceré\nC                     Am\nPostrado a tus pies\n    F.                   G \nY aquí permaneceré\n        Am\nA los pies de Cristo\n\n\n', '2026-06-05 21:12:20');

-- --------------------------------------------------------

--
-- Table structure for table `eventos`
--

CREATE TABLE `eventos` (
  `id` int(11) NOT NULL,
  `nombre` varchar(200) NOT NULL,
  `fecha` date NOT NULL,
  `hora` time NOT NULL,
  `lugar` varchar(200) DEFAULT NULL,
  `descripcion` text DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `compartir_con` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `evento_canciones`
--

CREATE TABLE `evento_canciones` (
  `id` int(11) NOT NULL,
  `evento_id` int(11) NOT NULL,
  `cancion_id` int(11) NOT NULL,
  `orden` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `evento_invitados`
--

CREATE TABLE `evento_invitados` (
  `id` int(11) NOT NULL,
  `evento_id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `estado` enum('pendiente','confirmado','rechazado') DEFAULT 'pendiente',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `leida` tinyint(4) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `perfiles`
--

CREATE TABLE `perfiles` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `imagen` text DEFAULT NULL,
  `informacion` text DEFAULT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `perfiles`
--

INSERT INTO `perfiles` (`id`, `usuario_id`, `imagen`, `informacion`, `telefono`, `email`) VALUES
(1, 1, 'uploads/user_Daniel_1780621299.png', 'Administrador', '6563028476', 'imdanielmtzen@gmail.com'),
(2, 2, NULL, NULL, NULL, NULL),
(4, 4, NULL, NULL, NULL, NULL),
(5, 5, NULL, NULL, NULL, NULL),
(6, 6, NULL, NULL, NULL, NULL),
(7, 9, NULL, 'Miembro del grupo de alabanza', NULL, NULL),
(8, 10, NULL, 'Miembro del grupo de alabanza', NULL, NULL),
(9, 7, NULL, 'Miembro del grupo de alabanza', NULL, NULL),
(10, 8, NULL, 'Miembro del grupo de alabanza', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `solicitudes_amistad`
--

CREATE TABLE `solicitudes_amistad` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `amigo_id` int(11) NOT NULL,
  `estado` enum('pendiente','aceptada','rechazada') DEFAULT 'pendiente',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `solicitudes_amistad`
--

INSERT INTO `solicitudes_amistad` (`id`, `usuario_id`, `amigo_id`, `estado`, `created_at`, `updated_at`) VALUES
(1, 1, 2, 'aceptada', '2026-06-05 15:06:20', '2026-06-05 15:07:00'),
(2, 1, 4, 'aceptada', '2026-06-05 21:02:51', '2026-06-05 21:03:21'),
(3, 1, 5, 'aceptada', '2026-06-05 21:02:59', '2026-06-05 21:03:41'),
(4, 1, 6, 'aceptada', '2026-06-05 21:03:07', '2026-06-05 21:03:55');

-- --------------------------------------------------------

--
-- Table structure for table `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `clave` varchar(255) NOT NULL,
  `rol` varchar(50) DEFAULT 'Miembro'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `usuarios`
--

INSERT INTO `usuarios` (`id`, `nombre`, `clave`, `rol`) VALUES
(1, 'Daniel', '$2y$10$BDE6EJeDazjyGAQbrtCRn.IEtJHsTuajnynimCa.35Y/VvMafKhPm', 'Administrador'),
(2, 'Gabriel', '$2y$10$D5sZ7egOyYihL4kumkHmsO.IQm.pMJEkAf5vWuOHaXM4RYrNpl.d.', 'Administrador'),
(4, 'Mayra', '$2y$10$bMYhivov6.OIYc.pSwnJx.drQv6WIUgmiFmTG1boPIuCwXlD4IZsO', 'Miembro'),
(5, 'Fanny', '$2y$10$kG9wMbW8dNfZtJTPh.OX2.CVeA/x1wjnE.JG6K3wgJyLfBaE0zT4q', 'Miembro'),
(6, 'Briggitte', '$2y$10$Pp3FaF4l7hidPkqIRmZwzOR4xSXViGNWZ9853on54jzEDDKJZFzLq', 'Miembro'),
(7, 'Maria', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Miembro'),
(8, 'Pedro', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Miembro'),
(9, 'Ana', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Miembro'),
(10, 'Luis', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Miembro');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `amigos`
--
ALTER TABLE `amigos`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_amistad` (`usuario_id`,`amigo_id`),
  ADD KEY `amigo_id` (`amigo_id`);

--
-- Indexes for table `canciones`
--
ALTER TABLE `canciones`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `eventos`
--
ALTER TABLE `eventos`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `evento_canciones`
--
ALTER TABLE `evento_canciones`
  ADD PRIMARY KEY (`id`),
  ADD KEY `evento_id` (`evento_id`),
  ADD KEY `cancion_id` (`cancion_id`);

--
-- Indexes for table `evento_invitados`
--
ALTER TABLE `evento_invitados`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_invitacion` (`evento_id`,`usuario_id`),
  ADD KEY `usuario_id` (`usuario_id`);

--
-- Indexes for table `perfiles`
--
ALTER TABLE `perfiles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `usuario_id` (`usuario_id`);

--
-- Indexes for table `solicitudes_amistad`
--
ALTER TABLE `solicitudes_amistad`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_solicitud` (`usuario_id`,`amigo_id`),
  ADD KEY `amigo_id` (`amigo_id`);

--
-- Indexes for table `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nombre` (`nombre`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `amigos`
--
ALTER TABLE `amigos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `canciones`
--
ALTER TABLE `canciones`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `eventos`
--
ALTER TABLE `eventos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `evento_canciones`
--
ALTER TABLE `evento_canciones`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `evento_invitados`
--
ALTER TABLE `evento_invitados`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `perfiles`
--
ALTER TABLE `perfiles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `solicitudes_amistad`
--
ALTER TABLE `solicitudes_amistad`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `amigos`
--
ALTER TABLE `amigos`
  ADD CONSTRAINT `amigos_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `amigos_ibfk_2` FOREIGN KEY (`amigo_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `evento_canciones`
--
ALTER TABLE `evento_canciones`
  ADD CONSTRAINT `evento_canciones_ibfk_1` FOREIGN KEY (`evento_id`) REFERENCES `eventos` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `evento_canciones_ibfk_2` FOREIGN KEY (`cancion_id`) REFERENCES `canciones` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `evento_invitados`
--
ALTER TABLE `evento_invitados`
  ADD CONSTRAINT `evento_invitados_ibfk_1` FOREIGN KEY (`evento_id`) REFERENCES `eventos` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `evento_invitados_ibfk_2` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `solicitudes_amistad`
--
ALTER TABLE `solicitudes_amistad`
  ADD CONSTRAINT `solicitudes_amistad_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `solicitudes_amistad_ibfk_2` FOREIGN KEY (`amigo_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

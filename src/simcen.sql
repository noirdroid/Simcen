/*
 Navicat Premium Data Transfer

 Source Server         : ms
 Source Server Type    : MySQL
 Source Server Version : 100109
 Source Host           : localhost:3306
 Source Schema         : simcen

 Target Server Type    : MySQL
 Target Server Version : 100109
 File Encoding         : 65001

 Date: 10/10/2023 19:02:21
*/

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ----------------------------
-- Table structure for acciones
-- ----------------------------
DROP TABLE IF EXISTS `acciones`;
CREATE TABLE `acciones`  (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `Descripcion` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 5 ;

-- ----------------------------
-- Records of acciones
-- ----------------------------
INSERT INTO `acciones` VALUES (1, 'Adicionar');
INSERT INTO `acciones` VALUES (2, 'Modificar');
INSERT INTO `acciones` VALUES (3, 'Eliminar');
INSERT INTO `acciones` VALUES (4, 'Cancelar solicitud');

-- ----------------------------
-- Table structure for areas
-- ----------------------------
DROP TABLE IF EXISTS `areas`;
CREATE TABLE `areas`  (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre_area` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 19 ;

-- ----------------------------
-- Records of areas
-- ----------------------------
INSERT INTO `areas` VALUES (1, 'Proyectos Occidente');
INSERT INTO `areas` VALUES (2, 'Investigaciones');
INSERT INTO `areas` VALUES (3, 'Dirección Técnica');
INSERT INTO `areas` VALUES (4, 'Administración de Inversiones');
INSERT INTO `areas` VALUES (5, 'Pinar del Río');
INSERT INTO `areas` VALUES (6, 'Matanzas');
INSERT INTO `areas` VALUES (7, 'Villa Clara');
INSERT INTO `areas` VALUES (8, 'Camgüey');
INSERT INTO `areas` VALUES (9, 'Holguín');
INSERT INTO `areas` VALUES (10, 'Santiago de Cuba');
INSERT INTO `areas` VALUES (11, 'Recursos Humanos');
INSERT INTO `areas` VALUES (12, 'Dirección General');
INSERT INTO `areas` VALUES (13, 'Otras');
INSERT INTO `areas` VALUES (14, 'T.O.M.');
INSERT INTO `areas` VALUES (15, 'Proyectos para Turismo');
INSERT INTO `areas` VALUES (16, 'Turismo');
INSERT INTO `areas` VALUES (18, 'Area de alamar');

-- ----------------------------
-- Table structure for especialidades
-- ----------------------------
DROP TABLE IF EXISTS `especialidades`;
CREATE TABLE `especialidades`  (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 39 ;

-- ----------------------------
-- Records of especialidades
-- ----------------------------
INSERT INTO `especialidades` VALUES (1, 'Arquitectura');
INSERT INTO `especialidades` VALUES (2, 'Hidrosanitaria');
INSERT INTO `especialidades` VALUES (3, 'Electricidad');
INSERT INTO `especialidades` VALUES (4, 'Civil');
INSERT INTO `especialidades` VALUES (5, 'Geología');
INSERT INTO `especialidades` VALUES (6, 'Topografía');
INSERT INTO `especialidades` VALUES (7, 'Estructura');
INSERT INTO `especialidades` VALUES (8, 'Otras');
INSERT INTO `especialidades` VALUES (9, 'Mecánica');
INSERT INTO `especialidades` VALUES (10, 'Comuniaciones');
INSERT INTO `especialidades` VALUES (11, 'Fortificaciones');
INSERT INTO `especialidades` VALUES (12, 'Movimiento de Tierra');
INSERT INTO `especialidades` VALUES (13, 'Viales');
INSERT INTO `especialidades` VALUES (24, 'Comunicaciones');
INSERT INTO `especialidades` VALUES (25, 'Contabilidad');
INSERT INTO `especialidades` VALUES (26, 'Producción');
INSERT INTO `especialidades` VALUES (28, 'Informática');
INSERT INTO `especialidades` VALUES (29, 'Secretaria/o');
INSERT INTO `especialidades` VALUES (30, 'Director General');
INSERT INTO `especialidades` VALUES (31, 'Director Depto');
INSERT INTO `especialidades` VALUES (32, 'Documentador/a');
INSERT INTO `especialidades` VALUES (33, 'Ec');
INSERT INTO `especialidades` VALUES (34, 'Eco');
INSERT INTO `especialidades` VALUES (36, 'A.T.M.');
INSERT INTO `especialidades` VALUES (38, 'aa');

-- ----------------------------
-- Table structure for estados
-- ----------------------------
DROP TABLE IF EXISTS `estados`;
CREATE TABLE `estados`  (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `tipo_estado` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 4 ;

-- ----------------------------
-- Records of estados
-- ----------------------------
INSERT INTO `estados` VALUES (1, 'En cola');
INSERT INTO `estados` VALUES (2, 'Impreso');
INSERT INTO `estados` VALUES (3, 'Rechazado');

-- ----------------------------
-- Table structure for formatos
-- ----------------------------
DROP TABLE IF EXISTS `formatos`;
CREATE TABLE `formatos`  (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre_formato` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `tamaño_formato` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 11 ;

-- ----------------------------
-- Records of formatos
-- ----------------------------
INSERT INTO `formatos` VALUES (3, 'A0', '850mm x 1200mm');
INSERT INTO `formatos` VALUES (4, 'A1', '605mm x 850mm');
INSERT INTO `formatos` VALUES (5, 'A2', '430mm x 600mm');
INSERT INTO `formatos` VALUES (6, 'A3', '320mm x 430mm');
INSERT INTO `formatos` VALUES (7, 'A4', '220mm x 320mm');
INSERT INTO `formatos` VALUES (8, 'Carta', '8.5\" x 11\"');
INSERT INTO `formatos` VALUES (9, 'Oficio', '8.5\" x 13\"');
INSERT INTO `formatos` VALUES (10, 'Doble Oficio', '11\" x 17\"');

-- ----------------------------
-- Table structure for impresoras
-- ----------------------------
DROP TABLE IF EXISTS `impresoras`;
CREATE TABLE `impresoras`  (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre_impresora` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `tipoimpresora_id` int(11) NOT NULL,
  `funcionamiento` tinyint(1) NOT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  INDEX `tipoimpresora_id`(`tipoimpresora_id`) USING BTREE,
  CONSTRAINT `impresoras_ibfk_1` FOREIGN KEY (`tipoimpresora_id`) REFERENCES `tipoimpresoras` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT
) ENGINE = InnoDB AUTO_INCREMENT = 4 ;

-- ----------------------------
-- Records of impresoras
-- ----------------------------
INSERT INTO `impresoras` VALUES (1, '192.168.168.16', 1, 1);
INSERT INTO `impresoras` VALUES (2, '192.168.168.16', 1, 0);
INSERT INTO `impresoras` VALUES (3, '192.68.168.10', 2, 1);

-- ----------------------------
-- Table structure for roles
-- ----------------------------
DROP TABLE IF EXISTS `roles`;
CREATE TABLE `roles`  (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `descripcion` varchar(200) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 3 ;

-- ----------------------------
-- Records of roles
-- ----------------------------
INSERT INTO `roles` VALUES (1, 'Administrador');
INSERT INTO `roles` VALUES (2, 'Ejecutor');
INSERT INTO `roles` VALUES (3, 'Operador');
INSERT INTO `roles` VALUES (4, 'Directivos');
-- ----------------------------
-- Table structure for solicitudes
-- ----------------------------
DROP TABLE IF EXISTS `solicitudes`;
CREATE TABLE `solicitudes`  (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `fecha_envio` date NOT NULL,
  `fecha_impresion` date NULL DEFAULT NULL,
  `user_id` int(11) NOT NULL,
  `formato_id` int(11) NULL DEFAULT NULL,
  `estado_id` int(11) NOT NULL,
  `especialidade_id` int(11) NOT NULL,
  `impresora_id` int(11) NULL DEFAULT NULL,
  `nombre_fichero` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `cantidad_paginas` int(11) NULL DEFAULT NULL,
  `cantidad_copias` int(11) NOT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  INDEX `usuario_id`(`user_id`) USING BTREE,
  INDEX `estado_id`(`estado_id`) USING BTREE,
  INDEX `especialidade_id`(`especialidade_id`) USING BTREE,
  INDEX `impresora_id`(`impresora_id`) USING BTREE,
  INDEX `formato_id`(`formato_id`) USING BTREE,
  CONSTRAINT `solicitudes_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  CONSTRAINT `solicitudes_ibfk_2` FOREIGN KEY (`estado_id`) REFERENCES `estados` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  CONSTRAINT `solicitudes_ibfk_3` FOREIGN KEY (`especialidade_id`) REFERENCES `especialidades` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  CONSTRAINT `solicitudes_ibfk_4` FOREIGN KEY (`impresora_id`) REFERENCES `impresoras` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  CONSTRAINT `solicitudes_ibfk_5` FOREIGN KEY (`formato_id`) REFERENCES `formatos` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT
) ENGINE = InnoDB AUTO_INCREMENT = 50 ;

-- ----------------------------
-- Records of solicitudes
-- ----------------------------
INSERT INTO `solicitudes` VALUES (2, '2022-06-16', '2022-06-16', 8, 0, 2, 7, 0, 'aaa', 0, 3);
INSERT INTO `solicitudes` VALUES (4, '2022-06-16', NULL, 8, 0, 3, 7, 0, 'ddd', 0, 5);
INSERT INTO `solicitudes` VALUES (5, '2022-07-10', NULL, 9, 0, 3, 6, 0, 'ff', 0, 4);
INSERT INTO `solicitudes` VALUES (6, '2022-07-10', NULL, 8, 0, 3, 7, 0, 'est 1', 0, 2);
INSERT INTO `solicitudes` VALUES (7, '2022-07-10', '2022-07-10', 8, 0, 2, 28, 0, 'Ana', 0, 5);
INSERT INTO `solicitudes` VALUES (9, '2022-07-09', NULL, 26, 0, 3, 10, 0, 'planilla', 0, 5);
INSERT INTO `solicitudes` VALUES (10, '2022-07-09', NULL, 26, 0, 1, 25, 0, 'planilla', 0, 9);
INSERT INTO `solicitudes` VALUES (11, '2022-07-10', NULL, 26, 0, 1, 28, 0, 'presentacion', 0, 1);
INSERT INTO `solicitudes` VALUES (12, '2022-07-10', NULL, 26, 0, 1, 29, 0, 'presentacion', 0, 3);
INSERT INTO `solicitudes` VALUES (13, '2022-07-10', NULL, 26, 0, 1, 10, 0, 'presentacion', 0, 2);
INSERT INTO `solicitudes` VALUES (14, '2022-07-10', NULL, 26, 0, 1, 26, 0, 'HOJA', 0, 4);
INSERT INTO `solicitudes` VALUES (15, '2022-07-10', NULL, 26, 0, 1, 25, 0, 'planilla', 0, 7);
INSERT INTO `solicitudes` VALUES (16, '2022-07-12', '2023-10-10', 7, 0, 2, 3, 0, 'files//2023-10-10-210853alice.txt', 0, 2);
INSERT INTO `solicitudes` VALUES (17, '2022-07-12', NULL, 7, 0, 1, 7, 0, 'sss', 0, 5);
INSERT INTO `solicitudes` VALUES (18, '2022-07-12', '2023-02-08', 8, 0, 2, 7, 0, '66', 0, 66);
INSERT INTO `solicitudes` VALUES (26, '2022-07-14', NULL, 7, 0, 3, 7, 0, 'files//2022-07-14-230001EXP KRRO ACT 07 08 19.docx', 0, 1);
INSERT INTO `solicitudes` VALUES (27, '2022-07-14', NULL, 7, 0, 1, 9, 0, 'files//2022-07-14-230001logo.png', 0, 1);
INSERT INTO `solicitudes` VALUES (28, '2022-07-14', NULL, 7, 0, 1, 8, 0, 'files//2022-07-14-233331Perfil_de_Tesis_Grupo_62_José_Darién_Mena_Q--Rev_hansel.docx', 0, 1);
INSERT INTO `solicitudes` VALUES (29, '2022-07-14', '2022-07-14', 7, 0, 2, 2, 0, 'files//2022-07-14-2347461_5087065681787093293.pdf', 0, 3);
INSERT INTO `solicitudes` VALUES (30, '2022-07-15', NULL, 8, 0, 1, 6, 0, 'files//2022-07-15-215815cu_ojo.txt', 0, 5);
INSERT INTO `solicitudes` VALUES (31, '2022-07-16', NULL, 18, 0, 3, 4, 0, 'files//2022-07-16-025607Family_IDs.txt', 0, 5);
INSERT INTO `solicitudes` VALUES (32, '2022-07-16', NULL, 18, 0, 3, 8, 0, 'files//2022-07-16-030947para_mi_amor.txt', 0, 1);
INSERT INTO `solicitudes` VALUES (33, '2022-07-16', NULL, 8, 0, 1, 1, 0, 'files//2022-07-16-133817cobro_xnova.png', 0, 4);
INSERT INTO `solicitudes` VALUES (34, '2022-07-16', NULL, 8, 0, 3, 8, 0, 'files//2022-07-16-133900Sistema_Impresion_Centralizada.xlsx', 0, 3);
INSERT INTO `solicitudes` VALUES (35, '2022-07-16', '2022-07-16', 20, 0, 2, 8, 0, 'files//2022-07-16-133916SEMINARIO_RECORTES_ultm.docx', 0, 4);
INSERT INTO `solicitudes` VALUES (39, '2022-07-16', NULL, 18, 0, 1, 4, 0, 'files//2022-07-16-135206SEMINARIO_RECORTES_ultm.docx', 0, 1);
INSERT INTO `solicitudes` VALUES (41, '2022-07-16', '2022-07-16', 26, 0, 2, 9, 0, 'files//2022-07-16-143536IMG-20220715-WA0038.jpg', 0, 5);
INSERT INTO `solicitudes` VALUES (42, '2022-07-16', NULL, 28, 0, 3, 3, 0, 'files//2022-07-16-143827WIN_20220506_06_59_49_Pro.jpg', 0, 1);
INSERT INTO `solicitudes` VALUES (43, '2022-07-16', '2022-07-16', 28, 0, 2, 12, 0, 'files//2022-07-16-143905WIN_20220506_06_59_48_Pro.jpg', 0, 15);
INSERT INTO `solicitudes` VALUES (44, '2022-07-16', NULL, 26, 0, 1, 5, 0, 'files//2022-07-16-144015IMG-20220715-WA0003.jpg', 0, 15);
INSERT INTO `solicitudes` VALUES (45, '2023-02-08', NULL, 8, NULL, 1, 30, NULL, 'files//2023-02-08-161514MODELO_IPB_JULIO.xlsx', NULL, 2);
INSERT INTO `solicitudes` VALUES (46, '2023-02-08', NULL, 8, NULL, 3, 2, NULL, 'files//2023-02-08-161742cobro_xnova.png', NULL, 115);
INSERT INTO `solicitudes` VALUES (48, '2023-02-08', NULL, 8, NULL, 1, 24, NULL, 'files//2023-02-08-165609NOTA_INFORMATIVA_ENTREGA_de_teclado_y_raton_a_Pinar_del_rio_firma_Darien.doc', NULL, 2);
INSERT INTO `solicitudes` VALUES (49, '2023-02-10', NULL, 8, NULL, 1, 2, NULL, 'files//2023-02-10-223231src.rar', NULL, 1);

-- ----------------------------
-- Table structure for tipoimpresoras
-- ----------------------------
DROP TABLE IF EXISTS `tipoimpresoras`;
CREATE TABLE `tipoimpresoras`  (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre_area` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 3 ;

-- ----------------------------
-- Records of tipoimpresoras
-- ----------------------------
INSERT INTO `tipoimpresoras` VALUES (1, 'Láser');
INSERT INTO `tipoimpresoras` VALUES (2, 'Tinta');

-- ----------------------------
-- Table structure for trazas
-- ----------------------------
DROP TABLE IF EXISTS `trazas`;
CREATE TABLE `trazas`  (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `accione_id` int(11) NOT NULL,
  `Tabla` varchar(20) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  `Fecha` datetime NULL DEFAULT NULL,
  `idObjeto` varchar(200) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL COMMENT 'Este es el id del objeto que se esta modificando, para saber exactamente que registro se modifico o borro, en el caso de adicionar esta en blanco.',
  `activo` tinyint(1) NULL DEFAULT 1,
  `ip` varchar(30) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  INDEX `user_id`(`user_id`) USING BTREE,
  INDEX `accione_id`(`accione_id`) USING BTREE,
  CONSTRAINT `trazas_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  CONSTRAINT `trazas_ibfk_2` FOREIGN KEY (`accione_id`) REFERENCES `acciones` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT
) ENGINE = InnoDB AUTO_INCREMENT = 1174 ;

-- ----------------------------
-- Records of trazas
-- ----------------------------
INSERT INTO `trazas` VALUES (1082, 7, 1, 'Especialidades', '2022-06-19 11:38:29', '21', 1, '127.0.0.1');
INSERT INTO `trazas` VALUES (1083, 7, 2, 'Especialidades', '2022-06-19 11:38:38', '21', 1, '127.0.0.1');
INSERT INTO `trazas` VALUES (1084, 7, 3, 'Especialidades', '2022-06-19 11:38:43', '21', 1, '127.0.0.1');
INSERT INTO `trazas` VALUES (1085, 7, 1, 'Especialidades', '2022-06-19 11:50:08', '23', 1, '127.0.0.1');
INSERT INTO `trazas` VALUES (1086, 7, 1, 'Especialidades', '2022-06-19 11:51:23', '22', 1, '127.0.0.1');
INSERT INTO `trazas` VALUES (1087, 7, 3, 'Especialidades', '2022-06-19 11:51:59', '22', 1, '127.0.0.1');
INSERT INTO `trazas` VALUES (1088, 8, 1, 'Especialidades', '2022-07-10 02:17:25', '24', 1, '127.0.0.1');
INSERT INTO `trazas` VALUES (1089, 8, 1, 'Especialidades', '2022-07-10 02:17:49', '25', 1, '127.0.0.1');
INSERT INTO `trazas` VALUES (1090, 8, 1, 'Especialidades', '2022-07-10 02:18:12', '26', 1, '127.0.0.1');
INSERT INTO `trazas` VALUES (1091, 8, 1, 'Especialidades', '2022-07-10 02:18:38', '27', 1, '127.0.0.1');
INSERT INTO `trazas` VALUES (1092, 8, 1, 'Especialidades', '2022-07-10 02:19:06', '28', 1, '127.0.0.1');
INSERT INTO `trazas` VALUES (1093, 8, 1, 'Especialidades', '2022-07-10 02:19:28', '29', 1, '127.0.0.1');
INSERT INTO `trazas` VALUES (1094, 8, 1, 'Especialidades', '2022-07-10 02:20:42', '30', 1, '127.0.0.1');
INSERT INTO `trazas` VALUES (1095, 8, 1, 'Especialidades', '2022-07-10 02:21:01', '31', 1, '127.0.0.1');
INSERT INTO `trazas` VALUES (1096, 8, 3, 'Especialidades', '2022-07-10 02:21:28', '23', 1, '127.0.0.1');
INSERT INTO `trazas` VALUES (1097, 8, 1, 'Especialidades', '2022-07-10 02:23:41', '32', 1, '127.0.0.1');
INSERT INTO `trazas` VALUES (1098, 7, 4, 'Solicitudes', '2022-07-10 03:38:40', '6', 1, '127.0.0.1');
INSERT INTO `trazas` VALUES (1099, 7, 1, 'Especialidades', '2022-07-09 08:59:09', '33', 1, '127.0.0.1');
INSERT INTO `trazas` VALUES (1100, 7, 2, 'Especialidades', '2022-07-09 08:59:09', '33', 1, '127.0.0.1');
INSERT INTO `trazas` VALUES (1101, 7, 3, 'Especialidades', '2022-07-09 08:59:09', '33', 1, '127.0.0.1');
INSERT INTO `trazas` VALUES (1102, 7, 1, 'Especialidades', '2022-07-09 08:59:38', '34', 1, '127.0.0.1');
INSERT INTO `trazas` VALUES (1103, 7, 2, 'Especialidades', '2022-07-09 08:59:38', '34', 1, '127.0.0.1');
INSERT INTO `trazas` VALUES (1104, 7, 3, 'Especialidades', '2022-07-09 08:59:38', '34', 1, '127.0.0.1');
INSERT INTO `trazas` VALUES (1105, 7, 3, 'Especialidades', '2022-07-09 09:00:20', '27', 1, '127.0.0.1');
INSERT INTO `trazas` VALUES (1106, 7, 1, 'Especialidades', '2022-07-09 09:00:39', '35', 1, '127.0.0.1');
INSERT INTO `trazas` VALUES (1107, 7, 2, 'Especialidades', '2022-07-09 09:00:39', '35', 1, '127.0.0.1');
INSERT INTO `trazas` VALUES (1108, 7, 3, 'Especialidades', '2022-07-09 09:00:39', '35', 1, '127.0.0.1');
INSERT INTO `trazas` VALUES (1109, 7, 1, 'Especialidades', '2022-07-09 09:01:03', '36', 1, '127.0.0.1');
INSERT INTO `trazas` VALUES (1110, 7, 2, 'Especialidades', '2022-07-09 09:01:03', '36', 1, '127.0.0.1');
INSERT INTO `trazas` VALUES (1111, 7, 3, 'Especialidades', '2022-07-09 09:01:03', '36', 1, '127.0.0.1');
INSERT INTO `trazas` VALUES (1112, 7, 1, 'areas', '2022-07-09 09:09:18', '15', 1, '127.0.0.1');
INSERT INTO `trazas` VALUES (1113, 7, 1, 'areas', '2022-07-10 09:25:47', '16', 1, '127.0.0.1');
INSERT INTO `trazas` VALUES (1114, 7, 1, 'Users', '2022-07-10 09:34:36', '1', 1, '127.0.0.1');
INSERT INTO `trazas` VALUES (1115, 7, 2, 'Users', '2022-07-10 10:56:43', '20', 1, '127.0.0.1');
INSERT INTO `trazas` VALUES (1116, 7, 1, 'areas', '2022-07-10 11:08:34', '17', 1, '127.0.0.1');
INSERT INTO `trazas` VALUES (1117, 7, 3, 'areas', '2022-07-10 11:08:47', '17', 1, '127.0.0.1');
INSERT INTO `trazas` VALUES (1118, 7, 1, 'Solicitudes', '2022-07-12 08:25:21', '16', 1, '127.0.0.1');
INSERT INTO `trazas` VALUES (1119, 7, 2, 'Users', '2022-07-12 22:13:00', '8', 1, '127.0.0.1');
INSERT INTO `trazas` VALUES (1120, 7, 1, 'Users', '2022-07-12 22:15:00', '28', 1, '127.0.0.1');
INSERT INTO `trazas` VALUES (1121, 7, 3, 'Users', '2022-07-12 22:16:00', '28', 1, '127.0.0.1');
INSERT INTO `trazas` VALUES (1122, 7, 1, 'Solicitudes', '2022-07-12 23:01:00', '17', 1, '127.0.0.1');
INSERT INTO `trazas` VALUES (1123, 8, 1, 'Solicitudes', '2022-07-12 23:40:00', '18', 1, '127.0.0.1');
INSERT INTO `trazas` VALUES (1124, 8, 2, 'Solicitudes', '2022-07-12 23:40:00', '8', 1, '127.0.0.1');
INSERT INTO `trazas` VALUES (1125, 8, 3, 'Solicitudes', '2022-07-12 23:40:00', '8', 1, '127.0.0.1');
INSERT INTO `trazas` VALUES (1126, 7, 1, 'Solicitudes', '2022-07-14 22:29:00', '19', 1, '127.0.0.1');
INSERT INTO `trazas` VALUES (1127, 7, 1, 'Solicitudes', '2022-07-14 22:43:00', '20', 1, '127.0.0.1');
INSERT INTO `trazas` VALUES (1128, 7, 1, 'Solicitudes', '2022-07-14 22:45:00', '21', 1, '127.0.0.1');
INSERT INTO `trazas` VALUES (1129, 7, 1, 'Solicitudes', '2022-07-14 22:48:00', '22', 1, '127.0.0.1');
INSERT INTO `trazas` VALUES (1130, 7, 1, 'Solicitudes', '2022-07-14 22:49:00', '23', 1, '127.0.0.1');
INSERT INTO `trazas` VALUES (1131, 7, 1, 'Solicitudes', '2022-07-14 22:51:00', '24', 1, '127.0.0.1');
INSERT INTO `trazas` VALUES (1132, 7, 1, 'Solicitudes', '2022-07-14 22:53:00', '25', 1, '127.0.0.1');
INSERT INTO `trazas` VALUES (1133, 7, 1, 'Solicitudes', '2022-07-14 22:56:00', '26', 1, '127.0.0.1');
INSERT INTO `trazas` VALUES (1134, 7, 1, 'Solicitudes', '2022-07-14 23:00:00', '27', 1, '127.0.0.1');
INSERT INTO `trazas` VALUES (1135, 7, 1, 'Solicitudes', '2022-07-14 23:33:00', '28', 1, '127.0.0.1');
INSERT INTO `trazas` VALUES (1136, 7, 1, 'Solicitudes', '2022-07-14 23:47:00', '29', 1, '127.0.0.1');
INSERT INTO `trazas` VALUES (1137, 8, 1, 'Solicitudes', '2022-07-15 21:58:00', '30', 1, '127.0.0.1');
INSERT INTO `trazas` VALUES (1138, 7, 4, 'Solicitudes', '2022-07-15 23:01:00', '5', 1, '192.168.200.83');
INSERT INTO `trazas` VALUES (1139, 18, 1, 'Solicitudes', '2022-07-16 02:56:00', '31', 1, '::1');
INSERT INTO `trazas` VALUES (1140, 18, 1, 'Solicitudes', '2022-07-16 03:09:00', '32', 1, '::1');
INSERT INTO `trazas` VALUES (1141, 7, 4, 'Solicitudes', '2022-07-16 03:10:00', '32', 1, '127.0.0.1');
INSERT INTO `trazas` VALUES (1142, 8, 1, 'Solicitudes', '2022-07-16 13:38:00', '33', 1, '127.0.0.1');
INSERT INTO `trazas` VALUES (1143, 8, 1, 'Solicitudes', '2022-07-16 13:39:00', '34', 1, '127.0.0.1');
INSERT INTO `trazas` VALUES (1144, 20, 1, 'Solicitudes', '2022-07-16 13:39:00', '35', 1, '::1');
INSERT INTO `trazas` VALUES (1145, 20, 1, 'Solicitudes', '2022-07-16 13:40:00', '36', 1, '::1');
INSERT INTO `trazas` VALUES (1146, 20, 1, 'Solicitudes', '2022-07-16 13:41:00', '37', 1, '::1');
INSERT INTO `trazas` VALUES (1147, 7, 4, 'Solicitudes', '2022-07-16 13:42:00', '34', 1, '127.0.0.1');
INSERT INTO `trazas` VALUES (1148, 7, 4, 'Solicitudes', '2022-07-16 13:42:00', '36', 1, '127.0.0.1');
INSERT INTO `trazas` VALUES (1149, 7, 4, 'Solicitudes', '2022-07-16 13:42:00', '37', 1, '127.0.0.1');
INSERT INTO `trazas` VALUES (1150, 8, 1, 'Solicitudes', '2022-07-16 13:47:00', '38', 1, '192.168.200.83');
INSERT INTO `trazas` VALUES (1151, 18, 1, 'Solicitudes', '2022-07-16 13:52:00', '39', 1, '127.0.0.1');
INSERT INTO `trazas` VALUES (1152, 7, 4, 'Solicitudes', '2022-07-16 13:53:00', '31', 1, '127.0.0.1');
INSERT INTO `trazas` VALUES (1153, 7, 1, 'Users', '2022-07-16 14:25:00', '28', 1, '127.0.0.1');
INSERT INTO `trazas` VALUES (1154, 26, 1, 'Solicitudes', '2022-07-16 14:34:00', '40', 1, '192.168.200.14');
INSERT INTO `trazas` VALUES (1155, 26, 1, 'Solicitudes', '2022-07-16 14:35:00', '41', 1, '192.168.200.14');
INSERT INTO `trazas` VALUES (1156, 7, 4, 'Solicitudes', '2022-07-16 14:35:00', '40', 1, '127.0.0.1');
INSERT INTO `trazas` VALUES (1157, 7, 4, 'Solicitudes', '2022-07-16 14:37:00', '19', 1, '127.0.0.1');
INSERT INTO `trazas` VALUES (1158, 28, 1, 'Solicitudes', '2022-07-16 14:38:00', '42', 1, '192.168.200.209');
INSERT INTO `trazas` VALUES (1159, 28, 2, 'Solicitudes', '2022-07-16 14:38:00', '42', 1, '192.168.200.209');
INSERT INTO `trazas` VALUES (1160, 28, 1, 'Solicitudes', '2022-07-16 14:39:00', '43', 1, '192.168.200.209');
INSERT INTO `trazas` VALUES (1161, 7, 4, 'Solicitudes', '2022-07-16 14:39:00', '42', 1, '127.0.0.1');
INSERT INTO `trazas` VALUES (1162, 26, 1, 'Solicitudes', '2022-07-16 14:40:00', '44', 1, '192.168.200.14');
INSERT INTO `trazas` VALUES (1163, 7, 4, 'Solicitudes', '2022-07-16 17:41:00', '9', 1, '127.0.0.1');
INSERT INTO `trazas` VALUES (1164, 7, 1, 'Users', '2022-07-16 17:44:00', '29', 1, '127.0.0.1');
INSERT INTO `trazas` VALUES (1165, 8, 3, 'Solicitudes', '2022-07-16 17:47:00', '38', 1, '127.0.0.1');
INSERT INTO `trazas` VALUES (1166, 8, 1, 'Solicitudes', '2023-02-08 16:15:00', '45', 1, '::1');
INSERT INTO `trazas` VALUES (1167, 8, 1, 'Solicitudes', '2023-02-08 16:17:00', '46', 1, '::1');
INSERT INTO `trazas` VALUES (1168, 7, 4, 'Solicitudes', '2023-02-08 16:20:00', '46', 1, '127.0.0.1');
INSERT INTO `trazas` VALUES (1169, 8, 1, 'Solicitudes', '2023-02-08 16:52:00', '47', 1, '::1');
INSERT INTO `trazas` VALUES (1170, 8, 1, 'Solicitudes', '2023-02-08 16:56:00', '48', 1, '::1');
INSERT INTO `trazas` VALUES (1171, 8, 1, 'Solicitudes', '2023-02-10 22:32:00', '49', 1, '::1');
INSERT INTO `trazas` VALUES (1172, 7, 2, 'Solicitudes', '2023-10-10 21:08:00', '16', 1, '127.0.0.1');
INSERT INTO `trazas` VALUES (1173, 7, 4, 'Solicitudes', '2023-10-10 21:23:00', '26', 1, '127.0.0.1');

-- ----------------------------
-- Table structure for users
-- ----------------------------
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users`  (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `nombre` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `area_id` int(11) NOT NULL,
  `especialidade_id` int(11) NOT NULL,
  `role_id` int(11) NOT NULL,
  `password` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL,
  `activo` tinyint(1) NULL DEFAULT 1,
  PRIMARY KEY (`id`) USING BTREE,
  INDEX `area_id`(`area_id`) USING BTREE,
  INDEX `especialidade_id`(`especialidade_id`) USING BTREE,
  INDEX `role_id`(`role_id`) USING BTREE,
  CONSTRAINT `users_ibfk_1` FOREIGN KEY (`area_id`) REFERENCES `areas` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  CONSTRAINT `users_ibfk_2` FOREIGN KEY (`especialidade_id`) REFERENCES `especialidades` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  CONSTRAINT `users_ibfk_3` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT
) ENGINE = InnoDB AUTO_INCREMENT = 30 ;

-- ----------------------------
-- Records of users
-- ----------------------------
INSERT INTO `users` VALUES (7, 'admin', 'admin', 1, 1, 1, '$2y$10$o5Evpy5BnwNRqVGWB4Z3muQD3OzqP.Hfk.xRF5kYVKPln9txgJT16', 1);
INSERT INTO `users` VALUES (8, 'darien', 'darien', 1, 9, 2, '$2y$10$WJhcDiilon9mQDTh6F3tYeuvzFfSDcEEf06.q6kXxXLsh0da/WxIC', 1);
INSERT INTO `users` VALUES (9, 'maria', 'maria', 1, 4, 2, '$2y$10$SLmqWvABreVBEBlY.1EuSeNvY6Bq9WJgWOnMpuAKp7wWhY5q7r566', 1);
INSERT INTO `users` VALUES (10, 'administrador', 'administrador', 1, 1, 1, '$2y$10$WJhcDiilon9mQDTh6F3tYeuvzFfSDcEEf06.q6kXxXLsh0da/WxIC', 1);
INSERT INTO `users` VALUES (13, 'ricardo', 'Ricardo Pedroso', 1, 1, 2, '$2y$10$IOTHuQd6T5N9gdg3iQ7.c.XpcOz6VwCU/AdqN8carym4OEkkeWP6K', 1);
INSERT INTO `users` VALUES (14, 'miguel', 'Miguel Duarte', 1, 1, 2, '$2y$10$SvhYYrPGnP4.S8JU6mHuR.pZ7KwtesVcuKw.k6OoCnsFNkfOvGm6q', 1);
INSERT INTO `users` VALUES (15, 'melba', 'Melba Hernández', 1, 8, 2, '$2y$10$02S27haQtbXnEuhH5coSAu3dSygM1mpxUjJyh6IOeea/TYGZCfoR.', 1);
INSERT INTO `users` VALUES (16, 'mkarla', 'Maria Karla', 1, 1, 2, '$2y$10$H4D1AkeIAkwEi.yuo/fy/OMQWLxTTCoAq1YQ6KY5CNdybN6OfS.IK', 1);
INSERT INTO `users` VALUES (17, 'naila', 'Naila Pérez', 1, 4, 2, '$2y$10$4gsISFFLyrQ8xkzBeY3NKeuFiHd5zZ1cOolZt3mrFjXtspqpJKOki', 0);
INSERT INTO `users` VALUES (18, 'adismelvis', 'Adismelvis Rondon', 1, 4, 2, '$2y$10$ifALmU3fTgEAoOQU3avc..zsRcgn7abBCfVunU2lM12a80uAmobcu', 1);
INSERT INTO `users` VALUES (19, 'lauraf', 'Laura Ferro', 1, 2, 2, '$2y$10$Nb9LlJd8TtMYySJaCu3E0O5Ev/TvhgoRhPX6RpO5JjpPG2cSZsJP2', 0);
INSERT INTO `users` VALUES (20, 'francisco', 'Francisco Moral', 3, 8, 2, '$2y$10$2Q2XGDiL3fSR1HlI4b2Fdemj00IcyoRyV3EHXvKzY5BRkg.l3hrvi', 1);
INSERT INTO `users` VALUES (21, 'inarvis', 'Inarvis Almaguer', 2, 8, 2, '$2y$10$zC5StrtdOgSOkOq1oFGh1.X7Ej/MjFIjFYJZm7Kg1tCgDNKGUs0MG', 1);
INSERT INTO `users` VALUES (22, 'jonatan', 'Jhonatan Brito', 1, 3, 2, '$2y$10$UzP/ODYWk4Ik/2bHHVZtauMwwF/95kYuWwdGbLTQu6IYEGSevcXkq', 1);
INSERT INTO `users` VALUES (23, 'luciano', 'Luciano Pumeda', 2, 5, 2, '$2y$10$k5UWWXPftSDxELBM5xhFG.PyuaumiZ2KcPWUpiLCtpmC7d3Dnm5cC', 1);
INSERT INTO `users` VALUES (24, 'ismarai', 'Ismarai Castilllo', 2, 6, 2, '$2y$10$ue67fU95lcNT7G1SiiN4AOvOtVtrUszT7EDDSBm9C2Q6Q4oykJARW', 1);
INSERT INTO `users` VALUES (25, 'juliani', 'Juliani Paneque', 2, 6, 2, '$2y$10$dosAf1DreMvRrvPL.1RmoecMzgib434Xynod3M3v6fc.q8wf9Xmka', 1);
INSERT INTO `users` VALUES (26, 'ana', 'Annarella Chávez', 3, 10, 2, '$2y$10$iZqpfdIYXFssbKRDgEXIsuMsQMFyAhgERty16sZbj1fM0lj69AGeG', 1);
INSERT INTO `users` VALUES (27, 'carlos', 'Carlos Valdez', 1, 3, 2, '$2y$10$llXIlTGPh9Dsl.T/s6Vtg.ooprUmSOOnKAmMuufTYUbse2GZgfBW.', 1);
INSERT INTO `users` VALUES (28, 'christopher', 'Christopher Allen', 16, 28, 2, '$2y$10$dNu66d8SSgE5A3ec8cHIZ.aBTptXkupSaEB12jsL/TrqARicpm1h6', 1);
INSERT INTO `users` VALUES (29, 'jcarlos', 'Juan Carlos', 3, 8, 2, '$2y$10$k1.hdVl9ug6bBXohD0WJDekmcOfLN2PTyx0.d/VHGcpj4bEO4UgjO', 1);

-- ----------------------------
-- View structure for vauxcantsolencolaxespecialidades
-- ----------------------------
DROP VIEW IF EXISTS `vauxcantsolencolaxespecialidades`;
CREATE ALGORITHM = UNDEFINED DEFINER = `root`@`localhost` SQL SECURITY DEFINER VIEW `vauxcantsolencolaxespecialidades` AS select `especialidades`.`id` AS `id`,`especialidades`.`nombre` AS `nombre`,count(`solicitudes`.`id`) AS `cant_cola` from (`especialidades` join `solicitudes` on((`solicitudes`.`especialidade_id` = `especialidades`.`id`))) where (`solicitudes`.`estado_id` = 1) group by `especialidades`.`id`,`especialidades`.`nombre` ;

-- ----------------------------
-- View structure for vauxcantsolxespecialidades
-- ----------------------------
DROP VIEW IF EXISTS `vauxcantsolxespecialidades`;
CREATE ALGORITHM = UNDEFINED DEFINER = `root`@`localhost` SQL SECURITY DEFINER VIEW `vauxcantsolxespecialidades` AS select `especialidades`.`id` AS `id`,`especialidades`.`nombre` AS `nombre`,count(`solicitudes`.`id`) AS `cant_total` from (`especialidades` join `solicitudes` on((`solicitudes`.`especialidade_id` = `especialidades`.`id`))) group by `especialidades`.`id`,`especialidades`.`nombre` ;

-- ----------------------------
-- View structure for vrepcantsolxespecilalidades
-- ----------------------------
DROP VIEW IF EXISTS `vrepcantsolxespecilalidades`;
CREATE ALGORITHM = UNDEFINED DEFINER = `root`@`localhost` SQL SECURITY DEFINER VIEW `vrepcantsolxespecilalidades` AS select `vauxcantsolxespecialidades`.`id` AS `id`,`vauxcantsolxespecialidades`.`nombre` AS `nombre`,`vauxcantsolxespecialidades`.`cant_total` AS `cant_total`,`vauxcantsolencolaxespecialidades`.`cant_cola` AS `cant_cola` from (`vauxcantsolxespecialidades` join `vauxcantsolencolaxespecialidades` on((`vauxcantsolxespecialidades`.`id` = `vauxcantsolencolaxespecialidades`.`id`))) order by `vauxcantsolxespecialidades`.`cant_total` desc limit 5 ;

-- ----------------------------
-- View structure for vrepsolicitudesatrasadas
-- ----------------------------
DROP VIEW IF EXISTS `vrepsolicitudesatrasadas`;
CREATE ALGORITHM = UNDEFINED DEFINER = `root`@`localhost` SQL SECURITY DEFINER VIEW `vrepsolicitudesatrasadas` AS select `solicitudes`.`id` AS `id`,`solicitudes`.`fecha_envio` AS `fecha_envio`,`solicitudes`.`nombre_fichero` AS `nombre_fichero`,`solicitudes`.`cantidad_copias` AS `cantidad_copias`,`especialidades`.`nombre` AS `especialidad`,`users`.`nombre` AS `usuario` from ((`solicitudes` join `especialidades` on((`solicitudes`.`especialidade_id` = `especialidades`.`id`))) join `users` on((`users`.`id` = `solicitudes`.`user_id`))) where (`solicitudes`.`fecha_envio` < cast(now() as date)) ;

SET FOREIGN_KEY_CHECKS = 1;

/*
Navicat MySQL Data Transfer

Source Server         : ms
Source Server Version : 50505
Source Host           : 127.0.0.1:3306
Source Database       : igi

Target Server Type    : MYSQL
Target Server Version : 50505
File Encoding         : 65001

Date: 2019-04-26 07:01:12
*/

SET FOREIGN_KEY_CHECKS=0;

-- ----------------------------
-- Table structure for acciones
-- ----------------------------
DROP TABLE IF EXISTS `acciones`;
CREATE TABLE `acciones` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) NOT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8 ROW_FORMAT=DYNAMIC;

-- ----------------------------
-- Records of acciones
-- ----------------------------
INSERT INTO `acciones` VALUES ('1', 'Adicionar');
INSERT INTO `acciones` VALUES ('2', 'Modificar');
INSERT INTO `acciones` VALUES ('3', 'Eliminar');
INSERT INTO `acciones` VALUES ('4', 'Aprobar oferta');

-- ----------------------------
-- Table structure for almacenes
-- ----------------------------
DROP TABLE IF EXISTS `almacenes`;
CREATE TABLE `almacenes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(255) NOT NULL,
  `descripcion` varchar(255) DEFAULT NULL COMMENT 'este campo el comercial lo puede utilizar para describir cualquier información relevante asociada con el almacén, tales como dirección o correo de contacto',
  `paise_id` int(11) NOT NULL,
  `propio` tinyint(1) DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  KEY `paise_id` (`paise_id`) USING BTREE,
  CONSTRAINT `almacenes_ibfk_1` FOREIGN KEY (`paise_id`) REFERENCES `paises` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8 ROW_FORMAT=DYNAMIC;

-- ----------------------------
-- Records of almacenes
-- ----------------------------
INSERT INTO `almacenes` VALUES ('1', 'Alm west union st ', null, '3', '1');
INSERT INTO `almacenes` VALUES ('2', 'New Jhon', null, '3', '1');
INSERT INTO `almacenes` VALUES ('3', 'Mallorca', null, '3', '1');
INSERT INTO `almacenes` VALUES ('4', 'as', 'ds', '1', '0');
INSERT INTO `almacenes` VALUES ('5', 'Montreol Almacenes', null, '3', '1');
INSERT INTO `almacenes` VALUES ('6', 'Universales', null, '1', '0');
INSERT INTO `almacenes` VALUES ('7', 'cimex Almacenes', null, '1', '0');

-- ----------------------------
-- Table structure for aseguradoras
-- ----------------------------
DROP TABLE IF EXISTS `aseguradoras`;
CREATE TABLE `aseguradoras` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8 ROW_FORMAT=COMPACT;

-- ----------------------------
-- Records of aseguradoras
-- ----------------------------
INSERT INTO `aseguradoras` VALUES ('1', 'ase 1');
INSERT INTO `aseguradoras` VALUES ('2', 'ase 2');

-- ----------------------------
-- Table structure for buques
-- ----------------------------
DROP TABLE IF EXISTS `buques`;
CREATE TABLE `buques` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(255) DEFAULT NULL,
  `naviera_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  KEY `naviera_id` (`naviera_id`) USING BTREE,
  CONSTRAINT `buques_ibfk_1` FOREIGN KEY (`naviera_id`) REFERENCES `navieras` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8 ROW_FORMAT=COMPACT;

-- ----------------------------
-- Records of buques
-- ----------------------------
INSERT INTO `buques` VALUES ('1', 'amanecer', '1');

-- ----------------------------
-- Table structure for envios
-- ----------------------------
DROP TABLE IF EXISTS `envios`;
CREATE TABLE `envios` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `codigo` varchar(255) DEFAULT NULL,
  `f_embarque` date DEFAULT NULL,
  `pos_fecha_arribo` date NOT NULL,
  `fecha_arribo` date DEFAULT NULL,
  `f_entrega` date DEFAULT NULL COMMENT 'fecha que marac el cierre del envio',
  `oferta_id` int(11) NOT NULL,
  `puerto_origen_id` int(11) DEFAULT NULL COMMENT 'puede ser null si el term de entrega es exw, al igual que los destinos',
  `puerto_destino_id` int(11) DEFAULT NULL COMMENT 'casi siempre es null, solo tiene sentido para el incoterm ddv',
  `almacen_origen_id` int(11) NOT NULL,
  `naviera_id` int(11) DEFAULT NULL,
  `buque_id` int(11) DEFAULT NULL,
  `trasnsportista_origen_id` int(11) DEFAULT NULL,
  `trasnsportista_destino_id` int(11) DEFAULT NULL,
  `precio_naviera` decimal(9,2) DEFAULT NULL,
  `precio_transportista_origen` decimal(9,2) DEFAULT NULL,
  `precio_transportista_destino` decimal(9,2) DEFAULT NULL,
  `descuento_naviera` decimal(9,2) DEFAULT '0.00',
  `descuento_transportista_origen` decimal(9,2) DEFAULT '0.00',
  `descuento_transportista_destino` decimal(9,2) DEFAULT '0.00',
  `contrato` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'indica si el envio es ya de contrato o es de la oferta/solicitud',
  PRIMARY KEY (`id`) USING BTREE,
  KEY `oferta_id` (`oferta_id`) USING BTREE,
  KEY `trasnsportista_id` (`trasnsportista_origen_id`) USING BTREE,
  KEY `almacen_origen_id` (`almacen_origen_id`) USING BTREE,
  KEY `puerto_origen_id` (`puerto_origen_id`) USING BTREE,
  KEY `buque_id` (`buque_id`) USING BTREE,
  KEY `envios_ibfk_3` (`trasnsportista_destino_id`) USING BTREE,
  KEY `naviera_id` (`naviera_id`) USING BTREE,
  KEY `puerto_destino_id` (`puerto_destino_id`) USING BTREE,
  CONSTRAINT `envios_ibfk_10` FOREIGN KEY (`oferta_id`) REFERENCES `ofertas` (`id`),
  CONSTRAINT `envios_ibfk_11` FOREIGN KEY (`naviera_id`) REFERENCES `navieras` (`id`),
  CONSTRAINT `envios_ibfk_12` FOREIGN KEY (`puerto_destino_id`) REFERENCES `puertos` (`id`),
  CONSTRAINT `envios_ibfk_2` FOREIGN KEY (`trasnsportista_origen_id`) REFERENCES `transportistas` (`id`),
  CONSTRAINT `envios_ibfk_3` FOREIGN KEY (`trasnsportista_destino_id`) REFERENCES `transportistas` (`id`),
  CONSTRAINT `envios_ibfk_4` FOREIGN KEY (`almacen_origen_id`) REFERENCES `almacenes` (`id`),
  CONSTRAINT `envios_ibfk_6` FOREIGN KEY (`puerto_origen_id`) REFERENCES `puertos` (`id`),
  CONSTRAINT `envios_ibfk_8` FOREIGN KEY (`buque_id`) REFERENCES `buques` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=42 DEFAULT CHARSET=utf8 ROW_FORMAT=DYNAMIC;

-- ----------------------------
-- Records of envios
-- ----------------------------
INSERT INTO `envios` VALUES ('25', null, null, '2020-03-28', null, null, '13', '10', '1', '1', '2', null, '4', '1', '19.00', '570.00', '200.00', '5.00', '5.00', '0.00', '0');
INSERT INTO `envios` VALUES ('26', null, null, '2019-03-28', null, null, '13', '10', '1', '1', '2', null, '4', '1', '10.00', '300.00', '100.00', '0.00', '0.00', '0.00', '0');
INSERT INTO `envios` VALUES ('27', null, null, '2019-03-29', null, null, '13', '10', '1', '1', '2', null, '4', '1', '10.00', '300.00', '100.00', '0.00', '0.00', '0.00', '0');
INSERT INTO `envios` VALUES ('34', null, null, '2019-04-18', null, null, '16', '10', '1', '1', '2', null, '4', '1', '30.00', '900.00', '300.00', '0.00', '0.00', '0.00', '0');
INSERT INTO `envios` VALUES ('35', null, null, '2019-04-28', null, null, '16', '10', '1', '1', '2', null, '4', '1', '10.00', '270.00', '100.00', '0.00', '10.00', '0.00', '0');
INSERT INTO `envios` VALUES ('37', null, null, '2019-04-18', null, null, '17', '10', '1', '1', '2', null, '4', '4', '10.00', '700.00', '74.00', '0.00', '0.00', '0.00', '0');
INSERT INTO `envios` VALUES ('38', null, null, '2019-04-18', null, null, '17', '10', '1', '1', '2', null, '4', '4', '10.00', '700.00', '74.00', '0.00', '0.00', '0.00', '0');
INSERT INTO `envios` VALUES ('39', null, null, '2019-04-18', null, null, '16', '10', '1', '1', '2', null, '4', '1', '30.00', '2100.00', '300.00', '0.00', '0.00', '0.00', '1');
INSERT INTO `envios` VALUES ('40', null, null, '2019-04-28', null, null, '16', '10', '1', '1', '2', null, '4', '1', '10.00', '270.00', '100.00', '0.00', '10.00', '0.00', '1');
INSERT INTO `envios` VALUES ('41', null, null, '2019-04-24', null, null, '17', '10', '1', '1', '2', null, '4', '4', '10.00', '700.00', '74.00', '0.00', '0.00', '0.00', '0');

-- ----------------------------
-- Table structure for estadoofertas
-- ----------------------------
DROP TABLE IF EXISTS `estadoofertas`;
CREATE TABLE `estadoofertas` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `descripcion` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8 ROW_FORMAT=DYNAMIC;

-- ----------------------------
-- Records of estadoofertas
-- ----------------------------
INSERT INTO `estadoofertas` VALUES ('1', 'Creada');
INSERT INTO `estadoofertas` VALUES ('2', 'En consulta');
INSERT INTO `estadoofertas` VALUES ('3', 'Rechazada');
INSERT INTO `estadoofertas` VALUES ('4', 'Cancelada');
INSERT INTO `estadoofertas` VALUES ('5', 'Aprobada');
INSERT INTO `estadoofertas` VALUES ('6', 'Terminada');

-- ----------------------------
-- Table structure for importadoras
-- ----------------------------
DROP TABLE IF EXISTS `importadoras`;
CREATE TABLE `importadoras` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `numero` varchar(255) DEFAULT NULL,
  `codigo` varchar(255) DEFAULT NULL,
  `siglas` varchar(255) DEFAULT NULL,
  `nombre` varchar(255) DEFAULT NULL,
  `oace` varchar(255) DEFAULT NULL,
  `direccion` varchar(255) DEFAULT NULL,
  `objeto` text,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=122 DEFAULT CHARSET=utf8 ROW_FORMAT=DYNAMIC;

-- ----------------------------
-- Records of importadoras
-- ----------------------------
INSERT INTO `importadoras` VALUES ('1', '1', '1', 'CUBAZUCAR', 'EMPRESA CUBANA EXPORTADORA DE AZUCAR Y SUS DERIVADOS', 'MINCEX', 'Calle 23 No.55, 7mo Piso, e/ Infanta y P, Vedado. La Habana', 'Ejecución directa de las operaciones de comercio exterior, relativas al azúcar, mieles de origen cubano u otros orígenes, otros derivados del azúcar y de la caña de azúcar, suscribir acuerdos de financiamiento de interés, brindar servicios de asesoría y consultoría, asociados a la actividad comercial del azúcar y sus derivados en ambas monedas.');
INSERT INTO `importadoras` VALUES ('2', '2', '3', 'TRANSIMPORT', 'EMPRESA CENTRAL DE ABASTECIMIENTOS Y VENTA DE EQUIPOS DE TRANSPORTE PESADO Y SUS PIEZAS.', 'MINCEX', 'Calle 102  Nº6102 e/ 61 y 63, Marianao. La Habana.', 'Importación, comercialización y distribución de vehículos pesados, sus partes, piezas y accesorios. Servicio de post- venta y asistencia técnica.');
INSERT INTO `importadoras` VALUES ('3', '3', '5', 'ALIMPORT', 'EMPRESA CUBANA IMPORTADORA DE ALIMENTOS', 'MINCEX', 'Infanta No. 16, 3er. Piso, esq. a 23, Vedado. Ciudad de La Habana', 'Importar y exportar productos alimenticios, bebidas y materias primas para la Industria Alimenticia y para consumo animal, así como comercializar, de forma mayorista y en ambas monedas estos productos y prestar los servicios asociados a la actividad comercial.');
INSERT INTO `importadoras` VALUES ('4', '4', '6', 'CUBAMETALES', 'EMPRESA CUBANA EXPORTADORA E IMPORTADORA DE METALES, COMBUSTIBLES Y LUBRICANTES', 'Ministerio de Energía y Minas', 'Calle 30 Nº 512 entre 5ta y 7ma. Miramar, Playa. La Habana.', 'Ejecución directa y concreta de las operaciones de comercio exterior relativas a metales, combustible y lubricantes.');
INSERT INTO `importadoras` VALUES ('5', '5', '7', 'QUIMIMPORT', 'EMPRESA CUBANA IMPORTADORA DE PRODUCTOS QUIMICOS', 'MINCEX', 'Calle 23 No. 55 e/ P e Infanta, Vedado. Ciudad de La Habana', 'Ejecutar todas las operaciones del comercio exterior relacionadas con la importación, exportación y comercialización mayorista de productos químicos, incluyendo los de productos nacional, en ambas monedas, pudiendo realizar todo tipo de operaciones comerciales relacionadas con dichas actividades, así como la prestación de toda clase de servicios asociados a las mismas.');
INSERT INTO `importadoras` VALUES ('6', '6', '8', 'MAPRINTER', 'EMPRESA CUBANA COMERCIALIZADORA DE MATERIAS PRIMAS Y PRODUCTOS INTERMEDIOS', 'MINCEX', 'Calle 23 No. 55, 2do. Piso e/ P e Infanta, CP 10400, Municipio Plaza de la Revolución', 'Importar y exportar materias primas y productos intermedios, así como comercializar, de forma mayorista y en ambas monedas estos productos, incluyendo los de producción nacional, así como prestar todos los servicios asociados a la actividad comercial.');
INSERT INTO `importadoras` VALUES ('7', '7', '10', 'CONSUMIMPORT', 'EMPRESA CUBANA IMPORTADORA DE ARTICULOS DE CONSUMO GENERAL', 'MINCEX', 'Calle 23 No. 55 9no.piso e/ P e Infanta, Vedado. La Habana', 'Importar y exportar equipos y bienes de consumo general, así como comercializar de forma mayorista y en ambas monedas estos productos, incluyendo los de producción nacional y prestar los servicios asociados a la actividad comercial.');
INSERT INTO `importadoras` VALUES ('8', '8', '12', 'F.C.BIENES CULTURALES', 'FONDO CUBANO DE BIENES CULTURALES', 'MINCULT', 'Calle 17 y K, Vedado. Ciudad de La Habana.', 'Exposición, divulgación y comercialización de bienes cultural estales como pinturas, esculturas, grabados, reproducciones, cerámica, afiches, diseño artístico y otros de carácter similar.');
INSERT INTO `importadoras` VALUES ('9', '9', '17', 'TECNOIMPORT', 'EMPRESA CUBANA IMPORTADORA Y EXPORTADORA DE PRODUCTOS TECNICOS', 'MINFAR', 'Ave. Del Puerto e/ Justiz y Obrapía,  Habana Vieja, La Habana.', 'Importación de productos como: medios aviación, marítimos, terrestres, computación, comunicaciones, artículos textiles, de protección, químicos, pinturas, motores y equipos en general, productos médicos, materias primas usos múltiples, artículos ferretería, equipos de refrigeración. ');
INSERT INTO `importadoras` VALUES ('10', '10', '18', 'NEURONIC S.A.', 'SOCIEDAD MERCANTIL CUBANA, NEURONIC, S.A.', 'BIOCUBAFARMA', 'Ave. 25 No. 15007 esq. a 158, Rpto. Cubanacán. La Habana', 'Comercializa, produce y vende equipos médicos de alta tecnología, software vinculado a estos equipos, así como compuestos biológicos, todo ello fundamentalmente de la esfera de la neurociencia. Medios de diagnóstico en vitro, compuestos biológicos y químicos, servicios médicos especializados, compra y venta de derechos de propiedad industrial, registros Copyrigt y licencias relacionadas con estos equipos, medios diagnósticos, software y compuestos biológicos y además la compra y venta de mercancía relacionada con la actividad autorizada.');
INSERT INTO `importadoras` VALUES ('11', '11', '20', 'CUBAEXPORT', 'EMPRESA CUBANA EXPORTADORA DE ALIMENTOS Y PRODUCTOS VARIOS', 'MINCEX', 'Calle 23 No. 55, 8º Piso e/ Infanta y P, Vedado. La Habana.', 'Promoción y ejecución de todas las operaciones de comercio exterior relacionadas con la exportación de productos alimenticios, animales vivos y varios, así como la importación de productos agrícolas (granos) y animales vivos.');
INSERT INTO `importadoras` VALUES ('12', '12', '29', 'TECNOAZUCAR', 'EMPRESA  DE INGENIERÍA Y SERVICIOS TÉCNICO AZUCAREROS, TECNOAZUCAR', 'MINAZ', 'Calle 23 No. 171 E/ N y 0,  La Habana.', 'Dedicada a la ejecución directa de las operaciones de importación y exportación de los productos para la agroindustria azucarera y derivados tales como piezas de repuesto y equipos en general. Presta servicios técnicos, de asesoría, transferencia de tecnología, know-how, adiestramiento, etc.');
INSERT INTO `importadoras` VALUES ('13', '13', '30', 'CIMAB S.A.', 'CIMAB S.A.', 'BIOCUBAFARMA', 'Calle 206 No. 1926 e/ 19 y 21, Rpto. Cubanacán. La Habana.', 'Comercialización de productos biofarmacéuticos: medicamentos basados en anticuerpos monoclonales anti CD3 para el tratamiento de pacientes con rechazo del trasplante  de órganos  la  Eritropoyetina Humana recombinantes para el tratamiento de la anemia el Factor Estimulante de Colonias granulocíticas para el tratamiento de la  Neutropenia , anticuerpo monoclonal Humanizado que reconoce  el receptor del factor crecimiento epidérmico (EGF-R) para el tratamiento del cáncer y medicamentos  para la quimioterapia de enfermedades neoplasticas, además de un amplio panel de productos para la investigación  in Vitro de diferentes patologías como  cáncer, SIDA y otros  desordenes del sistema inmune. Comercialización de citostáticos para el tratamiento del cáncer y el ondasetron como anti emético');
INSERT INTO `importadoras` VALUES ('14', '14', '31', 'CONSTRUIMPORT', 'EMPRESA CENTRAL ABASTECIMIENTO Y VENTAS DE EQUIPOS DE CONSTRUCCION Y SUS PIEZAS', 'MICONS', 'Carretera de Varona, km. 1 1/2, Capdevila.', 'Servicios de  venta y alquiler  de equipos  para la construcción  y montacargas, piezas de repuestos  y accesorios para dichos equipos. Importación  de equipos para la construcción, Buldozers, grúas, compresores móviles de aire, cargadores frontales y montacargas.');
INSERT INTO `importadoras` VALUES ('15', '15', '33', 'HEBER BIOTEC S.A.', 'SOCIEDAD MERCANTIL CUBANA, HEBER BIOTEC, S.A.', 'BIOCUBAFARMA', 'Ave. 31 entre 156 y 190 Cubanacán, Playa. La Habana.', 'Promoción y ejecución de todas las operaciones de comercio exterior relacionadas con la exportación de productos alimenticios, animales vivos y varios, así como la importación de productos agrícolas (granos) y animales vivos.');
INSERT INTO `importadoras` VALUES ('16', '16', '36', 'INVERSIONES GAMMA S.A.', 'SOCIEDAD MERCANTIL CUBANA, INVERSIONES GAMMA, S.A.', 'CITMA', 'Calle 14 No. 308 e/ 3ra. y 5ta., Miramar, La Habana', 'Exportador y comercializador mayorista y minorista de bienes, literatura científica y servicios vinculados a la actividad científica, tecnológica y del medio ambiente. Presta servicios de consultoría, así como organización de cursos, eventos, etc.');
INSERT INTO `importadoras` VALUES ('17', '17', '37', 'TECNOTEX', 'EMPRESA CUBANA EXPORTADORA E IMPORTADORA DE SERVICIOS,  ARTICULOS Y PRODUCTOS TECNICOS ESPECIALIZADOS', 'MINFAR', 'Ave. del Puerto e/ Justiz y Obrapía, Edificio La Marina 2do.piso, Habana Vieja. La Habana', 'Ejecución directa y concreta de las operaciones de exportación e importación de artículos y productos técnicos especializados que se determinen por el organismo y autoridad competente.');
INSERT INTO `importadoras` VALUES ('18', '18', '39', 'RTV COMERCIAL', 'EMPRESA DE RADIO Y TELEVICIÓN, RTV COMERCIAL', 'ICRT', 'Edificio Focsa, Calle 17 esq. M, 3er. Piso, apto. 4-A, Vedado.', 'Venta de programa de radio y televisión. Realiza producciones, coproducciones y prestaciones de servicios audiovisuales. Asesoría técnica y artística. Exportaciones de agrupaciones artísticas, derechos editoriales de la producción musical. Participación en ferias comerciales. Importa equipamiento tecnológico para la radio y la televisión.');
INSERT INTO `importadoras` VALUES ('19', '19', '50', 'EMIAT', 'EMPRESA IMPORTADORA Y EXPORTADORA DE ABASTECIMIENTOS TECNICOS', 'MININT', 'Calle 28 No. 112 e/ 1ra. y 3ra,  Miramar. Municipio Playa. La Habana', 'Importación, exportación y abastecimiento de los recursos técnicos materiales requeridos por los órganos y entidades que conforman el sistema del Ministerio del Interior.');
INSERT INTO `importadoras` VALUES ('20', '20', '56', 'ENERGOIMPORT', 'EMPRESA IMPORTADORA DE OBJETIVOS ELECTROENERGÉTICO, ENERGOIMPORT', 'Ministerio de Energía y Minas', 'Amenidad No. 124 e/ 20 de Mayo y Nueva, Cerro. CP10200, La Habana ', 'Ejecución directa y concreta de las operaciones de importación de plantas completas, equipos, piezas, repuestos y productos directamente relacionados y necesarios al equipamiento básico y desarrollo de la industria eléctrica nacional.');
INSERT INTO `importadoras` VALUES ('21', '21', '58', 'CUBAHIDRAULICA', 'EMPRESA CENTRAL DE EQUIPOS HIDRAULICOS', 'MICONS', 'Carretera Vieja de Guanabacoa y Línea del Ferrocarril, Rpto. Mañana, Guanabacoa. La Habana.', 'Dedicada al balance, circulación e importación de todo tipo de equipos hidráulicos, sus partes y piezas de repuesto.');
INSERT INTO `importadoras` VALUES ('22', '22', '70', 'EMIDICT', 'EMPRESA ESPECIALIZADA IMPORTADORA-EXPÒRTADORA Y DISTRIBUIDORA PARA LA CIENCIA Y LA TECNICA.', 'CITMA', 'Calle 16 No. 102 esq. a 1ra, Miramar. Ciudad de La Habana', 'Importa equipos e instrumentos científicos, reactivos químicos, miscelánea de laboratorio, componentes electrónicos e insumos para la actividad de ciencia e innovación tecnológica. Exporta animales vivos, fármacos veterinarios, hierbas aromáticas, biofertilizante y servicios técnicos especializados. Actúa como Entidad Empleadora y Accionista de Empresas Mixtas. Comercializa de forma minorista animales de compañía y accesorios para los mismos.');
INSERT INTO `importadoras` VALUES ('23', '23', '72', 'EGREM', 'EMPRESA DE GRABACIONES Y EDICIONES MUSICALES.', 'MINCULT', 'Ave. 3ra No. 1008 e/ 10 y 12, Miramar. CP 11300, La Habana.', 'Dedicada a la música para llevar a soportes de sonido ya sea en ediciones impresas o sonoras el potencial artístico de nuestro país, así como, a la producción de instrumentos musicales y de discos; y a la comercialización de todo lo antes relacionada');
INSERT INTO `importadoras` VALUES ('24', '24', '82', 'CUBATABACO', 'EMPRESA CUBANA DEL TABACO', 'MINAGRI', 'Nueva #75 e/ Universidad y Pedroso. Cerro. La Habana', 'Empresa propietaria de las marcas y denominaciones de origen, propietaria y arrendadora de inmuebles a las Empresas Mixtas del Sistema, empleadora para las entidades de capital mixto del esquema tabacalero, exportadora de tabaco en rama y torcido al mercado francés, accionista por la parte cubana de entidades de capital mixto que integran el sistema de tabaco y liquidadora de derechos y obligaciones de Habanos S.A.');
INSERT INTO `importadoras` VALUES ('25', '25', '87', 'TECNOSUMA INT. S.A.', 'SOCIEDAD MERCANTIL CUBANA,TECNOSUMA INTERNACIONAL, S.A.', 'BIOCUBAFARMA', 'Calle 143 esq. a Ave. 25, Nº 2327, Cubanacán, Playa. Ciudad de La Habana.', 'Comercializa reactivos y medios diagnóstico para inmunoensayos y equipos diagnóstico para laboratorio (fundamentalmente tecnología SUMA).');
INSERT INTO `importadoras` VALUES ('26', '26', '99', 'LABIOFAM S.A.', 'SOCIEDAD MERCANTIL CUBANA, LABIOFAM, S.A.', 'MINAGRI', 'Inmobiliaria Siboney, Edificio 1ra y B, Piso 11 Plaza de la Revolución. La Habana.', 'Exportadora, importadora y comercializadora en frontera de productos biológicos, farmacéuticos, agroquímicos, naturales y otros, materias primas, así como servicios post-venta y especializados. Exportadora, importadora y comercializadora en frontera de productos biológicos, farmacéuticos, agroquímicos, naturales y otros, materias primas, así como servicios post-venta y especializados.');
INSERT INTO `importadoras` VALUES ('27', '27', '100', 'LABORAT. DALMER S.A.', 'SOCIEDAD MERCANTIL CUBANA, LABORATORIOS DALMER, S.A.', 'BIOCUBAFARMA', 'Ave. 25 No. 15819 e/ 158 y 190, Cubanacán, Playa La Habana ', 'Investigación, producción, comercialización y distribuir dentro y fuera del país de productos farmacéuticos.');
INSERT INTO `importadoras` VALUES ('28', '28', '106', 'COMETAL', 'EMPRESA DE PRODUCCIONES METALICAS.', 'Ministerio de Industrias - GESIME', 'Ave. Camilo Cienfuegos y Central, Arroyo Naranjo, La Habana.', 'Producción y comercialización de elevadores (mono platos), construcciones  modulares, paneles metálicos, electrodos, tejas, conformado de perfiles y remataría.  Servicios técnicos a elevadores, refrigeración y climatización, impermeabilización, tratamiento de superficies, piscinas e hidráulicos, falsos techos y carpintería, servicios técnicos gastronómicos, soluciones verticales y panelearía ligera.');
INSERT INTO `importadoras` VALUES ('29', '29', '107', 'COMPLEJO CIENTIFICO ORTOPEDICO INTERNACIONAL “FRAN PAIS”', 'COMPLEJO CIENTIFICO ORTOPEDICO INTERNACIONAL “FRAN PAIS”', 'MINSAP', 'Ave. 51 No.19603 e/ 190 y 202,  Municipio La Lisa. La Habana.', 'Producción de fijadores y minifijadores externos RALCA, material de ortopedia técnica  y quirúrgica, banco de tejidos ORTOP. Industria ORTOP-RALCA. Residencia Médica Fórum. Conjunto hotelero Ortop. Casa de Salud Física y Deporte ORTOFORZA Escuela Iberoamericana de Ortopedia y Traumatología.');
INSERT INTO `importadoras` VALUES ('30', '30', '122', 'EMP.IMPORT. ABAST. DEL NIQUEL - EINI', 'EMPRESA IMPORTADORA Y ABASTECEDORA DEL NIQUEL', 'Ministerio de Energía y Minas', 'Ave. 1ro. De mayo e/ Ave.7 de Diciembre y Pasaje A, Reparto Caribe ', 'Exploración, desarrollo, explotación y procesamiento de los minerales serpentinícos extraídos de las áreas concesionadas del yacimiento Moa Occidental II, así como la comercialización dentro y fuera del territorio nacional del ferroníquel obtenido y los subproductos y desechos relacionados al proceso');
INSERT INTO `importadoras` VALUES ('31', '31', '123', 'TRD CARIBE', 'EMPRESA CADENAS DE TIENDAS TRD CARIBE', 'MINFAR', 'Edificio La Puntilla Calle 3ra y Final, Miramar, Playa, La Habana.', 'Comercio minorista a través de una red nacional de tiendas habilitadas al efecto y sus operaciones así como importar y exportar y a realizar cualquier actividad de lícito comercio nacional e internacional, asociarse con personas naturales o jurídicas.');
INSERT INTO `importadoras` VALUES ('32', '32', '125', 'ARTEX S.A.', 'SOCIEDAD MERCANTIL CUBANA, ARTEX,S.A.', 'MINCULT', '5ta. Ave. No. 8010 e/ 80 y 82 Miramar. La Habana', 'Comercialización y producción de: espectáculos artísticos en sus diversos géneros; grabaciones y ediciones musicales; exportación e importación de instrumentos musicales profesionales; obras de arte en sus diversos géneros; artesanía y textiles artísticos, videos entre otros.');
INSERT INTO `importadoras` VALUES ('33', '33', '127', 'COPEXTEL S.A.', 'CORPORACIÓN MERCANTIL CUBANA, CORPORACION COPEXTEL, S.A.', 'MIC', 'Edificio Focsa, Calle 17 No.55 Esq. M, piso 8, Vedado. La Habana.', 'Comercialización de sistemas y equipos electrónicos, equipos de energía fotovoltaica, eólica, hidroenergética y otras fuentes de energía alternativa, equipos de refrigeración, climatización, esterilización, equipamientos especializados para la gastronomía, hotelería y el turismo, entre otros. Es importadora y exportadora en las ramas de la electrónica, la computación, la informática, las telecomunicaciones y la automatización.');
INSERT INTO `importadoras` VALUES ('34', '34', '133', 'SEISA SA.', 'SOCIEDAD MERCANTILDE SEGURIDAD INTEGRAL, S.A.', 'MIC', 'Calle 47 Nº.34 y 36 Kohly, Playa, La Habana.', 'Diseño, investigación, desarrollo, fabricación, instalación y prestación de servicios de medios de seguridad en general, contra incendios, contra intrusos, submarinos y afines, para uso en tierra, mar y aire. Importar y exportar sistemas de seguridad en general, entendiéndose como tales aquellos sistemas, equipos y elementos destinados a la protección de la vida humana o de los bienes y recursos naturales o no, creados por el hombre, así como partes, piezas y componentes electrónicos necesarios para su producción, investigación y desarrollo. Comercializar en el territorio nacional y en el extranjero los productos y servicios mencionados en los apartados anteriores.');
INSERT INTO `importadoras` VALUES ('35', '37', '156', 'VACUNAS FINLAY S.A', 'SOCIEDAD MERCANTIL CUBANA, VACUNAS FINLAY, S.A.', 'BIOCUBAFARMA', 'Calle 212 No. 3112 e/ 31 y 37. La Coronela.', 'Comercialización, venta y distribución de productos farmacéuticos y especialmente vacunas inmunoglobulinas y otros productos biológicos. Importación de toda clase de mercancías, componentes, materias primas, productos semielaborados, equipos y tecnologías en general relacionados con la Industria Biofarmacéutica. Promoción y comercialización de servicios técnicos y consultorías relacionados con la Industria Biofarmacéutica.');
INSERT INTO `importadoras` VALUES ('36', '38', '158', 'TRIMAGEN S.A.', 'SOCIEDAD MERCANTIL CUBANA PRODUCCIONES TRIMAGEN, S.A.', 'MINFAR', 'Ayestarán No.176 e/ 19 de Mayo y Desagüe, Cerro. Ciudad de La Habana.', 'Producir y comercializar productos y servicios cinematograficos,de televisión, videos y fotografías, así como de niños, spot otras especialidades de radio, grabación, edición, reproducción comercialización de música');
INSERT INTO `importadoras` VALUES ('37', '39', '159', 'P.LATINA AG.INF.LAT. S.A.', 'PRENSA LATINA, AGENCIA INFORMATIVA LATINOAMERICANA, S.A.', 'C.C.-PCC', 'Calle E casas 452 y 454, entre 19 y 21, Vedado', 'Brinda servicios de recepción, transmisión, difusión, grabación e impresión de noticias, imágenes, fotografías, soportes publicitarios y tecnológicos, ideas, informaciones, reportajes y cometarios de carácter nacional e internacional en cualquier formato. Elaborar y comercializar de forma mayorista y minorista, tanto en Cuba como en el extranjero productos informativos en cualquier soporte y soluciones de negocios mediante el comercio electrónico.');
INSERT INTO `importadoras` VALUES ('38', '40', '169', 'CITRICOS CARIBE S.A.', 'SOCIEDAD MERCANTIL CUBANA, CITRICOS CARIBE S.A.', 'MINAGRI', 'Ave. Carlos Manuel de Cespedes No.774 e/ Conill y Tulipan. Plaza, La Habana', 'Comercialización  y Exportación  de frutas frescas y vegetales (piñas, guayabas, papayas, melón, tomates, pepinos, pimientos, naranja, toronjas) productos industriales, papas prefritas congeladas, puré de papa natural congelado, jugos concentrados jugos simples jugos asépticos, mermeladas, puré de frutas, mini dosis de puré de frutas y mermeladas, carbón vegetal, pastas de tomate encurtidos de  vegetales, aceites esenciales.');
INSERT INTO `importadoras` VALUES ('39', '41', '178', 'CENSA', 'CENTRO NACIONAL DE SANIDAD AGROPECUARIA', 'MES', 'Autopista Nacional y Carretera de Jamaica, Apdo. 10, San José de Las Lajas, Mayabeque', 'Dedicada a la investigación, producción y comercialización de productos biológicos y medios diagnósticos de uso humano, animal y vegetal.');
INSERT INTO `importadoras` VALUES ('40', '42', '179', 'CEDISAP ', 'CENTRO DE DISEÑO Y SISTEMA', 'MINSAP', 'Heredia #262 e/ Santa Catalina y Heredia, Santos Suarez. La Habana', 'Productor-exportador de sistemas informáticos para la administración hospitalaria, la atención primaria y el control de medicamentos. Presta además servicios de consultoría y asesoría en informática para la salud.');
INSERT INTO `importadoras` VALUES ('41', '43', '188', 'EDITORIAL PUEBLO Y EDUCACION', 'EDITORIAL PUEBLO Y EDUCACION', 'MINED', 'Ave. 3ra. A No. 4601 e/ 46 y 60, Playa  La Habana', 'Edición de libros de textos para las escuelas cubanas, y de literatura pedagógica, general y científica; publicación de la revista Educación; impresos promocionales y publicitarios; servicios de edición, fotomecánica e impresión.');
INSERT INTO `importadoras` VALUES ('42', '44', '189', 'CORP. ANTEX S.A.', 'CORPORACIÓN ANTEX, S.A.', 'MINFAR', 'Edificio La Marina, Avenida del Puerto # 102 esq. Obrapía, Habana Vieja', 'Brindar servicios de administración de empresas, prestar servicios de asistencia técnica en el exterior.');
INSERT INTO `importadoras` VALUES ('43', '45', '195', 'CORPORACION CUBA RON S.A', 'SOCIEDAD MERCANTIL CUBANA CORPORACION CUBA RON S.A', 'MINAL', 'Calle 200 No. 1708 entre  17 y 19,  LA HABANA ', 'Corporación Cuba Ron S.A. es el productor líder de la Industria ronera cubana , entidad que comercializa  la marca de Ron Santiago de Cuba ( marca Premium de la Corporación), la línea de Rones y Licores Cubay, el Aguardiente Sao Can y la  Guayabita del Pinar, tanto en todo el territorio nacional , como en el mercado internacional. y de los Rones Arecha y Legendario, producidas por la Empresa de Bebidas de la Industria Alimentaria. Distribuye los  Vinos de sus Bodegas San Cristóbal en el mercado interno para la red de Turismo y Gastronomía y Comercio.');
INSERT INTO `importadoras` VALUES ('44', '46', '230', 'CASA DE LAS AMERICAS', 'CASA DE LAS AMERICAS', 'MINCULT', 'Calle G No. 52 esq. 3ra, Vedado, municipio Plaza de la Revolución, La Habana ', 'Productos editoriales, de la prensa y de las demás industrias gráficas; textos manuscritos o mecanografiados y planos. Máquinas, aparatos y material eléctrico, y sus partes; aparatos de grabación o reproducción de sonido, aparatos de grabación o reproducción de imagen y sonido en televisión.');
INSERT INTO `importadoras` VALUES ('45', '47', '232', 'ALCONA S.A.', 'ALCONA, S.A.', 'MINAGRI', 'Calle Inpendencia No.116 esquina Santa Catalina,  LA HABANA ', 'Exportación de Gallos de Lidia, flamencos, Caballos, Peces, carbón vegetal y otros.  Comercialización de carnes, embutidos, vegetales, productos químicos para tratamientos de aguas. Servicios de saneamientos con productos biodegradables y biodegradantes, trampas de grasa cisternas y aguas residuales.');
INSERT INTO `importadoras` VALUES ('46', '48', '256', 'INV. LOCARINOS S.A. ', 'INVERSIONES LOCARINOS, S.A.', 'MINTUR', 'Calle 23 e/ O y P. No 103 4to piso. Vedado', 'Importadora, comercializadora y distribuidora de alimentos, bebidas y cigarrillos.');
INSERT INTO `importadoras` VALUES ('47', '49', '260', 'CATEC', 'EMPRESA CUBANA IMPORTADORA, EXPORTADORA Y COMERCIALIZADORA DE PRODUCTOS DE LA CIENCIA Y LA TÉCNICA AGROPECUARIA', 'MINAGRI', 'Calle 148 No. 905 esq. a 9na., Miramar, Ciudad de La Habana', 'Dedicada a la ejecución de la exportación  y comercialización de los servicios científico -técnicos relacionados con el sector agropecuario.');
INSERT INTO `importadoras` VALUES ('48', '50', '292', 'DESEQUIP', 'UNIDAD BASICA DESMANTELADORA DE EQUIPOS', 'Ministerio de Industrias - GESIME', 'Anillo del Puerto No 859 e/ Guasabacoa y Rio Luyano. La Habana.', 'Importador y exportador de chatarras y desperdicios en general, así como de equipos y maquinarias para la industria del reciclaje.');
INSERT INTO `importadoras` VALUES ('49', '51', '642', 'LA ESTANCIA', 'Sociedad Mercantil Cubana de Alimentos y Bebidas, La Estancia, S.A', '  MINAL', 'Calle 216 A, No. 1506 entre 15 y 17. Siboney, Playa La Habana Cuba', null);
INSERT INTO `importadoras` VALUES ('50', '52', '342', 'CUBA CATERING S.A.', 'CUBA CATERING S.A.', 'IACC', 'Ave. Van Troi y Final, Aeropuerto Internacional José Martí, Terminal 1, Boyeros. La Habana', 'Ofrece servicios de Catering; venta a bordo, suministro de facilidades y acondicionamiento interior, a las aeronaves de líneas extranjeras y nacionales en moneda libremente convertible y en moneda nacional. Ofrecen además servicios gastronómicos y ventas de productos industriales en tiendas habilitadas a esos efectos en toda la red de instalaciones aeronáuticas del país. Importan los productos requeridos para el cumplimiento del objeto social.');
INSERT INTO `importadoras` VALUES ('51', '53', '343', 'AVIAIMPORT S.A.', 'EMPRESA CUBANA IMPORTADORA DE AVIACION, S.A.', 'IACC', 'Calle 182 No. 126 e/ 1ra. y 5ta., Rpto. Flores, Playa', 'Ejecución directa y concreta de todas las operaciones de importación y en su caso de exportación y reexportación de aviones, componentes, partes y piezas para dichos equipos y cualesquiera otros materiales requeridos para las operaciones de aviación');
INSERT INTO `importadoras` VALUES ('52', '54', '363', 'SERVICIOS AUTOMOTORES S.A.', 'SERVICIOS AUTOMOTORES S.A.', 'MINFAR', 'Calle 1ra No 2602 e/ 26 y 28, Miramar, Playa, La Habana.', 'A las firmas y empresas nacionales autorizadas el servicio de preventa y servicio de mantenimiento durante la garantía con las firmas extranjeras proveedoras que se acuerden. Brindar servicio de reparación y mantenimiento de posventa de garantía a los clientes que lo soliciten del mercado de divisas. Además se dedican a la importación de partes, piezas y accesorios desde los Almacenes in Bond para los servicios que se propone realizar.');
INSERT INTO `importadoras` VALUES ('53', '55', '391', 'CIREN', 'CENTRO INTERNACIONAL', 'MINSAP', 'Ave. 25 No. 15805 e/ 158 y 160, Cubanacán, Playa. La Habana', 'Investigación científico - técnica. Venta de servicios médicos (turismo de salud).');
INSERT INTO `importadoras` VALUES ('54', '56', '395', 'GR. EMP. COMERC. ITH S.A.', 'GRUPO EMPRESARIAL COMERCIALIZADORA ITH, S.A.', 'MINTUR', 'Calle 15 No.851 e/ 4 y 6, Vedado. La Habana.', 'Ejecutar las actividades relativas al abastecimiento técnico-material destinadas al aseguramiento de las instalaciones para el turismo.');
INSERT INTO `importadoras` VALUES ('55', '57', '405', 'EMPRESA TECNOMATICA', 'EMPRESA DE INFORMATICA, AUTOMATICA Y COMUNICACIONES', 'Ministerio de Energía y Minas', 'Ave. Salvador Allende no.666 e/ Oquendo y Soledad. La Habana', 'Dedicada al diseño, instalación y mantenimiento de sistemas digitales de gestión, de control de procesos industriales y de redes de computadoras para el Minbas y terceros en ambas monedas. Brindan servicios de consultoría y adiestramiento en tecnología de la información, software, hardware, sistemas digitales y técnicas de informática, automatización y comunicaciones a las entidades del Minbas y a terceros en MN. Importar y comercializar de forma mayorista y en ambas monedas equipos y medios técnicos de automática, computación y comunicaciones para el sistema de entidades del Minbas y a terceros según nomenclatura aprobada por el Mincex. Servicios de reparación y modernización de computadoras a entidades del Minbas y a terceros. Servicios de teletransmisión y teleprocesamiento de información de información a través de la red interna a entidades del Minbas y a terceros. Servicios de alquiler de equipos de computación a las entidades del Minbas y a terceros.');
INSERT INTO `importadoras` VALUES ('56', '58', '409', 'CAMARA DE COMERCIO', 'CAMARA DE COMERCIO', 'MINCEX', 'CALLE 21 Nº 661 ESQ.A, EL VEDADO, LA HABANA, CUBA', 'Es una entidad que promueve las ofertas exportables de productos y servicios, así como las oportunidades de negocios e inversión de la empresa cubana y la sustitución de importaciones, en beneficio de la economía nacional. Presta servicios a sus asociados, a las sucursales de compañías extranjeras acreditadas en el país, así como a empresarios extranjeros interesados en negociar con Cuba.');
INSERT INTO `importadoras` VALUES ('57', '59', '479', 'PROVEEDORA GENERAL TRANSPORTE ', 'IMPORTADORA GENERAL DEL TRANSPORTE', 'MITRANS', 'Calle Loma No. 674 e/ Lombillo y Colón, Nuevo Vedado. La Habana', 'Coordina y dirige la actividad de las organizaciones económicas asociadas, para garantizar la ejecución de la política trazada en cuanto al sistema del transporte y otras actividades por las que responde el Ministro del Transporte en cuanto a la exportación e importación y otros servicios destinados a la comercialización para el sistema del transporte en general, entre sus ofertas se encuentran piezas de repuesto, equipos ligeros y pesados, ferretería, pintura, servicios de transporte, trámites aduanales y depósito aduanal privado.');
INSERT INTO `importadoras` VALUES ('58', '60', '493', 'SOFTEL', 'EMPRESA PRODUCTORA DE SOFTWARE PARA LA TÉCNICA ELECTRÓNICA', 'MIC', 'Carretera A San Antonio de los Baños Km 2 1/2, Torrens, Boyeros.', 'Desarrollo y comercialización de software de todo tipo, diseño e instalación de sistemas de redes para computadoras, servicios de valor  añadido sobre redes de alcance global (Invernes), mantenimiento técnico aplicado y consultoría informática especializada.');
INSERT INTO `importadoras` VALUES ('59', '61', '500', 'AZUIMPORT', 'EMPRESA IMPORTADORA DE LA INDUSTRIA AZUCARERA', 'MINAZ', 'Calle 42 No. 3311 esq. 35. Playa.', 'Dedicada a la Importación directa de mercancías para la agroindustria azucarera.');
INSERT INTO `importadoras` VALUES ('60', '62', '509', 'PLANTA MECANICA', 'EMPRESA PLANTA MECÁNICA', 'Ministerio de Industrias - GESIME', 'Zona Industrial, Km 4 Apdo. 29, ZP. 50100', 'Producciones mecánicas');
INSERT INTO `importadoras` VALUES ('61', '63', '512', 'EMPRESA INPUD', 'EMPRESA INDUSTRIAL NACIONAL PRODUCTORA DE UTENSILIOS DOMÉSTICOS', 'Ministerio de Industrias - GESIME', 'Carretera Central km 298, Banda Esperanza, Santa Clara, Villa Clara', 'Producción y comercialización tanto dentro como fuera del territorio nacional de artículos electrodomésticos, envases plásticos, moldes y troqueles, componentes de bajo voltaje y otras producciones para el turismo en divisas.');
INSERT INTO `importadoras` VALUES ('62', '64', '529', 'EMP. COMERC. ACEITE ´ECASOL´', 'EMPRESA COMERCIALIZADORA DE ACEITE', 'MINFAR', 'Calle 24 Nº.720 esq. 9na. Miramar, Playa', 'Su objeto social consiste en la comercialización mayorista de aceite vegetal, grasas y otros derivados, en el mercado nacional e internacional. Además importan la materia prima y materiales que garantizan la refinación, transformación y envasado del aceite vegetal comestible, grasa y sus derivados, así como la maquinaria e insumos para el funcionamiento y/o mantenimiento de la Unión de Empresas Productoras de Aceites. Ofrecen servicios de almacenaje, transportación y distribución de aceite vegetal, grasas y otros derivados.');
INSERT INTO `importadoras` VALUES ('63', '65', '543', 'ABAPET', 'EMPRESA IMPORTADORA DE ABASTECIMIENTO PARA EL PETROLEO', 'Ministerio de Energía y Minas', 'Santa María del Rosario Km 4 1/2, Rpto. Nalon, Guanabacoa. La Habana', 'La actividad fundamental de la empresa consiste en contratar e importar los suministros e insumos fundamentales para la producción, mantenimiento, reparación capital e inversiones del sistema empresarial de la Unión Cuba-Petróleo y otras entidades del Ministerio al cual pertenecen, garantizando los suministros importados hasta el almacén del cliente.');
INSERT INTO `importadoras` VALUES ('64', '66', '549', 'BFI', 'BANCO FINANCIERO INTERNACIONAL', 'BNC', 'Calle 5ta. Ave. Nº9009 esq. 92, Miramar Playa, La Habana.', 'Recibir y otorgar depósitos en efectivo a la vista o a término. Emitir certificados a plazo fijo. Recibir y otorgar préstamos u otras modalidades de créditos o financiamientos. Ejecutar transferencias de fondos hacia y desde el extranjero.  Realizar compraventa de moneda libremente convertible, metales preciosos y valores. Entre otros.');
INSERT INTO `importadoras` VALUES ('65', '67', '554', 'AT COMERCIAL S.A.', 'AT COMERCIAL S.A.', 'MINFAR', 'Calle 47 Nº1414 e/ 14 y 18. Miramar, Playa, La Habana', 'Su objeto social consiste en la importación y comercialización de productos y servicios en general.');
INSERT INTO `importadoras` VALUES ('66', '68', '569', 'TURARTE S.A.', 'AGENCIA DE ESPECTÁCULOS ARTÍSTICOS', 'MINTUR', 'Calle D, No. 255 e/ 11 y 13, Vedado, La Habana', 'Concebir, producir, asesorar, adecuar y mantener en escena espectáculos de diferentes formatos para cabarets y otras instalaciones del turismo, utilizando mediante contratación el personal artístico perteneciente a las instalaciones culturales.');
INSERT INTO `importadoras` VALUES ('67', '69', '588', 'EMP.GALERIAS DE ARTE, GENESIS', 'EMPRESA GALERÍAS DE ARTE GÉNESIS', 'MINCULT', 'Calle Muralla No. 107 esq. San Ignacio, La Habana.', 'Su objeto social consiste en la representación, promoción, producción y comercialización, tanto nacional como internacionalmente, de los géneros que se ubican en las denominadas artes visuales.');
INSERT INTO `importadoras` VALUES ('68', '70', '589', 'EMP.SUCHEL IMPORT-EXPORT', 'EMPRESA  SUCHEL (IMP- EXP)', 'Ministerio de la Industrias - GEIL ', 'Calzada de Buenos Aires No.353 e/ San Julio y Durege, Cerro, La Habana', 'Exportación de perfumería, cosmética, productos de higiene y artículos plásticos de las empresas de la Unión Suchel. Importación de materias primas, materiales de envase, equipos y maquinarias.');
INSERT INTO `importadoras` VALUES ('69', '71', '593', 'CORPORACION CIMEX S.A.', 'CORPORACION CIMEX, S.A.', 'CIMEX', 'Edificio Sierra Maestra, Calle 1ª E/ 0 y 2, La Puntilla, Miramar', 'Su objeto social fundamentalmente consiste en la realización de actividades financieras, comerciales vinculadas al turismo, de asistencia para el desarrollo y elaboración de proyectos, igualmente la ejecución de actividades productivas, de carácter comercial mayorista y minorista y de servicios, así como importar y exportar mercancías en general.');
INSERT INTO `importadoras` VALUES ('70', '72', '594', 'FARMACUBA', 'EMPRESA IMPORTADORA, EXPORTADORA FARMACUBA', 'Grupo de las Industrias Biotecnológica y Farmacéutica', 'Calle 70 Nº29B14 e/29B y 29C, Playa, La Habana.', 'Importación de materias primas, envases, medicamentos, reactivos, equipos y piezas   de repuesto para la industria Farmacéutica. Exportación de medicamentos fabricados  por los laboratorios de QUIMEFA. Ofertamos servicios  técnicos para la producción de medicamentos. Productos: Medicamentos genéricos, fundamentalmente  Hemoderivados, antibióticos betalactámicos (céfalos porrinas y penicilánicos),  soluciones oftálmicas, inyectables y tabletas. Reactivos y medios de diagnóstico.');
INSERT INTO `importadoras` VALUES ('71', '73', '598', 'PUBLICITUR S.A.', 'AGENCIA PUBLICITUR, S.A.', 'MINTUR', 'Calle 19 No. 60 e/ N y M, Plaza, La Habana.', 'Dedicada a la creación, diseño y ejecución de campañas publicitarias para las entidades del sector turístico, así­ como la investigación de mercados y asesoría en los servicios integrales de comunicación promocional.');
INSERT INTO `importadoras` VALUES ('72', '74', '608', 'EMPRESA EJECUTORA DE DONATIVOS', 'EMPRESA EJECUTORA DE DONATIVOS (EMED)', 'MINCEX', 'Calle 24 Nº 111 e/ 1ra y 3ra, Miramar, Playa, La Habana, Cuba.', 'Ejecutar y controlar la actividad que se genera de la colaboración económica que brinda y recibe el país y ayudas humanitarias; importar, exportar y distribuir los bienes y servicios vinculados a los programas de colaboración.');
INSERT INTO `importadoras` VALUES ('73', '75', '609', 'METALCUBA', 'EMPRESA IMPORTADORA, EXPORTADORA Y COMERCIALIZADORA DE METALES', 'MINCEX', 'Calle 23 No.55, 7º Piso e/ Infanta y P, Vedado, Plaza, Ciudad de La Habana', 'Exportación, importación y comercialización de metales tales como planchas de acero, chapas galvanizadas frías y calientes, planchuelas de acero, perfiles (vigas y angulares), tejas, hojalata, cables y alambres de acero, tuberías y barras de acero, planchas, chapas, barras y tubos inoxidables, envases de hojalata, metales no  ferrosos, productos derivados y asociados a los metales  y prestar servicios de asesoría técnica y comercial.');
INSERT INTO `importadoras` VALUES ('74', '76', '625', 'CITMATEL', 'EMPRESA DE TECNOLOGÍAS DE LA INFORMACIÓN Y SERVICIOS TELEMÁTICOS', 'CITMA', 'Ave. 47 e/ 18-A y 20, Miramar, La Habana', 'Desarrollo de la computación en la Academia de Ciencias de Cuba. Producción de software para la comercialización. Mantenimiento y reparación y ensamble de microcomputadoras.');
INSERT INTO `importadoras` VALUES ('75', '77', '631', 'BK-IMPORT EXPORT', 'EMPRESA COMERCIAL  BK  IMPORT-EXPORT', 'Ministerio de Industrias - GESIME', 'Ave. Independencia Km 3 1/2 e/ Calle A y Calle B', 'Dedicada a la comercialización en el exterior y zona franca de todas las producciones del sistema empresarial del Grupo de Bienes Capital BK-CETI. Ejecución de proyectos de inversión con la concepción llave en mano.');
INSERT INTO `importadoras` VALUES ('76', '78', '656', 'GR. COMERC. EMP. CARACOL S.A.', 'GRUPO EMPRESARIAL COMERCIAL CARACOL S.A.', 'MINTUR', 'Calle 1ra. No. 2003 esq. a 20, Miramar. La Habana', 'Distribución y venta de mercancías destinadas exclusivamente a la venta a turistas procedentes del extranjero.');
INSERT INTO `importadoras` VALUES ('77', '79', '657', 'TRANSTUR S.A.', 'GRUPO EMPRESARIAL DE TRANSPORTE TURISTICO TRANSTUR S.A.', 'MINTUR', 'Calle J esq 19, No 210. Vedado', 'Servicios de Transportación al turismo, renta de vehículos, prestar servicios de taxis, comisaría a bordo, actuar como asegurador de medios de transporte, prestar servicios en servicentros de diagnóstico, de reparación y mantenimiento de vehículos, etc.');
INSERT INTO `importadoras` VALUES ('78', '80', '659', 'CENTIS', 'CENTRO DE ISOTOPOS', 'CITMA', 'Ave. Monumental y Carretera La Rada, Km 3 1/2, Guanabacoa, La Habana', 'Su objeto social consiste en la producción de radiofármacos para diagnóstico y terapia en medicina nuclear para las instituciones de salud.');
INSERT INTO `importadoras` VALUES ('79', '81', '660', 'CARIBEX', 'EMPRESA COMERCIAL CARIBEX', 'MINAL', 'Avenida la Pesquera y Ataré. Edificio Pesport, 4to. Piso. Anillo del Puerto', 'Exportación exclusiva de productos pesqueros de Cuba. Importador de productos del  mar. Ejecución directa de todas las operaciones de importación y exportación de mariscos, pescados y demás productos y derivados, así como de otros productos de la industria pesquera no provenientes del mar.');
INSERT INTO `importadoras` VALUES ('80', '82', '661', 'COMERCIAL DIVEP', 'EMPRESA COMERCIALIZADORA Y EXPORTADORA DIVEP', 'Ministerio de Industrias - GESIME', 'Galeano 213 e/ Virtudes y Concordia, 4to Piso, Centro Habana, La Habana', 'Su objeto social consiste en la comercialización de partes, piezas, componentes, accesorios y equipos asociados a los sectores automatizados, industriales y bienes de consumo, así como las producciones de las empresas de la Industria Sideromecánica y las producciones generadas por la industria nacional que demanden la capacidad de distribución de su red de ventas, en moneda nacional y divisas según nomenclatura aprobada por el Ministerio del Comercio Exterior.');
INSERT INTO `importadoras` VALUES ('81', '83', '665', 'QUIMIMPEX', 'EMPRESA EXP. / IMP. DE LA QUÍMICA. QUÍMIMPEX', 'Ministerio de Industrias - GEIQ', 'Ave.57 Nº 4437 e/ 44 y 46, Municipio Playa, La Habana', 'Su objeto social consiste en importar y comercializar de forma mayorista las materias primas, productos terminados y repuestos específicos para la industria química, según nomenclatura aprobada por el Ministerio de Comercio Exterior, en ambas monedas.');
INSERT INTO `importadoras` VALUES ('82', '84', '666', 'TIENDAS GAVIOTA S.A.', 'TIENDAS GAVIOTA S.A.', 'MINFAR', 'Ave. del Puerto e/ Obrapía y Justiz, Nº102, Edificio La Marina, Habana Vieja. La Habana', 'Promover, vender y administrar servicios hoteleros y extrahoteleros en turismo convencional, de salud, cinegética, bases náuticas, pesca, buceo, científico, cultural, de eventos y turismo especializado en general; prestar servicios de transportación terrestre y marítimo; promover el desarrollo de nuevas instalaciones y servicios turísticos; promover y vender servicios gastronómicos; la comercialización minorista de alimentos y no alimenticios en la red de tiendas hoteleras y extrahoteleras; promover y vender servicios de recreación y la explotación de negocios inmobiliarios.');
INSERT INTO `importadoras` VALUES ('83', '85', '667', 'PROMUSIC S.A.', 'PROMUSIC S.A.', 'MINCULT', 'Calle 5ta. No. 302 Esq. a D, Vedado, La Habana.', 'Realizan funciones de importación y exportación, concertación de coproducciones, obtención de financiamientos y otras tareas de comercialización.');
INSERT INTO `importadoras` VALUES ('84', '86', '671', 'ICAIC', 'INSTITUTO CUBANO DEL ARTE E INDUSTRIA CINEMATOGRAFICA', 'MINCULT', 'Calle 23 No. 1107 e/ 8 y 10, Vedado.', 'Búsqueda y obtención de financiamiento para la producción del cine cubano, promover servicios y otras oportunidades de negocios para la realización de proyectos y la distribución internacional del producto ICAIC.');
INSERT INTO `importadoras` VALUES ('85', '87', '676', 'CUBATEL, S.A.', 'SOCIEDAD CUBANA PARA LAS TELECOMUNICACIONES CUBATEL S.A.', 'MIC', 'Prensa Latina y Andrade. Marianao, La Habana.', 'Dedicada a la producción de equipamientos de telecomunicaciones y a la comercialización de sistemas y equipos en esa materia tanto en Cuba como en el exterior. Presta servicios de instalación, puesta en marcha, garantía y post-venta.');
INSERT INTO `importadoras` VALUES ('86', '88', '677', 'ALIMPEX', 'EMPRESA IMPORTADORA-EXPÒRTADORA DE EQUIPOS Y PIEZAS DE INGENIERÍA', 'MINAL', 'Carretera La Polar y Línea de Ferrocarril, Edificio ALIMPEX', 'Realizan actividad de importación y exportación según nomenclatura aprobada, así como la comercialización de forma mayorista de productos importados para el sistema del Minal.');
INSERT INTO `importadoras` VALUES ('87', '89', '682', 'EMPRESA IMPORTADORA EXPORTADORA (ILECO)', 'EMP. EXPORT-IMPORT (ILECO)', 'Ministerio de la Industrias - GEIL ', 'Calle O\rrelly Nº152 e/ San Ignacio y Mercaderes, Habana Vieja', 'Importa maquinarias, piezas de repuesto, hilazas, fibras, tejidos, productos químicos. Exporta tohallas, sacos, cordeles, tejidos crudos, sábanas, confecciones, artesanía, cueros y pieles de bovinos, muebles varios, hilo de coser.');
INSERT INTO `importadoras` VALUES ('88', '90', '683', 'COMIMPORT', 'EMPRESA IMPORTADORA PARA EL COMERCIO INTERIOR', 'MINCIN', 'Calle Concha Nº416 e/ Fábrica y Justicia, Luyanó, Municipio 10 Octubre', 'Importación de bienes de consumo e intermedios con destino a las empresas circuladoras y comercializadoras del comercio interior.');
INSERT INTO `importadoras` VALUES ('89', '91', '684', 'MITSA S.A.', 'MITSA S.A.', 'Ministerio de Energía y Minas', 'Calle 12 No.513, e/ 5ta y 7ma. Playa.', 'Importar y exportar metales y minerales. Comercializa de forma mayorista metales y minerales.');
INSERT INTO `importadoras` VALUES ('90', '92', '692', 'COMBIOMED', 'EMPRESA COMERCIAL PARA LOS PRODUCTOS DE COMPUTACIÓN, BIOTECNOLOGÍA Y MEDICINA', 'MIC', 'CALLE 202 Nº1704 E/ 17 Y 19, REPARTO SIBONEY, PLAYA, CIUDAD HABANA', 'Investigación, desarrollo y producción de equipos médicos para las especialidades de cardiología, monitoreo de pacientes y electro estimulación. Exportación de Equipos Médicos y Servicios técnicos relacionados con la actividad de computación, Biotecnología y Medicina.');
INSERT INTO `importadoras` VALUES ('91', '93', '693', 'IBF IMPORT-EXPORT', 'EMPRESA IMPORTADORA-EXPORTADORA PARA LA INDUSTRIA BIOFARMACEUTICA', 'BIOCUBAFARMA', 'Ave. 17-A Nº.16418 e/ 164 y 174, Siboney, Playa', 'Importar con destino a garantizar el funcionamiento estable de los centros del Polo Científico. Exportar las producciones que para estos fines se destinen.');
INSERT INTO `importadoras` VALUES ('92', '94', '695', 'EMPRESA ACINOX COMERCIAL', 'EMPRESA ACINOX COMERCIAL', 'Ministerio de Industrias - GESIME', 'CALLE  37 S/N E/ 208 Y 212, LA CORONELA, LA LISA, La Habana', 'Dedicada al negocio de comercio en metales, ferrosos o no, como materias primas, semi-productos o productos acabados para su uso final.');
INSERT INTO `importadoras` VALUES ('93', '95', '696', 'ALMACENES UNIVERSALES S.A. / AUSA', 'ALMACENES UNIVERSALES ', 'MINFAR', 'Calle Fábrica No.54 e/ Azpurua  y Línea del Ferrocarril, Habana Vieja, Ciudad Habana', 'Brindar Servicios Transitarios, en ambas monedas. Realizar la venta de combustibles y lubricantes a las entidades del Sistema del Grupo de Administración Empresarial, en ambas monedas. Servicio de Transporte Multimodal en ambas monedas. Agente de embarque, consignación, fletamento de buques, dentro y fuera del territorio nacional, en ambas monedas. Importar y exportar mercancías según las nomenclaturas aprobadas por el Ministerio del Comercio Exterior. Brindar servicios de almacenaje de mercancías, tanto en régimen de depósito de aduana, como nacionalizadas, en ambas monedas. Ofrecer servicios de arrendamiento de almacén, tanto en régimen de depósito de aduana, como nacionalizadas, en ambas monedas.');
INSERT INTO `importadoras` VALUES ('94', '96', '705', 'ALBET S.A.', 'ALBET INGENIERIA Y SISTEMA', 'MIC', 'CARRETERA SAN ANTONIO KM 2 1/2 RPTO.TORRENS, MUNIC. BOYEROS', 'Productos y Servicios de las tecnologías de la información y las comunicaciones, respaldos por la capacidad productiva de la universidad de ciencias informáticas,  servicios de desarrollo a la medida de aplicaciones informáticas, así como la consultoría, formación mantenimiento  y soporte productos tales como  Sistemas para la identificación , migración y extranjería de gestión  hospitalaria  de información geográfica gestión empresarial para la seguridad ciudadana, de gestión aduanal gestión documental  y de archivos  aplicaciones para el procesamiento y  gestión de  imágenes médicas, aplicaciones y multimedia educativas el desarrollo de plataformas de tele formación y soluciones para la automatización industrial entre otros.');
INSERT INTO `importadoras` VALUES ('95', '97', '707', 'MEDICUBA, S.A.', 'SOCIEDAD MERCANTIL CUBANA IMP Y EXP DE PROD. MEDICOS MEDICUBA S.A.', 'MINSAP', 'Calle 2 esq. 15, Vedado, La Habana', 'Importar y exportar según nomenclatura aprobada por el MINCEX.  Comercializar de forma mayorista los productos importados en pesos cubanos y pesos convertibles según nomenclatura aprobada.');
INSERT INTO `importadoras` VALUES ('96', '99', '710', 'PETRAF', 'EMP. DE EXPLOTACIÓN Y EXTRACCIÓN DE PETROLEO Y GAS,', 'MINFAR', 'Calle 11 No. 610 entre 6 y 41, Miramar, municipio Playa, La Habana', 'Combustibles minerales, aceites minerales y productos de su destilación, materias bituminosas; ceras minerales');
INSERT INTO `importadoras` VALUES ('97', '100', '711', 'MAQUIMPORT', 'EMPRESA CUBANA IMPORTADORA DE MAQUINARIAS, EQUIPOS Y FERRETERIA', 'MINCEX', 'Calle 23 No. 5, 6to. piso e/ Infanta y P, Vedado. La Habana.', 'Importar y exportar maquinarias, equipos, artículos de ferretería, repuestos e insumos, plantas completas, inclusive Llave de Mano, así como efectuar la comercialización mayorista en moneda nacional y en moneda libremente convertible de esos productos, incluyendo los de producción nacional y brindar servicios asociados a la actividad comercial.');
INSERT INTO `importadoras` VALUES ('98', '101', '712', 'AZUTECNIA', 'EMPRESA EXPORTADORA DE LA AGROINDUSTRIA AZUCARERA', 'Grupo Azucarero AZCUBA', 'Calle 23 esq. N Edif. MINAZ 3er. Piso ', 'Brindar servicios y de ingeniería relacionados con la agroindustria azucarera y sus derivados en el exterior. Realizar compraventa en el exterior de suministros y equipamientos como parte de los suministros de los proyectos de instalaciones agroindustriales.');
INSERT INTO `importadoras` VALUES ('99', '102', '713', 'BCC', 'BANCO CENTRAL DE CUBA', 'BNC', 'Aguiar 456 e/ Lamparilla y Amargura, Habana Vieja,  La Habana', 'Financiamiento del comercio Internacional del país; fundamentalmente el que desarrolla las empresas de comercio exterior; participa en la renegociación de la deuda externa del país.');
INSERT INTO `importadoras` VALUES ('100', '103', '714', 'CUBAELECTRONICA', 'EMPRESA CUBANA IMPORTADORA Y EXPORTADORA DE PRODUCTOS DE LA ELECTRONICA', 'MIC', 'Calle 22 No. 510 e/ 5ta. y 7ma., Miramar.', 'Realización de las operaciones de comercio exterior relativas a productos, materias primas, equipos, instrumentos, insumos y accesorios relacionados con la electrónica, las comunicaciones, la ofimática, la industria gráfica y el diseño, según nomenclatura aprobada por el Mincex designados a las empresas integradas al Grupo de la Electrónica, a la Empresa de Servicios y Aseguramiento de la Calidad, ESAC y a otras entidades del sistema del MIC.');
INSERT INTO `importadoras` VALUES ('101', '104', '716', 'CEDAI', 'EMPRESA DE AUTOMATIZACIÓN INTEGRAL', 'MIC', 'Calle 13 esq. a G No 302, Vedado, Plaza de la Revolución, La Habana', 'Automatización de procesos completo parte de ellos en las diferentes ramas de la industria. Automatización de edificios, integración de los sistemas automatizados.');
INSERT INTO `importadoras` VALUES ('102', '105', '719', 'TECNOSIME', 'EMPRESA COMERCIALIZADORA DE SERVICIOS TECNICOS Y TECNOLOGICOS', 'Ministerio de Industrias - GESIME', 'Avenida Independencia  No. 774 e/ Tulipán y Conill', 'Dedicada a la realización de estudios de mercado y comercialización de servicios técnicos y tecnológicos en la rama mecánica y metalúrgica, a entidades que operen en moneda libremente convertible. Asimismo, representar firmas extranjeras que comercialicen materiales, equipos y tecnología de la rama metalúrgica y mecánica en los mercados interno y latinoamericano.');
INSERT INTO `importadoras` VALUES ('103', '106', '722', 'COMERCIAL CUPET, S.A.', 'SOCIEDAD MERCANTIL CUBANA COMERCIAL CUPET, S.A.', 'Ministerio de Energía y Minas', 'Calle 11 Nº511 e/ D y E, Vedado.', 'Importar y Exportar  servicios petroleros en las actividades de exploración, producción y refinación de hidrocarburos. Importar, Exportar y Reexportar equipos, equipamiento tecnológico y materiales requeridos para la ejecución y cumplimiento de los contratos petroleros y de Asociación Económica Internacional, para la Unión Cuba Petróleo y sus Empresas.');
INSERT INTO `importadoras` VALUES ('104', '107', '723', 'HABAGUANEX, S.A.', 'EMPRESA  DE EXPORTACION E IMPORTACION DE LA OFICINA DEL HISTORIADOR DE CIUDAD DE LA HABANA', 'OSDE CENTRO HISTORICO', 'Oficios 52 esq. Obrapía, 5to.piso, Habana Vieja, La Habana.', 'Servicios Turísticos hoteleros y extrahoteleros con cadenas de restaurantes, tiendas y mercados. Negociaciones para la importación y exportación de todo lo concerniente a la restauración y construcción de empresas para la inversión en la restauración y reconstrucción de hoteles en el Centro Histórico');
INSERT INTO `importadoras` VALUES ('105', '108', '729', 'ENA', 'EMPRESA DE ASTILLEROS', 'MITRANS', 'Carretera del Naval No. 9, Casablanca,  Regla', 'Presta servicios de arrendamiento de instalaciones y equipos a entidades extranjeras, suministrar fuerza de trabajo, ofrecer servicios de remodelación, impermeabilización de cubiertas y mantenimiento constructivo a instalaciones e inmuebles, servicios de catering, asesorar a entidades clientes, realizar proyectos de nuevas construcciones, realizar modificaciones.');
INSERT INTO `importadoras` VALUES ('106', '109', '730', 'SUMARPO', 'EMPRESA DE SUMINISTROS MARITIMO PORTUARIO,', 'MITRANS', 'San Diego No.93 e/ Tiscornia y Final. Casablanca ', 'Garantiza en todos los puertos del país el suministro a buques nacionales y extranjeros de todos los productos y medios materiales, suministra a entidades de la UMP, rama naval y otras entidades del país.');
INSERT INTO `importadoras` VALUES ('107', '110', '731', 'GRUPO PALCO', 'GRUPO EMPRESARIAL PALCO', 'CECM', 'Ave 146 No. 1104 e/ entre 11 y 17 D, Reparto Cubanacán, Municipio Playa La Habana', 'Dedicada a promover, organizar y realizar todo tipo de eventos nacionales e internacionales, tales como congresos, seminarios, ferias comerciales, exposiciones, etc. Pactar cualquier servicio de conferencias o de exposiciones, como traducción, secretaria técnica, montaje de exposiciones, servicios aduanales, reproducción de documentos, entre otros. Brinda servicios turísticos en general, hotelería y otras ofertas de un Hotel propiedad del complejo Palacio de las Convenciones, presta además servicios gastronómicos.');
INSERT INTO `importadoras` VALUES ('108', '111', '736', 'DATYS', 'EMPRESA PARA EL DESARROLLO DE TECNOLOGÍAS Y SISTEMAS DEL MINISTERIO DEL INTERIOR.', 'MININT', '5ta. Ave. Nº3401 e/ 34 y 36 piso 1, Playa, La Habana', null);
INSERT INTO `importadoras` VALUES ('109', '112', '737', 'EMPRESA DE SUMINISTROS MARITIMO PORTUARIO, SUMARPO2', 'SUMARPO INTERNACIONAL', 'MITRANS', 'Desamparados s/n Esq. A Egido, Muelle Juan Manuel Díaz, Habana Vieja, La Habana.', 'Avituallamiento a Buques Extranjeros, al transporte, ferreterías y otros,');
INSERT INTO `importadoras` VALUES ('110', '113', '738', 'CDC', 'CARIBBEAN DRYDOCK COMPANY, S.A. ', 'MITRANS', 'Carretera del Naval #9, Casablanca, Regla, Ciudad Habana', 'Construcción y reparación de embarcaciones y reparación de tanques de combustible en la refinería.');
INSERT INTO `importadoras` VALUES ('111', '114', '739', 'RADIOCUBA', 'EMPRESA DE RADIOCOMUNICACIONES Y DIFUSIÓN DE CUBA', 'MIC', 'Habana No. 406 entre Obispo y Obrapía, municipio Habana Vieja, Ciudad de La Habana', 'Dirigir, controlar, operar y comercializar el sistema de trasmisión de la radiodifusión sonora de los canales de televisión; es proveedora del servicio satelital Inmarsat. Se dedica a la radiodifusión internacional por Onda Corta. Compra o se provee de insumos y tecnología de punta para su desarrollo tecnológico. Brinda servicios de arrendamiento de facilidades técnicas a otras empresas así como de espacios locales y en torres de telecomunicación y servicios de consultoría técnica en Radiocomunicaciones.');
INSERT INTO `importadoras` VALUES ('112', '115', '740', 'IMPRESOS DE SEGURIDAD (ACITED)', 'EMPRESA COMERCIALIZADORA INTEGRAL DE TECNOLOGÍAS ESPECIALES DESARROLLADAS (IMPRESO DE SEGURIDAD)', 'MININT', 'Calle 23, esquina Giralt Arroyo Naranjo, Ciudad de la Habana', 'Servicios de mecánica, equipos, electrónica, computación, fotografía, promoción y criminalística, además servicios vinculados con la actividad investigativa del órgano, productos mecánicos, producciones químicas.');
INSERT INTO `importadoras` VALUES ('113', '116', '746', 'EMPRESA COMPONENTES ELECTRONICOS', 'EMPRESA DE COMPONENTES ELECTRONICOS “ERNESTO CHE GUEVARA\"', 'MIC', 'No.16 e/ Ave Colón y Ave. Alvaro Barba. Rpto. Orlando Jeréz, Pinar del Río.', null);
INSERT INTO `importadoras` VALUES ('114', '117', '747', 'COMERCIALIZADORA D’ LEONE', 'COMERCIALIZADORA D’ LEONE', 'CECM', 'Edificio Lonja del Comercio 5to.piso Ofici.C', null);
INSERT INTO `importadoras` VALUES ('115', '118', '748', 'EMPRESA GALERIA HABANA', 'EMPRESA GALERIA HABANA', 'MINCULT', 'LINEA No.460 e/ E y F, PLAZA, LA HABANA.', null);
INSERT INTO `importadoras` VALUES ('116', '119', '753', 'SOLINTEL, S.A.', 'EMPRESAS DE SOLUCIONES INTEGRALES, S.A.', 'MIC', 'Edificio 1ª y B, Inmobiliaria Palco, Oficina 13-A (Presidencia) y 7-C (Comercial). Municipio Plaza de la Revolución, La Habana.', 'Empresa de Soluciones Integrales Telecomunicaciones (SOLINTEL S.A.)');
INSERT INTO `importadoras` VALUES ('117', '120', '749', 'PROCESADORA DE SOYA', 'EMPRESA PROCESADORA DE LA SOYA, PDS', 'MINAL', 'CARRETERA DE MAR VERDE KM 3 ½ , SANTIAGO DE CUBA.', null);
INSERT INTO `importadoras` VALUES ('118', '121', '752', 'CUBACONTROL', 'SOCIEDAD MERCANTIL CUBANA SERVICIOS INTERNACIONALES DE SUPERVISIÓN CUBACONTROL, S.A', 'MINCEX', 'CALLE CONILL Nº 580 ESQ. A 26, VEDADO. LA HABANA.', 'Ejecución de las operaciones comerciales de supervisión e inspección en cuanto a la calidad, peso, embalaje y demás relacionadas con el embarque de los productos importados o exportados tanto en Cuba como en el extranjero a las órdenes del cliente.');
INSERT INTO `importadoras` VALUES ('119', '122', '755', 'CUBAGRO', 'EMPRESA COMERCIALIZADORA DE PRODUCTOS AGROPECUARIOS Y AGROINDUSTRIALES S.A ', 'MINFAR', 'Ave.51 e/ 220 y 228, San Miguel, La Lisa. La Habana.', 'Producir y comercializar de forma mayorista productos agropecuarios, agroindustriales y sus derivados, así como los insumos para dichas producciones en moneda nacional y divisas.');
INSERT INTO `importadoras` VALUES ('120', '123', '757', 'TECNOTUR', 'SOCIEDAD MERCANTIL CUBANA TECNOTUR, S.A.', 'MINTUR', 'Calle 32 #309 e/ 3ra. Y 5ta. Miramar, Playa. La Habana.', 'Prestar servicios de instalación, montaje, mantenimiento, reparación, asistencia técnica, diagnostico, y recuperación de equipos gastronómicos, cámaras frías y equipos de climatización asociados.');
INSERT INTO `importadoras` VALUES ('121', '124', '738', 'TCLR, S.A.', 'TUNDER CONTAINER', 'MITRANS', 'Ave. 26 Nº560 e/ 31 y 33, Nuevo Vedado. La Habana. Cuba ', 'Alquiler de Contenedores');

-- ----------------------------
-- Table structure for inspectoras
-- ----------------------------
DROP TABLE IF EXISTS `inspectoras`;
CREATE TABLE `inspectoras` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8 ROW_FORMAT=COMPACT;

-- ----------------------------
-- Records of inspectoras
-- ----------------------------
INSERT INTO `inspectoras` VALUES ('1', 'i1 ');
INSERT INTO `inspectoras` VALUES ('2', 'i2');

-- ----------------------------
-- Table structure for instpagos
-- ----------------------------
DROP TABLE IF EXISTS `instpagos`;
CREATE TABLE `instpagos` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(55) NOT NULL,
  `descripcion` varchar(75) NOT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=armscii8 ROW_FORMAT=DYNAMIC;

-- ----------------------------
-- Records of instpagos
-- ----------------------------
INSERT INTO `instpagos` VALUES ('1', 'Carta de credito', 'Carta de credito');
INSERT INTO `instpagos` VALUES ('2', 'Carta credito a la vista', 'Carta credito a la vista');
INSERT INTO `instpagos` VALUES ('3', 'En concignacion ', 'Pago cuando lo vendan ');
INSERT INTO `instpagos` VALUES ('4', 'Transferencia ', 'Trasferencia bancaria');

-- ----------------------------
-- Table structure for listaempaques
-- ----------------------------
DROP TABLE IF EXISTS `listaempaques`;
CREATE TABLE `listaempaques` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `productossolicitado_id` int(11) NOT NULL,
  `cantidad` int(11) NOT NULL,
  `envio_id` int(11) DEFAULT NULL COMMENT 'esta FK se usa en el mtto de "diseño" de la oferta que es un mtto en que la FK de contenedore_id se queda vacia esperando la segunda fase de "concreción" de la oferta. Esta FK directo con el nevio permite que cdo se gestione el envio se pueda gestionar directamente el plan de cont y los prod que e piensa abarcar en c/ envio.\r\n\r\n\r\nHay que concluir que c/ variante tendria sus ventajas y desventajas pero esta propicia una entrada mas rapida de algo ue puede ser desechada x el cleinte al fin y al cabo.',
  `precio_ofertado` decimal(9,2) DEFAULT NULL COMMENT 'en dependencia de la cantidad puede ser que el precio que se oferte sea menor al precio nominal del producto',
  PRIMARY KEY (`id`) USING BTREE,
  KEY `productossolicitado_id` (`productossolicitado_id`) USING BTREE,
  KEY `listaempaques_ibfk_5` (`envio_id`) USING BTREE,
  CONSTRAINT `listaempaques_ibfk_4` FOREIGN KEY (`productossolicitado_id`) REFERENCES `productossolicitados` (`id`),
  CONSTRAINT `listaempaques_ibfk_5` FOREIGN KEY (`envio_id`) REFERENCES `envios` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=77 DEFAULT CHARSET=utf8 ROW_FORMAT=DYNAMIC;

-- ----------------------------
-- Records of listaempaques
-- ----------------------------
INSERT INTO `listaempaques` VALUES ('48', '20', '1', '26', '2.00');
INSERT INTO `listaempaques` VALUES ('51', '20', '54', '27', '2.00');
INSERT INTO `listaempaques` VALUES ('54', '20', '45', '25', '2.00');
INSERT INTO `listaempaques` VALUES ('55', '22', '50', '25', '77.00');
INSERT INTO `listaempaques` VALUES ('63', '41', '1', '34', '2.00');
INSERT INTO `listaempaques` VALUES ('64', '41', '2', '35', '2.00');
INSERT INTO `listaempaques` VALUES ('67', '35', '2', '38', '2.00');
INSERT INTO `listaempaques` VALUES ('69', '41', '2', '40', '2.00');
INSERT INTO `listaempaques` VALUES ('73', '35', '39', '37', '2.00');
INSERT INTO `listaempaques` VALUES ('74', '35', '3', '41', '2.00');
INSERT INTO `listaempaques` VALUES ('76', '41', '1', '39', '2.00');

-- ----------------------------
-- Table structure for navieras
-- ----------------------------
DROP TABLE IF EXISTS `navieras`;
CREATE TABLE `navieras` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8 ROW_FORMAT=COMPACT;

-- ----------------------------
-- Records of navieras
-- ----------------------------
INSERT INTO `navieras` VALUES ('1', 'APM-Maersk');
INSERT INTO `navieras` VALUES ('2', 'Mediterranean Shg Co');
INSERT INTO `navieras` VALUES ('3', 'CMA CGM group');
INSERT INTO `navieras` VALUES ('4', 'COSCO Shiping CO Ltd');
INSERT INTO `navieras` VALUES ('5', 'Hapag-lloyd');

-- ----------------------------
-- Table structure for ofertas
-- ----------------------------
DROP TABLE IF EXISTS `ofertas`;
CREATE TABLE `ofertas` (
  `id` int(11) NOT NULL,
  `fecha` date DEFAULT NULL COMMENT 'fecha en que se precionó el boton ofertar en el view de ofertas. a partir de aqui em ieza a contar los dias de validez de la oferta y el clinete debe pronunciarse antes que eso. el resultado quedará en fecha de aprobacion (la fecha) y en el estado el resultado de este proceso.',
  `dias_validez` int(11) NOT NULL,
  `dias_garantia` int(11) NOT NULL,
  `importe` decimal(9,2) DEFAULT NULL COMMENT 'a pesar e poder calcularse se almacena parae vitar ca''lculos complecados en un atributo qu es relativamente muy solictado',
  `fleteMarino` decimal(9,2) DEFAULT NULL,
  `seguro` decimal(9,2) DEFAULT NULL,
  `inspeccion_Origen` decimal(9,2) DEFAULT NULL,
  `costo_TCH` decimal(25,0) DEFAULT NULL,
  `estadooferta_id` int(11) DEFAULT NULL,
  `num_contrato` varchar(20) DEFAULT NULL COMMENT 'pueda estar nulo para ofertas que fueron aceptadas y por ende no se convirtieron en contrato. Es decir, las ofertas con este campo lleno son ofertas aceptadas.',
  `porciento_procesado` decimal(9,2) DEFAULT NULL,
  `porciento_entregado` decimal(9,2) DEFAULT NULL COMMENT 'la forma de calcular estos campos tiene que ver con la tabla de empaques, contenedores, cant_emtregada etc, nada que ver con la cuentecita tonta de total_envios culminados/total_envios',
  `fecha_aprobacion` date DEFAULT NULL COMMENT 'no tiene que ser la fecha de la oferta pork puede haber hasta tantos dias como diga el atributo "dias de validez" dias de diferencia , observar que el campo  estadooferta permite saber si ya la oferta se aceptó o no pero no en qué fecha.\r\npero eso no hace que el campo estado sea redundante pork ese campo representa muchas mas cosas.\r\n',
  `puerto_destino_id` int(11) DEFAULT NULL,
  `almacen_destino_id` int(11) DEFAULT NULL COMMENT 'o el almacen o el puerto estaria en null en dependencia del termino de entrega de la solicitud, si la kiere en puerto o la quiere en almacen. Este es un atributo que esencialmente nomencla el destino que desa el cliente. Lo que si varia de envio en envio es el origen y x lo tanto es atrb del envio y no de la oferta',
  `aseguradora_id` int(11) DEFAULT NULL,
  `inspectora_id` int(11) DEFAULT NULL,
  `descuento` decimal(9,2) DEFAULT '0.00',
  PRIMARY KEY (`id`) USING BTREE,
  KEY `estadooferta_id` (`estadooferta_id`) USING BTREE,
  KEY `puerto_destino_id` (`puerto_destino_id`) USING BTREE,
  KEY `almacen_destino_id` (`almacen_destino_id`) USING BTREE,
  KEY `aseguradora_id` (`aseguradora_id`) USING BTREE,
  KEY `inspectora_id` (`inspectora_id`) USING BTREE,
  CONSTRAINT `ofertas_ibfk_2` FOREIGN KEY (`estadooferta_id`) REFERENCES `estadoofertas` (`id`),
  CONSTRAINT `ofertas_ibfk_3` FOREIGN KEY (`id`) REFERENCES `solicitudes` (`id`),
  CONSTRAINT `ofertas_ibfk_4` FOREIGN KEY (`puerto_destino_id`) REFERENCES `puertos` (`id`),
  CONSTRAINT `ofertas_ibfk_5` FOREIGN KEY (`almacen_destino_id`) REFERENCES `almacenes` (`id`),
  CONSTRAINT `ofertas_ibfk_6` FOREIGN KEY (`aseguradora_id`) REFERENCES `aseguradoras` (`id`),
  CONSTRAINT `ofertas_ibfk_7` FOREIGN KEY (`inspectora_id`) REFERENCES `inspectoras` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=armscii8 ROW_FORMAT=DYNAMIC;

-- ----------------------------
-- Records of ofertas
-- ----------------------------
INSERT INTO `ofertas` VALUES ('13', '2018-12-15', '7', '7', '5659.00', '7.00', '7.00', '7.00', '7', '1', null, null, null, '2019-04-05', '1', '4', '1', '1', '0.00');
INSERT INTO `ofertas` VALUES ('16', '2019-04-12', '30', '90', '4432.00', '5.00', '4.00', '3.00', '4', '5', '22', null, null, '2019-04-12', '1', '4', '1', '1', '0.00');
INSERT INTO `ofertas` VALUES ('17', null, '30', '90', '2435.60', null, '3.00', '3.00', null, '1', null, null, null, null, null, '4', '2', '1', '5.00');
INSERT INTO `ofertas` VALUES ('21', '2019-03-19', '30', '90', '0.00', null, null, '1.00', null, '1', null, null, null, null, '8', '4', null, '2', '0.00');
INSERT INTO `ofertas` VALUES ('30', null, '30', '90', '0.00', '3.00', '34.00', '34.00', '3', '1', null, null, null, null, '10', '1', '1', '1', '0.00');

-- ----------------------------
-- Table structure for paises
-- ----------------------------
DROP TABLE IF EXISTS `paises`;
CREATE TABLE `paises` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8 ROW_FORMAT=COMPACT;

-- ----------------------------
-- Records of paises
-- ----------------------------
INSERT INTO `paises` VALUES ('1', 'Cuba');
INSERT INTO `paises` VALUES ('2', 'Francia');
INSERT INTO `paises` VALUES ('3', 'Canadá');
INSERT INTO `paises` VALUES ('4', 'España');
INSERT INTO `paises` VALUES ('5', 'Chile');
INSERT INTO `paises` VALUES ('6', 'Brazil');

-- ----------------------------
-- Table structure for parametros
-- ----------------------------
DROP TABLE IF EXISTS `parametros`;
CREATE TABLE `parametros` (
  `id` int(11) NOT NULL,
  `desde` date DEFAULT NULL,
  `hasta` date DEFAULT NULL,
  `naviera_id` int(11) DEFAULT NULL,
  `transportista_id` int(11) DEFAULT NULL,
  `estadooferta_id` int(11) DEFAULT NULL,
  `puerto_id` int(11) DEFAULT NULL,
  `solicitante_id` int(11) DEFAULT NULL,
  `tipoproducto_id` int(11) DEFAULT NULL,
  `producto_id` int(11) DEFAULT NULL,
  `paise_id` int(11) DEFAULT NULL,
  `tcontenedore_id` int(11) DEFAULT NULL,
  `alm_orig` int(11) DEFAULT NULL,
  `alm_dest` int(11) DEFAULT NULL,
  `puerto_orig` int(11) DEFAULT NULL,
  `puerto_dest` int(11) DEFAULT NULL,
  `trasnp_origen_id` int(11) DEFAULT NULL,
  `transp_dest_id` int(11) DEFAULT NULL,
  `estado_contratos` tinyint(1) DEFAULT NULL COMMENT 'utilizado por la vista vlistaempaques para determinar si se esta trabajando con empaques de envios con contratos o no',
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=MyISAM DEFAULT CHARSET=utf8 ROW_FORMAT=FIXED;

-- ----------------------------
-- Records of parametros
-- ----------------------------
INSERT INTO `parametros` VALUES ('1', '2018-12-03', '2018-12-12', '2', null, '1', null, null, null, null, null, null, '1', '4', '10', '1', '4', '1', '1');

-- ----------------------------
-- Table structure for plancontenedores
-- ----------------------------
DROP TABLE IF EXISTS `plancontenedores`;
CREATE TABLE `plancontenedores` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `envio_id` int(11) NOT NULL,
  `tcontenedore_id` int(11) NOT NULL,
  `cantidad` int(11) NOT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  KEY `tcontenedore_id` (`tcontenedore_id`) USING BTREE,
  KEY `plancontenedores_ibfk_2` (`envio_id`) USING BTREE,
  CONSTRAINT `plancontenedores_ibfk_1` FOREIGN KEY (`tcontenedore_id`) REFERENCES `tcontenedores` (`id`),
  CONSTRAINT `plancontenedores_ibfk_2` FOREIGN KEY (`envio_id`) REFERENCES `envios` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=55 DEFAULT CHARSET=utf8 ROW_FORMAT=DYNAMIC;

-- ----------------------------
-- Records of plancontenedores
-- ----------------------------
INSERT INTO `plancontenedores` VALUES ('30', '26', '1', '1');
INSERT INTO `plancontenedores` VALUES ('32', '27', '1', '1');
INSERT INTO `plancontenedores` VALUES ('34', '25', '1', '2');
INSERT INTO `plancontenedores` VALUES ('39', '34', '1', '3');
INSERT INTO `plancontenedores` VALUES ('40', '35', '1', '1');
INSERT INTO `plancontenedores` VALUES ('45', '38', '1', '1');
INSERT INTO `plancontenedores` VALUES ('47', '40', '1', '1');
INSERT INTO `plancontenedores` VALUES ('51', '37', '1', '1');
INSERT INTO `plancontenedores` VALUES ('52', '41', '1', '1');
INSERT INTO `plancontenedores` VALUES ('54', '39', '1', '3');

-- ----------------------------
-- Table structure for precios_navieras
-- ----------------------------
DROP TABLE IF EXISTS `precios_navieras`;
CREATE TABLE `precios_navieras` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `naviera_id` int(11) NOT NULL,
  `precio` decimal(9,2) NOT NULL COMMENT 'Precio del tramo sencillamente, la dif e/ trasladar un cont de 20 o de 40 o ref o no ya esta reflejado en la tabla naviera_paises',
  `origen_id` int(11) NOT NULL,
  `destino_id` int(11) NOT NULL,
  `tcontenedore_id` int(11) NOT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  KEY `transportista_id` (`naviera_id`) USING BTREE,
  KEY `puerto_id` (`origen_id`) USING BTREE,
  KEY `destino_id` (`destino_id`) USING BTREE,
  KEY `tcontenedore_id` (`tcontenedore_id`) USING BTREE,
  CONSTRAINT `precios_navieras_ibfk_1` FOREIGN KEY (`naviera_id`) REFERENCES `navieras` (`id`),
  CONSTRAINT `precios_navieras_ibfk_2` FOREIGN KEY (`origen_id`) REFERENCES `puertos` (`id`),
  CONSTRAINT `precios_navieras_ibfk_4` FOREIGN KEY (`destino_id`) REFERENCES `puertos` (`id`),
  CONSTRAINT `precios_navieras_ibfk_5` FOREIGN KEY (`tcontenedore_id`) REFERENCES `tcontenedores` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8 ROW_FORMAT=DYNAMIC;

-- ----------------------------
-- Records of precios_navieras
-- ----------------------------
INSERT INTO `precios_navieras` VALUES ('1', '2', '10.00', '10', '1', '1');
INSERT INTO `precios_navieras` VALUES ('2', '1', '14.00', '2', '1', '1');
INSERT INTO `precios_navieras` VALUES ('3', '1', '500.00', '9', '1', '1');
INSERT INTO `precios_navieras` VALUES ('4', '1', '411.00', '4', '1', '1');
INSERT INTO `precios_navieras` VALUES ('5', '1', '784.00', '13', '1', '1');
INSERT INTO `precios_navieras` VALUES ('6', '1', '74.00', '11', '1', '1');
INSERT INTO `precios_navieras` VALUES ('7', '2', '74.00', '13', '1', '2');
INSERT INTO `precios_navieras` VALUES ('8', '2', '630.00', '2', '1', '2');
INSERT INTO `precios_navieras` VALUES ('9', '2', '74.00', '10', '1', '2');
INSERT INTO `precios_navieras` VALUES ('10', '5', '1000.00', '9', '1', '2');
INSERT INTO `precios_navieras` VALUES ('11', '5', '741.00', '13', '1', '3');

-- ----------------------------
-- Table structure for precios_transportistas
-- ----------------------------
DROP TABLE IF EXISTS `precios_transportistas`;
CREATE TABLE `precios_transportistas` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `transportista_id` int(11) NOT NULL,
  `almacene_id` int(11) NOT NULL,
  `puerto_id` int(11) NOT NULL,
  `precio` decimal(9,2) NOT NULL COMMENT 'ver tabla precios naviera',
  `tcontenedore_id` int(11) NOT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  KEY `almacene_id` (`almacene_id`) USING BTREE,
  KEY `transportista_id` (`transportista_id`) USING BTREE,
  KEY `puerto_id` (`puerto_id`) USING BTREE,
  KEY `tcontenedore_id` (`tcontenedore_id`) USING BTREE,
  CONSTRAINT `precios_transportistas_ibfk_1` FOREIGN KEY (`almacene_id`) REFERENCES `almacenes` (`id`),
  CONSTRAINT `precios_transportistas_ibfk_2` FOREIGN KEY (`transportista_id`) REFERENCES `transportistas` (`id`),
  CONSTRAINT `precios_transportistas_ibfk_4` FOREIGN KEY (`puerto_id`) REFERENCES `puertos` (`id`),
  CONSTRAINT `precios_transportistas_ibfk_5` FOREIGN KEY (`tcontenedore_id`) REFERENCES `tcontenedores` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8 ROW_FORMAT=DYNAMIC;

-- ----------------------------
-- Records of precios_transportistas
-- ----------------------------
INSERT INTO `precios_transportistas` VALUES ('1', '1', '1', '1', '200.00', '1');
INSERT INTO `precios_transportistas` VALUES ('2', '1', '1', '1', '300.00', '2');
INSERT INTO `precios_transportistas` VALUES ('3', '1', '1', '3', '100.00', '1');
INSERT INTO `precios_transportistas` VALUES ('4', '1', '1', '3', '400.00', '2');
INSERT INTO `precios_transportistas` VALUES ('5', '1', '2', '2', '700.00', '2');
INSERT INTO `precios_transportistas` VALUES ('6', '4', '1', '10', '700.00', '1');
INSERT INTO `precios_transportistas` VALUES ('7', '4', '1', '10', '921.00', '2');
INSERT INTO `precios_transportistas` VALUES ('8', '4', '4', '1', '74.00', '2');
INSERT INTO `precios_transportistas` VALUES ('9', '4', '4', '1', '74.00', '1');
INSERT INTO `precios_transportistas` VALUES ('10', '5', '5', '5', '74.00', '2');
INSERT INTO `precios_transportistas` VALUES ('11', '1', '4', '1', '100.00', '1');

-- ----------------------------
-- Table structure for productos
-- ----------------------------
DROP TABLE IF EXISTS `productos`;
CREATE TABLE `productos` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) NOT NULL,
  `descripcion` text CHARACTER SET armscii8 NOT NULL,
  `foto` varchar(255) CHARACTER SET armscii8 NOT NULL,
  `precio` decimal(15,0) NOT NULL DEFAULT '0',
  `tipoproducto_id` int(11) NOT NULL DEFAULT '1',
  `peso` decimal(9,2) NOT NULL DEFAULT '0.00',
  `alto` decimal(9,2) NOT NULL DEFAULT '0.00',
  `ancho` decimal(9,2) NOT NULL DEFAULT '0.00',
  `largo` decimal(9,2) NOT NULL DEFAULT '0.00',
  `cantidad_pila_permitida` int(11) NOT NULL DEFAULT '0',
  `posicion_estatica` tinyint(1) NOT NULL DEFAULT '1' COMMENT 'si es el producto se puede parar sobre su altura no tiene una posición estática. Si el atrb es false es que puede pararse por cualquier lado.\r\nlos ultimos 5 argusmentos supuestamente son ls necesarios para que otra app pueda calcular la cant de contendores necesarios pararealizar un envio',
  PRIMARY KEY (`id`) USING BTREE,
  KEY `unidad_id` (`foto`) USING BTREE,
  KEY `tipoproducto_id` (`tipoproducto_id`) USING BTREE,
  CONSTRAINT `productos_ibfk_2` FOREIGN KEY (`tipoproducto_id`) REFERENCES `tipoproductos` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8 ROW_FORMAT=COMPACT;

-- ----------------------------
-- Records of productos
-- ----------------------------
INSERT INTO `productos` VALUES ('1', 'Carretilla', 'Carretilla', 'fotos//2018-11-02-08392609-0083-8.jpg', '2', '1', '2.00', '2.00', '2.00', '2.00', '2', '0');
INSERT INTO `productos` VALUES ('4', 'Tractor', 'Tractor de agricultura', 'fotos//2018-11-09-10444709-0083-4.jpg', '4', '1', '0.00', '0.00', '0.00', '0.00', '0', '1');
INSERT INTO `productos` VALUES ('5', 'Candado', 'Candado ', 'fotos//2018-12-05-08580609-1002-2.jpg', '77', '2', '77.00', '77.00', '77.00', '77.00', '7', '1');
INSERT INTO `productos` VALUES ('6', 'Lijas para madera', 'Lijas para madera', 'fotos//2018-12-05-08580609-1002-2.jpg', '3', '3', '3.00', '3.00', '3.00', '2.99', '303', '1');
INSERT INTO `productos` VALUES ('7', 'Martillo', 'martillo para ', 'fotos//2018-12-05-08580609-1002-2.jpg', '0', '3', '0.00', '0.00', '0.00', '0.00', '0', '1');
INSERT INTO `productos` VALUES ('8', 'Lijas para autos', 'Lijas para autos', 'fotos//2018-12-05-08580609-1002-2.jpg', '5', '3', '5.00', '8.00', '5.00', '6.00', '4', '1');
INSERT INTO `productos` VALUES ('10', 'Hoja de corte', 'Para cortar cualquier tipo de metal', 'fotos//2018-12-11-06084234-1101-1.jpg', '355', '3', '0.00', '0.00', '0.00', '0.00', '0', '1');
INSERT INTO `productos` VALUES ('11', 'Mazo ', 'Mazo plando para golpear ', 'fotos//2019-03-09-04421729-2030-5.jpg', '15', '8', '10.00', '13.00', '14.00', '4.00', '4', '1');
INSERT INTO `productos` VALUES ('12', 'Medidor de aire', 'Mide el aire de las gomas', 'fotos//2019-03-18-16150109-5531-8.jpg', '15', '1', '0.00', '0.00', '0.00', '0.00', '0', '1');
INSERT INTO `productos` VALUES ('13', 'Lampara recargable', 'Lampra recargable de barias de hasta 24horas', 'fotos//2019-03-18-16162409-5082-6.jpg', '0', '2', '1.00', '1.00', '4.00', '4.00', '5', '1');
INSERT INTO `productos` VALUES ('14', 'Cargador de baterias', 'Para cargar baterias de cualquier vehiculpo incluye las pinzas', 'fotos//2019-03-18-16175811-1567-0.jpg', '5', '8', '5.00', '1.00', '6.00', '7.00', '4', '1');
INSERT INTO `productos` VALUES ('15', 'Pinzas de carga', 'Pinzas de carga', 'fotos//2019-03-18-16185611-1203-6.jpg', '1', '8', '1.00', '1.00', '1.00', '1.00', '1', '1');

-- ----------------------------
-- Table structure for productossolicitados
-- ----------------------------
DROP TABLE IF EXISTS `productossolicitados`;
CREATE TABLE `productossolicitados` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `producto_id` int(11) NOT NULL,
  `solicitude_id` int(11) NOT NULL,
  `cantidad` int(11) NOT NULL,
  `precio` decimal(9,2) DEFAULT NULL COMMENT 'este precio está claro que debe existir en esta tabla, no porque cambie el precio del prodcuto debe cambiar el precio del prod solictado en algún momento',
  PRIMARY KEY (`id`) USING BTREE,
  KEY `solicitude_id` (`solicitude_id`) USING BTREE,
  KEY `producto_id` (`producto_id`) USING BTREE,
  CONSTRAINT `productossolicitados_ibfk_2` FOREIGN KEY (`solicitude_id`) REFERENCES `solicitudes` (`id`),
  CONSTRAINT `productossolicitados_ibfk_3` FOREIGN KEY (`producto_id`) REFERENCES `productos` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=54 DEFAULT CHARSET=armscii8 ROW_FORMAT=DYNAMIC;

-- ----------------------------
-- Records of productossolicitados
-- ----------------------------
INSERT INTO `productossolicitados` VALUES ('20', '1', '13', '100', '2.00');
INSERT INTO `productossolicitados` VALUES ('22', '5', '13', '50', '77.00');
INSERT INTO `productossolicitados` VALUES ('35', '1', '17', '44', '2.00');
INSERT INTO `productossolicitados` VALUES ('36', '1', '18', '44', '2.00');
INSERT INTO `productossolicitados` VALUES ('37', '1', '19', '44', '2.00');
INSERT INTO `productossolicitados` VALUES ('39', '1', '21', '1', '2.00');
INSERT INTO `productossolicitados` VALUES ('41', '1', '16', '3', '2.00');
INSERT INTO `productossolicitados` VALUES ('42', '1', '24', '4', '2.00');
INSERT INTO `productossolicitados` VALUES ('43', '5', '27', '3', '77.00');
INSERT INTO `productossolicitados` VALUES ('44', '1', '28', '1', '2.00');
INSERT INTO `productossolicitados` VALUES ('46', '1', '20', '44', '2.00');
INSERT INTO `productossolicitados` VALUES ('47', '15', '20', '4', '1.00');
INSERT INTO `productossolicitados` VALUES ('48', '1', '29', '55', '2.00');
INSERT INTO `productossolicitados` VALUES ('49', '5', '29', '66', '77.00');
INSERT INTO `productossolicitados` VALUES ('50', '8', '29', '456', '5.00');
INSERT INTO `productossolicitados` VALUES ('51', '10', '29', '76', '355.00');
INSERT INTO `productossolicitados` VALUES ('52', '11', '29', '34', '15.00');
INSERT INTO `productossolicitados` VALUES ('53', '14', '29', '243', '5.00');

-- ----------------------------
-- Table structure for puertos
-- ----------------------------
DROP TABLE IF EXISTS `puertos`;
CREATE TABLE `puertos` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(255) NOT NULL,
  `paise_id` int(11) NOT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  KEY `paise_id` (`paise_id`) USING BTREE,
  CONSTRAINT `puertos_ibfk_1` FOREIGN KEY (`paise_id`) REFERENCES `paises` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8 ROW_FORMAT=COMPACT;

-- ----------------------------
-- Records of puertos
-- ----------------------------
INSERT INTO `puertos` VALUES ('1', 'Mariel', '1');
INSERT INTO `puertos` VALUES ('2', 'Port Hawkesbury', '3');
INSERT INTO `puertos` VALUES ('3', 'Habana', '1');
INSERT INTO `puertos` VALUES ('4', 'Matanzas', '1');
INSERT INTO `puertos` VALUES ('5', 'Puerto Padre', '1');
INSERT INTO `puertos` VALUES ('6', 'Nicaro', '1');
INSERT INTO `puertos` VALUES ('7', 'Moa', '1');
INSERT INTO `puertos` VALUES ('8', 'Satiago de Cuba', '1');
INSERT INTO `puertos` VALUES ('9', 'Tuktoyaktuk', '3');
INSERT INTO `puertos` VALUES ('10', 'Churchill', '3');
INSERT INTO `puertos` VALUES ('11', 'Thunder Bay', '3');
INSERT INTO `puertos` VALUES ('12', 'Marathon', '3');
INSERT INTO `puertos` VALUES ('13', 'Michipicoten Harbour', '3');
INSERT INTO `puertos` VALUES ('14', 'Hull', '1');

-- ----------------------------
-- Table structure for roles
-- ----------------------------
DROP TABLE IF EXISTS `roles`;
CREATE TABLE `roles` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) NOT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8 ROW_FORMAT=DYNAMIC;

-- ----------------------------
-- Records of roles
-- ----------------------------
INSERT INTO `roles` VALUES ('1', 'Administrador');
INSERT INTO `roles` VALUES ('2', 'Comercial');
INSERT INTO `roles` VALUES ('3', 'Cliente');
INSERT INTO `roles` VALUES ('4', 'J\' Compañía');
INSERT INTO `roles` VALUES ('5', 'Naviera');
INSERT INTO `roles` VALUES ('6', 'Transportista');
INSERT INTO `roles` VALUES ('7', 'Juridico');

-- ----------------------------
-- Table structure for solicitantes
-- ----------------------------
DROP TABLE IF EXISTS `solicitantes`;
CREATE TABLE `solicitantes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(200) NOT NULL,
  `direccion` varchar(200) NOT NULL,
  `telefono` varchar(100) NOT NULL,
  `representado` varchar(200) NOT NULL,
  `condicion_rep` varchar(55) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `tipossolicitante_id` int(11) NOT NULL,
  `importadora_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  KEY `user_id` (`user_id`) USING BTREE,
  KEY `tipossolicitante_id` (`tipossolicitante_id`) USING BTREE,
  KEY `importadora_id` (`importadora_id`) USING BTREE,
  CONSTRAINT `solicitantes_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  CONSTRAINT `solicitantes_ibfk_2` FOREIGN KEY (`tipossolicitante_id`) REFERENCES `tipossolicitantes` (`id`),
  CONSTRAINT `solicitantes_ibfk_3` FOREIGN KEY (`importadora_id`) REFERENCES `importadoras` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=armscii8 ROW_FORMAT=DYNAMIC;

-- ----------------------------
-- Records of solicitantes
-- ----------------------------
INSERT INTO `solicitantes` VALUES ('1', 'Divep', 'a', '', 'a', 'a', '19', 'a', '1', null);
INSERT INTO `solicitantes` VALUES ('2', 'b', 'b', 'b', 'b', 'b', '14', 'g', '1', null);
INSERT INTO `solicitantes` VALUES ('6', 'aa', '22', '22', '22', '22', '22', 'a@b.com', '1', null);
INSERT INTO `solicitantes` VALUES ('7', 'a1', 'ff', '22', 'aa', 'ff', '23', 'a@b.coma', '1', null);
INSERT INTO `solicitantes` VALUES ('8', 'Divep', '100 % 51 Y bOYEROS', 'Por el minsiterio de Comercio Exterior', 'Carlos Dias ', 'Jefe de Ventas', '24', 'diverp@mintrans.cu', '1', null);
INSERT INTO `solicitantes` VALUES ('9', 'Cimex', '31A %106y108 ', 'Minsiterio de Comercio Exterior', 'Roberto Hernandez', 'Jefe de compra', '25', 'erg@cimex.cu', '1', null);
INSERT INTO `solicitantes` VALUES ('10', 'Cujae', 'dsfdsf', 'Minisiterio de Comercio Exterior', 'Sonia Perez', 'Dr INGeni', '26', 'cujae@cuaje.cu', '1', '44');
INSERT INTO `solicitantes` VALUES ('11', 'etecsa', 'sddsgdgdg', 'dxgfg', 'sdfdsgsd', 'fgfgfdg', '27', 'etecsa@cimex.cu', '1', '66');
INSERT INTO `solicitantes` VALUES ('12', 'FAR', 'plaza', '11', 'pp', '1er tte', '28', 'adsf@gmail.com', '1', '76');

-- ----------------------------
-- Table structure for solicitudes
-- ----------------------------
DROP TABLE IF EXISTS `solicitudes`;
CREATE TABLE `solicitudes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `fecha` date NOT NULL,
  `instpago_id` int(11) NOT NULL,
  `solicitante_id` int(11) NOT NULL,
  `inspeccion_origen` tinyint(1) NOT NULL,
  `detalles_destino` varchar(255) NOT NULL COMMENT 'importante cdo la sol es de un termino de entrega mas alla del exw. representa donde exactamente el cliente quiere el envio, puede representar un puerto de aqui o alla, o un almacen de él',
  `fecha_entrega` date DEFAULT NULL COMMENT 'fecha deseada por el cliente como la máxima a realizar la oferta',
  `fecha_ini_proceso` date DEFAULT NULL COMMENT 'fecha en que igi comienza a atender la solicitud, se considera cdo se ha creado una oferta asociada',
  `planificada` tinyint(4) DEFAULT NULL COMMENT 'se pone en true cdo una oferta ha planficado todo su pedido y además el comercial clik en un boton de terminar la planificacion',
  `fecha_limite_entrega` date DEFAULT NULL COMMENT 'Fecha que el cliente pone como restricción de cuando es el máximo que está dispuesto a esperar.\r\nUtil para que el comercial desestime la elaboración de una oferta que de antemano no le va a resular útil al cliente.',
  PRIMARY KEY (`id`) USING BTREE,
  KEY `solicitante_id` (`solicitante_id`) USING BTREE,
  KEY `instpago_id` (`instpago_id`) USING BTREE,
  CONSTRAINT `solicitudes_ibfk_3` FOREIGN KEY (`solicitante_id`) REFERENCES `solicitantes` (`id`),
  CONSTRAINT `solicitudes_ibfk_4` FOREIGN KEY (`instpago_id`) REFERENCES `instpagos` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=31 DEFAULT CHARSET=armscii8 ROW_FORMAT=DYNAMIC;

-- ----------------------------
-- Records of solicitudes
-- ----------------------------
INSERT INTO `solicitudes` VALUES ('13', '2018-12-15', '1', '1', '1', 'En el puerto de la habana ', null, '2018-12-15', '1', '2019-12-31');
INSERT INTO `solicitudes` VALUES ('16', '2019-03-18', '1', '1', '1', 'En el puerto de Pinar del Rio ', null, '2019-04-09', '1', null);
INSERT INTO `solicitudes` VALUES ('17', '2019-03-18', '1', '1', '1', 'En el puerto de Pinar del Rio ', null, '2019-04-15', '0', null);
INSERT INTO `solicitudes` VALUES ('18', '2019-03-18', '1', '1', '1', 'En el puerto de Pinar del Rio ', null, null, '0', null);
INSERT INTO `solicitudes` VALUES ('19', '2019-03-18', '1', '1', '1', 'En el puerto de Pinar del Rio ', null, null, '0', null);
INSERT INTO `solicitudes` VALUES ('20', '2019-03-18', '1', '1', '1', 'En el puerto de Pinar del Rio ', null, null, '0', null);
INSERT INTO `solicitudes` VALUES ('21', '2019-03-19', '2', '1', '1', 'hfhgfgf', null, '2019-03-19', '0', null);
INSERT INTO `solicitudes` VALUES ('24', '2019-03-25', '1', '1', '0', '3', null, null, null, null);
INSERT INTO `solicitudes` VALUES ('25', '2019-03-25', '1', '1', '0', '3', null, null, null, null);
INSERT INTO `solicitudes` VALUES ('26', '2019-03-25', '1', '1', '0', '33', null, null, null, null);
INSERT INTO `solicitudes` VALUES ('27', '2019-03-25', '1', '1', '0', '3', null, null, null, null);
INSERT INTO `solicitudes` VALUES ('28', '2019-03-26', '1', '1', '1', 'puerto del mariel', null, null, null, null);
INSERT INTO `solicitudes` VALUES ('29', '2019-04-09', '2', '1', '1', 'En el mariel ', null, null, null, null);
INSERT INTO `solicitudes` VALUES ('30', '2019-04-11', '1', '1', '1', 'jerweyrur', null, '2019-04-11', null, null);

-- ----------------------------
-- Table structure for tcontenedores
-- ----------------------------
DROP TABLE IF EXISTS `tcontenedores`;
CREATE TABLE `tcontenedores` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8 ROW_FORMAT=COMPACT;

-- ----------------------------
-- Records of tcontenedores
-- ----------------------------
INSERT INTO `tcontenedores` VALUES ('1', '20 p');
INSERT INTO `tcontenedores` VALUES ('2', '40 p');
INSERT INTO `tcontenedores` VALUES ('3', '20 pr');
INSERT INTO `tcontenedores` VALUES ('4', '40 pr');

-- ----------------------------
-- Table structure for tipoproductos
-- ----------------------------
DROP TABLE IF EXISTS `tipoproductos`;
CREATE TABLE `tipoproductos` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(200) NOT NULL,
  `descripcion` varchar(200) NOT NULL,
  `liquido` tinyint(1) DEFAULT '0',
  `foto` varchar(255) NOT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=armscii8 ROW_FORMAT=DYNAMIC;

-- ----------------------------
-- Records of tipoproductos
-- ----------------------------
INSERT INTO `tipoproductos` VALUES ('1', 'Equipo garaje', 'Equipos para el garaje', null, 'fotos//2018-11-02-08392609-0083-4.jpg');
INSERT INTO `tipoproductos` VALUES ('2', 'Bombillos', 'Bombillos de la mejor calidad ', '0', '/fotos//2018-11-02-08392609-0083-5.jpg');
INSERT INTO `tipoproductos` VALUES ('3', 'Lijas ', 'Las lijas qeu necesita ', '0', 'fotos//2018-11-02-08392609-0083-3.jpg');
INSERT INTO `tipoproductos` VALUES ('4', 'Elementos de izaje', 'Ya no importta el peso ', '0', 'fotos//2018-11-02-08392609-0083-6.jpg');
INSERT INTO `tipoproductos` VALUES ('5', 'Pintura', 'Colores de sus suenos', '0', 'fotos//2018-11-02-08392609-0083-7.jpg');
INSERT INTO `tipoproductos` VALUES ('8', 'Ferretria general', 'Todo lo que puede necesitar', '1', 'fotos//2018-11-09-10444709-0083-4.jpg');

-- ----------------------------
-- Table structure for tipossolicitantes
-- ----------------------------
DROP TABLE IF EXISTS `tipossolicitantes`;
CREATE TABLE `tipossolicitantes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `descripcion` varchar(255) NOT NULL,
  `nivel_compras_vip` decimal(9,2) NOT NULL COMMENT 'es el umbral que necesita un cliente alcanezar para el descuento en cant de dinero x año desd que se convirtió en cliente la 1era vez',
  `porciento_descuento_vip` decimal(9,2) NOT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8 ROW_FORMAT=DYNAMIC;

-- ----------------------------
-- Records of tipossolicitantes
-- ----------------------------
INSERT INTO `tipossolicitantes` VALUES ('1', 'Ninguno', '0.00', '0.00');
INSERT INTO `tipossolicitantes` VALUES ('2', 'Bronce', '100000.00', '5.00');
INSERT INTO `tipossolicitantes` VALUES ('3', 'Plata', '200000.00', '8.00');

-- ----------------------------
-- Table structure for transportistas
-- ----------------------------
DROP TABLE IF EXISTS `transportistas`;
CREATE TABLE `transportistas` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8 ROW_FORMAT=DYNAMIC;

-- ----------------------------
-- Records of transportistas
-- ----------------------------
INSERT INTO `transportistas` VALUES ('1', 'Cubanacan Expess');
INSERT INTO `transportistas` VALUES ('2', 'Taína ');
INSERT INTO `transportistas` VALUES ('3', 'Caribeña');
INSERT INTO `transportistas` VALUES ('4', 'Leamar');
INSERT INTO `transportistas` VALUES ('5', 'Wec Lines ');
INSERT INTO `transportistas` VALUES ('6', 'Tiba');
INSERT INTO `transportistas` VALUES ('7', 'iContainer');

-- ----------------------------
-- Table structure for trazas
-- ----------------------------
DROP TABLE IF EXISTS `trazas`;
CREATE TABLE `trazas` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `accione_id` int(11) DEFAULT NULL,
  `Tabla` varchar(20) DEFAULT NULL,
  `Fecha` datetime DEFAULT NULL,
  `idObjeto` int(11) DEFAULT NULL COMMENT 'Este es el id del objeto que se esta modificando, para saber exactamente que registro se modifico o borro, en el caso de adicionar esta en blanco.',
  `activo` tinyint(1) DEFAULT '1',
  `ip` varchar(30) DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  KEY `user_id` (`user_id`) USING BTREE,
  KEY `accione_id` (`accione_id`) USING BTREE,
  CONSTRAINT `trazas_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  CONSTRAINT `trazas_ibfk_2` FOREIGN KEY (`accione_id`) REFERENCES `acciones` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=40 DEFAULT CHARSET=utf8 ROW_FORMAT=DYNAMIC;

-- ----------------------------
-- Records of trazas
-- ----------------------------
INSERT INTO `trazas` VALUES ('6', '15', '1', 'Users', '2018-12-15 01:53:00', null, '1', null);
INSERT INTO `trazas` VALUES ('7', '15', '2', 'Users', '2018-12-15 01:53:00', null, '1', null);
INSERT INTO `trazas` VALUES ('8', '15', '1', 'Users', '2018-12-15 01:58:00', null, '1', null);
INSERT INTO `trazas` VALUES ('9', '15', '1', 'Users', '2018-12-15 02:02:00', null, '1', null);
INSERT INTO `trazas` VALUES ('10', '15', '1', 'Users', '2018-12-15 02:07:00', null, '1', null);
INSERT INTO `trazas` VALUES ('11', '15', '1', 'Users', '2018-12-15 02:09:00', null, '1', null);
INSERT INTO `trazas` VALUES ('12', '15', '3', 'Users', '2018-12-15 02:09:00', '25', '1', null);
INSERT INTO `trazas` VALUES ('13', '15', '3', 'Users', '2018-12-15 04:43:00', '12', '1', null);
INSERT INTO `trazas` VALUES ('14', '15', '1', 'Users', '2018-12-15 05:03:00', null, '1', null);
INSERT INTO `trazas` VALUES ('15', '15', '3', 'Users', '2018-12-15 05:03:00', '20', '1', null);
INSERT INTO `trazas` VALUES ('16', '19', '4', 'Ofertas', '2018-12-15 10:53:00', '13', '1', null);
INSERT INTO `trazas` VALUES ('17', '15', '3', 'Users', '2018-12-16 08:30:00', '16', '1', null);
INSERT INTO `trazas` VALUES ('18', '15', '1', 'Users', '2018-12-16 08:36:00', null, '1', null);
INSERT INTO `trazas` VALUES ('19', '19', '4', 'Ofertas', '2018-12-16 08:54:00', '14', '1', null);
INSERT INTO `trazas` VALUES ('20', '21', '3', 'Ofertas', '2019-02-26 12:24:00', '11', '1', null);
INSERT INTO `trazas` VALUES ('21', '21', '3', 'Ofertas', '2019-02-26 12:56:00', '10', '1', null);
INSERT INTO `trazas` VALUES ('22', '21', '3', 'Envios', '2019-03-09 12:07:00', '11', '1', null);
INSERT INTO `trazas` VALUES ('23', '21', '3', 'Envios', '2019-03-19 00:28:00', '19', '1', null);
INSERT INTO `trazas` VALUES ('24', '21', '3', 'Envios', '2019-03-22 22:51:00', '20', '1', null);
INSERT INTO `trazas` VALUES ('25', '21', '3', 'Envios', '2019-03-22 23:37:00', '22', '1', null);
INSERT INTO `trazas` VALUES ('26', '21', '3', 'Envios', '2019-03-22 23:38:00', '21', '1', null);
INSERT INTO `trazas` VALUES ('27', '21', '3', 'Envios', '2019-03-22 23:48:00', '24', '1', null);
INSERT INTO `trazas` VALUES ('28', '21', '3', 'Envios', '2019-03-22 23:48:00', '23', '1', null);
INSERT INTO `trazas` VALUES ('29', '19', '4', 'Ofertas', '2019-04-05 21:24:00', '13', '1', null);
INSERT INTO `trazas` VALUES ('30', '21', '3', 'Envios', '2019-04-11 21:39:00', '28', '1', null);
INSERT INTO `trazas` VALUES ('31', '21', '3', 'Envios', '2019-04-11 21:49:00', '29', '1', null);
INSERT INTO `trazas` VALUES ('32', '21', '3', 'Envios', '2019-04-12 22:36:00', '30', '1', null);
INSERT INTO `trazas` VALUES ('33', '21', '3', 'Envios', '2019-04-12 22:43:00', '31', '1', null);
INSERT INTO `trazas` VALUES ('34', '21', '3', 'Envios', '2019-04-12 22:45:00', '32', '1', null);
INSERT INTO `trazas` VALUES ('35', '21', '3', 'Envios', '2019-04-12 22:49:00', '33', '1', null);
INSERT INTO `trazas` VALUES ('36', '19', '4', 'Ofertas', '2019-04-12 23:10:00', '16', '1', null);
INSERT INTO `trazas` VALUES ('37', '19', '4', 'Ofertas', '2019-04-12 23:10:00', '16', '1', null);
INSERT INTO `trazas` VALUES ('38', '21', '3', 'Envios', '2019-04-15 22:53:00', '36', '1', null);
INSERT INTO `trazas` VALUES ('39', '15', '1', 'Users', '2019-04-19 18:04:00', null, '1', null);

-- ----------------------------
-- Table structure for users
-- ----------------------------
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(200) NOT NULL,
  `password` varchar(200) NOT NULL,
  `nombre_completo` varchar(50) NOT NULL,
  `role_id` int(11) DEFAULT NULL,
  `activo` tinyint(1) DEFAULT '1',
  `registrado` tinyint(1) DEFAULT NULL COMMENT 'indica si ya el registro del usuario fue:\r\nnull - no valorado por el comercial\r\n0 - desaprobado - implica activo = 0\r\n1 - aprobado - implica activo = 1',
  PRIMARY KEY (`id`) USING BTREE,
  KEY `users_fk_2` (`role_id`) USING BTREE,
  CONSTRAINT `users_fk_2` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=31 DEFAULT CHARSET=latin1 ROW_FORMAT=DYNAMIC;

-- ----------------------------
-- Records of users
-- ----------------------------
INSERT INTO `users` VALUES ('14', 'cc', '$2y$10$ogyoEi6wBOwlnzAcYUUFU.F9u6X6.JHFuYvD5w5b/gG6cUqKdZuCq', 'cc', '3', '1', '1');
INSERT INTO `users` VALUES ('15', 'Administrador', '$2y$10$ogyoEi6wBOwlnzAcYUUFU.F9u6X6.JHFuYvD5w5b/gG6cUqKdZuCq', 'Administrador', '1', '1', '1');
INSERT INTO `users` VALUES ('18', 'Jefe', '$2y$10$OWTvetqI6UExXzzGM0sU9./S9SHQmiyyzEHieEINpkA8fYJrIiqMe', 'Jefe de Compañía', '4', '1', '1');
INSERT INTO `users` VALUES ('19', 'Cliente', '$2y$10$Vx5rukfn7XASlvZJho72J.kBE3I5LJcqG.dE0.53PIeguBjp29AuS', 'cl', '3', '1', '1');
INSERT INTO `users` VALUES ('21', 'Comercial', '$2y$10$qozxbPvkLYPtgsDfAaYSCueKCovs40PkBj5qPRNrrMfjWmJ93QN4u', 'Comercial', '2', '1', '1');
INSERT INTO `users` VALUES ('22', 'dd', '$2y$10$nvc9RKQ5nYLYCOjCbHizSuCuYMGcS7AiU46dCwhFCWIg8CyauLC.6', 'aa', '3', '0', '0');
INSERT INTO `users` VALUES ('23', 'aa22', '$2y$10$CjAQfubvVTk27/hscJpyDOeMqwP8YwfzklELc/D7J1dq1rZ4AkVJ2', 'a1', '3', '0', '0');
INSERT INTO `users` VALUES ('24', 'Divep', '$2y$10$10LZWlDiykyg.vEOUhJ3pOClRld8orONDh4criLoe/boz9L0QzONi', 'Divep', '3', '0', null);
INSERT INTO `users` VALUES ('25', 'Cimex', '$2y$10$8nJ.2G4vN/ZK/3Tmc3hVD.dSi3enPtVSEvbkF3G3qMfVhhKh3uhxG', 'Cimex', '3', '0', null);
INSERT INTO `users` VALUES ('26', 'cujae', '$2y$10$qgf.CWS2oZLKi9BhLPN/W.drpEi7fh99ZAORoSFL3TztwmedSv4E2', 'Cujae', '3', '1', '1');
INSERT INTO `users` VALUES ('27', 'etecsa', '$2y$10$v22ycK0E2yxu6dN0FM6iyuACahQE4lTxqzMpDeYcjdYMsr14HOo1q', 'etecsa', '3', '0', '1');
INSERT INTO `users` VALUES ('28', 'far', '$2y$10$jvRPP/H77uaww0hH0ap2GeSa.M.P52uZPGpdS7/d.YIxt5G9NrIJm', 'FAR', '3', '1', '1');
INSERT INTO `users` VALUES ('29', 'juridico', '$2y$10$EueMfqkrCzwuNGGCoHQnwOZlOohygERJj9aVyimmeo06EgMR48zBW', 'Juridico', '7', '1', null);
INSERT INTO `users` VALUES ('30', 'comer', '$2y$10$j5LS1C9MMVY5/fsZEUOkkORUepZOZv.m4KUI63fdzMt2okj/FAbnW', 'c', '2', '1', null);


-- ----------------------------
-- View structure for aa
-- ----------------------------
DROP VIEW IF EXISTS `aa`;
CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER  VIEW `aa` AS select sum(`listaempaques`.`precio_ofertado`) AS `Sum(listaempaques.precio_ofertado)`,`listaempaques`.`cantidad` AS `cantidad` from (`listaempaques` join `envios` on((`listaempaques`.`envio_id` = `envios`.`id`))) where (`envios`.`oferta_id` = 13) group by `listaempaques`.`cantidad`;

-- ----------------------------
-- View structure for vauxfechacambiosofertas
-- ----------------------------
DROP VIEW IF EXISTS `vauxfechacambiosofertas`;
CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER  VIEW `vauxfechacambiosofertas` AS select `trazas`.`Fecha` AS `Fecha`,`trazas`.`idObjeto` AS `idObjeto` from `trazas` where (`trazas`.`accione_id` = 11);

-- ----------------------------
-- View structure for vauxfechacambiosol
-- ----------------------------
DROP VIEW IF EXISTS `vauxfechacambiosol`;
CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER  VIEW `vauxfechacambiosol` AS select `trazas`.`Fecha` AS `Fecha`,`trazas`.`idObjeto` AS `idObjeto` from `trazas` where (`trazas`.`accione_id` = 10);

-- ----------------------------
-- View structure for vauxfechavisofertas
-- ----------------------------
DROP VIEW IF EXISTS `vauxfechavisofertas`;
CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER  VIEW `vauxfechavisofertas` AS select `trazas`.`Fecha` AS `Fecha`,`trazas`.`idObjeto` AS `idObjeto` from `trazas` where (`trazas`.`accione_id` = 9);

-- ----------------------------
-- View structure for vauxfechavissolicitudes
-- ----------------------------
DROP VIEW IF EXISTS `vauxfechavissolicitudes`;
CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER  VIEW `vauxfechavissolicitudes` AS select `trazas`.`Fecha` AS `Fecha`,`trazas`.`idObjeto` AS `idObjeto` from `trazas` where (`trazas`.`accione_id` = 8);

-- ----------------------------
-- View structure for vauxlistaempaquesconcontratosentregado
-- ----------------------------
DROP VIEW IF EXISTS `vauxlistaempaquesconcontratosentregado`;
CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER  VIEW `vauxlistaempaquesconcontratosentregado` AS select `listaempaques`.`id` AS `id`,`listaempaques`.`productossolicitado_id` AS `productossolicitado_id`,`listaempaques`.`cantidad` AS `cantidad`,`listaempaques`.`envio_id` AS `envio_id`,`listaempaques`.`precio_ofertado` AS `precio_ofertado` from (`listaempaques` join `envios` on(((`listaempaques`.`envio_id` = `envios`.`id`) and (`envios`.`contrato` = 1) and (`envios`.`f_entrega` is not null))));

-- ----------------------------
-- View structure for vauxlistaempaquesconcontratosproceso
-- ----------------------------
DROP VIEW IF EXISTS `vauxlistaempaquesconcontratosproceso`;
CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER  VIEW `vauxlistaempaquesconcontratosproceso` AS select `listaempaques`.`id` AS `id`,`listaempaques`.`productossolicitado_id` AS `productossolicitado_id`,`listaempaques`.`cantidad` AS `cantidad`,`listaempaques`.`envio_id` AS `envio_id`,`listaempaques`.`precio_ofertado` AS `precio_ofertado` from (`listaempaques` join `envios` on(((`listaempaques`.`envio_id` = `envios`.`id`) and (`envios`.`contrato` = 1) and (`envios`.`f_embarque` is not null))));

-- ----------------------------
-- View structure for vauxprecioscontnavieras
-- ----------------------------
DROP VIEW IF EXISTS `vauxprecioscontnavieras`;
CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER  VIEW `vauxprecioscontnavieras` AS select `tcontenedores`.`id` AS `id`,ifnull(`precios_navieras`.`precio`,0) AS `precio_nav` from ((`parametros` join `tcontenedores`) left join `precios_navieras` on(((`tcontenedores`.`id` = `precios_navieras`.`tcontenedore_id`) and (`precios_navieras`.`naviera_id` = `parametros`.`naviera_id`) and (`precios_navieras`.`origen_id` = `parametros`.`puerto_orig`) and (`precios_navieras`.`destino_id` = `parametros`.`puerto_dest`))));

-- ----------------------------
-- View structure for vauxpreciosconttranspdest
-- ----------------------------
DROP VIEW IF EXISTS `vauxpreciosconttranspdest`;
CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER  VIEW `vauxpreciosconttranspdest` AS select `tcontenedores`.`id` AS `id`,ifnull(`precios_transportistas`.`precio`,0) AS `precio_td` from ((`parametros` join `tcontenedores`) left join `precios_transportistas` on(((`tcontenedores`.`id` = `precios_transportistas`.`tcontenedore_id`) and (`precios_transportistas`.`transportista_id` = `parametros`.`transp_dest_id`) and (`precios_transportistas`.`almacene_id` = `parametros`.`alm_dest`) and (`precios_transportistas`.`puerto_id` = `parametros`.`puerto_dest`))));

-- ----------------------------
-- View structure for vauxpreciosconttransporig
-- ----------------------------
DROP VIEW IF EXISTS `vauxpreciosconttransporig`;
CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER  VIEW `vauxpreciosconttransporig` AS select `tcontenedores`.`id` AS `id`,ifnull(`precios_transportistas`.`precio`,0) AS `precio_to` from ((`parametros` join `tcontenedores`) left join `precios_transportistas` on(((`tcontenedores`.`id` = `precios_transportistas`.`tcontenedore_id`) and (`precios_transportistas`.`transportista_id` = `parametros`.`trasnp_origen_id`) and (`precios_transportistas`.`almacene_id` = `parametros`.`alm_orig`) and (`precios_transportistas`.`puerto_id` = `parametros`.`puerto_orig`))));

-- ----------------------------
-- View structure for vcontendoresxenvios
-- ----------------------------
DROP VIEW IF EXISTS `vcontendoresxenvios`;
CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost`  VIEW `vcontendoresxenvios` AS SELECT distinct
contenedores.id,
contenedores.no_sello,
contenedores.codigo,
contenedores.tcontenedore_id,
listaempaques.envio_id
FROM
contenedores
INNER JOIN contenedoresxlistaempaques ON contenedoresxlistaempaques.contenedore_id = contenedores.id
INNER JOIN listaempaques ON contenedoresxlistaempaques.listaempaque_id = listaempaques.id ;

-- ----------------------------
-- View structure for vlistaempaques
-- ----------------------------
DROP VIEW IF EXISTS `vlistaempaques`;
CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER  VIEW `vlistaempaques` AS select `listaempaques`.`id` AS `id`,`listaempaques`.`productossolicitado_id` AS `productossolicitado_id`,`listaempaques`.`cantidad` AS `cantidad`,`listaempaques`.`envio_id` AS `envio_id`,`listaempaques`.`precio_ofertado` AS `precio_ofertado` from ((`parametros` join `listaempaques`) join `envios` on(((`listaempaques`.`envio_id` = `envios`.`id`) and (`envios`.`contrato` = `parametros`.`estado_contratos`))));

-- ----------------------------
-- View structure for vlistaempaquesconcontratos
-- ----------------------------
DROP VIEW IF EXISTS `vlistaempaquesconcontratos`;
CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER  VIEW `vlistaempaquesconcontratos` AS select `vauxlistaempaquesconcontratosentregado`.`cantidad` AS `cant_entrega`,`vauxlistaempaquesconcontratosproceso`.`cantidad` AS `cant_proceso`,`listaempaques`.`id` AS `id`,`listaempaques`.`productossolicitado_id` AS `productossolicitado_id`,`listaempaques`.`cantidad` AS `cantidad`,`listaempaques`.`envio_id` AS `envio_id`,`listaempaques`.`precio_ofertado` AS `precio_ofertado` from (((`listaempaques` join `envios` on(((`listaempaques`.`envio_id` = `envios`.`id`) and (`envios`.`contrato` = 1)))) left join `vauxlistaempaquesconcontratosentregado` on((`listaempaques`.`id` = `vauxlistaempaquesconcontratosentregado`.`id`))) left join `vauxlistaempaquesconcontratosproceso` on((`listaempaques`.`id` = `vauxlistaempaquesconcontratosproceso`.`id`)));

-- ----------------------------
-- View structure for vlistaempaquessincontratos
-- ----------------------------
DROP VIEW IF EXISTS `vlistaempaquessincontratos`;
CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER  VIEW `vlistaempaquessincontratos` AS select `listaempaques`.`id` AS `id`,`listaempaques`.`productossolicitado_id` AS `productossolicitado_id`,`listaempaques`.`cantidad` AS `cantidad`,`listaempaques`.`envio_id` AS `envio_id`,`listaempaques`.`precio_ofertado` AS `precio_ofertado` from (`listaempaques` join `envios` on(((`listaempaques`.`envio_id` = `envios`.`id`) and (`envios`.`contrato` = 0))));

-- ----------------------------
-- View structure for vnotifcambiosofertas
-- ----------------------------
DROP VIEW IF EXISTS `vnotifcambiosofertas`;
CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER  VIEW `vnotifcambiosofertas` AS select `vauxfechavisofertas`.`Fecha` AS `f_vis`,`vauxfechacambiosofertas`.`Fecha` AS `f_cambio`,`ofertas`.`id` AS `id`,`solicitantes`.`user_id` AS `user_id` from ((((`ofertas` join `vauxfechavisofertas` on((`vauxfechavisofertas`.`idObjeto` = `ofertas`.`id`))) join `vauxfechacambiosofertas` on((`vauxfechacambiosofertas`.`idObjeto` = `ofertas`.`id`))) join `solicitudes` on((`ofertas`.`id` = `solicitudes`.`id`))) join `solicitantes` on((`solicitudes`.`solicitante_id` = `solicitantes`.`id`))) where (`vauxfechacambiosofertas`.`Fecha` > `vauxfechavisofertas`.`Fecha`);

-- ----------------------------
-- View structure for vnotifcambiosolicitudes
-- ----------------------------
DROP VIEW IF EXISTS `vnotifcambiosolicitudes`;
CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER  VIEW `vnotifcambiosolicitudes` AS select `vauxfechavissolicitudes`.`Fecha` AS `f_vis`,`vauxfechacambiosol`.`Fecha` AS `f_cambio`,`solicitudes`.`id` AS `id`,`solicitantes`.`user_id` AS `user_id` from (((`solicitudes` join `vauxfechavissolicitudes` on((`vauxfechavissolicitudes`.`idObjeto` = `solicitudes`.`id`))) join `vauxfechacambiosol` on((`vauxfechavissolicitudes`.`idObjeto` = `solicitudes`.`id`))) join `solicitantes` on((`solicitudes`.`solicitante_id` = `solicitantes`.`id`))) where (`vauxfechacambiosol`.`Fecha` > `vauxfechavissolicitudes`.`Fecha`);

-- ----------------------------
-- View structure for vpreciosproveedores
-- ----------------------------
DROP VIEW IF EXISTS `vpreciosproveedores`;
CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER  VIEW `vpreciosproveedores` AS select `vauxprecioscontnavieras`.`id` AS `id`,`vauxprecioscontnavieras`.`precio_nav` AS `precio_nav`,`vauxpreciosconttranspdest`.`precio_td` AS `precio_td`,`vauxpreciosconttransporig`.`precio_to` AS `precio_to` from ((`vauxprecioscontnavieras` join `vauxpreciosconttranspdest` on((`vauxprecioscontnavieras`.`id` = `vauxpreciosconttranspdest`.`id`))) join `vauxpreciosconttransporig` on((`vauxprecioscontnavieras`.`id` = `vauxpreciosconttransporig`.`id`)))
order by `vauxprecioscontnavieras`.`id` ;

-- ----------------------------
-- View structure for vprodsolconplanes
-- ----------------------------
DROP VIEW IF EXISTS `vprodsolconplanes`;
CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER  VIEW `vprodsolconplanes` AS select `productossolicitados`.`id` AS `id`,`productossolicitados`.`producto_id` AS `producto_id`,`productossolicitados`.`solicitude_id` AS `solicitude_id`,`productossolicitados`.`cantidad` AS `cantidad`,`productossolicitados`.`precio` AS `precio`,ifnull(sum(`vlistaempaquessincontratos`.`cantidad`),0) AS `cant_ofertada`,(`productossolicitados`.`cantidad` - ifnull(sum(`vlistaempaquessincontratos`.`cantidad`),0)) AS `cant_pendiente`,concat(`productos`.`nombre`,' (',(`productossolicitados`.`cantidad` - ifnull(sum(`vlistaempaquessincontratos`.`cantidad`),0)),')') AS `descp` from ((`productossolicitados` left join `vlistaempaquessincontratos` on((`vlistaempaquessincontratos`.`productossolicitado_id` = `productossolicitados`.`id`))) join `productos` on((`productossolicitados`.`producto_id` = `productos`.`id`))) group by `productossolicitados`.`id`,`productossolicitados`.`producto_id`,`productossolicitados`.`solicitude_id`,`productossolicitados`.`cantidad`,`productossolicitados`.`precio`;

-- ----------------------------
-- View structure for vprodsolpendientes
-- ----------------------------
DROP VIEW IF EXISTS `vprodsolpendientes`;
CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER  VIEW `vprodsolpendientes` AS select `productossolicitados`.`id` AS `id`,`productossolicitados`.`producto_id` AS `producto_id`,`productossolicitados`.`solicitude_id` AS `solicitude_id`,`productossolicitados`.`cantidad` AS `cantidad`,`productossolicitados`.`precio` AS `precio`,ifnull(sum(`vlistaempaques`.`cantidad`),0) AS `cant_ofertada`,(`productossolicitados`.`cantidad` - ifnull(sum(`vlistaempaques`.`cantidad`),0)) AS `cant_pendiente`,concat(`productos`.`nombre`,' (',(`productossolicitados`.`cantidad` - ifnull(sum(`vlistaempaques`.`cantidad`),0)),')') AS `descp` from ((`productossolicitados` left join `vlistaempaques` on((`vlistaempaques`.`productossolicitado_id` = `productossolicitados`.`id`))) join `productos` on((`productossolicitados`.`producto_id` = `productos`.`id`))) group by `productossolicitados`.`id`;

-- ----------------------------
-- View structure for vprodsolproceso
-- ----------------------------
DROP VIEW IF EXISTS `vprodsolproceso`;
CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER  VIEW `vprodsolproceso` AS select `productossolicitados`.`id` AS `id`,`productossolicitados`.`producto_id` AS `producto_id`,`productossolicitados`.`solicitude_id` AS `solicitude_id`,`productossolicitados`.`cantidad` AS `cantidad`,`productossolicitados`.`precio` AS `precio`,ifnull(sum(`vlistaempaquesconcontratos`.`cantidad`),0) AS `cant_ofertada`,ifnull(sum(`vlistaempaquesconcontratos`.`cant_proceso`),0) AS `cant_proceso`,ifnull(sum(`vlistaempaquesconcontratos`.`cant_entrega`),0) AS `cant_entrega`,(`productossolicitados`.`cantidad` - ifnull(sum(`vlistaempaquesconcontratos`.`cant_entrega`),0)) AS `cant_pendiente`,concat(`productos`.`nombre`,' (',(`productossolicitados`.`cantidad` - ifnull(sum(`vlistaempaquesconcontratos`.`cant_entrega`),0)),')') AS `descp` from ((`productossolicitados` left join `vlistaempaquesconcontratos` on((`vlistaempaquesconcontratos`.`productossolicitado_id` = `productossolicitados`.`id`))) join `productos` on((`productossolicitados`.`producto_id` = `productos`.`id`))) group by `productossolicitados`.`id`;

-- ----------------------------
-- View structure for vrepdatosclientes
-- ----------------------------
DROP VIEW IF EXISTS `vrepdatosclientes`;
CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER  VIEW `vrepdatosclientes` AS select `solicitantes`.`id` AS `id`,`solicitantes`.`nombre` AS `nombre`,count(distinct `solicitudes`.`id`) AS `cantidad_solicitudes`,sum((`productossolicitados`.`cantidad` * `productossolicitados`.`precio`)) AS `dineroproducido` from ((`solicitantes` join `solicitudes` on((`solicitudes`.`solicitante_id` = `solicitantes`.`id`))) join `productossolicitados` on((`productossolicitados`.`solicitude_id` = `solicitudes`.`id`))) group by `solicitantes`.`id`,`solicitantes`.`nombre`;

-- ----------------------------
-- View structure for vrepofertasenestados
-- ----------------------------
DROP VIEW IF EXISTS `vrepofertasenestados`;
CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER  VIEW `vrepofertasenestados` AS select `ofertas`.`id` AS `codigo`,`solicitantes`.`nombre` AS `cliente`,`solicitudes`.`fecha` AS `fecha_solictud`,`ofertas`.`fecha` AS `fecha`,`estadoofertas`.`descripcion` AS `estado` from ((((`ofertas` join `solicitudes` on((`ofertas`.`id` = `solicitudes`.`id`))) join `solicitantes` on((`solicitudes`.`solicitante_id` = `solicitantes`.`id`))) join `parametros`) join `estadoofertas` on((`ofertas`.`estadooferta_id` = `estadoofertas`.`id`))) where ((`ofertas`.`estadooferta_id` = `parametros`.`estadooferta_id`) or isnull(`parametros`.`estadooferta_id`));

-- ----------------------------
-- View structure for vrepprodmassolicitados
-- ----------------------------
DROP VIEW IF EXISTS `vrepprodmassolicitados`;
CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER  VIEW `vrepprodmassolicitados` AS select `productos`.`id` AS `id`,`productos`.`nombre` AS `nombre`,sum(`productossolicitados`.`cantidad`) AS `cant_total` from (`productos` join `productossolicitados` on((`productossolicitados`.`producto_id` = `productos`.`id`))) group by `productos`.`id`,`productos`.`nombre` order by sum(`productossolicitados`.`cantidad`) desc;

-- ----------------------------
-- View structure for vtramitespendientes
-- ----------------------------
DROP VIEW IF EXISTS `vtramitespendientes`;
CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER  VIEW `vtramitespendientes` AS select distinct `vprodsolpendientes`.`solicitude_id` AS `id` from `vprodsolpendientes` where (`vprodsolpendientes`.`cant_pendiente` > 0);

-- ----------------------------
-- View structure for vusersconsolicitantes
-- ----------------------------
DROP VIEW IF EXISTS `vusersconsolicitantes`;
CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER  VIEW `vusersconsolicitantes` AS select `users`.`id` AS `id`,`users`.`username` AS `username`,`users`.`password` AS `password`,`users`.`nombre_completo` AS `nombre_completo`,`users`.`role_id` AS `role_id`,`users`.`activo` AS `activo`,`users`.`registrado` AS `registrado`,`solicitantes`.`id` AS `solicitante_id` from (`users` join `solicitantes` on((`solicitantes`.`user_id` = `users`.`id`)));
DROP TRIGGER IF EXISTS `fagreg`;
DELIMITER ;;
CREATE TRIGGER `fagreg` BEFORE INSERT ON `productos` FOR EACH ROW begin
  set new.agregado = now();
	end
;;
DELIMITER ;
DROP TRIGGER IF EXISTS `fhoy`;
DELIMITER ;;
CREATE TRIGGER `fhoy` BEFORE INSERT ON `solicitudes` FOR EACH ROW begin
set new.fecha = now();
end
;;
DELIMITER ;

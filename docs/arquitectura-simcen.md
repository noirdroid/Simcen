# Arquitectura de SimCen

## Enfoque

SimCen sigue una estructura MVC de tres capas:

- Presentación: layouts y vistas institucionales, enfoque SPA ligero con polling para alertas.
- Lógica de negocio: `SimcenComponent` y controladores especializados.
- Acceso a datos: ORM CakePHP y consultas SQL para reportes y agregados.

## Módulos

- Seguridad Triple A: usuarios, roles, trazas, mantenimiento y restauración.
- Gestión documental e impresión: solicitudes, control de calidad, impresoras, repositorio documental.
- Reportes y estadísticas: consumo por formato, impresora, área y proyecto.

## Reglas de negocio implementadas

- Renombrado seguro de documentos con códigos `SIMCEN-*`.
- Restricción de visibilidad documental por clasificación permitida.
- Rechazo automático por presupuesto mensual insuficiente.
- Confirmación de checklist antes de imprimir.
- Notificaciones en tiempo real mediante endpoint JSON y polling.

## Modelado UML sugerido

- Caso de uso: registrar solicitud, validar presupuesto, autorizar impresión, rechazar solicitud, consultar repositorio, exportar reportes.
- Clases: Usuario, Solicitud, Proyecto, Presupuesto, Formato, Impresora, Traza, Clasificación.
- Secuencia: Ejecutor -> SimCen -> Presupuesto -> Cola -> Operador -> Print Bridge -> Dispositivo.

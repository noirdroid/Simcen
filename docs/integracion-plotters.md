# Integración con plotters y controladores físicos

## Mecanismo propuesto

Se propone un servicio intermedio llamado `SimCen Print Bridge`:

1. SimCen aprueba una solicitud y publica el trabajo en una cola segura.
2. Un agente residente en Windows o Linux consume la cola, descarga el archivo y valida checksum.
3. El agente aplica reglas técnicas por formato, asociación impresora/plotter y perfil `EmpiEspecial.ctb`.
4. El agente envía el trabajo al spooler o SDK del fabricante.
5. El agente reporta estado, errores y número de job al backend.

## Canales recomendados

- API REST interna para administración y health checks.
- Redis Streams o RabbitMQ para la cola transaccional.
- WebSocket o polling corto para retroalimentación al panel.

## Beneficios

- Elimina la apertura manual de archivos en estaciones locales.
- Mantiene trazabilidad de extremo a extremo.
- Permite balancear carga entre dispositivos compatibles.
- Facilita auditoría de incidentes de impresión y consumo real de recursos.

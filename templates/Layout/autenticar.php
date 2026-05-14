<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Acceso | SIMCEN 2.0</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?= $this->Html->meta('icon') ?>
    <?= $this->Html->css('plugins/bootstrap/css/bootstrap.min.css') ?>
    <?= $this->Html->css('plugins/font-awesome/css/font-awesome.min.css') ?>
    <?= $this->Html->css('simcen-dashboard.css') ?>
</head>
<body class="simcen-auth">
    <?= $this->normalizeLegacyHtml($this->fetch('content')) ?>
    <script>
    window.SimcenConfig = {
        baseUrl: <?= json_encode($this->Url->build('/')) ?>
    };
    </script>
    <?= $this->Html->script('plugins/jquery.min.js') ?>
    <?= $this->Html->script('plugins/bootstrap/js/bootstrap.min.js') ?>
    <?= $this->Html->script('simcen-dashboard.js') ?>
</body>
</html>

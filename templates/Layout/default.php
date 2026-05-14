<?php
$context = $systemContext ?? [];
$navigation = $context['navigation'] ?? [];
$notifications = $context['notifications'] ?? [];
$quickActions = $context['quickActions'] ?? [];
$pulseUrl = $context['pulseUrl'] ?? '';
$currentPath = $context['currentPath'] ?? '';
$roleLabel = $context['roleLabel'] ?? '';
$pageTitle = $pageTitle ?? (($context['pageTitle'] ?? null) ?: 'Panel principal');
$initial = !empty($authUser['nombre']) ? strtoupper(substr((string)$authUser['nombre'], 0, 1)) : 'S';

$sidebarLogo = null;
if (is_file(WWW_ROOT . 'img' . DS . 'simcen_logo.png')) {
    $sidebarLogo = 'img/simcen_logo.png';
} elseif (is_file(WWW_ROOT . 'assets' . DS . 'pages' . DS . 'img' . DS . 'login' . DS . 'logo.png')) {
    $sidebarLogo = 'assets/pages/img/login/logo.png';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title><?= h($pageTitle) ?> | SIMCEN 2.0</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?= $this->Html->meta('icon') ?>
    <?= $this->Html->css('plugins/bootstrap/css/bootstrap.min.css') ?>
    <?= $this->Html->css('plugins/font-awesome/css/font-awesome.min.css') ?>
    <?= $this->Html->css('simcen-dashboard.css') ?>
    <?= $this->fetch('meta') ?>
    <?= $this->fetch('css') ?>
</head>
<body class="simcen-body">
<div class="simcen-shell">
    <aside class="simcen-sidebar" id="simcenSidebar">
        <div class="simcen-brand">
            <div class="simcen-brand-mark">
                <?php if ($sidebarLogo !== null): ?>
                    <div class="simcen-sidebar-logo-wrap">
                        <?= $this->Html->image($sidebarLogo, ['alt' => 'SIMCEN', 'class' => 'simcen-sidebar-logo']) ?>
                    </div>
                <?php else: ?>
                    <div class="simcen-brand-badge">S</div>
                <?php endif; ?>
                <div>
                    <h1>SIMCEN 2.0</h1>
                    <p>Gestion centralizada con trazabilidad, reportes y control operativo.</p>
                </div>
            </div>
        </div>

        <?php foreach ($navigation as $group): ?>
            <div class="simcen-section-title"><?= h($group['section']) ?></div>
            <?php foreach ($group['items'] as $item): ?>
                <?php
                $url = trim((string)$item['url'], '/');
                $active = $url !== '' && strpos(trim((string)$currentPath, '/'), $url) === 0 ? ' is-active' : '';
                ?>
                <a class="simcen-nav-link<?= $active ?>" href="<?= h($item['url']) ?>">
                    <i class="<?= h($item['icon']) ?>"></i>
                    <span><?= h($item['label']) ?></span>
                </a>
            <?php endforeach; ?>
        <?php endforeach; ?>

        <div class="simcen-sidebar-footer">
            <div class="simcen-upgrade-card">
                <div class="simcen-upgrade-title">Centro operativo activo</div>
                <p>Interfaz unificada con la funcionalidad historica del sistema.</p>
            </div>
        </div>
    </aside>

    <main class="simcen-main">
        <header class="simcen-header-bar">
            <div class="simcen-header-left">
                <button type="button" class="simcen-sidebar-toggle" id="simcenSidebarToggle" aria-label="Alternar menu">
                    <span></span><span></span><span></span>
                </button>
                <div>
                    <div class="simcen-header-kicker">SIMCEN</div>
                    <h2><?= h($pageTitle) ?></h2>
                </div>
            </div>
            <div class="simcen-header-right">
                <div class="simcen-header-search">
                    <i class="fa fa-search"></i>
                    <input type="text" placeholder="Buscar modulo, accion o reporte" aria-label="Buscar">
                </div>
                <div class="simcen-user-pill">
                    <span class="simcen-avatar"><?= h($initial) ?></span>
                    <div>
                        <strong><?= !empty($authUser['nombre']) ? h($authUser['nombre']) : 'Usuario' ?></strong>
                        <div class="simcen-muted"><?= h($roleLabel) ?></div>
                    </div>
                </div>
            </div>
        </header>

        <section class="simcen-topbar">
            <div class="simcen-topbar-panel simcen-topbar-panel-highlight">
                <strong>Estado de la plataforma</strong>
                <div class="simcen-muted">Monitoreo en tiempo real de solicitudes, trazas y reportes.</div>
            </div>

            <div class="simcen-topbar-panel">
                <strong>Alertas activas</strong>
                <div class="simcen-muted" style="margin-bottom: 10px;">
                    Bandeja operativa <span id="simcenNotifCounter"><?= count($notifications) ?></span>
                </div>
                <ul class="simcen-notification-list" id="simcenNotifList">
                    <?php if (empty($notifications)): ?>
                        <li class="simcen-empty">Sin alertas pendientes.</li>
                    <?php else: ?>
                        <?php foreach ($notifications as $notification): ?>
                            <li class="simcen-notification-item">
                                <a href="<?= h($notification['url']) ?>"><?= h($notification['title']) ?></a>
                                <div class="simcen-muted"><?= h($notification['message']) ?></div>
                            </li>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </ul>
            </div>

            <div class="simcen-topbar-panel">
                <strong>Acciones rapidas</strong>
                <ul class="simcen-quick-list">
                    <?php foreach ($quickActions as $action): ?>
                        <li class="simcen-quick-item"><a href="<?= h($action['url']) ?>"><?= h($action['label']) ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </section>

        <?= $this->Flash->render('auth') ?>
        <?= $this->Flash->render() ?>
        <div class="simcen-content-wrap">
            <?= $this->normalizeLegacyHtml($this->fetch('content')) ?>
        </div>
    </main>
</div>

<script>
window.SimcenConfig = {
    pulseUrl: <?= json_encode($pulseUrl) ?>,
    baseUrl: <?= json_encode($this->Url->build('/')) ?>
};
</script>
<?= $this->Html->script('plugins/jquery.min.js') ?>
<?= $this->Html->script('plugins/bootstrap/js/bootstrap.min.js') ?>
<?= $this->Html->script('simcen-dashboard.js') ?>
<?= $this->fetch('script') ?>
</body>
</html>

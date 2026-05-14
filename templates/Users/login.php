<?php
$loginLogo = null;
if (is_file(WWW_ROOT . 'img' . DS . 'simcen_logo.png')) {
    $loginLogo = 'img/simcen_logo.png';
} elseif (is_file(WWW_ROOT . 'assets' . DS . 'pages' . DS . 'img' . DS . 'login' . DS . 'logo.png')) {
    $loginLogo = 'assets/pages/img/login/logo.png';
}
?>
<div class="simcen-auth-shell">
    <section class="simcen-auth-brand">
        <div class="simcen-auth-brand-top">
            <div class="simcen-auth-brand-badge">
                <?php if ($loginLogo !== null): ?>
                    <?= $this->Html->image($loginLogo, ['alt' => 'SIMCEN', 'class' => 'simcen-auth-brand-logo']) ?>
                <?php else: ?>
                    <span>S</span>
                <?php endif; ?>
            </div>
            <div>
                <div class="simcen-auth-kicker">SIMCEN 2.0</div>
                <h1>Control de impresion y reportes con una interfaz moderna y operativa.</h1>
                <p>Acceda al centro administrativo para gestionar solicitudes, presupuestos, trazas y estadisticas sin perder rendimiento.</p>
            </div>
        </div>

        <div class="simcen-inline-metrics">
            <div class="simcen-mini-metric">
                <span>Reportes premium</span>
                <strong>+6</strong>
                <small>vistas analiticas con acceso rapido</small>
            </div>
            <div class="simcen-mini-metric">
                <span>Seguridad</span>
                <strong>Roles</strong>
                <small>control granular por tipo de usuario</small>
            </div>
            <div class="simcen-mini-metric">
                <span>Operacion</span>
                <strong>24/7</strong>
                <small>alertas y cola centralizada</small>
            </div>
        </div>
    </section>

    <section class="simcen-auth-form-panel">
        <div class="simcen-auth-card">
            <div class="simcen-auth-kicker">Acceso corporativo</div>
            <h2>Bienvenido de nuevo</h2>
            <p>Inicie sesion para entrar al panel central de SIMCEN.</p>

            <?= $this->Flash->render('auth') ?>
            <?= $this->Flash->render() ?>

            <?= $this->Form->create(null, ['class' => 'simcen-auth-form']) ?>
                <div class="simcen-form-grid simcen-auth-form-grid">
                    <div>
                        <label>Usuario</label>
                        <?= $this->Form->control('username', [
                            'label' => false,
                            'class' => 'form-control',
                            'placeholder' => 'usuario corporativo',
                            'required' => true,
                        ]) ?>
                    </div>
                    <div>
                        <label>Contrasena</label>
                        <?= $this->Form->control('password', [
                            'label' => false,
                            'class' => 'form-control',
                            'placeholder' => 'contrasena',
                            'type' => 'password',
                            'required' => true,
                        ]) ?>
                    </div>
                </div>
                <div class="simcen-actions">
                    <button class="btn btn-simcen" type="submit">Entrar al panel</button>
                </div>
            <?= $this->Form->end() ?>
        </div>
    </section>
</div>

<?php
$hero = $dashboard['hero'] ?? [];
$bridge = $dashboard['bridge'] ?? [];
$reports = $dashboard['reports'] ?? ['byFormat' => [], 'byPrinter' => []];
?>

<section class="simcen-hero">
    <div class="simcen-kicker"><?= h($hero['kicker'] ?? 'SIMCEN') ?></div>
    <h2 style="margin-top:8px;"><?= h($hero['title'] ?? 'Panel principal') ?></h2>
    <p><?= h($hero['description'] ?? '') ?></p>
    <?php if (!empty($hero['actions'])): ?>
        <div class="simcen-actions">
            <?php foreach ($hero['actions'] as $action): ?>
                <a class="btn" href="<?= h($action['url']) ?>"><?= h($action['label']) ?></a>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<?php if (!empty($dashboard['cards'])): ?>
    <section class="simcen-grid cards">
        <?php foreach ($dashboard['cards'] as $card): ?>
            <article class="simcen-card <?= h($card['tone']) ?>">
                <div class="simcen-card-label"><?= h($card['label']) ?></div>
                <div class="simcen-card-value"><?= h($card['value']) ?></div>
            </article>
        <?php endforeach; ?>
    </section>
<?php endif; ?>

<?php
$leftColumnNeeded = !empty($dashboard['queue']) || !empty($dashboard['budgets']);
$rightColumnNeeded = !empty($reports['byFormat']) || !empty($reports['byPrinter']) || !empty($dashboard['repository']) || !empty($bridge);
?>

<?php if ($leftColumnNeeded || $rightColumnNeeded): ?>
    <section class="simcen-layout-grid">
        <div>
            <?php if (!empty($dashboard['queue'])): ?>
                <article class="simcen-table-card" style="margin-bottom:22px;">
                    <h2>Cola activa de solicitudes</h2>
                    <table class="simcen-table">
                        <thead>
                        <tr>
                            <th>Fecha</th>
                            <th>Proyecto</th>
                            <th>Formato</th>
                            <th>Clasificacion</th>
                            <th>Archivo</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($dashboard['queue'] as $row): ?>
                            <tr>
                                <td><?= h($row['fecha_envio']) ?></td>
                                <td><?= h($row['proyecto']) ?></td>
                                <td><span class="simcen-badge"><?= h($row['formato']) ?></span></td>
                                <td><?= h($row['clasificacion']) ?></td>
                                <td><?= h(basename($row['nombre_fichero'])) ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </article>
            <?php endif; ?>

            <?php if (!empty($dashboard['budgets'])): ?>
                <article class="simcen-table-card">
                    <h2>Control presupuestario mensual</h2>
                    <table class="simcen-table">
                        <thead>
                        <tr>
                            <th>Area</th>
                            <th>Proyecto</th>
                            <th>Asignado</th>
                            <th>Consumido</th>
                            <th>Disponible</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($dashboard['budgets'] as $row): ?>
                            <tr>
                                <td><?= h($row['area']) ?></td>
                                <td><?= h($row['proyecto']) ?></td>
                                <td>$<?= number_format((float)$row['asignado'], 2) ?></td>
                                <td>$<?= number_format((float)$row['consumido'], 2) ?></td>
                                <td>$<?= number_format((float)$row['disponible'], 2) ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </article>
            <?php endif; ?>
        </div>

        <div>
            <?php if (!empty($reports['byFormat']) || !empty($reports['byPrinter'])): ?>
                <article class="simcen-table-card" style="margin-bottom:22px;">
                    <h2>Estadisticas rapidas</h2>

                    <?php if (!empty($reports['byFormat'])): ?>
                        <table class="simcen-table">
                            <thead>
                            <tr>
                                <th>Formato</th>
                                <th>Total</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($reports['byFormat'] as $row): ?>
                                <tr>
                                    <td><?= h($row['etiqueta']) ?></td>
                                    <td><?= h($row['total']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php endif; ?>

                    <?php if (!empty($reports['byPrinter'])): ?>
                        <table class="simcen-table" style="margin-top:18px;">
                            <thead>
                            <tr>
                                <th>Impresora</th>
                                <th>Total</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($reports['byPrinter'] as $row): ?>
                                <tr>
                                    <td><?= h($row['etiqueta']) ?></td>
                                    <td><?= h($row['total']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php endif; ?>
                </article>
            <?php endif; ?>

            <?php if (!empty($dashboard['repository'])): ?>
                <article class="simcen-table-card" style="margin-bottom:22px;">
                    <h2>Repositorio documental</h2>
                    <ul class="simcen-quick-list">
                        <?php foreach ($dashboard['repository'] as $row): ?>
                            <li class="simcen-quick-item">
                                <a href="<?= $this->Url->build(['controller' => 'Solicitudes', 'action' => 'view', $row['id']]) ?>">
                                    <?= h(basename($row['nombre_fichero'])) ?>
                                </a>
                                <div class="simcen-muted"><?= h($row['proyecto']) ?> · <?= h($row['clasificacion']) ?> · <?= h($row['fecha_decision']) ?></div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </article>
            <?php endif; ?>

            <?php if (!empty($bridge)): ?>
                <article class="simcen-bridge-card">
                    <h2><?= h($bridge['name']) ?></h2>
                    <p><?= h($bridge['summary']) ?></p>

                    <?php if (!empty($bridge['steps'])): ?>
                        <ul class="simcen-bridge-list">
                            <?php foreach ($bridge['steps'] as $step): ?>
                                <li class="simcen-quick-item"><?= h($step) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>

                    <?php if (!empty($bridge['channels'])): ?>
                        <div class="simcen-section-title" style="color:#62736c;margin-top:18px;">Canales de trabajo</div>
                        <ul class="simcen-bridge-list">
                            <?php foreach ($bridge['channels'] as $channel): ?>
                                <li class="simcen-quick-item"><?= h($channel) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </article>
            <?php endif; ?>
        </div>
    </section>
<?php endif; ?>

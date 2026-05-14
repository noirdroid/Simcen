<section class="simcen-hero">
    <div class="simcen-kicker">Reportes y estadisticas</div>
    <h2 style="margin-top:8px;">Solicitudes atrasadas</h2>
    <p>Listado de trabajos pendientes fuera del tiempo operativo esperado para control del operador y seguimiento de direccion.</p>
    <div class="simcen-actions">
        <a class="btn" href="<?= $this->Url->build(['action' => 'pdf']) ?>">Exportar PDF</a>
    </div>
</section>

<article class="simcen-table-card">
    <table class="simcen-table">
        <thead>
        <tr>
            <th>Usuario</th>
            <th>Nombre</th>
            <th>Fecha</th>
            <th>Fichero</th>
            <th>Clasificacion</th>
            <?php if ((int)$authUser['role_id'] === 3): ?>
                <th>Acciones</th>
            <?php endif; ?>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($vrepsolicitudesatrasadas as $item): ?>
            <tr>
                <td><?= h($item->usuario) ?></td>
                <td><?= h($item->username) ?></td>
                <td><?= $this->FF($item->fecha_envio) ?></td>
                <td><?= h(basename($item->nombre_fichero)) ?></td>
                <td><?= h($item->clasificacion) ?></td>
                <?php if ((int)$authUser['role_id'] === 3): ?>
                    <td>
                        <a class="simcen-link" href="<?= $this->Url->build(['controller' => 'Solicitudes', 'action' => 'imprimir', $item->id]) ?>">Imprimir</a>
                        · <?= $this->Form->postLink('Rechazar', ['controller' => 'Solicitudes', 'action' => 'cancelar', $item->id], ['confirm' => 'Confirma cancelar esta solicitud?', 'class' => 'simcen-link']) ?>
                    </td>
                <?php endif; ?>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</article>

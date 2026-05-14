<section class="simcen-hero">
    <div class="simcen-kicker">Flujo de trabajo</div>
    <h2 style="margin-top:8px;">Solicitudes <?= h($tipo) ?></h2>
    <p>Monitoreo centralizado del estado, presupuesto y trazabilidad de documentos enviados a impresión.</p>
</section>

<article class="simcen-table-card">
    <?php if (empty($solicitudes->toArray())): ?>
        <div class="simcen-empty">No existen solicitudes en esta vista.</div>
    <?php else: ?>
        <table class="simcen-table">
            <thead>
            <tr>
                <th>Fecha</th>
                <th>Usuario</th>
                <th>Proyecto</th>
                <th>Archivo</th>
                <th>Formato</th>
                <th>Clasificación</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($solicitudes as $solicitude): ?>
                <tr>
                    <td><?= $this->FF($solicitude->fecha_envio) ?></td>
                    <td><?= h($solicitude->user->nombre) ?></td>
                    <td><?= $solicitude->proyecto ? h($solicitude->proyecto->nombre) : '' ?></td>
                    <td><?= h(basename($solicitude->nombre_fichero)) ?></td>
                    <td><?= $solicitude->formato ? h($solicitude->formato->nombre_formato) : '' ?></td>
                    <td><?= $solicitude->clasificacione ? h($solicitude->clasificacione->nombre) : '' ?></td>
                    <td><?= $solicitude->estado ? h($solicitude->estado->tipo_estado) : '' ?></td>
                    <td>
                        <?= $this->Html->link('Ver', ['action' => 'view', $solicitude->id], ['class' => 'simcen-link']) ?>
                        <?php if ((int)$estado === 1 && (int)$authUser['role_id'] === 3): ?>
                            · <?= $this->Html->link('Imprimir', ['action' => 'imprimir', $solicitude->id], ['class' => 'simcen-link']) ?>
                            · <?= $this->Html->link('Rechazar', ['action' => 'cancelar', $solicitude->id], ['class' => 'simcen-link']) ?>
                        <?php elseif ((int)$estado === 1 && (int)$solicitude->user_id === (int)$authUser['id']): ?>
                            · <?= $this->Html->link('Editar', ['action' => 'edit', $solicitude->id], ['class' => 'simcen-link']) ?>
                            · <?= $this->Form->postLink('Eliminar', ['action' => 'delete', $solicitude->id], ['confirm' => '¿Confirma eliminar la solicitud?', 'class' => 'simcen-link']) ?>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</article>

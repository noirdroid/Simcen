<section class="simcen-hero">
    <div class="simcen-kicker">Repositorio documental</div>
    <h2 style="margin-top:8px;">Busqueda de proyectos finalizados</h2>
    <p>Consulta centralizada de documentos impresos con visibilidad gobernada por la clasificacion del usuario autenticado.</p>
</section>

<article class="simcen-form-card">
    <?= $this->Form->create() ?>
    <div class="simcen-form-grid">
        <div>
            <label>Usuario</label>
            <?= $this->Form->control('user_id', ['label' => false, 'class' => 'form-control', 'options' => $users, 'empty' => 'Todos']) ?>
        </div>
        <div>
            <label>Proyecto</label>
            <?= $this->Form->control('proyecto_id', ['label' => false, 'class' => 'form-control', 'options' => $proyectos, 'empty' => 'Todos']) ?>
        </div>
        <div>
            <label>Clasificacion</label>
            <?= $this->Form->control('clasificacione_id', ['label' => false, 'class' => 'form-control', 'options' => $clasificaciones, 'empty' => 'Todas']) ?>
        </div>
        <div>
            <label>Nombre de archivo</label>
            <?= $this->Form->control('fichero', ['label' => false, 'class' => 'form-control']) ?>
        </div>
        <div>
            <label>Desde</label>
            <?= $this->Form->control('desde', ['label' => false, 'class' => 'form-control', 'type' => 'date']) ?>
        </div>
        <div>
            <label>Hasta</label>
            <?= $this->Form->control('hasta', ['label' => false, 'class' => 'form-control', 'type' => 'date']) ?>
        </div>
    </div>
    <div class="simcen-actions">
        <button type="submit" class="btn btn-simcen">Buscar</button>
    </div>
    <?= $this->Form->end() ?>
</article>

<article class="simcen-table-card">
    <?php if (empty($solicitudes->toArray())): ?>
        <div class="simcen-empty">No se encontraron documentos con los criterios indicados.</div>
    <?php else: ?>
        <div class="simcen-table-wrap">
            <table class="simcen-table simcen-table-wide">
                <thead>
                <tr>
                    <th>Impresion</th>
                    <th>Usuario</th>
                    <th>Proyecto</th>
                    <th>Archivo</th>
                    <th>Clasificacion</th>
                    <th>Impresora</th>
                    <th>Detalle</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($solicitudes as $solicitude): ?>
                    <tr>
                        <td><?= $this->FF($solicitude->fecha_decision) ?></td>
                        <td><?= h($solicitude->user->nombre) ?></td>
                        <td><?= $solicitude->proyecto ? h($solicitude->proyecto->nombre) : '' ?></td>
                        <td><?= h(basename($solicitude->nombre_fichero)) ?></td>
                        <td><?= $solicitude->clasificacione ? h($solicitude->clasificacione->nombre) : '' ?></td>
                        <td><?= $solicitude->impresora ? h($solicitude->impresora->nombre_impresora) : 'Pendiente' ?></td>
                        <td><a class="simcen-link" href="<?= $this->Url->build(['action' => 'view', $solicitude->id]) ?>">Abrir ficha</a></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</article>

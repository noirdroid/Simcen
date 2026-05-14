<section class="simcen-hero">
    <div class="simcen-kicker">Operacion</div>
    <h2 style="margin-top:8px;">Checklist de calidad</h2>
    <p>Administre los puntos de control que el operador debe chequear antes de imprimir.</p>
</section>

<article class="simcen-table-card">
    <div class="simcen-table-header">
        <h3>Elementos del checklist</h3>
        <a class="btn btn-simcen" href="<?= $this->Url->build(['action' => 'add']) ?>">
            <i class="fa fa-plus-circle"></i> Agregar elemento
        </a>
    </div>

    <table class="table table-striped table-hover">
        <thead>
            <tr>
                <th>ID</th>
                <th>Descripcion</th>
                <th class="actions">Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($motivosrechazos as $motivosrechazo): ?>
            <tr>
                <td><?= (int)$motivosrechazo->id ?></td>
                <td><?= h($motivosrechazo->nombre) ?></td>
                <td class="actions">
                    <?= $this->Html->link('<i class="fa fa-pencil"></i>', ['action' => 'edit', $motivosrechazo->id], [
                        'escape' => false,
                        'class' => 'btn btn-default btn-xs',
                        'title' => 'Editar',
                    ]) ?>
                    <?= $this->Form->postLink('<i class="fa fa-trash"></i>', ['action' => 'delete', $motivosrechazo->id], [
                        'escape' => false,
                        'class' => 'btn btn-danger btn-xs',
                        'title' => 'Eliminar',
                        'confirm' => 'Esta seguro que quiere eliminar el elemento #' . (int)$motivosrechazo->id . '?',
                    ]) ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="paginator">
        <ul class="pagination">
            <?= $this->Paginator->first('&laquo;', ['escape' => false]) ?>
            <?= $this->Paginator->prev('&lsaquo;', ['escape' => false]) ?>
            <?= $this->Paginator->numbers() ?>
            <?= $this->Paginator->next('&rsaquo;', ['escape' => false]) ?>
            <?= $this->Paginator->last('&raquo;', ['escape' => false]) ?>
        </ul>
    </div>
</article>

<section class="simcen-hero">
    <div class="simcen-kicker">Seguridad Triple A</div>
    <h2 style="margin-top:8px;">Trazas del sistema</h2>
    <p>Auditoria de acciones realizadas por los usuarios en el sistema.</p>
</section>

<article class="simcen-form-card">
    <?= $this->Form->create(null, ['type' => 'post']) ?>
    <div class="simcen-form-grid">
        <div>
            <label>Usuario</label>
            <?= $this->Form->control('user_id', [
                'label' => false,
                'options' => $users,
                'empty' => 'Todos',
                'class' => 'form-control',
                'required' => false,
            ]) ?>
        </div>
        <div>
            <label>Accion</label>
            <?= $this->Form->control('accione_id', [
                'label' => false,
                'options' => $acciones,
                'empty' => 'Todas',
                'class' => 'form-control',
                'required' => false,
            ]) ?>
        </div>
        <div>
            <label>Tabla</label>
            <?= $this->Form->control('tabla', [
                'label' => false,
                'class' => 'form-control',
                'required' => false,
            ]) ?>
        </div>
        <div>
            <label>Desde</label>
            <?= $this->Form->control('desde', [
                'type' => 'date',
                'label' => false,
                'class' => 'form-control',
                'required' => false,
            ]) ?>
        </div>
        <div>
            <label>Hasta</label>
            <?= $this->Form->control('hasta', [
                'type' => 'date',
                'label' => false,
                'class' => 'form-control',
                'required' => false,
            ]) ?>
        </div>
    </div>
    <div class="simcen-actions">
        <button type="submit" class="btn btn-simcen">Buscar</button>
        <a class="btn btn-default" href="<?= $this->Url->build(['action' => 'index']) ?>">Limpiar</a>
    </div>
    <?= $this->Form->end() ?>
</article>

<article class="simcen-table-card" style="margin-top:16px;">
    <table class="simcen-table">
        <thead>
        <tr>
            <th>Usuario</th>
            <th>Accion</th>
            <th>Tabla</th>
            <th>Fecha y hora</th>
            <th>Id Objeto</th>
            <th>Direccion IP</th>
        </tr>
        </thead>
        <tbody>
        <?php $cont = 0; ?>
        <?php foreach ($trazas as $traza): ?>
            <?php $cont++; ?>
            <tr>
                <td><?= h($traza->user->username ?? '') ?></td>
                <td><?= h($traza->accione->descripcion ?? $traza->accione->Descripcion ?? '') ?></td>
                <td><?= h($traza->tabla) ?></td>
                <td><?= $this->FFH($traza->fecha) ?></td>
                <td><?= h($traza->idObjeto) ?></td>
                <td><?= h($traza->ip) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <div class="simcen-muted" style="margin-top:12px;"><?= (int)$cont ?> Registros</div>
</article>

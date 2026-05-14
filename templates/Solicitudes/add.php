<?php
$isEdit = !empty($solicitude->id);
$title = $isEdit ? 'Actualizar solicitud' : 'Nueva solicitud de impresión';
?>
<section class="simcen-hero">
    <div class="simcen-kicker">Gestión documental e impresión</div>
    <h2 style="margin-top:8px;"><?= h($title) ?></h2>
    <p>El documento se renombrará con un código autogenerado para evitar sobrescrituras y mantener trazabilidad completa.</p>
</section>

<article class="simcen-form-card">
    <?= $this->Form->create($solicitude, ['type' => 'file']) ?>
    <div class="simcen-form-grid">
        <div>
            <label>Proyecto</label>
            <?= $this->Form->control('proyecto_id', ['label' => false, 'class' => 'form-control', 'options' => $proyectos, 'empty' => 'Seleccione']) ?>
        </div>
        <div>
            <label>Clasificación de seguridad</label>
            <?= $this->Form->control('clasificacione_id', ['label' => false, 'class' => 'form-control', 'options' => $clasificaciones]) ?>
        </div>
        <div>
            <label>Formato</label>
            <?= $this->Form->control('formato_id', ['label' => false, 'class' => 'form-control', 'options' => $formatos, 'empty' => 'Seleccione']) ?>
        </div>
        <div>
            <label>Archivo</label>
            <?= $this->Form->control('nombre_fichero', ['label' => false, 'type' => 'file', 'class' => 'form-control', 'required' => !$isEdit, 'accept' => '.doc,.docx,.xls,.xlsx,.ppt,.pptx,.pdf,.dwg,.cdr,.rvt,.bmp,.jpg,.jpeg,.png']) ?>
        </div>
        <div>
            <label>Cantidad de páginas</label>
            <?= $this->Form->control('cantidad_paginas', ['label' => false, 'class' => 'form-control', 'min' => 1, 'default' => 1]) ?>
        </div>
        <div>
            <label>Cantidad de copias</label>
            <?= $this->Form->control('cantidad_copias', ['label' => false, 'class' => 'form-control', 'min' => 1, 'default' => 1]) ?>
        </div>
    </div>

    <div class="simcen-actions">
        <button type="submit" class="btn btn-simcen"><?= $isEdit ? 'Guardar cambios' : 'Enviar a cola' ?></button>
        <a class="btn btn-default" href="<?= $this->Url->build(['action' => 'index', 1]) ?>">Cancelar</a>
    </div>
    <?= $this->Form->end() ?>
</article>

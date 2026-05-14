<section class="simcen-hero">
    <div class="simcen-kicker">Seguridad Triple A</div>
    <h2 style="margin-top:8px;">Salvas de base de datos</h2>
    <p>Genere, restaure y elimine copias de seguridad del sistema.</p>
    <div class="simcen-actions">
        <a href="<?= $this->Url->build(['action' => 'index']) ?>" class="btn btn-simcen">
            <i class="fa fa-save"></i> Generar salva
        </a>
    </div>
</section>

<article class="simcen-form-card">
    <h2>Cargar salva externa</h2>
    <p class="simcen-muted">Suba un archivo <strong>.sql</strong> para dejarlo disponible en el repositorio de restauracion.</p>
    <?= $this->Form->create(null, ['type' => 'file']) ?>
    <div class="simcen-form-grid">
        <div>
            <label>Archivo SQL</label>
            <?= $this->Form->control('backup_file', [
                'type' => 'file',
                'label' => false,
                'class' => 'form-control',
                'accept' => '.sql',
                'required' => false,
            ]) ?>
        </div>
    </div>
    <div class="simcen-actions">
        <button type="submit" class="btn btn-simcen">Cargar salva</button>
    </div>
    <?= $this->Form->end() ?>
</article>

<article class="simcen-table-card">
    <?php if (!empty($vacio)): ?>
        <div class="simcen-empty">No existen salvas disponibles.</div>
    <?php else: ?>
        <table class="simcen-table">
            <thead>
            <tr>
                <th>Archivo</th>
                <th>Tamano (KB)</th>
                <th>Acciones</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ((array)$files as $entry): ?>
                <?php $sizePath = ROOT . DS . 'salva' . DS . $entry; ?>
                <tr>
                    <td><?= h($entry) ?></td>
                    <td><?= is_file($sizePath) ? round(filesize($sizePath) / 1024, 2) : 0 ?></td>
                    <td class="actions">
                        <?= $this->Form->postLink(
                            'Restaurar',
                            ['action' => 'restore', $entry],
                            [
                                'confirm' => 'Confirma restaurar esta salva? La base de datos actual sera reemplazada por los datos de la copia.',
                                'class' => 'simcen-link',
                            ]
                        ) ?>
                        ·
                        <?= $this->Form->postLink(
                            'Eliminar',
                            ['action' => 'delete', $entry],
                            [
                                'confirm' => 'Confirma eliminar esta salva?',
                                'class' => 'simcen-link',
                            ]
                        ) ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</article>

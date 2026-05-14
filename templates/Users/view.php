<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\User $user
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit User'), ['action' => 'edit', $user->id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete User'), ['action' => 'delete', $user->id], ['confirm' => __('Está seguro que desea borrar # {0}?', $user->id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Users'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New User'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column-responsive column-80">
        <div class="users view content">
            <h3><?= h($user->id) ?></h3>
            <table>
                <tr>
                    <th><?= __('Nombre') ?></th>
                    <td><?= h($user->nombre) ?></td>
                </tr>
                <tr>
                    <th><?= __('Area') ?></th>
                    <td><?= $user->has('area') ? $this->Html->link($user->area->id, ['controller' => 'Areas', 'action' => 'view', $user->area->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Especialidade') ?></th>
                    <td><?= $user->has('especialidade') ? $this->Html->link($user->especialidade->id, ['controller' => 'Especialidades', 'action' => 'view', $user->especialidade->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Role') ?></th>
                    <td><?= $user->has('role') ? $this->Html->link($user->role->id, ['controller' => 'Roles', 'action' => 'view', $user->role->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Password') ?></th>
                    <td><?= h($user->password) ?></td>
                </tr>
                <tr>
                    <th><?= __('Id') ?></th>
                    <td><?= $this->Number->format($user->id) ?></td>
                </tr>
            </table>
            <div class="related">
                <h4><?= __('Related Solicitudes') ?></h4>
                <?php if (!empty($user->solicitudes)) : ?>
                <div class="table-responsive">
                    <table>
                        <tr>
                            <th><?= __('Id') ?></th>
                            <th><?= __('Fecha Envio') ?></th>
                            <th><?= __('Fecha Impresion') ?></th>
                            <th><?= __('User Id') ?></th>
                            <th><?= __('Formato Id') ?></th>
                            <th><?= __('Estado Id') ?></th>
                            <th><?= __('Especialidade Id') ?></th>
                            <th><?= __('Impresora Id') ?></th>
                            <th><?= __('Nombre Fichero') ?></th>
                            <th><?= __('Cantidad Paginas') ?></th>
                            <th><?= __('Cantidad Copias') ?></th>
                            <th class="actions"><?= __('Actions') ?></th>
                        </tr>
                        <?php foreach ($user->solicitudes as $solicitudes) : ?>
                        <tr>
                            <td><?= h($solicitudes->id) ?></td>
                            <td><?= h($solicitudes->fecha_envio) ?></td>
                            <td><?= h($solicitudes->fecha_impresion) ?></td>
                            <td><?= h($solicitudes->user_id) ?></td>
                            <td><?= h($solicitudes->formato_id) ?></td>
                            <td><?= h($solicitudes->estado_id) ?></td>
                            <td><?= h($solicitudes->especialidade_id) ?></td>
                            <td><?= h($solicitudes->impresora_id) ?></td>
                            <td><?= h($solicitudes->nombre_fichero) ?></td>
                            <td><?= h($solicitudes->cantidad_paginas) ?></td>
                            <td><?= h($solicitudes->cantidad_copias) ?></td>
                            <td class="actions">
                                <?= $this->Html->link(__('View'), ['controller' => 'Solicitudes', 'action' => 'view', $solicitudes->id]) ?>
                                <?= $this->Html->link(__('Edit'), ['controller' => 'Solicitudes', 'action' => 'edit', $solicitudes->id]) ?>
                                <?= $this->Form->postLink(__('Delete'), ['controller' => 'Solicitudes', 'action' => 'delete', $solicitudes->id], ['confirm' => __('Está seguro que desea borrar # {0}?', $solicitudes->id)]) ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </table>
                </div>
                <?php endif; ?>
            </div>
            <div class="related">
                <h4><?= __('Related Trazas') ?></h4>
                <?php if (!empty($user->trazas)) : ?>
                <div class="table-responsive">
                    <table>
                        <tr>
                            <th><?= __('Id') ?></th>
                            <th><?= __('User Id') ?></th>
                            <th><?= __('Accione Id') ?></th>
                            <th><?= __('Tabla') ?></th>
                            <th><?= __('Fecha') ?></th>
                            <th><?= __('IdObjeto') ?></th>
                            <th><?= __('Activo') ?></th>
                            <th><?= __('Ip') ?></th>
                            <th class="actions"><?= __('Actions') ?></th>
                        </tr>
                        <?php foreach ($user->trazas as $trazas) : ?>
                        <tr>
                            <td><?= h($trazas->id) ?></td>
                            <td><?= h($trazas->user_id) ?></td>
                            <td><?= h($trazas->accione_id) ?></td>
                            <td><?= h($trazas->Tabla) ?></td>
                            <td><?= h($trazas->Fecha) ?></td>
                            <td><?= h($trazas->idObjeto) ?></td>
                            <td><?= h($trazas->activo) ?></td>
                            <td><?= h($trazas->ip) ?></td>
                            <td class="actions">
                                <?= $this->Html->link(__('View'), ['controller' => 'Trazas', 'action' => 'view', $trazas->id]) ?>
                                <?= $this->Html->link(__('Edit'), ['controller' => 'Trazas', 'action' => 'edit', $trazas->id]) ?>
                                <?= $this->Form->postLink(__('Delete'), ['controller' => 'Trazas', 'action' => 'delete', $trazas->id], ['confirm' => __('Está seguro que desea borrar # {0}?', $trazas->id)]) ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </table>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

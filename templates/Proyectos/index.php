<?php
/**
  * @var \App\View\AppView $this
  */
?>
<div class="paisnacimientos index large-10 medium-9 columns">
    <div class="table-toolbar">
        <div class="page-wrapper-row full-height">
            <div class="page-wrapper-middle">
                <!-- BEGIN CONTAINER -->
                <div class="page-container">
                    <div class="page-content-wrapper">

                        <div class="page-content">
                            <div class="container">
                                <div class="page-content-inner">

                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="row">
                                                <div class="col-md-12">
                                                </div>
                                            </div>

                                            <div class="portlet box blue">
                                                <div class="portlet-title">
                                                    <div class="caption font-white">

                                                        <span class="caption-subject bold uppercase"><font color = #f8f8ff><?= __('Proyecto') ?></font></span>
                                                        &nbsp;<a href="/simcen/proyectos/add" class="btn btn blue" title="Nuevo registro">
                                                        <i class="fa fa-plus"></i></a>
                                                    </div>
                                                    <div class="tools"> </div>
                                                </div>
                                                <div class="row sub">
                                                    <div class="col-md-12">
                                                        <!-- BEGIN EXAMPLE TABLE PORTLET-->
                                                        <div class="portlet light ">

                                                            <div class="portlet-body">
                                                                <table class="table table-striped table-bordered table-hover" id="sample_3">
                                                                    <thead>
                                                                    <tr>

                                                                        <th><?= $this->Paginator->sort('nombre_proyecto', 'Nombre') ?></th>

                                                                        <th scope="col" class="actions"><?= __('Acciones') ?></th>
                                                                    </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                    <?php foreach ($proyectos as $proyecto): ?>
                                                                    <tr>
                                                                        <td><?= h($proyecto->nombre) ?></td>
                                                                        <td class="actions">

                                                                            <?= $this->Html->link( null, ['action' => 'edit', $proyecto->id], ['class' => 'fa fa-edit','title' => 'Modificar']) ?>
                                                                            <?= $this->Form->postLink(__(''), ['action' => 'delete', $proyecto->id], ['confirm' => __('EstÃ¡ seguro que desea eliminar este registro?'), 'class' => 'fa fa-trash','title' => 'Eliminar']) ?>

                                                                        </td>
                                                                    </tr>
                                                                    <?php endforeach; ?>
                                                                    </tbody>
                                                                </table>
                                                            </div>

                                                        </div>
                                                        <?= $this->Form->end(); ?>
                                                    </div>
                                                </div>
                                                <body>

                                                <?= $this->Html->script('scripts/datatable.js'); ?>
                                                <?= $this->Html->script('plugins/datatables/datatables.min.js'); ?>
                                                <?= $this->Html->script('plugins/datatables/plugins/bootstrap/datatables.bootstrap.js'); ?>


                                                <?= $this->Html->script('scriptspages/table-datatables-buttons.min.js'); ?>


                                                </body>
                                                <!--<div class="portlet-body">-->





                                                <!--</div>-->
                                            </div>
                                            <!-- END EXAMPLE TABLE PORTLET-->
                                        </div>
                                    </div>


                                </div>
                                <!-- END PAGE CONTENT INNER -->
                            </div>
                        </div>
                        <!-- END PAGE CONTENT BODY -->
                        <!-- END CONTENT BODY -->
                    </div>
                    <!-- END CONTENT -->

                </div>
                <!-- END CONTAINER -->
            </div>
        </div>

    </div>
    <?php // echo $this->Html->script('scriptspages/table-datatables-buttons.js'); ?>

    <?php //  echo $this->Html->script('scriptspages/table-datatables-buttons-sinexportar.js'); ?>

<!--
    <?php
/**
  * @var \App\View\AppView $this
  */
?>

<div class="proyectos index large-9 medium-8 columns content">
    <h3><?= __('Proyectos') ?></h3>
    <table cellpadding="0" cellspacing="0">
        <thead>
            <tr>
                <th scope="col"><?= $this->Paginator->sort('id') ?></th>
                <th scope="col"><?= $this->Paginator->sort('nombre') ?></th>
                <th scope="col"><?= $this->Paginator->sort('municipio_id') ?></th>
                <th scope="col" class="actions"><?= __('Actions') ?></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($proyectos as $proyecto): ?>
            <tr>
                <td><?= $this->Number->format($proyecto->id) ?></td>
                <td><?= h($proyecto->nombre) ?></td>
                <td><?= $proyecto->has('municipio') ? $this->Html->link($proyecto->municipio->id, ['controller' => 'Municipios', 'action' => 'view', $proyecto->municipio->id]) : '' ?></td>
                <td class="actions">
                    <?= $this->Html->link(__('View'), ['action' => 'view', $proyecto->id]) ?>
                    <?= $this->Html->link(__('Edit'), ['action' => 'edit', $proyecto->id]) ?>
                    <?= $this->Form->postLink(__('Delete'), ['action' => 'delete', $proyecto->id], ['confirm' => __('EstÃ¡ seguro que quiere eliminar # {0}?', $proyecto->id)]) ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <div class="paginator">
        <ul class="pagination">
            <?= $this->Paginator->first('<< ' . __('first')) ?>
            <?= $this->Paginator->prev('< ' . __('previous')) ?>
            <?= $this->Paginator->numbers() ?>
            <?= $this->Paginator->next(__('next') . ' >') ?>
            <?= $this->Paginator->last(__('last') . ' >>') ?>
        </ul>
        <p><?= $this->Paginator->counter(__('Page {{page}} of {{pages}}, showing {{current}} record(s) out of {{count}} total')) ?></p>
    </div>
</div>
-->



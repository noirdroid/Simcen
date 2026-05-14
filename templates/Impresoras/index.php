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

                                                         <span class="caption-subject bold uppercase"><font color = #f8f8ff><?= __('Impresoras y Plotters') ?></font></span>
                                                        &nbsp;<a href="/simcen/impresoras/add" class="btn btn blue" title="Nuevo registro">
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

                                                                        <!-- <th><?= $this->Paginator->sort('No.') ?></th> -->
                                                                        <th><?= $this->Paginator->sort('nombre_impresora') ?></th>
                                                                        <th><?= $this->Paginator->sort('tipo impresora') ?></th>
                                                                        <th><?= $this->Paginator->sort('marca_id') ?></th>
                                                                        <th><?= $this->Paginator->sort('Funcionando') ?></th>
                                                                        <th scope="col" class="actions"><?= __('Acciones') ?></th>
                                                                    </tr>
                                                                    </thead>
                                                                    <tbody>
                                                    <?php foreach ($impresoras as $impresora): ?>
                                                                <tr>
                                                                   <!-- <td><?= $this->Number->format($impresora->id) ?></td>-->
                                                                    <td><?= h($impresora->nombre_impresora) ?></td>
                                                                    <td><?= h($impresora->tipoimpresora->nombre_area) ?></td>
                                                                    <td><?= h($impresora->marca->nombre) ?></td>
                                                                    <td><?= $impresora->funcionamiento ? __('SI') : __('NO'); ?></td>

                                                                    <td class="actions">
                                                                     <?= $this->Html->link( null, ['action' => 'edit', $impresora->id], ['class' => 'fa fa-edit','title' => 'Modificar']) ?>
                                                                    <?= $this->Form->postLink(__(''), ['action' => 'delete', $impresora->id], ['confirm' => __('Está seguro que desea eliminar este registro?'), 'class' => 'fa fa-trash','title' => 'Eliminar']) ?>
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
    <!--</tbody>-->
    <!--</table>-->
    <!--</div>-->
    <!-- -->
    <!--</div>-->
    <!--<?= $this->Form->end(); ?>-->
    <!--</div>-->
    <!-- -->
    <!-- -->
    <!-- -->
    <!-- -->
    <!--</div>-->




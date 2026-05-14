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

                                                         <span class="caption-subject bold uppercase"><font color = #f8f8ff><?= __('Formatos') ?></font></span>
                                                        &nbsp;<a href="/simcen/formatos/add" class="btn btn blue" title="Nuevo registro">
                                                        <i class="fa fa-plus"></i></a>
                                                    </div>
                                                    <div class="tools"> </div>
                                                </div>
                                                <div class="row sub">
                                                    <div class="col-md-12">
                                                        <!-- Aqui comienza el menucito de busqueda y registros, hay 3 tipos sample_1, sample_2 y sample_3 -->
                                                        <div class="portlet light ">

                                                            <div class="portlet-body">
                                                                <table class="table table-striped table-bordered table-hover" id="sample_3">
                                                                    <thead>
                                                                    <tr>

																		<th><?= $this->Paginator->sort('nombre') ?></th>
																		<th><?= $this->Paginator->sort('tamaño') ?></th>
                                                                        <th><?= $this->Paginator->sort('costo_unitario_hoja (CUP)') ?></th>
                                                                        <th scope="col" class="actions"><?= __('Acciones') ?></th>
                                                                    </tr>
                                                                    </thead>
                                                                    <tbody>
													<?php foreach ($formatos as $formato): ?>
													<tr>
															<td><?= h($formato->nombre_formato) ?></td>
															<td><?= h($formato->tamano_formato) ?></td>
                                                        <td><?= $this->Number->currency($formato->costo_unitario_hoja) ?></td>

                                                                        <td class="actions">
                                                                            <?= $this->Html->link( null, ['action' => 'edit', $formato->id], ['class' => 'fa fa-edit','title' => 'Modificar']) ?>
																			<?= $this->Form->postLink(__(''), ['action' => 'delete', $formato->id], ['confirm' => __('Está seguro que desea eliminar este registro?'), 'class' => 'fa fa-trash','title' => 'Eliminar']) ?>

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

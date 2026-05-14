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
                                                    <i class="icon-settings font-dark"></i>
                                                    <span class="caption-subject bold uppercase"><?php echo 'Áreas'; ?></span>
                                                    &nbsp;<a href="/simcen/proyectos" class="btn btn blue">
                                                    <i class="fa fa-mail-reply"></i></a>
                                                </div>
                                                <div class="tools"> </div>


                                            </div>

                                            <div class="portlet-body">
                                                <h3><?= __('Datos de Área') ?></h3>

                                                <div class="panel-body">

                                                    <div class="col-md-6">
                                                        <table class="table table-striped table-bordered table-hover" id="sample_2">
                                                            <tr>
                                                                <th scope="row" width="250 px"><?= __('Nombre ') ?></th>
                                                                <td><?= h($proyecto->nombre_proyecto) ?></td>
                                                            </tr>

                                                        </table>
                                                    </div>

                                                </div>

                                                <div class="related">
                                                    <h3><?= __('Presupuesto aprobado') ?>&nbsp;
                                                        <a href="/simcen/Presupuestos/add/<?php echo $proyecto->id ?> " class="btn blue btn-xs">
                                                            <i class="icon-plus sign"></i>&nbsp;Nuevo</a>
                                                    </h3>
                                                    <?php if (!empty($proyecto->presupuestos)): ?>
                                                    <table class="table table-striped table-bordered table-hover" id="sample_2">
                                                        <tr>
                                                            <th><?= __('Proyecto') ?></th>
                                                            <th><?= __('Mes') ?></th>
                                                            <th scope="col"><?= __('Valor') ?></th>
                                                            <th class="actions"><?= __('Acciones') ?></th>
                                                        </tr>
                                                        <?php foreach ($proyecto->presupuestos as $presupuestos): ?>
                                                        <tr>
                                                            <td><?= h($presupuestos->proyecto->nombre) ?></td>
                                                            <td><?= h($presupuestos->mese->descripcion) ?></td>
                                                            <td><?= $this->Number->currency($presupuestos->valor) ?></td>
                                                            <td class="actions">
                                                                <?php if ($presupuestos->mese->anno == Date('Y') && $presupuestos->mese->mes >= Date('m')) { // meses anteriores al actual no se pueden editar ?>
                                                                <?= $this->Html->link( null, ['controller' => 'Presupuestos', 'action' => 'edit', $presupuestos->id], ['class' => 'fa fa-edit','title' => 'Modificar']) ?>
                                                                <?= $this->Form->postLink(null , ['controller' => 'Presupuestos', 'action' => 'delete', $presupuestos->id], ['confirm' => __('Confirma que desea eliminar este registro?'), 'class' => 'fa fa-trash','title' => 'Eliminar'] ) ?>
                                                                <?php } ?>
                                                            </td>
                                                        </tr>

                                                        <?php endforeach; ?>
                                                    </table>
                                                    <?php endif; ?>
                                                </div>


                                            </div>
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

<?php echo $this->Html->script('scriptspages/table-datatables-buttons-sinexportar.js'); ?>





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

                                                         <span class="caption-subject bold uppercase"><font color = #f8f8ff><?= __('Presupuestos por Áreas') ?></font></span>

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

                                                                                <th scope="col"><?= $this->Paginator->sort('área_id') ?></th>
                                                                                <th scope="col"><?= $this->Paginator->sort('proyecto_id') ?></th>
                                                                                <th scope="col"><?= $this->Paginator->sort('mes_id') ?></th>
                                                                                <th scope="col"><?= $this->Paginator->sort('valor (cup)') ?></th>
                                                                             </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            <?php foreach ($presupuestos as $presupuesto): ?>
                                                                            <tr>

                                                                                <td><?= $presupuesto->has('area') ? $this->Html->link($presupuesto->area->nombre_area, ['controller' => 'Areas', 'action' => 'view', $presupuesto->area->id]) : '' ?></td>
                                                                                <td><?= $presupuesto->proyecto->nombre ?></td>
                                                                                <td><?= $presupuesto->mese->descripcion ?></td>
                                                                                <td><?= $this->Number->currency($presupuesto->valor) ?></td>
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

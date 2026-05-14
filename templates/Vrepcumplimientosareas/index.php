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
                                                        <i class="icon-settings font-dark"></i>
                                                        <span class="caption-subject bold uppercase"><font color = #f8f8ff><?= __('Cumplimiento de presupuestos por áreas') ?></font></span>
                                                        &nbsp;<a href="/simcen/vrepcumplimientosareas/graf" class="btn btn blue">
                                                            <i class="fa fa-2x fa-bar-chart"></i></a>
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
                                                                             <th scope="col"><?= $this->Paginator->sort('Área') ?></th>
                                                                             <th scope="col"><?= $this->Paginator->sort('presupuesto') ?></th>
                                                                             <th scope="col"><?= $this->Paginator->sort('consumo') ?></th>
                                                                             <th scope="col"><?= $this->Paginator->sort('porciento') ?></th>

                                                                         </tr>
                                                                     </thead>
                                                                     <tbody>
                                                                         <?php foreach ($vrepcumplimientosareas as $vrepcumplimientosarea): ?>
                                                                         <tr>
                                                                             <td><?= h($vrepcumplimientosarea->nombre_area) ?></td>
                                                                             <td><?= $this->Number->currency($vrepcumplimientosarea->presupuesto) ?></td>
                                                                             <td><?= $this->Number->currency($vrepcumplimientosarea->costo) ?></td>
                                                                             <td><?php echo $vrepcumplimientosarea->porciento." %"; ?></td>
                                                                        </tr>
                                                                    <?php endforeach; ?>
                                                                    </tbody>


                                                                </table>
                                                            </div>

                                                        </div>
                                                    </div>

                                                </div>
                                                <body>
                                                </body>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
    <?php // echo $this->Html->script('scriptspages/table-datatables-buttons.js'); ?>

    <?php echo $this->Html->script('scriptspages/table-datatables-buttons-sinexportar.js'); ?>



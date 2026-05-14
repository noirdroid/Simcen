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
                                                        <span class="caption-subject bold uppercase"><font color = #f8f8ff><?= __('Cantidad de solicitudes por clasificación') ?></font></span>
                                                        &nbsp;<a href="/simcen/vrepcantsolxespecilalidades/graf" class="btn btn blue">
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
                                                                        <th><?= $this->Paginator->sort('nombre') ?></th>
                                                                        <th><?= $this->Paginator->sort('cant_total', 'Cantidad total') ?></th>
                                                                        <th><?= $this->Paginator->sort('cant_cola', 'Cantidad en cola') ?></th>

                                                                    </tr>
                                                                    </thead>

                                                                    <tbody>

                                                                    <?php foreach ($vrepcantsolxespecilalidades as $vrepcantsolxespecilalidade): ?>
                                                                        <tr>

                                                                            <td><?= h($vrepcantsolxespecilalidade->nombre) ?></td>
                                                                            <td><?= $this->Number->format($vrepcantsolxespecilalidade->cant_total_semana) ?></td>
                                                                            <td><?= $this->Number->format($vrepcantsolxespecilalidade->cant_cola) ?></td>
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






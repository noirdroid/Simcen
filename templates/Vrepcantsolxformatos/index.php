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
                                                        <span class="caption-subject bold uppercase"><font color = #f8f8ff><?= __('Impresiones por formato') ?></font></span>
                                                        &nbsp;<a href="/simcen/vrepcantsolxformatos/graf" class="btn btn blue" title="Graficar el listado">
                                                        <i class="fa fa-2x fa-pie-chart"></i></a>
                                                        &nbsp;<a href="/simcen/parametros/edit/1" class="btn btn blue" title="Cambiar parámetros de búsqueda">
                                                        <i class="fa fa-1x fa-exchange"></i></a>
                                                    </div>
                                                    <div class="tools"> </div>
                                                </div>
                                                <div class="row sub">
                                                    <div class="col-md-12">
                                                        <!-- BEGIN EXAMPLE TABLE PORTLET-->
                                                        <div class="portlet light ">

                                                            <div class="portlet-body">
                                                                <h4><?php echo 'Parámetros de búsqueda: '; ?></h4>
                                                                <h5><?php if ($paramet != '')  echo $paramet; else echo 'No especificados' ?></h5>
                                                                <br>

                                                                <table class="table table-striped table-bordered table-hover" id="sample_3">
                                                                    <thead>
                                                                    <tr>

                                                                        <th scope="col"><?= $this->Paginator->sort('nombre_formato') ?></th>
                                                                        <th scope="col"><?= $this->Paginator->sort('cant', 'Cantidad de impresiones') ?></th>
                                                                    </tr>
                                                                    </thead>

                                                                    <tbody>
                                                                    <?php foreach ($vrepcantsolxformatos as $vrepcantsolxformato): ?>
                                                                    <tr>

                                                                        <td><?= h($vrepcantsolxformato->nombre_formato) ?></td>
                                                                        <td><?= $this->Number->format($vrepcantsolxformato->cant) ?></td>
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


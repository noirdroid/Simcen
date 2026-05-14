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
                                                        <span class="caption-subject bold uppercase"><?= __('impresoras') ?></span>
                                                        &nbsp;<a href="/simcen/impresoras" class="btn btn blue">
                                                            <i class="fa fa-mail-reply"></i></a>
                                                    </div>
                                                    <div class="tools"> </div>
                                                </div>
                                                <div class="row sub">
                                                    <div class="col-md-12">
                                                        <!-- BEGIN EXAMPLE TABLE PORTLET-->
                                                        <div class="portlet light ">

                                                            <div class="portlet-body">
                                                                <thead>

                                                                <div class="impresoras form large-9 medium-8 columns content">
                                                                    <?= $this->Form->create($impresora, ['id' => 'frm1']) ?>
                                                                    <fieldset>
                                                                        <legend><?= __('Agregar Impresoras y Plotters') ?></legend>

                                                                        <div class="col-md-3">
                                                                            <label class="control-label">Nombre
                                                                                <span class="required"> <font color = "red" > *</font>  </span></label>
                                                                            <?php echo $this->Form->control('nombre_impresora',array('type'=>'nombre_impresora','label'=>'','class' => 'form-control'));?>
                                                                        </div>

                                                                        <div class="col-md-3">
                                                                            <label class="control-label">Marcas
                                                                                <span class="required"> <strong><font color = "red" > *</font> </strong> </span></label>
                                                                            <?php  echo $this->Form->control('marca_id', ['label'=>'','class' => 'form-control', 'options' => $marcas, 'empty' => 'Seleccione']);?>
                                                                        </div>
                                                                        <div class="col-md-3">
                                                                            <label class="control-label">Tipo de Impresora
                                                                                <span class="required"> <strong><font color = "red" > *</font> </strong> </span></label>
                                                                            <?php  echo $this->Form->control('tipoimpresora_id', ['label'=>'','class' => 'form-control', 'options' => $tipoimpresoras, 'empty' => 'Seleccione']);?>
                                                                        </div>

                                                                         <div class="col-md-3">
                                                                            <label class="control-label">Activa
                                                                                <?php  echo $this->Form->control('funcionamiento', ['label'=>'']);?>
                                                                        </div>
                                                                        <div class="col-md-6">

                                                                            <br>

                                                                            <label class="control-label">Formatos posibles
                                                                                <span class="required"> <strong><font color = "red" > *</font> </strong> </span></label>
                                                                            <?php  // echo $this->Form->control('formatos._ids', ['label'=>'','class' => 'form-control', 'options' => $formatos]);
                                                                            echo $this->Form->control('formatos._ids',array('label'=>'',  'type' => 'select','multiple' => 'checkbox')); ?>
                                                                        </div>

                                                                    </fieldset>
                                                                    <div class="form-actions right">
                                                                        <a href="/simcen/impresoras" class="btn red">Cancelar</a>
                                                                        <button type="submit" class="btn green">Aceptar</button>
                                                                    </div>
                                                                </div>
                                                                <?= $this->Form->end() ?>
                                                            </div>
                                                        </div>
                                                    </div>

                                                </div>

                                            </div>
                                        </div>
                                        <body>
                                        <?= $this->Html->script('scripts/datatable.js'); ?>
                                        <?= $this->Html->script('plugins/datatables/datatables.min.js'); ?>
                                        <?= $this->Html->script('plugins/datatables/plugins/bootstrap/datatables.bootstrap.js'); ?>
                                        <?= $this->Html->script('scriptspages/table-datatables-buttons.min.js'); ?>
                                        </body>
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




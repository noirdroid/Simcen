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

                                                        <span class="caption-subject bold uppercase"><?= __('Regresar') ?></span>
                                                        &nbsp;<a href="/simcen/areas/view/<?php echo $presupuesto->area_id; ?>" class="btn btn blue">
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

                                                                <div class="presupuestos form large-9 medium-8 columns content">
                                                                    <?= $this->Form->create($presupuesto) ?>
                                                                    <fieldset>
                                                                        <legend><?= __('Agregar Presupuesto') ?></legend>

                                                                        <div class="col-md-4">
                                                                            <label class="control-label">Seleccione el Proyecto
                                                                                <span class="required"> <font color = "red" > *</font>  </span></label>
                                                                            <?php echo $this->Form->control('proyecto_id',array( 'label'=>'', 'options' => $proyectos, 'empty' => true,'class' => 'form-control'));?>
                                                                        </div>

                                                                        <div class="col-md-3">
                                                                            <label class="control-label">Introduzca el Valor (CUP)
                                                                                <span class="required"> <strong><font color = "red" > *</font> </strong> </span></label>
                                                                            <?php  echo $this->Form->control('valor',array('default'=>1, 'min'=>1, 'max'=>999999999, 'label'=>'','class' => 'form-control'));?>
                                                                        </div>

                                                                        <div class="col-md-3">
                                                                            <label class="control-label">Seleccione el Mes
                                                                                <span class="required"> <strong><font color = "red" > *</font> </strong> </span></label>
                                                                            <?php  echo $this->Form->control('mese_id',array('label'=>'', 'options' => $meses, 'empty' => false, 'class' => 'form-control'));?>
                                                                        </div>

                                                                    </fieldset>

                                                                    <br>


                                                                    <div class="form-actions right">
                                                                        &nbsp;<a href="/simcen/areas/view/<?php echo $presupuesto->area_id; ?>" class="btn btn red">Cancelar</a>
                                                                        <button type="submit" class="btn green">Aceptar</button>
                                                                    </div>
                                                                </div>

                                                               <!-- <script>
                                                                    document.getElementById('formulario').addEventListener('input', function() {
                                                                        var proyecto = document.getElementById('proyecto').value;
                                                                        var valor = document.getElementById('valor').value;
                                                                        var mes = document.getElementById('mes').value;

                                                                        if (proyecto && valor && mes) {
                                                                            document.getElementById('boton').disabled = false;
                                                                        } else {
                                                                            document.getElementById('boton').disabled = true;
                                                                        }
                                                                    });
                                                                </script> -->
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
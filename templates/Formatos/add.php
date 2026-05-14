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

                                                        <span class="caption-subject bold uppercase"><font color = #f8f8ff><?= __('Formatos') ?></font></span>
                                                         &nbsp;<a href="/simcen/Formatos" class="btn btn blue">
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

                                                                <div class="users form large-9 medium-8 columns content">
                                                                    <?= $this->Form->create($formato, ['id' => 'frm1']) ?>
                                                                    <fieldset>
                                                                        <legend><?= __('Agregar Formato') ?></legend>
                                                                        <div class="col-md-4">
                                                                            <label class="control-label">Nombre Formato (A1, Carta, Oficio)
                                                                                <span class="required"> <strong><font color = "red" > *</font> </strong> </span></label>
                                                                            <?php  echo $this->Form->control('nombre_formato',array('type'=>'text','label'=>'','class' => 'form-control'));?>
                                                                        </div>
                                                                         <div class="col-md-4">
                                                                        <label class="control-label">Tamaño Formato (8.5" x 11", 350mm x 650mm)
                                                                        <span class="required"> <strong><font color = "red" > *</font> </strong> </span></label>
                                                                        <?php  echo $this->Form->control('tamano_formato',array('type'=>'text','label'=>'','class' => 'form-control'));?>
                                                                        </div>
                                                                        <div class="col-md-4">
                                                                            <label class="control-label">Costo unitario (CUP)
                                                                                <span class="required"> <strong><font color = "red" > *</font> </strong> </span></label>
                                                                            <?php  echo $this->Form->control('costo_unitario_hoja',array('default'=>0.01, 'min'=>'0.01', 'max'=>'100', 'label'=>'','class' => 'form-control'));?>
                                                                        </div>
                                                                    </fieldset>
                                                                    <div class="form-actions right">
                                                                        <a href="/simcen/Formatos" class="btn red">Cancelar</a>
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
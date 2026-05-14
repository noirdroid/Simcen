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
                                                        <span class="caption-subject bold uppercase"><?= __('Usuarios') ?></span>
                                                        &nbsp;<a href="/simcen/Users" class="btn btn blue">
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
                                                                    <?= $this->Form->create($user, ['id' => 'frm1']) ?>
                                                                    <fieldset>
                                                                        <legend><?= __('Editar usuario') ?></legend>

                                                                        <div class="col-md-6">
                                                                            <label class="control-label">Usuario
                                                                                <span class="required"> <font color = "red" > *</font>  </span></label>
                                                                            <?php echo $this->Form->control('username',array('type'=>'user','label'=>'','class' => 'form-control'));?>
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                            <label class="control-label">Nombre Completo
                                                                                <span class="required"> <strong><font color = "red" > *</font> </strong> </span></label>
                                                                            <?php  echo $this->Form->control('nombre',array('type'=>'text','label'=>'','class' => 'form-control'));?>
                                                                        </div>

                                                                        <div class="col-md-6">
                                                                            <br>

                                                                            <label class="control-label">Área
                                                                                <span class="required"> <strong><font color = "red" > *</font> </strong> </span></label>
                                                                            <?php  echo $this->Form->control('area_id', ['label'=>'','class' => 'form-control', 'options' => $areas, 'empty' => 'Seleccione']);?>
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                            <br>

                                                                            <label class="control-label">Especialidad
                                                                                <span class="required"> <strong><font color = "red" > *</font> </strong> </span></label>
                                                                            <?php  echo $this->Form->control('especialidade_id', ['label'=>'','class' => 'form-control', 'options' => $especialidades, 'empty' => 'Seleccione']);?>
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                            <br>
                                                                            <label class="control-label">Nivel de Acceso
                                                                                <span class="required"> <strong><font color = "red" > *</font> </strong> </span></label>
                                                                            <?php  echo $this->Form->control('tipousuario_id', ['label'=>'','class' => 'form-control']);?>
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                            <br>
                                                                            <label class="control-label">Rol
                                                                                <span class="required"> <strong><font color = "red" > *</font> </strong> </span></label>
                                                                            <?php  echo $this->Form->control('role_id', ['label'=>'','class' => 'form-control', 'empty' => 'Seleccione']);?>
                                                                        </div>
                                                                    </fieldset>
                                                                    <div class="form-actions right">
                                                                        <a href="/simcen/Users" class="btn red">Cancelar</a>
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




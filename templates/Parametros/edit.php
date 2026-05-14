<?php
/**
  * @var \App\View\AppView $this
  */
?>

<div class="portlet box blue">
    <div class="portlet-title">
        <div class="caption font-white">
            <i class="icon-settings font-dark"></i>
            <span class="caption-subject bold uppercase"><font color = #f8f8ff><?php echo 'Parámetros de Reporte'; ?></font></span>
        </div>

    </div>

    <div class="portlet-body form">


        <div class="productos form large-12 columns">
            <?= $this->Form->create($parametro, ['class'=>'form-horizontal', 'type'=>'file']) ?>
            <div class="form-body">
                <legend><?= __('') ?></legend>

                <div class="form-group">

                    <div class="col-md-4">
                        <label class="control-label"> Desde
                            <span class="required"> <strong><font color = "red" > </font> </strong> </span></label>
                        <?php
                            if ( strlen($parametro->desde) < 10 )
                        $val = $this->FFParam($parametro->desde);
                        else
                        $val = $parametro->desde;
                        echo $this->Form->input('desde', ['value'=>$val,'data-date-end-date'=>'0d', 'data-date-start-date'=>'2010-01-01', 'type'=>'text', 'label'=>'', 'class'=>'form-control form-control-inline input-medium date-picker']);?>
                    </div>
                    <div class="col-md-4">
                        <label class="control-label"> Hasta
                            <span class="required"> <strong><font color = "red" > </font> </strong> </span></label>
                        <?php
                            if ( strlen($parametro->hasta) < 10 )
                        $val = $this->FFParam($parametro->hasta);
                        else
                        $val = $parametro->hasta;
                        echo $this->Form->input('hasta', ['value'=>$val, 'date-format'=>'yyyy-mm-dd', 'data-date-end-date'=>'0d', 'data-date-start-date'=>'2010-01-01', 'type'=>'text', 'label'=>'', 'class'=>'form-control form-control-inline input-medium date-picker']); ?>
                    </div>

                </div>




            </div>

            <div class="form-actions right">
                <button type="submit" class="btn green">Aceptar</button>
            </div>
        </div>
        <?= $this->Form->end() ?>
    </div>
</div>




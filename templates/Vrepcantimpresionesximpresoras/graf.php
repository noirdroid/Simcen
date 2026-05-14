<?php
/**
  * @var \App\View\AppView $this
  */
?>


<div class="portlet box blue">
    <div class="portlet-title">
        <div class="caption font-white">
            <i class="icon-settings font-dark"></i>
            <span class="caption-subject bold uppercase"><font color = #f8f8ff><?= __('Gráfico Impresiones por Impresora') ?></font></span>
            &nbsp;<a href="/simcen/Vrepcantimpresionesximpresoras" class="btn btn blue" title="Regresar al listado">
            <i class="fa fa-1x fa-mail-reply"></i></a>
        </div>
        <div class="tools"> </div>
    </div>
</div>
    <!--<div class="">-->
    <div class="">
        <!-- BEGIN EXAMPLE TABLE PORTLET-->

<div id="container" style="min-width: 400px; height: 400px; margin: 0 auto">
<?php 
echo $this->Html->script('jquery');
echo $this->Html->script('highcharts');
?>  

<script type="text/javascript">
    var chart;
    $(document).ready(function() {
        chart = new Highcharts.Chart({
            chart: {
                renderTo: 'container',
                plotBackgroundColor: null,
                plotBorderWidth: null,
                plotShadow: false
            },
            title: {
                text: 'Impresiones por Impresoras'
            },
            tooltip: {
                formatter: function() {
                    return '<b>'+ this.point.name +'</b>: '+ this.y ;
                }
            },
            plotOptions: {
                pie: {
                    allowPointSelect: false,
                    cursor: 'pointer',
                    dataLabels: {
                        enabled: true,
                        color: '#000000',
                        connectorColor: '#000000',
                        formatter: function() {
							if(this.percentage == Math.round(this.percentage)){
								result = '<b>'+ this.point.name + '</b>: '+ this.percentage +' %';
							}else{
								result = '<b>'+ this.point.name + '</b>: '+ this.percentage.toFixed(2) +' %';
							}
                            return result;
                        }
                    }
                }
            },
            series: [{
                type: 'pie',
                name: 'Browser share',
                data: [
                    <?php
                    $n = count($eval);
                    for ($i = 0; $i < $n-1; $i++)
                       echo "['".$eval[$i]."', ".$cant[$i]."], ";
                    echo "['".$eval[$n-1]."', ".$cant[$n-1]."] ";
                    ?>
                ]
            }]
        });
    });
    

		</script>

<BR><BR><BR><BR>
</div></div>
    <body>

    <?= $this->Html->script('scripts/datatable.js'); ?>
    <?= $this->Html->script('plugins/datatables/datatables.min.js'); ?>
    <?= $this->Html->script('plugins/datatables/plugins/bootstrap/datatables.bootstrap.js'); ?>


    <?= $this->Html->script('scriptspages/table-datatables-buttons.min.js'); ?>


    </body>
    <!--<div class="portlet-body">-->



<!-- END CONTAINER -->
</div>
</div>

</div>
<?php // echo $this->Html->script('scriptspages/table-datatables-buttons.js'); ?>

<?php echo $this->Html->script('scriptspages/table-datatables-buttons-sinexportar.js'); ?>

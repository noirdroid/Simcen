<div class="portlet box blue">
    <div class="portlet-title">
        <div class="caption font-white">
            <i class="icon-settings font-dark"></i>
            <span class="caption-subject bold uppercase"><font color = #f8f8ff><?= __('Gráfico Clasificacion de las Solicitudes') ?></font></span>
            &nbsp;<a href="/simcen/vrepcantsolxespecilalidades" class="btn btn blue" title="Regresar al listado">
            <i class="fa fa-1x fa-mail-reply"></i></a>
        </div>
        <div class="tools"> </div>
    </div>
</div>
<div class="">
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
                        type: 'column'
                    },
                    title: {
                        text: 'Cantidad de solicitudes por clasificación'
                    },
                    subtitle: {
                        text: ''
                    },
                    xAxis: {
                        categories: [
                            <?php
                                    $n = count($nombres);
                    for ($i = 0; $i < $n-1; $i++)
                        echo "'".$nombres[$i]."',";
                    echo "'".$nombres[$n-1]."'";
                    ?>
                        ]
                    },
                    yAxis: {
                        min: 0,
                        title: {
                            text: ''
                        }
                    },
                    legend: {
                        layout: 'vertical',
                        backgroundColor: '#FFFFFF',
                        align: 'left',
                        verticalAlign: 'top',
                        x: 100,
                        y: 10,
                        floating: true,
                        shadow: true
                    },
                    tooltip: {
                        formatter: function() {
                            return ''+
                                this.x +': '+ this.y;
                        }
                    },
                    plotOptions: {
                        column: {
                            pointPadding: 0.2,
                            borderWidth: 0
                        }
                    },
                    series: [
                        {
                            name: 'Cantidad total última semana',
                            data: [
                                <?php
                                        $n = count($nombres);
                        for ($i = 0; $i < $n-1; $i++)
                            echo $cantidad[$i].",";
                        echo $cantidad[$n-1];
                        ?>


                            ]

                        },
                        {
                            name: 'Cantidad en cola',
                            data: [
                                <?php
                                        $n = count($nombres);
                        for ($i = 0; $i < $n-1; $i++)
                            echo $cantidad_cola[$i].",";
                        echo $cantidad_cola[$n-1];
                        ?>


                            ]

                        }
                    ]
                });

            });

        </script>
    </div>
</div>
<BR><BR><BR><BR>

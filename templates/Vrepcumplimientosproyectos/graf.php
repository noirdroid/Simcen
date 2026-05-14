<div class="portlet box blue">
    <div class="portlet-title">
        <div class="caption font-white">
            <i class="icon-settings font-dark"></i>
            <span class="caption-subject bold uppercase"><font color = #f8f8ff><?= __('Gráfico Cumplimiento de los Proyectos') ?></font></span>
            &nbsp;<a href="/simcen/vrepcumplimientosproyectos" class="btn btn blue" title="Regresar al listado">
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

                var colors = Highcharts.getOptions().colors,
                        categories = [
                        <?php
                                $n = count($categorias);
                for ($i=0; $i < $n-1; $i++)
                    echo "'".$categorias[$i]."',";
                echo "'".$categorias[$n-1]."'";
                ?>

                ],
                name = 'Proyectos',
                        data = [

                        <?php
                                $n = count($categorias);
                for ($i=0; $i < $n-1; $i++)
                {
                    echo "{ y: ".$valores[$i].", ";
                    echo "color: colors[".$i."], ";
                    echo "drilldown: { name: 'Desglose por áreas',  categories: [";
                    $n1 = count($tecns[$i]);
                    for ($j = 0; $j < $n1-1; $j++)
                        echo "'".$tecns[$i][$j]."', ";
                    echo "'".$tecns[$i][$n1-1]."'], data: [";
                    for ($j = 0; $j < $n1-1; $j++)
                        echo $valtecs[$i][$j].", ";
                    echo $valtecs[$i][$n1-1]."], color: colors[".$i."] } },";
                }
                echo "{ y:".$valores[$n-1].", ";
                echo "color: colors[".$n."], ";
                echo "drilldown: { name: 'Desglose por proyectos',  categories: [";
                $n1 = count($tecns[$n-1]);
                for ($j = 0; $j < $n1-1; $j++)
                    echo "'".$tecns[$i][$j]."', ";
                echo "'".$tecns[$i][$n1-1]."'], data: [";
                for ($j = 0; $j < $n1-1; $j++)
                    echo $valtecs[$i][$j].", ";
                echo $valtecs[$i][$n1-1]."], color: colors[".$n."] } }";

                ?>



                ];

                function setChart(name, categories, data, color) {
                    chart.xAxis[0].setCategories(categories);
                    chart.series[0].remove();
                    chart.addSeries({
                        name: name,
                        data: data,
                        color: color || 'white'
                    });
                }

                chart = new Highcharts.Chart({
                    chart: {
                        renderTo: 'container',
                        type: 'column'
                    },
                    title: {
                        text: 'Cumplimiento del plan de gasto de presupuesto por proyecto'
                    },
                    subtitle: {
                        text: 'Click en el proyecto para ver el desglose por área. Click de nuevo para regresar.'
                    },
                    xAxis: {
                        categories: categories
                    },
                    yAxis: {
                        title: {
                            text: ''
                        }
                    },
                    plotOptions: {
                        column: {
                            cursor: 'pointer',
                            point: {
                                events: {
                                    click: function() {
                                        var drilldown = this.drilldown;
                                        if (drilldown) { // drill down
                                            setChart(drilldown.name, drilldown.categories, drilldown.data, drilldown.color);
                                        } else { // restore
                                            setChart(name, categories, data);
                                        }
                                    }
                                }
                            },
                            dataLabels: {
                                enabled: false,
                                color: colors[0],
                                style: {
                                    fontWeight: 'bold'
                                },
                                formatter: function() {
                                    return this.y;
                                }
                            }
                        }
                    },
                    tooltip: {
                        formatter: function() {
                            var point = this.point,
                                    s = this.x +':<b>'+ this.y +' %</b><br/>';
                            if (point.drilldown) {
                                s += 'Click para ver el desglose por áreas: '+ point.category ;
                            } else {
                                s += 'Click de nuevo para regresar';
                            }
                            return s;
                        }
                    },
                    series: [{
                        name: name,
                        data: data,
                        color: 'white'
                    }],
                    exporting: {
                        enabled: false
                    }
                });
            });


        </script>
    </div>
</div>
<BR><BR><BR><BR>

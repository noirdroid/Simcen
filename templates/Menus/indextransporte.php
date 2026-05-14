<?php $transporte = $this->indextransporte(); ?>
<div class="row widget-row">
<!--        <div class="col-md-3">
             BEGIN WIDGET THUMB 
            <div class="widget-thumb widget-bg-color-white text-uppercase margin-bottom-20 ">
                <h4 class="widget-thumb-heading">PT</h4>
                <div class="widget-thumb-wrap">
                    <i class="widget-thumb-icon bg-green icon-bulb"></i>
                    <div class="widget-thumb-body">
                        <span class="widget-thumb-subtitle">USD</span>
                        <span class="widget-thumb-body-stat" data-counter="counterup" data-value="<?php echo $pt;?>">0</span>
                    </div>
                </div>
            </div>
             END WIDGET THUMB 
        </div>-->
        <div class="col-md-3">
            <!-- BEGIN WIDGET THUMB -->
            <div class="widget-thumb widget-bg-color-white text-uppercase margin-bottom-20 ">
                <h4 class="widget-thumb-heading">Pendientes por aprobar</h4>
                <div class="widget-thumb-wrap">
                    <i class="widget-thumb-icon bg-red icon-layers"></i>
                    <div class="widget-thumb-body">
                        <!--<span class="widget-thumb-subtitle">USD</span>-->
                        <span class="widget-thumb-body-stat" data-counter="counterup" data-value="<?php echo count($transporte);?>">0</span>
                    </div>
                </div>
            </div>
            <!-- END WIDGET THUMB -->
        </div>
<!--        <div class="col-md-3">
             BEGIN WIDGET THUMB 
            <div class="widget-thumb widget-bg-color-white text-uppercase margin-bottom-20 ">
                <h4 class="widget-thumb-heading">Artículo 116</h4>
                <div class="widget-thumb-wrap">
                    <i class="widget-thumb-icon bg-purple icon-screen-desktop"></i>
                    <div class="widget-thumb-body">
                        <span class="widget-thumb-subtitle">USD</span>
                        <span class="widget-thumb-body-stat" data-counter="counterup" data-value="<?php echo $art;?>"></span>
                    </div>
                </div>
            </div>
             END WIDGET THUMB 
        </div>-->
<!--        <div class="col-md-3">
             BEGIN WIDGET THUMB 
            <div class="widget-thumb widget-bg-color-white text-uppercase margin-bottom-20 ">
                <h4 class="widget-thumb-heading">Cambio clasif.</h4>
                <div class="widget-thumb-wrap">
                    <i class="widget-thumb-icon bg-blue fa fa-exchange"></i>
                    <div class="widget-thumb-body">
                        <span class="widget-thumb-subtitle">USD</span>
                        <span class="widget-thumb-body-stat" data-counter="counterup" data-value="<?php echo $otro;?>">0</span>
                    </div>
                </div>
            </div>
             END WIDGET THUMB 
        </div>-->
    </div>
<div class="row">
<!--                                            <div class="col-md-6 col-sm-6">
                                                <div class="portlet light ">
                                                    <div class="portlet-title">
                                                        <div class="caption">
                                                            <span class="caption-subject bold uppercase font-dark">Flight Stats</span>
                                                            <span class="caption-helper">flight stats...</span>
                                                        </div>
                                                        <div class="actions">
                                                            <a class="btn btn-circle btn-icon-only btn-default" href="#">
                                                                <i class="icon-cloud-upload"></i>
                                                            </a>
                                                            <a class="btn btn-circle btn-icon-only btn-default" href="#">
                                                                <i class="icon-wrench"></i>
                                                            </a>
                                                            <a class="btn btn-circle btn-icon-only btn-default" href="#">
                                                                <i class="icon-trash"></i>
                                                            </a>
                                                            <a class="btn btn-circle btn-icon-only btn-default fullscreen" href="#"> </a>
                                                        </div>
                                                    </div>
                                                    <div class="portlet-body">
                                                        <div id="dashboard_amchart_2" class="mapChart"></div>
                                                    </div>
                                                </div>
                                            </div>-->
                                            <div class="col-md-12 col-sm-6">
                                                <!-- BEGIN PORTLET-->
                                                <div class="portlet light ">
                                                    <div class="portlet-title tabbable-line">
                                                        <div class="caption">
                                                            <i class="icon-globe font-dark hide"></i>
                                                            <span class="caption-subject font-green-steel bold uppercase">Noticias</span>
                                                        </div>
                                                        <ul class="nav nav-tabs">
                                                            <li class="active">
                                                                <a href="#tab_1_1" class="active" data-toggle="tab"> Transporte </a>
                                                            </li>
<!--                                                            <li>
                                                                <a href="#tab_1_2" data-toggle="tab"> Actividades </a>
                                                            </li>-->
                                                        </ul>
                                                    </div>
                                                    <div class="portlet-body">
                                                        <!--BEGIN TABS-->
                                                        <div class="tab-content">
                                                            <div class="tab-pane active" id="tab_1_1">
                                                                <div class="scroller" style="height: 339px;" data-always-visible="1" data-rail-visible="0">
                                                                    <ul class="feeds">
                                                                        <?php for ($i = 0; $i < count($transporte); $i++) { ?>
                                                                        <li>
                                                                            <div class="col1">
                                                                                <div class="cont">
                                                                                    <div class="cont-col1">
                                                                                        <div class="label label-sm label-warning">
                                                                                            <i class="fa fa-bell-o"></i>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="cont-col2">                                                                                        
                                                                                        <div class="desc"> <?php echo $transporte[$i]['nombrecompleto'].' solicita transporte, preferiblemente de tipo '.$transporte[$i]['categoriapropuesta'].', para el '.$transporte[$i]['cadenafecha']; ?>
<!--                                                                                            <a href="/inmigraciones/solicitudestransportes/view/<?php echo $transporte[$i]['id']; ?>"><span class="label label-sm label-info"> Ver solicitud
                                                                                                <i class="fa fa-share"></i>
                                                                                                </span></a>&nbsp;-->
                                                                                            <a href="/inmigraciones/solicitudestransportes/view/<?php echo $transporte[$i]['id']; ?>"><span class="label label-sm label-success"> Ver
                                                                                                <i class="fa fa-share"></i>
                                                                                                </span></a>&nbsp;
                                                                                            <a href="/inmigraciones/plantransportacions/satisfacer/<?php echo $transporte[$i]['id']; ?>"><span class="label label-sm label-success"> Satisfacer
                                                                                                <i class="fa fa-share"></i>
                                                                                                </span></a>&nbsp;
                                                                                            <a href="/inmigraciones/plantransportacions/add/<?php echo $transporte[$i]['id']; ?>/1"><span class="label label-sm label-success"> Satisfacer VIP
                                                                                                <i class="fa fa-share"></i>
                                                                                                </span></a>&nbsp;
                                                                                        </div>                                                                                        
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col2">
                                                                                <div class="date"> <?php echo $transporte[$i]['dias']; ?> días</div>
                                                                            </div>
                                                                        </li>
                                                                        <?php } ?>
                                                                        
                                                                    </ul>
                                                                </div>
                                                            </div>
<!--                                                            <div class="tab-pane" id="tab_1_2">
                                                                <div class="scroller" style="height: 290px;" data-always-visible="1" data-rail-visible1="1">
                                                                    <ul class="feeds">
                                                                        <li>
                                                                            <a href="javascript:;">
                                                                                <div class="col1">
                                                                                    <div class="cont">
                                                                                        <div class="cont-col1">
                                                                                            <div class="label label-sm label-success">
                                                                                                <i class="fa fa-bell-o"></i>
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="cont-col2">
                                                                                            <div class="desc"> New user registered </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col2">
                                                                                    <div class="date"> Just now </div>
                                                                                </div>
                                                                            </a>
                                                                        </li>
                                                                        <li>
                                                                            <a href="javascript:;">
                                                                                <div class="col1">
                                                                                    <div class="cont">
                                                                                        <div class="cont-col1">
                                                                                            <div class="label label-sm label-success">
                                                                                                <i class="fa fa-bell-o"></i>
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="cont-col2">
                                                                                            <div class="desc"> New order received </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col2">
                                                                                    <div class="date"> 10 mins </div>
                                                                                </div>
                                                                            </a>
                                                                        </li>
                                                                        <li>
                                                                            <div class="col1">
                                                                                <div class="cont">
                                                                                    <div class="cont-col1">
                                                                                        <div class="label label-sm label-danger">
                                                                                            <i class="fa fa-bolt"></i>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="cont-col2">
                                                                                        <div class="desc"> Order #24DOP4 has been rejected.
                                                                                            <span class="label label-sm label-danger "> Take action
                                                                                                <i class="fa fa-share"></i>
                                                                                            </span>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col2">
                                                                                <div class="date"> 24 mins </div>
                                                                            </div>
                                                                        </li>
                                                                        <li>
                                                                            <a href="javascript:;">
                                                                                <div class="col1">
                                                                                    <div class="cont">
                                                                                        <div class="cont-col1">
                                                                                            <div class="label label-sm label-success">
                                                                                                <i class="fa fa-bell-o"></i>
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="cont-col2">
                                                                                            <div class="desc"> New user registered </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col2">
                                                                                    <div class="date"> Just now </div>
                                                                                </div>
                                                                            </a>
                                                                        </li>
                                                                        <li>
                                                                            <a href="javascript:;">
                                                                                <div class="col1">
                                                                                    <div class="cont">
                                                                                        <div class="cont-col1">
                                                                                            <div class="label label-sm label-success">
                                                                                                <i class="fa fa-bell-o"></i>
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="cont-col2">
                                                                                            <div class="desc"> New user registered </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col2">
                                                                                    <div class="date"> Just now </div>
                                                                                </div>
                                                                            </a>
                                                                        </li>
                                                                        <li>
                                                                            <a href="javascript:;">
                                                                                <div class="col1">
                                                                                    <div class="cont">
                                                                                        <div class="cont-col1">
                                                                                            <div class="label label-sm label-success">
                                                                                                <i class="fa fa-bell-o"></i>
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="cont-col2">
                                                                                            <div class="desc"> New user registered </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col2">
                                                                                    <div class="date"> Just now </div>
                                                                                </div>
                                                                            </a>
                                                                        </li>
                                                                        <li>
                                                                            <a href="javascript:;">
                                                                                <div class="col1">
                                                                                    <div class="cont">
                                                                                        <div class="cont-col1">
                                                                                            <div class="label label-sm label-success">
                                                                                                <i class="fa fa-bell-o"></i>
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="cont-col2">
                                                                                            <div class="desc"> New user registered </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col2">
                                                                                    <div class="date"> Just now </div>
                                                                                </div>
                                                                            </a>
                                                                        </li>
                                                                        <li>
                                                                            <a href="javascript:;">
                                                                                <div class="col1">
                                                                                    <div class="cont">
                                                                                        <div class="cont-col1">
                                                                                            <div class="label label-sm label-success">
                                                                                                <i class="fa fa-bell-o"></i>
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="cont-col2">
                                                                                            <div class="desc"> New user registered </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col2">
                                                                                    <div class="date"> Just now </div>
                                                                                </div>
                                                                            </a>
                                                                        </li>
                                                                        <li>
                                                                            <a href="javascript:;">
                                                                                <div class="col1">
                                                                                    <div class="cont">
                                                                                        <div class="cont-col1">
                                                                                            <div class="label label-sm label-success">
                                                                                                <i class="fa fa-bell-o"></i>
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="cont-col2">
                                                                                            <div class="desc"> New user registered </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col2">
                                                                                    <div class="date"> Just now </div>
                                                                                </div>
                                                                            </a>
                                                                        </li>
                                                                        <li>
                                                                            <a href="javascript:;">
                                                                                <div class="col1">
                                                                                    <div class="cont">
                                                                                        <div class="cont-col1">
                                                                                            <div class="label label-sm label-success">
                                                                                                <i class="fa fa-bell-o"></i>
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="cont-col2">
                                                                                            <div class="desc"> New user registered </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col2">
                                                                                    <div class="date"> Just now </div>
                                                                                </div>
                                                                            </a>
                                                                        </li>
                                                                    </ul>
                                                                </div>
                                                            </div>-->
                                                        </div>
                                                        <!--END TABS-->
                                                    </div>
                                                </div>
                                                <!-- END PORTLET-->
                                            </div>
                                        </div>

        
        <?= $this->Html->script('plugins/bootstrap-daterangepicker/daterangepicker.min.js'); ?>
        <?= $this->Html->script('plugins/morris/morris.min.js'); ?>
        <?= $this->Html->script('plugins/morris/raphael-min.js'); ?>
        <?= $this->Html->script('plugins/counterup/jquery.waypoints.min.js'); ?>
        <?= $this->Html->script('plugins/counterup/jquery.counterup.js'); ?>
        <?= $this->Html->script('plugins/amcharts/amcharts/amcharts.js'); ?>
        <?= $this->Html->script('plugins/amcharts/amcharts/serial.js'); ?>        
        <?= $this->Html->script('plugins/amcharts/amcharts/pie.js'); ?>        
        <?= $this->Html->script('plugins/amcharts/amcharts/radar.js'); ?>        
        <?= $this->Html->script('plugins/amcharts/amcharts/themes/light.js'); ?>        
        <?= $this->Html->script('plugins/amcharts/amcharts/themes/patterns.js'); ?>      
        <?= $this->Html->script('plugins/amcharts/amcharts/themes/chalk.js'); ?>        
        <?= $this->Html->script('plugins/amcharts/ammap/ammap.js'); ?>        
        <?= $this->Html->script('plugins/amcharts/ammap/maps/js/worldLow.js'); ?>        
        <?= $this->Html->script('plugins/amcharts/amstockcharts/amstock.js'); ?>      
        <?= $this->Html->script('plugins/fullcalendar/fullcalendar.min.js'); ?>        
        <?= $this->Html->script('plugins/horizontal-timeline/horozontal-timeline.min.js'); ?>        
        <?= $this->Html->script('plugins/flot/jquery.flot.min.js'); ?>        
        <?= $this->Html->script('plugins/flot/jquery.flot.resize.min.js'); ?>      
        <?= $this->Html->script('plugins/flot/jquery.flot.categories.min.js'); ?>        
        <?= $this->Html->script('plugins/jquery-easypiechart/jquery.easypiechart.min.js'); ?>        
        <?= $this->Html->script('plugins/jquery.sparkline.min.js'); ?>        
        <?= $this->Html->script('plugins/jqvmap/jqvmap/jquery.vmap.js'); ?>     
        <?= $this->Html->script('plugins/jqvmap/jqvmap/maps/jquery.vmap.russia.js'); ?>        
        <?= $this->Html->script('plugins/jqvmap/jqvmap/maps/jquery.vmap.world.js'); ?>        
        <?= $this->Html->script('plugins/jqvmap/jqvmap/maps/jquery.vmap.europe.js'); ?>        
        <?= $this->Html->script('plugins/jqvmap/jqvmap/maps/jquery.vmap.germany.js'); ?>     
        <?= $this->Html->script('plugins/jqvmap/jqvmap/maps/jquery.vmap.usa.js'); ?>        
        <?= $this->Html->script('plugins/jqvmap/jqvmap/data/jquery.vmap.sampledata.js'); ?>        
        
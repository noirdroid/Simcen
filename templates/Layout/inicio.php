<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- The above 3 meta tags *must* come first in the head; any other head content must come *after* these tags -->
    <title>IGI</title>

    <!-- Bootstrap -->
    <link href="css/bootstrap.min.css" rel="stylesheet">
	<link rel="stylesheet" href="css/font-awesome.min.css">
	<link rel="stylesheet" href="css/animate.css">
	<link href="css/animate.min.css" rel="stylesheet"> 
	<link href="css/style.css" rel="stylesheet" />	
    <!-- =======================================================
        Theme Name: Day
        Theme URL: https://bootstrapmade.com/day-multipurpose-html-template-for-free/
        Author: BootstrapMade
        Author URL: https://bootstrapmade.com
    ======================================================= -->
  </head>
  <body>	
	<header id="header">
        <nav class="navbar navbar-default navbar-static-top" role="banner">
            <div class="container">
                <div class="navbar-header">
                    <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-collapse">
                        <span class="sr-only">Toggle navigation</span>
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                    </button>
                   <div class="navbar-brand">
						<a href="index.html"><h1>SISTEMA DE IMPRESIÓN CENTRALIZADA </h1></a>

					</div>
                </div>				
                <div class="navbar-collapse collapse">							
					<div class="menu">
						<ul class="nav nav-tabs" role="tablist">
							<li role="presentation"><a  class="active">Inicio</a></li>
							<!--<li role="presentation"><a href="/igi/Pages/gallery">Productos</a></li>-->
							<!--<li role="presentation"><a href="services.html">Servicios</a></li>-->
							<li role="presentation"><?= $this->Html->link(__('Registrarse'), ['controller'=>'solicitantes', 'action' => 'registro'])?></a></li>
							<li role="presentation"><?= $this->Html->link(__('Iniciar Sesión'), ['controller'=>'users', 'action' => 'login']) ?></li>
							<li role="presentation"><?= $this->Html->link(__('Productos'), ['controller'=>'productos', 'action' => 'catalago']) ?></li>

						</ul>
					</div>
				</div>		
            </div><!--/.container-->
        </nav><!--/nav-->		
    </header><!--/header-->

	<div class="slider">		
		<div id="about-slider">
			<div id="carousel-slider" class="carousel slide" data-ride="carousel">
				<!-- Indicators -->
				<ol class="carousel-indicators visible-xs">
					<li data-target="#carousel-slider" data-slide-to="0" class="active"></li>
					<li data-target="#carousel-slider" data-slide-to="1"></li>
					<li data-target="#carousel-slider" data-slide-to="2"></li>
				</ol>

				<div class="carousel-inner">
					<div class="item active">						
						<img src="img/slide.jpg" class="img-responsive" alt="">
						<div class="carousel-caption">
							<div class="wow fadeInUp" data-wow-offset="0" data-wow-delay="0.3s">								
								<h2><span>SISTEMA DE IMPRESIÓN CENTRALIZADA</span></h2>
							</div>
							<div class="col-md-10 col-md-offset-1">
								<div class="wow fadeInUp" data-wow-offset="0" data-wow-delay="0.6s">								
									<p>Profesionalidad Única</p>
								</div>
							</div>

						</div>
				    </div>
			
				    <div class="item">
						<img src="img/slide.jpg" class="img-responsive" alt="">
						<div class="carousel-caption">
							<div class="wow fadeInUp" data-wow-offset="0" data-wow-delay="1.0s">								
								<h2>SISTEMA DE IMPRESIÓN CENTRALIZADA</h2>
							</div>
							<div class="col-md-10 col-md-offset-1">
								<div class="wow fadeInUp" data-wow-offset="0" data-wow-delay="0.6s">								
									<p>Haciendo sus sueños una realidad </p>
								</div>
							</div>
							<div class="wow fadeInUp" data-wow-offset="0" data-wow-delay="1.6s">								

							</div>
						</div>
				    </div> 
				    <div class="item">
						<img src="img/slide.jpg" class="img-responsive" alt="">
						<div class="carousel-caption">
							<div class="wow fadeInUp" data-wow-offset="0" data-wow-delay="0.3s">								
								<h2>SISTEMA DE IMPRESIÓN CENTRALIZADA</h2>
							</div>
							<div class="col-md-10 col-md-offset-1">
								<div class="wow fadeInUp" data-wow-offset="0" data-wow-delay="0.6s">								
									<p>Los mejores productos del mercado</p>
								</div>
							</div>
							<div class="wow fadeInUp" data-wow-offset="0" data-wow-delay="0.9s">								

							</div>
						</div>
				    </div> 
				</div>
				
				<a class="left carousel-control hidden-xs" href="#carousel-slider" data-slide="prev">
					<i class="fa fa-angle-left"></i> 
				</a>
				
				<a class=" right carousel-control hidden-xs"href="#carousel-slider" data-slide="next">
					<i class="fa fa-angle-right"></i> 
				</a>
			</div> <!--/#carousel-slider-->
		</div><!--/#about-slider-->
	</div><!--/#slider-->


	<div class="gallery">
		<!--<div class="text-center">-->
			<!--<h2>Productos</h2>-->
			<!--<p>Categoría se productos de la más alta calidad </p>-->
		<!--</div>-->
		<?php
  $cant_cat = count($categorias);

  for ($i = 0; $i < $cant_cat; ) {

  $quedan_por_mostrar = $cant_cat-$i;
  $min_mostrar = 4;
  if ($quedan_por_mostrar < 4)
     $min_mostrar = $quedan_por_mostrar;
  ?>
		<?php for ($j = 0; $j < $min_mostrar; $j++) {
      $cat = $categorias[$i++];
     ?>

		<!--<div class="container">-->
			<!--<div class="col-md-4">-->
				<!--<figure class="effect-marley">-->
					<!--<img src="<?php echo '/igi/'.$cat['foto']; ?>" width="350px" height="345px" >-->
					<!--<figcaption>-->
						<!--<h4><?php echo $this->Html->link($cat['nombre'], ['controller'=>'productos', 'action'=>'indexfig', $cat['id']]);  ?></h4>-->
						<!--<p><?php echo $cat['descripcion'] ?></p>-->
					<!--</figcaption>-->
				<!--</figure>-->
			<!--</div>-->
			<!--<?php } ?>-->

			<!--<?php } ?>-->


		<!--</div>-->
		</div>
	</div>


	<!--<div class="sub-footer">-->
		<!--<div class="container">-->
			<!--<div class="social-icon">-->
				<!--<div class="col-md-4">-->
					<!--<ul class="social-network">-->
						<!--<li><a href="#" class="fb tool-tip" title="Facebook"><i class="fa fa-facebook"></i></a></li>-->
						<!--<li><a href="#" class="twitter tool-tip" title="Twitter"><i class="fa fa-twitter"></i></a></li>-->
						<!--<li><a href="#" class="gplus tool-tip" title="Google Plus"><i class="fa fa-google-plus"></i></a></li>-->
						<!--<li><a href="#" class="linkedin tool-tip" title="Linkedin"><i class="fa fa-linkedin"></i></a></li>-->
						<!--<li><a href="#" class="ytube tool-tip" title="You Tube"><i class="fa fa-youtube-play"></i></a></li>-->
					<!--</ul>-->
				<!--</div>-->
			<!--</div>-->

			<!--<div class="col-md-4 col-md-offset-4">-->
				<!--<div class="copyright">-->
					<!--&copy;IGI la compañía que usteded necesita.-->
                    <!--<div class="credits">-->
                        <!--&lt;!&ndash;-->
                            <!--All the links in the footer should remain intact.-->
                            <!--You can delete the links only if you purchased the pro version.-->
                            <!--Licensing information: https://bootstrapmade.com/license/-->
                            <!--Purchase the pro version with working PHP/AJAX contact form: https://bootstrapmade.com/buy/?theme=Day-->
                        <!--&ndash;&gt;-->
                        <!--&lt;!&ndash;<a href="https://bootstrapmade.com/">Free Bootstrap Themes</a> by <a href="https://bootstrapmade.com/">BootstrapMade</a>&ndash;&gt;-->
                    <!--</div>-->
				<!--</div>-->
			<!--</div>-->
		<!--</div>-->
	<!--</div>-->
	
    <!-- jQuery (necessary for Bootstrap's JavaScript plugins) -->
    <script src="js/jquery.js"></script>		
    <!-- Include all compiled plugins (below), or include individual files as needed -->
    <script src="js/bootstrap.min.js"></script>	
	<script src="js/wow.min.js"></script>
	<script>wow = new WOW({}).init();</script>	
    
</body>
</html>
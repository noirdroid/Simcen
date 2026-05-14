<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- The above 3 meta tags *must* come first in the head; any other head content must come *after* these tags -->
    <title>IGI</title>

    <!-- Bootstrap -->
    <link href="/igi/css/bootstrap.min.css" rel="stylesheet">
	<link rel="stylesheet" href="/igi/css/font-awesome.min.css">
	<link rel="stylesheet" href="/igi/css/animate.css">
	<link href="/igi/css/animate.min.css" rel="stylesheet">
	<link href="/igi/css/style.css" rel="stylesheet" />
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
						<a href="index.html"><h1>Iglesias Interantional 1996 Co. </h1></a>
					</div>
                </div>				
                <div class="navbar-collapse collapse">							
					<div class="menu">
						<ul class="nav nav-tabs" role="tablist">
							<li role="presentation"><a href="/igi/" class="active">Inicio</a></li>
							<!--<li role="presentation"><a href="/igi/Pages/gallery">Productos</a></li>-->
							<!--<li role="presentation"><a href="services.html">Servicios</a></li>-->
							<li role="presentation"><?= $this->Html->link(__('Registrarse'), ['controller'=>'solicitantes', 'action' => 'registro'])?></a></li>
							<li role="presentation"><?= $this->Html->link(__('Iniciar Sesión'), ['controller'=>'users', 'action' => 'login']) ?></li>

						</ul>
					</div>
				</div>		
            </div><!--/.container-->
        </nav><!--/nav-->		
    </header><!--/header-->	
	
	<div class="gallery">
		<div class="text-center">
			<h2>Productos</h2>
			<p>Productos de alta calidad ,<br> todo lo que usted  necesita</p>
		</div>

		<?php
  $cantidad = count($registros);

  for ($i = 0; $i < $cantidad; ) {

  $quedan_por_mostrar = $cantidad-$i;
  $min_mostrar = 3;
  if ($quedan_por_mostrar < 4)
     $min_mostrar = $quedan_por_mostrar;
  ?>
		<?php for ($j = 0; $j < $min_mostrar; $j++) {
      $reg = $registros[$i++];
     ?>

		<div class="container">
			<div class="col-md-4">
				<figure class="effect-marley">
					<img src="<?php echo $reg['foto'];  ?>" width="175" height="175px" >
					<figcaption>
						<h4><?php echo $reg['nombre'].'_$'.$reg['precio'];  ?></h4>
						<p><?php echo $reg['descripcion'] ?></p>
					</figcaption>			
				</figure>
			</div>
			<?php } ?>
		</div>

		<?php } ?>
	</div>


	
	<div class="sub-footer">
		<div class="container">
			<div class="social-icon">
				<div class="col-md-4">
					<ul class="social-network">
						<li><a href="#" class="fb tool-tip" title="Facebook"><i class="fa fa-facebook"></i></a></li>
						<li><a href="#" class="twitter tool-tip" title="Twitter"><i class="fa fa-twitter"></i></a></li>
						<li><a href="#" class="gplus tool-tip" title="Google Plus"><i class="fa fa-google-plus"></i></a></li>
						<li><a href="#" class="linkedin tool-tip" title="Linkedin"><i class="fa fa-linkedin"></i></a></li>
						<li><a href="#" class="ytube tool-tip" title="You Tube"><i class="fa fa-youtube-play"></i></a></li>
					</ul>	
				</div>
			</div>
			
			<div class="col-md-4 col-md-offset-4">
				<div class="copyright">
					&copy;IGI la compañía que usteded necesita.
                    <div class="credits">
                        <!-- 
                            All the links in the footer should remain intact. 
                            You can delete the links only if you purchased the pro version.
                            Licensing information: https://bootstrapmade.com/license/
                            Purchase the pro version with working PHP/AJAX contact form: https://bootstrapmade.com/buy/?theme=Day
                        -->
                        <!--<a href="https://bootstrapmade.com/">Free Bootstrap Themes</a> by <a href="https://bootstrapmade.com/">BootstrapMade</a>-->
                    </div>
				</div>
			</div>						
		</div>				
	</div>
	
    <!-- jQuery (necessary for Bootstrap's JavaScript plugins) -->
    <script src="/igi/js/jquery.js"></script>
    <!-- Include all compiled plugins (below), or include individual files as needed -->
    <script src="/igi/js/bootstrap.min.js"></script>
	<script src="/igi/js/wow.min.js"></script>
	<script>wow = new WOW({}).init();</script>	
    
</body>
</html>
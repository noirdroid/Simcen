<!DOCTYPE html>
<html lang="en">
<head>
 <meta charset="utf-8">
 <meta http-equiv="X-UA-Compatible" content="IE=edge">
 <meta name="viewport" content="width=device-width, initial-scale=1">
 <title>Untitled Document</title>
 <!-- Bootstrap -->
 <link href="/igi/css/bootstrap.css" rel="stylesheet">
 <link href="/igi/css/estilos.css" rel="stylesheet">

</head>
<body>

<br>

<div class="container">
 <section class="main row">

  <table>
  <?php
  $cant_cat = count($categorias);

  for ($i = 0; $i < $cant_cat; ) {

  $quedan_por_mostrar = $cant_cat-$i;
  $min_mostrar = 4;
  if ($quedan_por_mostrar < 4)
     $min_mostrar = $quedan_por_mostrar;
  ?>

   <div class="container">
    <section class="main row">
     <tr>
     <?php for ($j = 0; $j < $min_mostrar; $j++) {
      $cat = $categorias[$i++];
     ?>
      <div class="col-xs-12 col-sm-6 col-md-3 ">
     <!--/<td style="height:100px;">-->
      <br>
      <!--<div class="thumbnail">-->
       <img src="<?php echo '/igi/'.$cat['foto']; ?>" width="100px" height="100px" >

       <div class="caption">
        <h3><?php echo $this->Html->link($cat['nombre'], ['controller'=>'productos', 'action'=>'indexfig', $cat['id']]);  ?></h3>
        <p><?php echo $cat['descripcion'] ?></p>
       </div>
      <!--</div>-->
    <!--</td>-->
       </div>
     <?php } ?>
     </tr>
     </section>
     </div>

  <?php } ?>
  </table>
<div class="row">

</div>
<footer>
 <div class="container-fluid ">
  Todos los derechos reservados IGI
 </div>
</footer>

<!-- jQuery (necessary for Bootstrap's JavaScript plugins) -->
<script src="/igi/js/jquery-1.11.2.min.js"></script>
<!-- Include all compiled plugins (below), or include individual files as needed -->
<script src="/igi/js/bootstrap.js"></script>
</body>
</html>
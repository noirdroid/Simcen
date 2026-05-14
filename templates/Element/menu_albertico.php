
<!-- Fixed navbar -->

   <nav class="navbar navbar-inverse" role="navigation">
  <!-- El logotipo y el icono que despliega el menú se agrupan
       para mostrarlos mejor en los dispositivos móviles -->
  <div class="navbar-header">
    <button type="button" class="navbar-toggle" data-toggle="collapse"
            data-target=".navbar-ex1-collapse">
      <span class="sr-only">Desplegar navegación</span>
      <span class="icon-bar"></span>
      <span class="icon-bar"></span>
      <span class="icon-bar"></span>
    </button>
    <a class="navbar-brand" href="/igif" class=" "><?php echo $this->Html->image('fav.png ',array('alt'=>'Inicio')).' ';?></a>
    

  </div>
 
  <!-- Agrupar los enlaces de navegación, los formularios y cualquier
       otro elemento que se pueda ocultar al minimizar la barra -->
  <div class="collapse navbar-collapse navbar-ex1-collapse">
    <ul class="nav navbar-nav">
      <!--<li><a href="/igif" class=" "><?php echo $this->Html->image('icon-dashboard.png ',array('alt'=>'Inicio')).' ';?>Principal</a></li>-->
      <li class="active"><a href="/igif/reservas/index"><?php echo $this->Html->image('ic_accion.png ',array('alt'=>'Inicio')).' ';?>Reservas</a></li>
      <li><a href="/igif/huespedesxhabitaciones/index"><?php echo $this->Html->image('ic_accion.png ',array('alt'=>'Inicio')).' ';?>Hospedajes</a></li>
      <li><a href="/igif/sbrindados/add"><?php echo $this->Html->image('edit_add.png ',array('alt'=>'Inicio')).' ';?>Brindar Servicio</a></li>edit_add.png
      <li class="dropdown">
        <a href="#" class="dropdown-toggle" data-toggle="dropdown">
          Menú<b class="caret"></b>
        </a>
        <ul class="dropdown-menu">
          <li><a href="/igif/habitaciones/index">Habitaciones</a></li>
          <li><a href="/igif/huespedes/index">Huespedes</a></li>
          <li><a href="/igif/servicios/index">Servicios</a></li>
          <li><a href="/igif/temporadas/index">Temporadas</a></li>
          <li><a href="/igif/estados/index">Estados del Huesped</a></li>
          <li><a href="/igif/categorias/index">Categorias del Huesped</a></li>
          <li><a href="/igif/tipodegastos/index">Tipos de gastos</a></li>
          <li><a href="/igif/preciosxtemporadas/index">Precios por temporada</a></li>
         

          
        </ul>
      </li>
    </ul>
 
    <form class="navbar-form navbar-left" role="search">
      <div class="form-group">
        <input type="text" class="form-control" placeholder="Buscar">
      </div>
      <button type="submit" class="btn btn-default">Enviar</button>
    </form>
 
   
  </div>
</nav>
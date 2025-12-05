<?php require_once 'model/sesion.model.php';?>
<nav class="navbar navbar-expand-lg navbar-light bg-transparente borde-nav menu">
  <div class="container text-center">
    <a class="navbar-brand text-white" href="<?=Router::redirigir('home')?>"><img class="rounded-circle" loading="lazy" src="<?=DEP_IMG?>Nopaltamex.jpg" width="30px"
      height="30px"> NOPALTAMEX</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse justify-content-between" id="navbarSupportedContent">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a href="<?=Router::redirigir('home')?>" class="btn btn-primary">
            <i class="fa-solid fa-house"></i> Inicio
          </a>
        </li>  
      </ul>

      <ul class="navbar-nav">
        <?php if(!Sesion::validar_sesion()):?>
        <li class="nav-item">
          <a href="<?=Router::redirigir('login')?>" class="btn btn-primary">
            <i class="fa-solid fa-right-to-bracket"></i> Iniciar sesion
          </a> 
        </li> 
        <li class="nav-item">
          <a href="<?=Router::redirigir('registro')?>" class="btn btn-primary">
            <i class="fa-solid fa-desktop"></i> Registrarse
          </a>
        </li> 
        <?php else:?> 
        <li class="nav-item">
          <a href="<?=Router::redirigir('inventario')?>" class="btn btn-primary">
            <i class="fa-solid fa-boxes-stacked"></i> Inventario
          </a>
        </li> 
        <li class="nav-item">
          <span class="btn btn-primary">
            <i class="fa-solid fa-user"></i> <?=Sesion::obtener_sesion()['Usuario'] ?>
          </span>
        </li> 
        <li class="nav-item">
          <span class="btn btn-primary">
            <i class="fa-solid fa-user"></i> <?=Sesion::obtener_sesion()['rol'] ?>
          </span>
        </li> 
        <li class="nav-item">
          <button id="btn_cerrar_sesion" class="btn btn-primary text-danger">
            <i class="fa-solid fa-right-to-bracket"></i> Cerrar sesion
          </button> 
        </li>
        <?php endif ?>
      </ul>
    </div>
  </div>
</nav>
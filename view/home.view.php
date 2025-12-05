<div class="fondo" id="home">
    <?php require_once 'view/main/navbar.view.php';?>
    <div class="container-fluid fon2 py-0 mb-0" id="home2">
        <div class="container d-flex flex-column justify-content-center h-100 text-white text-center">
            <div class="row align justify-content-center text-center">
                <div class="col-md-3 align-self-center"  data-aos="fade-down" data-aos-duration="3000">
                    <img src="<?=DEP_IMG?>Nopaltamex.jpg" alt="" class="img-fluid mx-auto d-block rounded-circle">
                </div>
                <div class="col-md-4 align-self-center text-start" style="border-left: 5px  solid #01a149;"  data-aos="fade-up" data-aos-duration="3000">
                    <h4 class="display-6 py-2">Bienvenido a</h4>
                    <h1 class="display-4 text-uppercase">NOPALTAMEX</h1>
                     <?php if(!Sesion::validar_sesion()):?>
                    <a class="btn btn-outline-light mx-2" href="<?=Router::redirigir('login')?>"><i class="fa-solid fa-right-to-bracket"></i> Iniciar sesion</a>
                    <a class="btn btn-outline-light mx-2" href="<?=Router::redirigir('registro')?>"><i class="fa-solid fa-desktop"></i> Registrarse</a>
                    <?php else: ?>
                    <a class="btn btn-outline-light mx-2" href="<?=Router::redirigir('inventario')?>"><i class="fa-solid fa-boxes-stacked"></i> Inventario</a>
                    <?php endif ?>
                </div>
            </div>
        </div>
    </div>
</div>
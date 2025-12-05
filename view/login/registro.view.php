<?php 
	$title = 'Registro';
	if (Sesion::validar_sesion()){
		Redireccion::redirigir("home");
	}
?>
 <div class="container py-4 mt-2">
	<div class="row justify-content-around text-center">
		<div class="col-md-4 py-2 bg-nopal shadow">
			<h3 class="mt-3 text-uppercase text-success">Registro</h3>
			<hr class="bg-primary">
			<img class="mb-2 rounded-circle" src="<?=DEP_IMG?>Nopaltamex.jpg" width="150px" height="150px">
			<form id="frm_login" class="form-grup mb-3 ml-3 mr-3">
				<div class="form-floating mb-3">
					<input type="text" class="form-control" name="nombre" id="nombre" placeholder="Nombre">
					<label class="text-success" for="nombre"><i class="fa-regular fa-id-badge me-2"></i>Nombre</label>
				</div>
				<div class="form-floating mb-3">
					<input type="text" class="form-control" name="apellido" id="apellido" placeholder="Apellido">
					<label class="text-success" for="apellido"><i class="fa-regular fa-address-card me-2"></i>Apellido</label>
				</div>
				<div class="form-floating mb-3">
					<input type="text" class="form-control" name="email" id="email" placeholder="correo electronico">
					<label class="text-success" for="email"><i class="fa-solid fa-envelope me-2"></i>Email</label>
				</div>
				<div class="form-floating mb-3">
					<input type="text" class="form-control" name="usuario" id="usuario" placeholder="Usuario">
					<label class="text-success" for="usuario"><i class="fas fa-user-alt text-success me-2"></i>Usuario</label>
				</div>
				<div class="form-floating mb-3">
					<input type="password" class="form-control" name="password" id="password" placeholder="Contraseña">
					<label class="text-success" for="password"><i class="fas fa-lock text-success me-2"></i>Contraseña</label>
				</div>				 
				<div class="py-1">
					<button type="submit" class="btn btn-success btn-block mb-2" id="btnSesion">Registrarse</button>
					<a href="<?=Router::redirigir('login')?>" class="btn btn-success btn-block mb-2">Ya tienes una cuenta? Inicia Sesion</a>
				</div>
			</form>
		</div>
	</div>
</div>
<script src="<?=CONTROLLER?>registro.controller.js"></script>
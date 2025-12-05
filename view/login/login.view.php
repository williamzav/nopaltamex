<?php 
	$title = 'Login';
	if (Sesion::validar_sesion()){
		Redireccion::redirigir("home");
	}
?>
 <div class="container py-4 mt-2">
	<div class="row justify-content-around text-center">
		<div class="col-md-4 py-2 bg-nopal shadow">
			<h1 class="mt-3 text-uppercase text-success">Login</h1>
			<hr class="bg-primary">
			<img class="mb-2 rounded-circle" src="<?=DEP_IMG?>Nopaltamex.jpg" width="200px" height="200px">
			<form id="frm_login" class="form-grup mb-3 ml-3 mr-3">
				<div class="form-floating mb-3">
					<input type="text" class="form-control" name="usuario" placeholder="Usuario">
					<label class="text-success" for="usuario"><i class="fas fa-user-alt text-success me-2"></i>Usuario</label>
				</div>
				<div class="form-floating mb-3">
					<input type="password" class="form-control" name="password" placeholder="Contraseña">
					<label class="text-success" for="password"><i class="fas fa-lock text-success me-2"></i>Contraseña</label>
				</div>		
				<button type="submit" class="btn btn-success btn-block mb-2" id="btnSesion">Iniciar Sesion</button>
				<a href="<?=Router::redirigir('registro')?>" class="btn btn-success btn-block mb-2">Registrarse</a>
			</form>
		</div>
	</div>
</div>
<script src="<?=CONTROLLER?>login.controller.js"></script>
<?php 
	$title = 'Inventario';
	if (!Sesion::validar_sesion()){
		Redireccion::redirigir("login");
	}
?>
<?php require_once 'view/main/navbar.view.php';?>
 <div class="container mt-4 mb-4">
	<div class="row justify-content-center">
		<div class="col mt-4 text-center">
			<div class="row justify-content-center" id="contenido">
				<div class="col-12">
					<div class="card p-3 rounded-3 mb-4 bg-nopal">
						<h1 class="fw-bold text-success">Inventario</h1>
						<hr class="text-success">
						<div class="row justify-content-end">
							<input id="rol" type="text" hidden value="<?=Sesion::obtener_sesion()['rol'];?>">
							<div class="col-md-3">
								<?php if (Sesion::obtener_sesion()['rol'] == "encargado"):?>
								<button onclick="quitar_fondo()" type="button" class="btn btn-success mb-3" data-bs-toggle="modal" data-bs-target="#agregarModal">
									<i class="fa-solid fa-plus me-2"></i>Agregar Producto
								</button>
								<?php endif?>
							</div>
						</div>
						<table class="table table-hover p-3 rounded-3">
							<thead>
								<tr>
									<th scope="col">ID</th>
									<th scope="col">Tamaño</th>
									<th scope="col">Precio</th>
									<th scope="col">Cajas</th>
									<th scope="col">Unidades (x caja)</th>
									<th scope="col">Unidades Totales</th>
									<th scope="col">Precio Total</th>
									<th scope="col">Accion</th>
								</tr>
							</thead>
							<tbody id="contenido_tabla">
					
							</tbody>
						</table>
						<div class="modal fade" id="editarModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
							<div class="modal-dialog modal-dialog-centered">
								<div class="modal-dialog">
									<div class="modal-content">
										<div class="modal-header">
											<h5 class="modal-title">Actualizar Producto</h5>
											<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
										</div>
										<div class="modal-body">
											<div class="input-group mb-3">
												<span class="input-group-text" id="inputGroup-sizing-default">ID de Producto</span>
												<input id="id_act_producto" type="text" class="form-control" aria-label="Sizing example input" aria-describedby="inputGroup-sizing-default">
											</div>
											<div class="input-group mb-3">
												<span class="input-group-text" id="inputGroup-sizing-default">Tamaño</span>
												<input id="act_tamao" type="text" class="form-control" aria-label="Sizing example input" aria-describedby="inputGroup-sizing-default">
											</div>
											<div class="input-group mb-3">
												<span class="input-group-text" id="inputGroup-sizing-default">Precio</span>
												<input id="act_precio" type="text" class="form-control" aria-label="Sizing example input" aria-describedby="inputGroup-sizing-default">
											</div>
											<div class="input-group mb-3">
												<span class="input-group-text" id="inputGroup-sizing-default">cajas</span>
												<input id="act_cajas" type="text" class="form-control" aria-label="Sizing example input" aria-describedby="inputGroup-sizing-default">
											</div>
					
											<div class="input-group mb-3">
												<span class="input-group-text" id="inputGroup-sizing-default">Unidades (x caja)</span>
												<input id="act_unidades" type="text" class="form-control" aria-label="Sizing example input" aria-describedby="inputGroup-sizing-default">
											</div>
										</div>
										<div class="modal-footer">
											<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
											<button id="btn_actualizar" type="button" class="btn btn-primary">Actualizar</button>
										</div>
									</div>
								</div>
							</div>
						</div>
					
						<div class="modal fade" id="agregarModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
							<div class="modal-dialog modal-dialog-centered">
								<div class="modal-dialog">
									<div class="modal-content">
										<div class="modal-header">
											<h5 class="modal-title">Agregar Producto</h5>
											<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
										</div>
										<div class="modal-body">
											<div class="input-group mb-3">
												<span class="input-group-text" id="inputGroup-sizing-default">Tamaño</span>
												<input id="agre_tamano" type="text" class="form-control" aria-label="Sizing example input" aria-describedby="inputGroup-sizing-default">
											</div>
											<div class="input-group mb-4">
												<span class="input-group-text" id="inputGroup-sizing-default">Precio (x Caja)</span>
												<input id="agre_precio" type="text" class="form-control" aria-label="Sizing example input" aria-describedby="inputGroup-sizing-default">
											</div>
											<div class="input-group mb-3">
												<span class="input-group-text" id="inputGroup-sizing-default">Cajas</span>
												<input id="agre_cajas" type="text" class="form-control" aria-label="Sizing example input" aria-describedby="inputGroup-sizing-default">
											</div>
					
											<div class="input-group mb-3">
												<span class="input-group-text" id="inputGroup-sizing-default">Unidades (x caja)</span>
												<input id="agre_unidades" type="text" class="form-control" aria-label="Sizing example input" aria-describedby="inputGroup-sizing-default">
											</div>
										</div>
										<div class="modal-footer">
											<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
											<button id="agregar" type="button" class="btn btn-primary" onclick="agregar_datos()">Agregar</button>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<script src="<?=CONTROLLER?>inventario.controller.js"></script>
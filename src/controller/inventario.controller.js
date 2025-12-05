function validar_campos(arreglo) {
    for (let i = 0; i < arreglo.length; i++) {
        if ($("#" + arreglo[i]).val() == "") {
            msj_error(`El campo ${$("[for=" + arreglo[i] + "]").text()} no puede ir vacio!!!`);
            return false;
        }
    }
    return true;
}


const solicitar_datos = () => {
    $.ajax({
        url: "./model/consulta.php",
        success: function (respuesta) {
            let respuesta_json = JSON.parse(respuesta);
            let contenido = ``;
            if (respuesta_json[0] == '1') {
                for (let i = 0; i < respuesta_json[1].length; i++) {
                    if($("#rol").val() == "encargado"){
                        contenido += `
                            <tr>
                                <th>${respuesta_json[1][i].id_nopaltamex}</th>
                                <td>${respuesta_json[1][i].Tamaño}</td>
                                <td>${respuesta_json[1][i].Precio}</td>
                                <td>${respuesta_json[1][i].Cajas}</td>
                                <td>${respuesta_json[1][i].UnidadesxCaja}</td>
                                <td>${respuesta_json[1][i].UnidadesTotales}</td>
                                <td>${respuesta_json[1][i].PrecioTotal}</td>
                                <td>
                                <button type="button" class="btn btn-warning" onclick="precargar(${respuesta_json[1][i].id_nopaltamex})">
                                Editar
                                </button>
                                <button type="button" class="btn btn-danger" onclick="eliminar(${respuesta_json[1][i].id_nopaltamex})">Eliminar</button>
                                </td>
                            </tr>`;
                        }else{
                            contenido += `
                                <tr>
                                    <th>${respuesta_json[1][i].id_nopaltamex}</th>
                                    <td>${respuesta_json[1][i].Tamaño}</td>
                                    <td>${respuesta_json[1][i].Precio}</td>
                                    <td>${respuesta_json[1][i].Cajas}</td>
                                    <td>${respuesta_json[1][i].UnidadesxCaja}</td>
                                    <td>${respuesta_json[1][i].UnidadesTotales}</td>
                                    <td>${respuesta_json[1][i].PrecioTotal}</td>
                                    <td>
                                    </td>
                                </tr>`;                            
                    }
                }
                $("#contenido_tabla").html(contenido);
            } else {
                contenido = respuesta_json[1];
            }
        }
    });
}

const quitar_fondo = () =>{
    $(".modal-backdrop").css("z-index","1")
}

function eliminar(id) {
    swal({
        title: "Atencion!",
        text: "Seguro que quieres eliminar este producto?",
        icon: "warning",
        buttons: true,
        dangerMode: true,
    }).then((willDelete) => {
        if (willDelete) {
            $.ajax({
                type: "GET",
                url: "./model/eliminar_producto.php?id=" + id,
                success: function (respuesta) {
                    let respuesta_json = JSON.parse(respuesta);
                    if (respuesta_json[0] == '1') {
                        solicitar_datos();
                        msj_exito(respuesta_json[1]);
                    } else {
                        msj_error(respuesta_json[1]);
                    }
                }
            });
        }
    });
}

function precargar(id) {
    $.ajax({
        type: "GET",
        url: "./model/precarga_producto.php?id=" + id,
        success: function (respuesta) {
            let respuesta_json = JSON.parse(respuesta);
            if (respuesta_json[0] == '1') {
                $("#id_act_producto").val(respuesta_json[1].id_nopaltamex);
                $("#act_tamano").val(respuesta_json[1].Tamano);
                $("#act_precio").val(respuesta_json[1].Precio);
                $("#act_cajas").val(respuesta_json[1].Cajas);
                $("#act_unidades").val(respuesta_json[1].UnidadesxCaja);
                $("#editarModal").modal('show');
                quitar_fondo();
            } else {
                msj_error(respuesta_json[1]);
            }
        }
    });
}

function actualizar() {
    if (validar_campos([])) {
        let datos;
        let UnidadesTotales = parseInt($("#act_cajas").val()) * parseInt($("#act_unidades").val());
        let PrecioTotal = parseInt($("#act_cajas").val()) * parseFloat($("#act_precio").val());
        datos = [
            $("#id_act_producto").val(),
            $("#act_tamao").val(),
            parseFloat($("#act_precio").val()),
            parseInt($("#act_cajas").val()),
            parseInt($("#act_unidades").val()),
            UnidadesTotales,
            PrecioTotal,
        ];

        $.ajax({
            type: "POST",
            url: "./model/actualizar_producto.php",
            data: { "datos": datos },
            success: function (respuesta) {
                let respuesta_json = JSON.parse(respuesta);
                if (respuesta_json[0] == 1) {
                    solicitar_datos();
                    $("#editarModal").modal('hide');
                }
                msj_exito(respuesta_json[1]);
            }
        });
    }
}

function agregar_datos() {
    let contenido;
    let UnidadesTotales = parseInt($("#agre_cajas").val()) * parseInt($("#agre_unidades").val());
    let PrecioTotal = parseInt($("#agre_cajas").val()) * parseFloat($("#agre_precio").val());
    contenido = [
        $("#agre_tamano").val(),
        parseFloat($("#agre_precio").val()),
        parseInt($("#agre_cajas").val()),
        parseInt($("#agre_unidades").val()),
        UnidadesTotales,
        PrecioTotal
    ];
    let producto = JSON.stringify(contenido);
    $.ajax({
        type: "POST",
        url: "./model/agregar_producto.php",
        data: { "producto": producto },
        success: function (respuesta) {
            let respuesta_json = JSON.parse(respuesta);
            $("#agregarModal").modal('hide');
            document.getElementById('agre_tamano').value = '';
            document.getElementById('agre_precio').value = '';
            document.getElementById('agre_cajas').value = '';
            document.getElementById('agre_unidades').value = '';
            solicitar_datos();
            msj_exito(respuesta_json[1]);
        }
    });
}

$('#btn_actualizar').on('click', function (event) {
    actualizar();
});

solicitar_datos();
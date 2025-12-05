"use strict";

function validar_campos(arreglo) {
  for (var i = 0; i < arreglo.length; i++) {
    if ($("#" + arreglo[i]).val() == "") {
      msj_error("El campo ".concat($("[for=" + arreglo[i] + "]").text(), " no puede ir vacio!!!"));
      return false;
    }
  }

  return true;
}

var solicitar_datos = function solicitar_datos() {
  $.ajax({
    url: "./model/consulta.php",
    success: function success(respuesta) {
      var respuesta_json = JSON.parse(respuesta);
      var contenido = "";

      if (respuesta_json[0] == '1') {
        for (var i = 0; i < respuesta_json[1].length; i++) {
          if ($("#rol").val() == "encargado") {
            contenido += "\n                            <tr>\n                                <th>".concat(respuesta_json[1][i].id_nopaltamex, "</th>\n                                <td>").concat(respuesta_json[1][i].Tamaño, "</td>\n                                <td>").concat(respuesta_json[1][i].Precio, "</td>\n                                <td>").concat(respuesta_json[1][i].Cajas, "</td>\n                                <td>").concat(respuesta_json[1][i].UnidadesxCaja, "</td>\n                                <td>").concat(respuesta_json[1][i].UnidadesTotales, "</td>\n                                <td>").concat(respuesta_json[1][i].PrecioTotal, "</td>\n                                <td>\n                                <button type=\"button\" class=\"btn btn-warning\" onclick=\"precargar(").concat(respuesta_json[1][i].id_nopaltamex, ")\">\n                                Editar\n                                </button>\n                                <button type=\"button\" class=\"btn btn-danger\" onclick=\"eliminar(").concat(respuesta_json[1][i].id_nopaltamex, ")\">Eliminar</button>\n                                </td>\n                            </tr>");
          } else {
            contenido += "\n                                <tr>\n                                    <th>".concat(respuesta_json[1][i].id_nopaltamex, "</th>\n                                    <td>").concat(respuesta_json[1][i].Tamaño, "</td>\n                                    <td>").concat(respuesta_json[1][i].Precio, "</td>\n                                    <td>").concat(respuesta_json[1][i].Cajas, "</td>\n                                    <td>").concat(respuesta_json[1][i].UnidadesxCaja, "</td>\n                                    <td>").concat(respuesta_json[1][i].UnidadesTotales, "</td>\n                                    <td>").concat(respuesta_json[1][i].PrecioTotal, "</td>\n                                    <td>\n                                    </td>\n                                </tr>");
          }
        }

        $("#contenido_tabla").html(contenido);
      } else {
        contenido = respuesta_json[1];
      }
    }
  });
};

var quitar_fondo = function quitar_fondo() {
  $(".modal-backdrop").css("z-index", "1");
};

function eliminar(id) {
  swal({
    title: "Atencion!",
    text: "Seguro que quieres eliminar este producto?",
    icon: "warning",
    buttons: true,
    dangerMode: true
  }).then(function (willDelete) {
    if (willDelete) {
      $.ajax({
        type: "GET",
        url: "./model/eliminar_producto.php?id=" + id,
        success: function success(respuesta) {
          var respuesta_json = JSON.parse(respuesta);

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
    success: function success(respuesta) {
      var respuesta_json = JSON.parse(respuesta);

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
    var datos;
    var UnidadesTotales = parseInt($("#act_cajas").val()) * parseInt($("#act_unidades").val());
    var PrecioTotal = parseInt($("#act_cajas").val()) * parseFloat($("#act_precio").val());
    datos = [$("#id_act_producto").val(), $("#act_tamao").val(), parseFloat($("#act_precio").val()), parseInt($("#act_cajas").val()), parseInt($("#act_unidades").val()), UnidadesTotales, PrecioTotal];
    $.ajax({
      type: "POST",
      url: "./model/actualizar_producto.php",
      data: {
        "datos": datos
      },
      success: function success(respuesta) {
        var respuesta_json = JSON.parse(respuesta);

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
  var contenido;
  var UnidadesTotales = parseInt($("#agre_cajas").val()) * parseInt($("#agre_unidades").val());
  var PrecioTotal = parseInt($("#agre_cajas").val()) * parseFloat($("#agre_precio").val());
  contenido = [$("#agre_tamano").val(), parseFloat($("#agre_precio").val()), parseInt($("#agre_cajas").val()), parseInt($("#agre_unidades").val()), UnidadesTotales, PrecioTotal];
  var producto = JSON.stringify(contenido);
  $.ajax({
    type: "POST",
    url: "./model/agregar_producto.php",
    data: {
      "producto": producto
    },
    success: function success(respuesta) {
      var respuesta_json = JSON.parse(respuesta);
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
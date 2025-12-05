$(document).ready(function () {

    const input = ["nombre", "apellido", "usuario", "email", "password"];

    function enviar_datos(datos_usuario) {
        let datos = JSON.stringify(datos_usuario);
        $.ajax({
            type: "POST",
            url: "./model/registro_usuario.php",
            data: { "datos": datos },
            success: function (respuesta) {
                let respuesta_json = JSON.parse(respuesta);
                if (respuesta_json.status === "success") {
                    swal({
						icon: `success`,
						title: respuesta_json.message,
						html: true,
						text: `\n\n Estas siendo redirigido automaticamente...`,
						closeOnClickOutside: false,
						closeOnEsc: false,
						value: true,
						buttons: false,
						timer: 1500
					}).then((value) => {
                        window.location.href = respuesta_json.redirect;
					});		
                } else {
                    msj_error(respuesta_json.message);
                }
                document.getElementById('nombre').value = '';
                document.getElementById('apellido').value = '';
                document.getElementById('usuario').value = '';
                document.getElementById('email').value = '';
                document.getElementById('password').value = '';
            }
        });
    }

    function mostrar_datos() {
        let datos = [];

        for (let i = 0; i < input.length; i++) {
            const valor = $("#" + input[i]).val();
            if ((input[i] === "nombre" || input[i] === "apellido") && !/^[a-zA-Z\s]+$/.test(valor)) {
                alert("El campo " + $("[for=" + input[i] + "]").text() + " solo debe contener letras");
                $("#" + input[i]).focus();
                return;
            } else if (valor !== undefined && valor !== "") {
                datos[i] = valor;
            } else {
                msj_error("El campo " + $("[for=" + input[i] + "]").text() + " es obligatorio");
                $("#" + input[i]).focus();
                return;
            }
        }
        enviar_datos(datos);
    }

    function validar_vacios() {
        for (let i = 0; i < input.length; i++) {
            const valor = $("#" + input[i]).val();

            if ((input[i] === "nombre" || input[i] === "apellido") && !/^[a-zA-Z\s]+$/.test(valor)) {
                msj_error("El campo " + $("[for=" + input[i] + "]").text() + " solo debe contener letras");
                $("#" + input[i]).focus();
                return false;
            } else if (input[i] === "email" && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(valor)) {
                msj_error("email no valido.");
                $("#" + input[i]).focus();
                return false;
            } else if (valor === "") {
                msj_error("El campo " + $("[for=" + input[i] + "]").text() + " es obligatorio");
                $("#" + input[i]).focus();
                return false;
            }
        }
        return true;
    }

    $('#frm_login').on('submit', (e) => {
        e.preventDefault();
        if (validar_vacios()) {
            mostrar_datos();
        }
    });

    $('#password').on('keypress', function (e) {
        if (e.which === 13) {
            if (validar_vacios()) {
                mostrar_datos();
            }
        }
    });

});

<?php 
    require_once 'conector.model.php';
    require_once 'sesion.model.php';
    
    Conector::abrir_conexion();
    call_user_func('Login::'.$_POST['funcion'],Conector::obtener_conexion());    
    class Login {  
        static function iniciar_sesion($conexion){            
            $resultado = self::verificacion_acceso($conexion);            
            if ($resultado && password_verify($_POST['password'], $resultado['Password'])) {                
                Sesion::crear_sesion($resultado);
                echo json_encode(["1","Credenciales de acceso validas!","home"]);
            }else {
                echo json_encode(["0","Correo electronico o constraseña no validos"]);	
            } 
            Conector::cerrar_conexion();
        }

        static function verificacion_acceso($conexion){            
            $consulta = $conexion->prepare("SELECT * FROM t_usuarios WHERE usuario=:usuario");
            $consulta -> bindParam(':usuario', $_POST['usuario']);
            $consulta -> execute();      
            return $consulta -> fetch(PDO::FETCH_ASSOC);
        }

        static function cerrar_sesion($conexion){            
            Sesion::destruir_sesion();  
            Conector::cerrar_conexion();     
            echo json_encode(["1","Cerrando sesion...","login"]);
        }
    }
?>
<?php 
    session_start();

    class Sesion{

        static function crear_sesion($datos_sesion){
            $_SESSION['user'] = $datos_sesion;  
        }

        static function destruir_sesion(){
            session_unset();
            session_destroy();
        }
        
        static function validar_sesion(){
            return isset($_SESSION['user']['Usuario']) ? true : false;
        }
        
        static function obtener_sesion(){
            return isset($_SESSION['user']['Usuario']) ? $_SESSION['user'] : [];
        }

    }


?>
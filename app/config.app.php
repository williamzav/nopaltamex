<?php
    define('TITULO_PAGINA', "NOPALTAMEX");
    define('SERVIDOR', "http://localhost/nopaltamex/");
    define('DEP_CSS', SERVIDOR . "public/css/");
    define('DEP_SCRIPT', SERVIDOR . "public/js/");
    define('DEP_IMG', SERVIDOR . "public/img/");
    define('CONTROLLER', SERVIDOR . "controller/");
    define('LIB_JC', SERVIDOR . "app/lib/JC/");
    
    define('AUDIO', SERVIDOR . "public/files/audio/");
    define('DOC', SERVIDOR . "public/files/doc/");
    define('PDF', SERVIDOR . "public/files/pdf/");
    define('VIDEO', SERVIDOR . "public/files/video/");
    define('EXCEL', SERVIDOR . "public/files/xlsx/");
    
    define("direccion", array(
        'home' => 'view/home.view',
        'login' => 'view/login/login.view',
        'registro' => 'view/login/registro.view',
        'inventario' => 'view/inventario.view',
        'error' => 'view/error/error404.view',
    ));
?>

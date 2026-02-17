<?php
ob_start();
define('BASE_URL', 'http://localhost/Proyectoseguridad/');


## controladores ##
require_once 'controllers/controlador.php';
require_once 'controllers/usuarioController.php';
require_once 'controllers/ambienteController.php';


## models##
require_once 'models/modelo.php';
require_once 'models/conexion.php';
require_once 'models/usuariomodelo.php';
require_once 'models/ambientemodelo.php';

$controlador = new Controlador();
$controlador->cargarTemplate();

ob_end_flush();
?>
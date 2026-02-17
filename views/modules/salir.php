<?php
session_start();
if (!$_SESSION['validarUsuario']) {
    header('location:'. BASE_URL  .'inicio');
}

?>
<h1>Salir</h1>
<p>el usuario <?php echo $_SESSION['nombreUsuario']?></p>
<p>ha finalizado  la sesion</p>
<?php
session_destroy();
?>
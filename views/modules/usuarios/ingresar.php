<?php
$usuarioControlador = new usuarioController();
$usuarioControlador->ingresarUsuarioControlador();



?>
<div class="container">
    <form method="post" >
        <fieldset>
            <legend>inicio de sesion</legend>
            <div class="row" onsubmit="return validarUsuarioControlador;">
                <div class="mb-3">
                    <label for="nombre" class="from-label"> nombre del usuario</label>
                    <input type="text" id="nombre" name="nombre" class="form-control" placeholder="nombre del usuario">
                </div>
            </div>
            <div class="row">
                <div class="mb-3">
                    <label for="clave" class="from-label"> contraseña</label>
                    <input type="clave" id="clave" name="clave" class="form-control" placeholder="contraseña">
                </div>
            </div>

            <button type="submit" name="registrar" id="registar" class="btn btn-primary">ingresar</button>
        </fieldset>
    </form>

    <?php
    if (isset($_GET['action'])) {
        if (isset($_GET['op'])) {
            if ($_GET['op'] == 'err_usuario') {
                $msg = 'error, usuario o contraseña errada!';
            } elseif ($_GET['op'] == 'intentos') {
                $msg = 'error, supero el numero de intentos, contacte al administrador!';
            } else {
                $msg = 'error, usuario no existe!';
            }
    ?>
            <div class="alert alert-danger mt-3" role="alert">
                <p><?php echo $msg; ?> </p>
            </div>
    <?php
        }
    }
    ?>
</div>
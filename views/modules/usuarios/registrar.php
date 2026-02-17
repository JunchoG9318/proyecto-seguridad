<?php
session_start();
if (!$_SESSION['validarUsuario']) {
    header('location:' . BASE_URL . 'inicio');
}
$usuarioControlador = new Usuariocontroller();
$usuarioControlador->registrarUsuarioControlador();
$usuarioControlador->validarUsuarioEmailControlador();
?>

<div class="container">
    <div class="row">
        Bienvenido usuario: <?php echo $_SESSION['nombreUsuario'] ?>
    </div>
    <form method="post" onsubmit="return validarRegistroUsuario();" class="mt-3">
        <fieldset>
            <legend>Formulario para registrar Usuarios</legend>
            <div class="row">
                <div class="col">
                    <div class="mb-3">
                        <label for="nombreregistro" class="form-label">Nombre de usuario</label>
                        <input type="text" id="nombreregistro" name="nombreregistro" class="form-control" placeholder="nombre" pattern="[A-Za-z]{1,12}" title="por favor digite solo 12 letras" maxlength="12" required>
                        <div id="error-nombre" style="color:red; font-size:10px;"></div>
                    </div>
                </div>
                <div class="col">
                    <div class="mb-3">
                        <label for="emailregistro" class="form-label">Email</label>
                        <input type="text" name="emailregistro" id="emailregistro" pattern="[a-z0-9._%+\-]+@[a-z0-9.\-]+\.[a-z]{2,}$" class="form-control" placeholder="correo electronico" required>
                        <div id="error-email" style="color:red; font-size:10px;"></div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col">
                    <div class="mb-3">
                        <label for="claveregistro" class="form-label">Contraseña de usuario</label>
                        <input type="password" id="claveregistro" name="claveregistro" class="form-control" placeholder="contraseña usuario" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{6,}" title="Debe contener al menos un número y una letra mayúscula y minúscula, y al menos 6 o más caracteres" required>
                        <div id="error-clave" style="color:red; font-size:10px;"></div>
                    </div>
                </div>
            </div>
            <div class="row justify-content-center">
                <div class="col-auto">
                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" name="terminos" id="terminos" required>
                        <label class="form-check-label" for="terminos">
                            Acepto los <a href="terminos" target="blank">terminos y condiciones</a></label>
                        <div id="error-terminos" style="color:red; font: size 10px;"></div>
                    </div>
                </div>
            </div>
            <button type="submit" name="registrar" id="registrar" class="btn btn-primary">Registrar</button>
        </fieldset>
    </form>

    <?php
    if (isset($_GET['action'])) {
        if (isset($_GET['op']) && $_GET['op'] == 'fall') {
            $msg = '¡ERROR!faltan datos en el formulario!';
            $clase = 'alert-danger';
        } elseif (isset($_GET['op']) && $_GET['op'] == 'fprg') {
            $msg = '¡ERROR!Error en el formato de los datos, por favor verifique';
            $clase = 'alert-danger';
        }
    ?>
        <div class="alert <?php echo $clase ?> mt-2" role="alert">
            <?php echo (isset($msg)) ? $msg : ''; ?>
        </div>
    <?php
    }
    ?>
</div>
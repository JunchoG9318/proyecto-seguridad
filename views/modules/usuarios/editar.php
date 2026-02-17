<?php
session_start();
if (!$_SESSION['validarUsuario']) {
    header('location:'.BASE_URL .'inicio');
}
$usuarioControlador = new Usuariocontroller();
$usuarioControlador->actualizarUsuarioControlador();
$usuario=$usuarioControlador->listarUsuarioIdControlador();

?>

<div class="container">
    <div class="row">
        Bienvenido usuario: <?php echo $_SESSION['nombreUsuario'] ?>
    </div>
    <form method="post">
        <fieldset>
            <legend>actualizar Usuarios</legend>
            <div class="row">
                <div class="col">
                    <div class="mb-3">
                        <label for="editarnombre" class="form-label"> Editar Nombre de usuario</label>
                        <input type="text" id="editarnombre" name="editarnombre" 
                        class="form-control" placeholder="nombre" value="<?php echo $usuario['nombre'];?>" placeholder="nombre" pattern="[A-Za-z]{1,12}" title="por favor digite solo 12 letras" maxlength="12"  required>
                        <input type="hidden" name="id" id="id" value="<?php echo $usuario['id'];?>">
                        <div id="error-nombre" style="color:red; font-size:10px;"></div>
                    </div>
                </div>
                <div class="col">
                    <div class="mb-3">
                        <label for="editaremail" class="form-label">Editar Email</label>
                        <input type="email" name="editaremail" id="editaremail" 
                        class="form-control" placeholder="correo electronico" value="<?php echo $usuario['email'];?>" pattern="[a-z0-9._%+\-]+@[a-z0-9.\-]+\.[a-z]{2,}$" require>
                        <div id="error-email" style="color:red; font-size:10px;"></div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col">
                    <div class="mb-3">
                        <label for="editarclave" class="form-label"> Editar Contraseña de usuario</label>
                        <input type="clave" id="editarclave" name="editarclave" class="form-control" placeholder="contraseña usuario" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{6,}" title="Debe contener al menos un número y una letra mayúscula y minúscula, y al menos 6 o más caracteres" required>
                        <div id="error-clave" style="color:red; font-size:10px;"></div>
                    </div>
                </div>
            </div>
            <button type="submit" name="actualizar" id="actualizar" class="btn btn-primary">actualizar</button>
        </fieldset>
    </form>

<?php
if (isset($_GET['action'])){
    if($_GET['op']=='ok-up'){
        $msg='usuario registrado correctamente!';
        $clase='alert-success';
    }
    elseif
        ($_GET['op']=='err-up'){
        $msg='error al registrar';
        $clase='alert warning';
        }
?>
    <div class="alert <?php echo $clase?> mt-2" role="alert">
<!-- condiconal canonica -->
    <?php echo (isset($msg))? $msg:'';?> 
    </div>
<?php
}
?>

<?php
session_start();
if (!$_SESSION['validarUsuario']) {
    header('location:'. BASE_URL .'inicio');
}
$usuarioContolador = new usuarioController();
// validar eliminar usuario
if(isset($_GET['op']) && is_numeric($_GET['op'])){
    $usuarioContolador->eliminarUsuarioControlador();
}
// fin validar eliminar usuario
// listar usuarios
$datos = $usuarioContolador->listarUsuariosControlador();
// sweetAlert
if (isset($_GET['op']) && $_GET['op']=='success') {
?>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        Swal.fire({
            icon: "<?php echo (isset($_GET['op']) && $_GET['op'] == 'success') ? 'success' : 'error'; ?>",
            title: "<?php echo (isset($_GET['op']) && $_GET['op'] == 'success') ? 'Usuario eliminado' : 'Error'; ?>",
            text: "<?php echo (isset($_GET['op']) && $_GET['op'] == 'success') ? '¡Usuario eliminado correctamente!' : 'Error al eliminar un usuario'; ?>",
            confirmButtonText: 'Aceptar'
        });
    });
</script>
<?php
}
?>
<div class="container mt-3">
    <div class="row">
        <?php
        // respuestas para registrar y actualizar usuarios
        if (isset($_GET['op'])) {
            if ($_GET['op'] == 'ok') {
                $msg = 'usuario registrado correctamente!';
                $estado = 'success';
            } else {
                $msg = 'ERROR, surgio un problema!';
                $estado = 'danger';
            }
        } elseif (isset($_GET['op'])) {
            if ($_GET['op'] == 'ok') {
                $msg = '!usuario actualizado correctamente!';
                $estado = 'success';
            } else {
                $msg = 'error, surgio un problema!';
                $estado = 'danger';
            }
        }
        if (isset($msg)) {
        ?>
            <div class="alert alert-<?php $estado ?> mt-3" role="alert">
                <p><?php echo $msg; ?> </p>
            </div>
        <?php
        }
        ?>

    </div>
    <div class="row">
        <div class="col">
            <h1>LISTADO DE USUARIOS</h1>
        </div>
        <div class="col"> Usuario: <?php echo $_SESSION['nombreUsuario'] ?></div>
    </div>
    <table class="table table-striped">
        <thead>
            <tr>
                <th scope="col">Nombre Usuario</th>
                <th scope="col">Correo Electronico</th>
                <th scope="col">Opciones</th>
            </tr>
        </thead>
        <tbody>
            <?php
            foreach ($datos as $usuarios) {
            ?>
                <tr>
                    <th scope="row"><?php echo $usuarios['nombre'] ?></th>
                    <td><?php echo $usuarios['email'] ?></td>
                    <td><a href="<?php echo BASE_URL?>usuarios/editar/<?php echo $usuarios['id']; ?>"><i class="bi bi-pencil-square">editar</i></a> |

                        <a href="#"onclick="eliminarUsuario(<?php echo $usuarios['id'] ?>)"i class="bi bi-trash-fill">eliminar</a>
                    </td>
                </tr>
            <?php
            }
            ?>
        </tbody>
    </table>
</div>
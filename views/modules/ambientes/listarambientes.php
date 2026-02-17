<?php
session_start();
if (!$_SESSION['validarUsuario']) {
    header('location:' . BASE_URL . 'inicio');
}
$ambienteControlador = new ambienteController();
$ambienteControlador->eliminarAmbienteControlador();
$datos = $ambienteControlador->listarAmbientesControlador();
if (isset($_GET['op']) && $_GET['op']=='success') {
?>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                icon: "<?php echo (isset($_GET['op']) == 'success') ? 'success' : 'error'; ?>",
                title: "<?php echo (isset($_GET['op']) == 'success') ? 'ambiente eliminado' : 'Error'; ?>",
                text: "<?php echo (isset($_GET['op']) == 'success') ? '¡ambiente eliminado correctamente!' : 'Error al eliminar un ambiente'; ?>",

                confirmButtonText: 'Aceptar'
            });
        });
    </script>
<?php
}
?>
<h1>Listado de Ambientes</h1>
<div class="container mt-3">

    <?php
    if (isset($_GET['op'])) {
        if ($_GET['op'] == 'ok-ins') {
            $msg = '¡Ambiente registrado correctamente!';
            $estado = 'success';
        } elseif ($_GET['op'] == 'err-ins') {
            $msg = 'Error al registrar el ambiente.';
            $estado = 'danger';
        } elseif ($_GET['op'] == 'upd') {
            $msg = '¡Ambiente actualizado correctamente!';
            $estado = 'success';
        } elseif ($_GET['op']== 'errup'){
            $msg= 'no se ha actualizado el ambiente';
            $estado='danger';
        }
    }

    if (isset($msg)) {
    ?>
        <div class="alert alert-<?php echo $estado; ?> mt-3" role="alert">
            <?php echo $msg; ?>
        </div>
    <?php
    }
    ?>
</div>

<div class="row">
    <div class="col">
        <h1>LISTADO DE AMBIENTES</h1>
    </div>
    <div class="col"> Usuario: <?php echo $_SESSION['nombreUsuario'] ?></div>
</div>
<table class="table table-striped">
    <thead>
        <tr>
            <th scope="col">nombre</th>
            <th scope="col">capacidad</th>
            <th scope="col">tipo</th>
            <th scope="col">Responsable</th>
            <th scope="col">Observaciones</th>
        </tr>
    </thead>
    <tbody>
        <?php
        foreach ($datos as $ambiente) {
        ?>
            <tr>
                <td><?php echo $ambiente['nombre'] ?></td>
                <td><?php echo $ambiente['capacidad'] ?></td>
                <td><?php echo $ambiente['tipo'] ?></td>
                <td><?php echo $ambiente['responsable'] ?></td>
                <td><?php echo $ambiente['observaciones'] ?></td>
                <td>
                    <a href="<?php echo BASE_URL ?>ambientes/editarambiente/<?php echo $ambiente['id']; ?>">
                        <i class="bi bi-pencil-square"></i> Editar
                    </a> |
                    <a href="<?php echo BASE_URL ?>ambientes/listarambientes/" onclick="eliminarAmbiente(<?php echo $ambiente['id']; ?>); return false;">
                        <i class="bi bi-trash-fill"></i> Eliminar
                    </a>
                </td>
            </tr>
        <?php
        }
        ?>
    </tbody>
</table>
</div>
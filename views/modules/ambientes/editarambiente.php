<?php
session_start();
if (!$_SESSION['validarUsuario']) {
    header('location:' . BASE_URL . 'inicio');
}
$ambienteControlador = new ambienteController();
$ambienteControlador->editarAmbienteControlador();
$ambientes = $ambienteControlador->listarAmbientesControlador();

$ambiente = [];
if (isset($_GET['op'])) {
    $id = $_GET['op'];
    foreach ($ambientes as $amb) {
        if ($amb['id'] == $id) {
            $ambiente = $amb;
            break;
        }
    }
}
if (empty($ambiente)) {
    echo "<div class='alert alert-danger'>Ambiente no encontrado.</div>";
    exit();
}
?>
<div class="container">
    <div class="row">
        Bienvenido usuario: <?php echo $_SESSION['nombreUsuario'] ?>
    </div>
    <form method="post">
        <fieldset>
            <legend>Actualizar Ambiente</legend>
            <div class="row">
                <div class="col">
                    <div class="mb-3">
                        <label for="editarnombre" class="form-label">Nombre del Ambiente</label>
                        <input type="text" id="editarnombre" name="editarnombre"
                            class="form-control" value="<?php echo htmlspecialchars($ambiente['nombre']); ?>">
                        <input type="hidden" name="id" value="<?php echo $ambiente['id']; ?>">
                    </div>
                </div>
                <div class="col">
                    <div class="mb-3">
                        <label for="editarcapacidad" class="form-label">Capacidad</label>
                        <input type="number" id="editarcapacidad" name="editarcapacidad"
                            class="form-control" value="<?php echo htmlspecialchars($ambiente['capacidad']); ?>">
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col">
                    <div class="mb-3">
                        <label for="editartipo" class="form-label">Tipo de Ambiente</label>
                        <select id="editartipo" name="editartipo" class="form-select">
                            <option value="Aula" <?php if ($ambiente['tipo'] == "Aula") echo "selected"; ?>>Aula</option>
                            <option value="Laboratorio" <?php if ($ambiente['tipo'] == "Laboratorio") echo "selected"; ?>>Laboratorio</option>
                            <option value="Sala de reuniones" <?php if ($ambiente['tipo'] == "Sala de reuniones") echo "selected"; ?>>Sala de reuniones</option>
                            <option value="Otro" <?php if ($ambiente['tipo'] == "Otro") echo "selected"; ?>>Otro</option>
                        </select>
                    </div>
                </div>
                <div class="col">
                    <div class="mb-3">
                        <label for="editarresponsable" class="form-label">Responsable</label>
                        <input type="text" id="editarresponsable" name="editarresponsable"
                            class="form-control" value="<?php echo htmlspecialchars($ambiente['responsable']); ?>">
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col">
                    <div class="mb-3">
                        <label for="editarobservaciones" class="form-label">Observaciones</label>
                        <textarea id="editarobservaciones" name="editarobservaciones" class="form-control"><?php echo htmlspecialchars($ambiente['observaciones']); ?></textarea>
                    </div>
                </div>
            </div>

            <button type="submit" name="actualizar" id="actualizar" class="btn btn-primary">Actualizar</button>
        </fieldset>
    </form>

    <?php
    if (isset($_GET['action'])) {
        if ($_GET['op'] == 'ok') {
            $msg = '¡Ambiente actualizado correctamente!';
            $clase = 'alert-success';
        } elseif ($_GET['op'] == 'err') {
            $msg = 'Error al actualizar el ambiente';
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
<?php
session_start();
if (!$_SESSION['validarUsuario']) {
    header('location:'. BASE_URL .'inicio');
}
$ambienteControlador = new ambienteController();
$ambienteControlador->registrarAmbienteControlador();
?>
<div class="container mt-5">
    <h2 class="mb-4">Registro de Ambientes</h2>
    <form action="" method="POST" class="card p-4 shadow-sm"   require>

        <!-- Nombre -->
        <div class="mb-3">
            <label for="nombre" class="form-label">Nombre del Ambiente</label>
            <input type="text" name="nombre" id="nombre" class="form-control" pattern="[A-Za-zÁÉÍÓÚáéíóúÑñ\s]{2,50}" maxlength="50" title="Solo letras, espacios y tildes. Máximo 50 caracteres." required>
        </div>

        <!-- Capacidad -->
        <div class="mb-3">
            <label for="capacidad" class="form-label">Capacidad</label>
            <input type="number" name="capacidad" id="capacidad" class="form-control" required>
        </div>

        <!-- Tipo -->
        <div class="mb-3">
            <label for="tipo" class="form-label">Tipo de Ambiente</label>
            <select name="tipo" id="tipo" class="form-select" required>
                <option value="">Seleccione...</option>
                <option value="Aula">Aula</option>
                <option value="Laboratorio">Laboratorio</option>
                <option value="Sala de reuniones">Sala de reuniones</option>
                <option value="Otro">Otro</option>
            </select>
        </div>

        <!-- Responsable -->
        <div class="mb-3">
            <label for="responsable" class="form-label">Responsable</label>
            <input type="text" name="responsable" id="responsable" class="form-control" pattern="[A-Za-zÁÉÍÓÚáéíóúÑñ\s]{2,50}"  maxlength="50" title="Solo letras, espacios y tildes. Máximo 50 caracteres." required>
        </div>

        <!-- Observaciones -->
        <div class="mb-3">
            <label for="observaciones" class="form-label">Observaciones</label>
            <textarea name="observaciones" id="observaciones" class="form-control" pattern="[A-Za-z0-9ÁÉÍÓÚáéíóúÑñ\s.,;:()\-]{3,200}" maxlength="200" title="Texto válido con letras, números y signos básicos. Máx. 200 caracteres." ></textarea>
        </div>

        <!-- Botón -->
        <button type="submit" class="btn btn-primary">Registrar Ambiente</button>
    </form>
</div>

<?php
if (isset($_GET['op'])) {
    if ($_GET['op'] == 'ok-amb') {
        $msg = '✅ ¡Ambiente registrado correctamente!';
        $clase = 'alert-success';
    } elseif ($_GET['op'] == 'ins-e') {
        $msg = '⚠️ Error al registrar el ambiente.';
        $clase = 'alert-warning';
    } elseif ($_GET['op'] == 'err-val') {
        $msg = '❌ Datos inválidos. Verifique los campos.';
        $clase = 'alert-danger';
    } elseif ($_GET['op'] == 'err-empty') {
        $msg = '❌ Todos los campos son obligatorios.';
        $clase = 'alert-danger';
    }
    ?>
    <div class="alert <?php echo $clase ?> mt-3 text-center fw-bold" role="alert">
        <?php echo $msg; ?>
    </div>
<?php
}
?>
<div class="container text-center mt-5">
  <h1 class="mb-4">PÁGINA DE INICIO</h1>

  <div class="row justify-content-center g-4">
    <!-- Tarjeta 1 -->
    <div class="col-sm-6 col-md-4">
      <div class="card shadow-sm h-100">
        <div class="card-body">
          <h5 class="card-title">Iniciar sesión</h5>
          <p class="card-text">Aquí podrá iniciar sesión para ingresar al sistema.</p>
          <a href="<?php echo BASE_URL; ?>usuarios/ingresar" class="btn btn-primary">Ingresar</a>
        </div>
      </div>
    </div>

    <!-- Tarjeta 2 -->
    <div class="col-sm-6 col-md-4">
      <div class="card shadow-sm h-100">
        <div class="card-body">
          <h5 class="card-title">Registrar ambientes</h5>
          <p class="card-text">Aquí podrá registrar los ambientes y sus elementos.</p>
          <a href="<?php echo BASE_URL; ?>ambientes/registrarambiente" class="btn btn-primary">Registrar</a>
        </div>
      </div>
    </div>
  </div>
</div>
<br>
<nav class="navbar navbar-expand-lg bg-body-tertiary">
    <div class="container-fluid">
        <a class="navbar-brand" href="index.php">PY1</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
            data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
            aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <!-- Inicio -->
                <li class="nav-item">
                    <a class="nav-link active" aria-current="page" href="<?php echo BASE_URL; ?>inicio">Inicio</a>
                </li>
                <!-- Registrar -->
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo BASE_URL; ?>usuarios/registrar">Registrar</a>
                </li>

                <!-- Iniciar sesión -->
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo BASE_URL; ?>usuarios/ingresar">Iniciar sesión</a>
                </li>

                <!-- Usuarios -->
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo BASE_URL; ?>usuarios/usuarios">Listar usuarios</a>
                </li>

                <!--ambientes-->
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo BASE_URL; ?>ambientes/registrarambiente">Registrar Ambientes</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo BASE_URL; ?>ambientes/listarambientes">Listar Ambientes</a>
                </li>

                <!-- Salir -->
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo BASE_URL; ?>salir">Salir</a>
                </li>
            </ul>


            <!-- Buscador -->
            <form class="d-flex" role="search">
                <input class="form-control me-2" type="search" placeholder="Buscar" aria-label="Buscar">
                <button class="btn btn-outline-success" type="submit">Buscar</button>
            </form>
        </div>
    </div>
</nav>
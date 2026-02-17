<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?php echo BASE_URL ?>views/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?php echo BASE_URL ?>views/css/bootstrap-icons.min.css">
    <script src="<?php echo BASE_URL ?>views/js/sweetalert2.js"></script>
    <title>Proyecto curso PHP</title>
</head>

<body>
    <header>
        <?php
        include("views/modules/navegacion.php");
        ?>
    </header>

    <section>
        <?php
        $controlador = new Controlador();
        $controlador->enlacesPaginasControlador();

        ?>

    </section>

    <footer>
        <?php
        include("views/modules/footer.php")
        ?>
    </footer>


    <script src="<?php echo BASE_URL ?>views/js/popper.min.js"></script>
    <script src="<?php echo BASE_URL ?>views/js/funciones.js"></script>
    <script src="<?php echo BASE_URL ?>views/js/bootstrap.min.js"></script>
    <script src="<?php echo BASE_URL ?>views/js/validar.js"></script>
    <script>src="<?php echo BASE_URL ?>views/js/sweetsalert.js"></script>
    
    
</body>

</html>
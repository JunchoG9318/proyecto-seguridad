<?php
include_once 'models/ambientemodelo.php';
class ambienteController
{
    public function registrarAmbienteControlador()
    {
        if (
            isset($_POST['nombre']) &&
            isset($_POST['capacidad']) &&
            isset($_POST['tipo']) &&
            isset($_POST['responsable']) &&
            isset($_POST['observaciones'])
        ) {
            // sintetizar entradas
            $nombre = trim($_POST['nombre']);
            $capacidad = intval($_POST['capacidad']);
            $tipo = trim($_POST['tipo']);
            $responsable = trim($_POST['responsable']);
            $observaciones = trim($_POST['observaciones']);

            if (
                !empty($_POST['nombre']) && !empty($_POST['responsable']) && !empty($_POST['observaciones'])
            ) {
                if (
                    preg_match("/^[A-Za-zÁÉÍÓÚáéíóúÑñ\s]{2,50}$/", $nombre) &&
                    preg_match("/^[A-Za-zÁÉÍÓÚáéíóúÑñ\s]{2,50}$/", $responsable) &&
                    preg_match("/^[A-Za-z0-9ÁÉÍÓÚáéíóúÑñ\s.,;:()\-]{3,200}$/", $observaciones) &&
                    $capacidad > 0
                ) {
                    $datos = array(
                        'nombre' => $nombre,
                        'capacidad' => $capacidad,
                        'tipo' => $tipo,
                        'responsable' => $responsable,
                        'observaciones' => $observaciones
                    );
                    // instanciar clase ambientemodelo        
                    $respuesta = new ambientemodelo();
                    if ($respuesta->registrarAmbienteModelo($datos, 'ambiente') == 'success') {
                        header('location:' . BASE_URL . 'ambientes/listarambientes/ok-ins');
                        exit();
                    } else {
                        header('location:' . BASE_URL . 'ambientes/registrarambiente/err-ins');
                        exit();
                    }
                }
            }
        }
    }
    // listar ambientes
    public function listarAmbientesControlador()
    {
        $respuesta = new ambientemodelo();
        return $respuesta->listarAmbientesModelo('ambiente');
    }

    // listar un ambiente


    // editar o actualizar ambiente
    public function editarAmbienteControlador()
    {
        if (
            isset($_POST['id']) &&
            isset($_POST['editarnombre']) &&
            isset($_POST['editarcapacidad']) &&
            isset($_POST['editartipo']) &&
            isset($_POST['editarresponsable']) &&
            isset($_POST['editarobservaciones'])
        ) {
            $datos = array(
                'id' => $_POST['id'],
                'nombre' => $_POST['editarnombre'],
                'capacidad' => $_POST['editarcapacidad'],
                'tipo' => $_POST['editartipo'],
                'responsable' => $_POST['editarresponsable'],
                'observaciones' => $_POST['editarobservaciones']
            );

            // Instanciar clase modelo
            $ambientemodelo = new ambientemodelo();
            $respuesta = $ambientemodelo->actualizarAmbienteModelo($datos);

            if ($respuesta == 'success') {
                // Redirigir a la lista de ambientes
                header('location:' . BASE_URL . 'ambientes/listarambientes/upd');
                exit();
            } else {
                // Si falla la actualización
                header('location:' . BASE_URL . 'ambientes/listarambientes/errup');
                exit();
            }
        }
    }
    // eliminar ambiente
    public function eliminarAmbienteControlador()
    {
        if (isset($_GET['op']) && is_numeric($_GET['op'])) {
            $id = $_GET['op']; // Sanitizar el ID recibido por GET
            $ambienteModelo = new ambientemodelo();
            $respuesta = $ambienteModelo->eliminarAmbienteModelo($id);

            if ($respuesta == "success") {
                header('location:' . BASE_URL . 'ambientes/listarambientes/' . $respuesta);
                exit();
            } else {
                header('location:' . BASE_URL . 'ambientes/listarambientes/' . $respuesta);
                exit();
            }
        }
    }
}

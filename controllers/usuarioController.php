<?php
class usuarioController
{
    public function registrarUsuarioControlador()
    {
        if (
            isset($_POST['nombreregistro']) ||
            isset($_POST['emailregistro']) ||
            isset($_POST['claveregistro'])
        ) {
            if (
                !empty($_POST['nombreregistro']) &&
                !empty($_POST['emailregistro']) &&
                !empty($_POST['claveregistro'])
            ) {
                if (
                    preg_match("/^[A-Za-z]{1,12}$/", $_POST['nombreregistro']) &&
                    preg_match("/^[a-z0-9._%+\-]+@[a-z0-9.\-]+\.[a-z]{2,}+$/", $_POST['emailregistro']) &&
                    preg_match("/^(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{6,}$/", $_POST['claveregistro'])
                ) { // encriptar clave
                    $claveEncriptada = crypt($_POST['claveregistro'], '$2a$07$asxx54ahjppf45sd87a5a4dDDGsystemdev$');

                    // almacenar datos en un array
                    $datos = array(
                        'nombre' => $_POST['nombreregistro'],
                        'email' => $_POST['emailregistro'],
                        'clave' => $claveEncriptada,
                    );
                    // validar datos (expresiones regulares)

                    // instanciar clase usuariomodelo
                    $respuesta = new usuariomodelo();
                    if ($respuesta->registrarUsuarioModelo($datos, 'usuarios') == 'success') {
                        header('location:' . BASE_URL  . 'usuarios/usuarios/ok');
                        exit();
                    } else {
                        header('location:' . BASE_URL  . 'usuarios/usuarios/err-ins');
                        exit();
                    }
                } else {
                    header('location:' . BASE_URL  . 'usuarios/registrar/fprg');
                    exit();
                }
            } else {
                header('location:' . BASE_URL  . 'usuarios/registrar/fall');
                exit();
            }
        }
    }
    // fin metodo registrar usuario

    // metodo para ingresar usuario// y encriptar clave//
    public function ingresarUsuarioControlador()
    {
        $maxIntentos = 2;
        if (isset($_POST['nombre']) && isset($_POST['clave'])) {
            $claveEncriptada = crypt($_POST['clave'], '$2a$07$asxx54ahjppf45sd87a5a4dDDGsystemdev$');
            $datos = array(
                'nombre' => $_POST['nombre'],
                'clave' => $claveEncriptada
            );
            // instanciar  el modelo  usuario
            $usuarioModelo = new usuariomodelo();
            $respuesta = $usuarioModelo->ingresarUsuarioModelo($datos);
            if (!empty($respuesta)) {
                //echo $respuesta['nombre'] . "__" . $respuesta['clave'];
                $intentos = $respuesta['intentos'];
                if ($intentos < $maxIntentos) {
                    if ($respuesta['nombre'] == $_POST['nombre'] && $respuesta['clave'] == $claveEncriptada) {
                        session_start();
                        $_SESSION['validarUsuario'] = true;
                        $_SESSION['nombreUsuario'] = $_POST['nombre'];
                        $datos = array(
                            'id' => $respuesta['id'],
                            'intentos' => 0
                        );
                        $resultado = $usuarioModelo->actualizarIntentosUsuarioModelo($datos);
                        header('location:' . BASE_URL  . 'usuarios/usuarios');
                        exit();
                    } else {
                        $resultado = 'err_usuario';
                        $intentos++;
                        // actualizar intentos en la base de datos
                        $datos = array(
                            'id' => $respuesta['id'],
                            'intentos' => $intentos
                        );
                        $resultado = $usuarioModelo->actualizarIntentosUsuarioModelo($datos);
                    }
                } else {
                    $resultado = 'intentos';
                }
            } else {
                $resultado = 'no existe';
            }
            if (isset($resultado)) {
                header('location:' . BASE_URL  . 'usuarios/ingresar/' . $resultado);
                exit();
            }
        }
    }
    // fin metodo ingresar usuario

    /// metodo para listar usuarios
    public function listarUsuariosControlador()
    {
        // if (isset($_GET['dato']) && isset($_GET['op']) && $_GET['op'] == 'edit') {
        //     if ($_GET['op'] == 'del') {
        //         $_id = $_GET['dato'];
        //     }
        // }
        $usuarioModelo = new usuariomodelo();
        $resultado = $usuarioModelo->listarUsuariosModelo();
        return $resultado;
    }
    // metodo para listar un solo usuario por id
    public function listarUsuarioIdControlador()
    {
        if (isset($_GET['op'])) {
            $id = $_GET['op'];
            $usuarioModelo = new usuariomodelo();
            $usuario = $usuarioModelo->listarUsuarioIdModelo($id);
            return $usuario;
        }
    }
    // fin listar usuario por id

    // metodo para actualizar usuario
    public function actualizarUsuarioControlador()
    {
        if (isset($_POST['editarnombre']) && isset($_POST['editaremail']) && isset($_POST['editarclave'])) {
            $claveEncriptada = crypt(
                $_POST['editarclave'],
                '$2a$07$asxx54ahjppf45sd87a5a4dDDGsystemdev$'
            );
            // almacenar datos en un array
            $datos = array(
                'nombre' => $_POST['editarnombre'],
                'email' => $_POST['editaremail'],
                'clave' => $claveEncriptada,
                'id' => $_POST['id'],
                'intentos' => 0
            );
            $usuarioModelo = new usuariomodelo();
            $respuesta = $usuarioModelo->actualizarUsuarioModelo($datos);
            if ($respuesta == 'success') {
                header('location:' . BASE_URL . 'usuarios/usuarios/');
                exit();
            } else {
                header('location:' . BASE_URL . 'usuarios/usuarios/');
                exit();
            }
        }
    }

    // metodo para eliminar usuario
    public function eliminarUsuarioControlador()
    {
        if (isset($_GET['op'])) {
            $id = $_GET['op'];
            $usuarioModelo = new usuariomodelo;
            $respuesta = $usuarioModelo->eliminarUsuarioModelo($id);
            header('location:' . BASE_URL  . 'usuarios/usuarios/' . $respuesta);
            exit();
        }
    }
    // validar usuario AJAX
    public function validarUsuarioControlador()
    {
        if (isset($_POST['email'])) {
            $email = trim($_POST['email']);

            // Sanitizar entrada
            $email = filter_var($email, FILTER_SANITIZE_EMAIL);

            // Validar formato de correo
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                echo json_encode(['status' => 'error', 'message' => 'Formato de correo inválido']);
                return;
            }

            // Llamar al modelo
            $usuarioModelo = new usuarioModelo();
            $usuario = $usuarioModelo->validarUsuarioModelo($email);

            if ($usuario) {
                echo json_encode(['status' => 'exists', 'message' => 'El correo ya está registrado']);
            } else {
                echo json_encode(['status' => 'ok', 'message' => 'Correo disponible']);
            }
        } else {
            echo json_encode(['status' => 'error', 'message' => 'No se recibió ningún dato']);
        }
    }
    // VALIDAR CORREO AJAX
    public function validarUsuarioEmailControlador()
    {
        // Verificar si llega el correo desde AJAX
        if (isset($_POST['email'])) {
            $email = trim($_POST['email']);

            // Sanitizar y validar formato
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                echo json_encode(['status' => 'error', 'message' => 'Correo inválido']);
                return;
            }

            // Instanciar el modelo o controlador base
            $usuarioModelo = new UsuarioModelo();
            $respuesta = $usuarioModelo->validarUsuarioEmailModelo($email);

            // Evaluar la respuesta
            if ($respuesta) {
                echo json_encode(['status' => 'exists', 'message' => 'El correo ya está registrado']);
            } else {
                echo json_encode(['status' => 'ok', 'message' => 'Correo disponible']);
            }
        } else {
            echo json_encode(['status' => 'error', 'message' => 'No se recibió ningún correo']);
        }
    }
}

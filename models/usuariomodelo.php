<?php
// importacion de la conexion a BD//
include_once 'conexion.php';

class usuariomodelo extends Conexion
{
    public function registrarUsuarioModelo($datos, $table)
    {
        $pdo = $this->conectar();
        $stmt = $pdo->prepare("INSERT INTO usuario(nombre,email,clave) 
        VALUES(:nombre, :email, :clave)");

        $stmt->bindParam(':nombre', $datos['nombre'], PDO::PARAM_STR);
        $stmt->bindParam(':email', $datos['email'], PDO::PARAM_STR);
        $stmt->bindParam(':clave', $datos['clave'], PDO::PARAM_STR);
        $resultado = $stmt->execute();
        // cerrar conexion//
        $stmt = null;
        $pdo = null;
        if ($resultado) {
            return "success";
        } else {
            return "error";
        }
    }
    // metodo para ingresar usuario modelo
    public function ingresarUsuarioModelo($datos)
    {
        $pdo = $this->conectar();
        $stmt = $pdo->prepare("SELECT* FROM usuario where nombre=:nombre");
        $stmt->bindParam(':nombre', $datos['nombre'], PDO::PARAM_STR);
        $stmt->execute();
        $resultado = $stmt->fetch();
        $stmt = null;
        $pdo = null;
        return $resultado;
    }

    // metodo para listar usuarios
    public function listarUsuariosModelo()
    {
        $pdo = $this->conectar();
        $stmt = $pdo->prepare("SELECT * FROM usuario order by id desc");
        $stmt->execute();
        $resultado = $stmt->fetchAll();
        $stmt = null;
        $pdo = null;
        return $resultado;
    }

    // metodo para listar un solo usuario por id
    public function listarUsuarioIdModelo($id)
    {
        $pdo = $this->conectar();
        $stmt = $pdo->prepare("SELECT * FROM usuario where id = :id");
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $resultado = $stmt->fetch();
        $stmt = null;
        $pdo = null;
        return $resultado;
    }
    // metodo para actualizar usuario
    public function actualizarUsuarioModelo($datos)
    {
        $pdo = $this->conectar();
        $stmt = $pdo->prepare("UPDATE usuario set nombre=:nombre, email=:email, clave=:clave, intentos=:intentos where id=:id");
        $stmt->bindParam(':nombre', $datos['nombre'], PDO::PARAM_STR);
        $stmt->bindParam(':email', $datos['email'], PDO::PARAM_STR);
        $stmt->bindParam(':clave', $datos['clave'], PDO::PARAM_STR);
        $stmt->bindParam(':intentos', $datos['intentos'], PDO::PARAM_INT);
        $stmt->bindParam(':id', $datos['id'], PDO::PARAM_INT);
        $stmt->execute();
        if ($stmt->rowCount() > 0) {
            $resultado = "success";
        } else {
            $resultado = "error";
        }
        $stmt = null;
        $pdo = null;
        return $resultado;
    }

    // metodo eliminar usuario modelo
    public function eliminarUsuarioModelo($id)
    {
        $pdo = $this->conectar();
        $stmt = $pdo->prepare("DELETE from usuario where id=:id");
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        if ($stmt->execute()); {
            // verificar si se elimino el usuario//
            if ($stmt->rowCount() > 0) {
                $respuesta = "success";
            } else {
                $respuesta = "error";
            }
        }
        $stmt = null;
        $pdo = null;
        return $respuesta;
    }
    // actualizar intentos //
    public function actualizarIntentosUsuarioModelo($datos)
    {
        if (!isset($datos['id']) || !isset($datos['intentos'])) {
            return "datos invalidos";
        }
        try {
            $pdo = $this->conectar();
            $stmt = $pdo->prepare("UPDATE usuario set intentos=:intentos where id=:id");
            $stmt->bindParam(':intentos', $datos['intentos'], PDO::PARAM_INT);
            $stmt->bindParam(':id', $datos['id'], PDO::PARAM_INT);
            $respuesta = $stmt->execute();
            $stmt = null;
            $pdo = null;
            if ($respuesta) {
                return "success";
            } else {
                return "error";
            }
        } catch (PDOException $e) {
            return "errorConexion";
        }
    }
// validar usuario y correo Con AJAX
    public function validarUsuarioModelo($email)
    {
        try {
            $pdo = $this->conectar();
            $stmt = $pdo->prepare("SELECT id FROM usuario WHERE email = :email LIMIT 1");
            $stmt->bindParam(':email', $email, PDO::PARAM_STR);
            $stmt->execute();

            return $stmt->fetch(PDO::FETCH_ASSOC); // Devuelve el usuario si existe
        } catch (PDOException $e) {
            return false;
        }
    }
    public function validarUsuarioEmailModelo($email)
    {
        try {
            $pdo = $this->conectar();
            $stmt = $pdo->prepare("SELECT id FROM usuario WHERE email = :email LIMIT 1");
            $stmt->bindParam(':email', $email, PDO::PARAM_STR);
            $stmt->execute();

            return $stmt->fetch(PDO::FETCH_ASSOC); // Devuelve los datos si existe
        } catch (PDOException $e) {
            return false;
        }
    }
}
// fin clase usuariomodelo

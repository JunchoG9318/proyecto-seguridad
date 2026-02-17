<?php
// importacion de la conexion a BD//
include_once 'conexion.php';

class ambientemodelo extends Conexion
{
    public function registrarAmbienteModelo($datos, $table)
    {
        $pdo = $this->conectar();
        $stmt = $pdo->prepare("INSERT INTO ambiente(nombre,capacidad,tipo,responsable,observaciones) 
        VALUES(:nombre, :capacidad, :tipo, :responsable, :observaciones)");

        $stmt->bindParam(':nombre', $datos['nombre'], PDO::PARAM_STR);
        $stmt->bindParam(':capacidad', $datos['capacidad'], PDO::PARAM_STR);
        $stmt->bindParam(':tipo', $datos['tipo'], PDO::PARAM_STR);
        $stmt->bindParam(':responsable', $datos['responsable'], PDO::PARAM_STR);
        $stmt->bindParam(':observaciones', $datos['observaciones'], PDO::PARAM_STR);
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
    //listar ambientes
    public function listarAmbientesModelo($table)
    {
        $pdo = $this->conectar();
        $stmt = $pdo->prepare("SELECT * FROM $table");
        $stmt->execute();
        $resultado = $stmt->fetchAll(PDO::FETCH_ASSOC);
        // cerrar conexion//
        $stmt = null;
        $pdo = null;
        return $resultado;
    }
    // editar o actualizar ambiente
    public function actualizarAmbienteModelo($datos)
    {
        $pdo = $this->conectar();
        $stmt = $pdo->prepare("UPDATE ambiente SET nombre=:nombre, capacidad=:capacidad, tipo=:tipo, responsable=:responsable, 
        observaciones=:observaciones WHERE id=:id");
        $stmt->bindParam(':id', $datos['id'], PDO::PARAM_INT);
        $stmt->bindParam(':nombre', $datos['nombre'], PDO::PARAM_STR);
        $stmt->bindParam(':capacidad', $datos['capacidad'], PDO::PARAM_STR);
        $stmt->bindParam(':tipo', $datos['tipo'], PDO::PARAM_STR);
        $stmt->bindParam(':responsable', $datos['responsable'], PDO::PARAM_STR);
        $stmt->bindParam(':observaciones', $datos['observaciones'], PDO::PARAM_STR);
        $stmt->execute();
        if ($stmt->execute() > 0) {
            $resultado = "success";
        } else {
            $resultado = "error";
        }
        // cerrar conexion//
        $stmt = null;
        $pdo = null;
        return $resultado;
    }
    // eliminar ambiente
    public function eliminarAmbienteModelo($id)
    {
        $pdo = $this->conectar();
        $stmt = $pdo->prepare("DELETE from ambiente where id=:id");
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
}

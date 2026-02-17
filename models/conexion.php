<?php 
class Conexion{

    public function conectar(){
        $pdo = new PDO("mysql:host=localhost;dbname=pruebamvd","root","");
        return $pdo;
    }
}




?>
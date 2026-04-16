<?php
include "Conexion.php";

class Crud extends Conexion{
    public function guardar($nombre){
        $conexion = parent::conectar();
        
        $sql = "INSERT INTO usuarios (nombre) VALUES ('$nombre')";
        $respuesta = mysqli_query($conexion, $sql);
        return $respuesta;      
    }
    public function mostrar(){
        $conexion = parent::conectar();

        $sql = "SELECT * FROM usuarios";
        $respuesta = mysqli_query($conexion, $sql);
        return mysqli_fetch_all($respuesta, MYSQLI_ASSOC);
    }
    public function eliminar($id){
        $conexion = parent::conectar();

        $sql = "DELETE FROM usuarios WHERE id='$id'";
        $respuesta = mysqli_query($conexion,$sql);
        return $respuesta; 
    }
    public function actualizar($id, $nombre){
        $conexion = parent::conectar();

        $sql = "UPDATE usuarios SET nombre='$nombre' WHERE id='$id'";
        $respuesta = mysqli_query($conexion, $sql);
        return $respuesta;
    }
    public function obtener($id){
        $conexion = parent::conectar();

        $sql = "SELECT * FROM usuarios WHERE id='$id'";
        $respuesta = mysqli_query($conexion, $sql);
        return mysqli_fetch_assoc($respuesta);
}
}
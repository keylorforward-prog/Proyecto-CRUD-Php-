<?php

class Conexion
{
    private $mysqli;

    public function Ejecutar($sql)
    {
        $host="localhost";
        $user="root";
        $pass="";
        $name="jueves";
        if(!$this->mysqli= new mysqli($host,$user,$pass,$name))
        {
            die("Problemas en conexion a base ".mysqli_connect_error());
        }
        $this->mysqli->autocommit(TRUE);
        $resultado=$this->mysqli->query($sql);
        return $resultado;
    }

    public function Cerrar()
    {
        $this->mysqli->close();
    }
}
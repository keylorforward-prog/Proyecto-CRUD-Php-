<?php
//CRUD
class Conexion
{//CONEXION SQL 127.0.0.1 MyAdminPhp
    private $mysqli;

    public function Ejecutar($sql)
    {
        $host="localhost";
        $user="root";
        $pass="";
        $name="proyectof";
        if (!$this->mysqli=new mysqli($host,$user,$pass,$name)) //! es para decir si es falso
        {
            die("Error en la conexion".mysqli_error());
        }
        $this ->mysqli->autocommit(TRUE); //Base de datos trabajan por cache resumen cuando tod0 queda en el cache hasta que se aplica un commit es aplicar en los archivos
        $resultado=$this->mysqli->query($sql);//Ese TRUE lo puse false y no cargaba nada en la base porque
        return $resultado;
    }
    public function cerrar()
    {
        $this->mysqli->close();
    }

}//1.46
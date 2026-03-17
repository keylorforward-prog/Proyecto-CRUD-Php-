<?php

class PersonaM
{
    public function BuscarID($id)
    {
        $per=new Persona();
        $conexion= new Conexion();
        $sql="SELECT * FROM `persona` WHERE `ID` = $id;";
        $resultado=$conexion->Ejecutar($sql);
        if(mysqli_num_rows($resultado)>0)
        {
            while ($fila=$resultado->fetch_assoc())
            {
                $per->setId($fila['ID']);
                $per->setNombre($fila['NOMBRE']);
            }
        }
        else
            $per=null;
        $conexion->Cerrar();
        return $per;
    }

    //para ustedes que se diviertan :-)
}
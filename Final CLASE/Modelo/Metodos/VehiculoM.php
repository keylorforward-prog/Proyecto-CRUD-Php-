<?php

class VehiculoM
{
    public function  Nuevo(Vehiculo $veh)
    {
        $retVal=false;
        $conexion= new Conexion();
        $sql="INSERT INTO `vehiculo`( 
                       `PLACA`, 
                       `MARCA`, 
                       `TIPO`, 
                       `ESTADO`,
                       `IDPERSONA`) 
                VALUES (
                        '".$veh->getPlaca()."',
                        '".$veh->getMarca()."',
                        '".$veh->getTipo()."',
                        '1',
                        '".$veh->getIdPersona()."')";
        if($conexion->Ejecutar($sql))
            $retVal=true;
        $conexion->Cerrar();
        return $retVal;
    }

    public function BuscarID($id)
    {
        $veh=new Vehiculo();
        $conexion= new Conexion();
        $sql="SELECT * FROM `vehiculo` WHERE `ID` = $id;";
        $resultado=$conexion->Ejecutar($sql);
        if(mysqli_num_rows($resultado)>0)
        {
            while ($fila=$resultado->fetch_assoc())
            {
                $veh->setId($fila['ID']);
                $veh->setPlaca($fila['PLACA']);
                $veh->setMarca($fila['MARCA']);
                $veh->setTipo($fila['TIPO']);
                $veh->setEstado($fila['ESTADO']);
                $veh->setIdPersona($fila['IDPERSONA']);
            }
        }
        else
            $veh=null;
        $conexion->Cerrar();
        return $veh;
    }

    public  function BuscarTodos()
    {
        $todos=array();
        $conexion= new Conexion();
        $sql="SELECT * FROM `vehiculo`;";
        $resultado=$conexion->Ejecutar($sql);
        if(mysqli_num_rows($resultado)>0)
        {
            while ($fila=$resultado->fetch_assoc())
            {
                $veh= new Vehiculo();
                $veh->setId($fila['ID']);
                $veh->setPlaca($fila['PLACA']);
                $veh->setMarca($fila['MARCA']);
                $veh->setTipo($fila['TIPO']);
                $veh->setEstado($fila['ESTADO']);
                $veh->setIdPersona($fila['IDPERSONA']);
                $todos[]=$veh;
            }
        }
        else
            $todos=null;
        $conexion->Cerrar();
        return $todos;
    }

    public function Actualizar(Vehiculo $veh)
    {
        $retVal=false;
        $conexion=new Conexion();
        $sql="UPDATE `vehiculo` SET 
                      `PLACA`='".$veh->getPlaca()."',
                      `MARCA`='".$veh->getMarca()."',
                      `TIPO`='".$veh->getTipo()."',
                      `IDPERSONA`='".$veh->getIdPersona()."' 
                  WHERE `ID`= ".$veh->getId().";";
        if($conexion->Ejecutar($sql))
            $retVal=true;
        $conexion->Cerrar();
        return $retVal;
    }

    public function BorradoLogico($id)
    {
        $retVal=false;
        $conexion=new Conexion();
        $sql="UPDATE `vehiculo` SET 
                      `ESTADO`='0' 
                  WHERE `ID`= ".$id.";";
        if($conexion->Ejecutar($sql))
            $retVal=true;
        $conexion->Cerrar();
        return $retVal;
    }

    public function ActivarBorradoLogico($id)
    {
        $retVal=false;
        $conexion=new Conexion();
        $sql="UPDATE `vehiculo` SET 
                      `ESTADO`='1' 
                  WHERE `ID`= ".$id.";";
        if($conexion->Ejecutar($sql))
            $retVal=true;
        $conexion->Cerrar();
        return $retVal;
    }
}
<?php
class CuentaM
{
    public function Nuevo(Cuenta $Cue) //ID es el Numero de Tarjeta
    {
        $retVal = false;
        $conexion = new conexion();
        $sql = "INSERT INTO `cuenta`(
                    `ID`,
                    `CEDULA`,
                    `PIN`,
                    `SALDO`,
                    `ESTADO`)
                VALUES (
                    '".$Cue->getId()."',
                    '".$Cue->getCedula()."',
                    '".$Cue->getPIN()."',
                    '".$Cue->getSaldo()."',
                    '1')";
        if ($conexion->Ejecutar($sql))
            $retVal = true;
        $conexion->Cerrar();
        return $retVal;
    }

    public function BuscarId($Id)
    {
        $Cue = new Cuenta();
        $conexion = new conexion();
        $sql = "SELECT * FROM `cuenta` WHERE `ID` = $Id";
        $resultado = $conexion->Ejecutar($sql);
        if (mysqli_num_rows($resultado) > 0)
        {
            while ($fila = $resultado->fetch_assoc())
            {
                $Cue->setId($fila['ID']);
                $Cue->setCedula($fila['CEDULA']);
                $Cue->setPIN($fila['PIN']);
                $Cue->setSaldo($fila['SALDO']);
                $Cue->setEstado($fila['ESTADO']);
            }
        }
        else
            $Cue = null;
        $conexion->Cerrar();
        return $Cue;
    }

    public function BuscarTodos()
    {
        $todos = array();
        $conexion = new conexion();
        $sql = "SELECT * FROM `cuenta`;";
        $resultado = $conexion->Ejecutar($sql);
        if (mysqli_num_rows($resultado) > 0)
        {
            while ($fila = $resultado->fetch_assoc())
            {
                $Cue = new Cuenta();
                $Cue->setId($fila['ID']);
                $Cue->setCedula($fila['CEDULA']);
                $Cue->setPIN($fila['PIN']);
                $Cue->setSaldo($fila['SALDO']);
                $Cue->setEstado($fila['ESTADO']);
                $todos[] = $Cue;
            }
        }
        else
            $todos = null;
        $conexion->Cerrar();
        return $todos;
    }

    public function Actualizar(Cuenta $Cue)
    {
        $retVal = false;
        $conexion = new conexion();
        $sql = "UPDATE `cuenta` SET 
                    `CEDULA` = '".$Cue->getCedula()."',
                    `PIN` = '".$Cue->getPin()."',
                    `SALDO` = '".$Cue->getSaldo()."'
                WHERE `ID` = ".$Cue->getId().";";
        if ($conexion->Ejecutar($sql))
            $retVal = true;
        $conexion->Cerrar();
        return $retVal;
    }

    public function BorradoLogico($Id)
    {
        $retVal = false;
        $conexion = new conexion();
        $sql = "UPDATE `cuenta` SET 
                    `ESTADO` = '0'
                WHERE `ID` = ".$Id.";";
        if ($conexion->Ejecutar($sql))
            $retVal = true;
        $conexion->Cerrar();
        return $retVal;
    }

    public function ActivarBorradoLogico($Id)
    {
        $retVal = false;
        $conexion = new conexion();
        $sql = "UPDATE `cuenta` SET 
                    `ESTADO` = '1'
                WHERE `ID` = ".$Id.";";
        if ($conexion->Ejecutar($sql))
            $retVal = true;
        $conexion->Cerrar();
        return $retVal;
    }

    public function BuscarPorTarjeta($numeroTarjeta)
    {
        $Cue = new Cuenta();
        $conexion = new conexion();
        $sql = "SELECT * FROM `cuenta` WHERE `ID` = '$numeroTarjeta';";
        $resultado = $conexion->Ejecutar($sql);

        if (mysqli_num_rows($resultado) > 0) {
            $fila = $resultado->fetch_assoc();
            $Cue->setId($fila['ID']);
            $Cue->setCedula($fila['CEDULA']);
            $Cue->setPIN($fila['PIN']);
            $Cue->setSaldo($fila['SALDO']);
            $Cue->setEstado($fila['ESTADO']);
        } else {
            $Cue = null;
        }

        $conexion->Cerrar();
        return $Cue;
    }
    public function consultarSaldo($numeroTarjeta)
    {
        $conexion = new conexion();
        $sql = "SELECT `SALDO` FROM `cuenta` WHERE `ID` = '$numeroTarjeta';";
        $resultado = $conexion->Ejecutar($sql);

        $saldo = null;
        if (mysqli_num_rows($resultado) > 0) {
            $fila = $resultado->fetch_assoc();
            $saldo = $fila['SALDO'];
        }

        $conexion->Cerrar();
        return $saldo;
    }

}//BASE DE DATOS
?>

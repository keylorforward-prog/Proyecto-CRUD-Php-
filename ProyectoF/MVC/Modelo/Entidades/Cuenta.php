<?php
//GET SET //ESTA CLASE ALMACENA LOS DATOS ALMACENAMOS LOS DATOS CON LOS GET SET
class Cuenta
{
    private $Id;
    private $Cedula;
    private $PIN;
    private $Estado;
    private $Saldo;

    /**
     * @return mixed
     */
    public function getId()
    {
        return $this->Id; //This Sirve para apuntar variables globales y el otro queda en el local
    }

    /**
     * @param mixed $Id
     */
    public function setId($Id)
    {
        $this->Id = $Id;
    }

    /**
     * @return mixed
     */
    public function getCedula()
    {
        return $this->Cedula;
    }

    /**
     * @param mixed $Cedula
     */
    public function setCedula($Cedula)
    {
        $this->Cedula = $Cedula;
    }

    /**
     * @return mixed
     */
    public function getPIN()
    {
        return $this->PIN;
    }

    /**
     * @param mixed $PIN
     */
    public function setPIN($PIN)
    {
        $this->PIN = $PIN;
    }

    /**
     * @return mixed
     */
    public function getEstado()
    {
        return $this->Estado;
    }

    /**
     * @param mixed $Estado
     */
    public function setEstado($Estado)
    {
        $this->Estado = $Estado;
    }

    /**
     * @return mixed
     */
    public function getSaldo()//SALDO N
    {
        return $this->Saldo;
    }

    /**
     * @param mixed $Saldo
     */
    public function setSaldo($Saldo)//SALDO
    {
        $this->Saldo = $Saldo;
    }
    public function obtenerSaldo($numeroTarjeta)
    {
        $conexion = new Conexion();
        $conn = $conexion->Conectar();

        $sql = "SELECT Saldo FROM cuenta WHERE Id = '$numeroTarjeta'";
        $resultado = mysqli_query($conn, $sql);

        if ($fila = mysqli_fetch_assoc($resultado)) {
            return $fila['Saldo'];
        }

        return false;
    }

}
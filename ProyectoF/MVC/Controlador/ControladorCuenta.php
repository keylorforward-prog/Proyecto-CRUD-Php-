<?php
session_start();
include_once(__DIR__ . '/../Modelo/Conexion.php');
include_once(__DIR__ . '/../Modelo/Entidades/Cuenta.php');
include_once(__DIR__ . '/../Modelo/Metodos/CuentaM.php');

class ControladorCuenta
{
    public function mostrarLogin()//Este muestra el Login y nos lleva con ese DIR donde va
    {
        require_once __DIR__ . '/../Vista/LoginATM.php';
    }

    private function CuentaJSON(Cuenta $Cue)//Ver como hacer el JSON
    {
        $CuentaArray = [
            "id" => $Cue->getId(),
            "cedula" => $Cue->getCedula(),
            "PIN" => $Cue->getPin(),
            "Estado" => $Cue->getEstado(),

        ];//Se intento hacer con JSON pero no se hallo la forma
        return json_encode($CuentaArray);
    }

    public function VerCuenta()//Ya lo teniamos programdo en la capa modelo
    {
        $Cue = new Cuenta();//Con tod0 ya programado en la capa modelo esto se hace mas comodo
        $CueM = new CuentaM();
        $Cue = $CueM->BuscarId(2);
        var_dump($Cue);//Var dump una impresion para los objetos
        //SE hizo segun la clase 10 el ver cuenta SI funciono
        //PRUEBA
    }

    ///////////////////////
    public function validarLogin()
    {
        if (isset($_POST['numeroTarjeta']) && isset($_POST['pin'])) {
            $numeroTarjeta = $_POST['numeroTarjeta'];
            $pin = $_POST['pin'];//Este lo que hace es traer de la SQL el ID (numero tarjeta) y demas para q pase

            $cueM = new CuentaM();
            $cuenta = $cueM->BuscarPorTarjeta($numeroTarjeta);

            if ($cuenta && $cuenta->getPIN() == $pin && $cuenta->getEstado() == 1) {
                $_SESSION['cuenta'] = $numeroTarjeta;
                require_once __DIR__ . '/../Vista/MenuATM.php';
            } else {
                echo "<script>alert('Número de tarjeta o PIN incorrecto');</script>";
                $this->mostrarLogin();
            }
        } else {
            $this->mostrarLogin();
        }
    }

    public function cerrarSesion()
    {
        session_destroy();
        header('Location: index.php');//Y te manda al INDEX (EL LoginATM)
    }

    // Mostrar saldo actual///////////////////////////////////////
    public function consultarSaldo($ID)//Se intento hacer las funciones para cada procedimineto pero el redireccionamiento no funcionaba
    {
        $conexion = new conexion();
        $sql = "SELECT `SALDO` FROM `cuenta` WHERE `ID` = '$ID';";
        $resultado = $conexion->Ejecutar($sql);

        $saldo = null;
        if (mysqli_num_rows($resultado) > 0) {
            $fila = $resultado->fetch_assoc();
            $saldo = $fila['SALDO'];
        }

        $conexion->Cerrar();
        return $saldo;
    }


    public function retirar()//Retirar
    {
        if (isset($_POST['monto']) && isset($_SESSION['cuenta'])) {
            $monto = floatval($_POST['monto']);
            $cueM = new CuentaM();
            $cuenta = $cueM->BuscarPorTarjeta($_SESSION['cuenta']);

            if ($cuenta && $cuenta->getSaldo() >= $monto) {
                $nuevoSaldo = $cuenta->getSaldo() - $monto;
                $cuenta->setSaldo($nuevoSaldo);
                $cueM->Actualizar($cuenta);
                $_SESSION['resultado'] = "Retiro exitoso. Nuevo saldo: $" . $nuevoSaldo;
            } else {
                $_SESSION['resultado'] = "Fondos insuficientes.";
            }
        }
        header('Location: index.php?controller=cuenta&action=mostrarLogin');
    }

    public function transferir()//Tranferir saldos a otras cuentas
    {
        if (isset($_POST['destino']) && isset($_POST['monto']) && isset($_SESSION['cuenta'])) {
            $destino = $_POST['destino'];//DESTINO CORREGIR
            $monto = floatval($_POST['monto']);

            $cueM = new CuentaM();
            $origen = $cueM->BuscarPorTarjeta($_SESSION['cuenta']);
            $destinoCuenta = $cueM->BuscarPorTarjeta($destino);

            if ($origen && $destinoCuenta && $origen->getSaldo() >= $monto) {
                $origen->setSaldo($origen->getSaldo() - $monto);
                $destinoCuenta->setSaldo($destinoCuenta->getSaldo() + $monto);

                $cueM->Actualizar($origen);
                $cueM->Actualizar($destinoCuenta);

                $_SESSION['resultado'] = "Transferencia exitosa de $" . $monto;
            } else {
                $_SESSION['resultado'] = "Transferencia fallida. Verifique datos o saldo.";
            }
        }
        header('Location: index.php?controller=cuenta&action=mostrarLogin');
    }
    public function consultarSaldoMALO()
    {
        if (isset($_SESSION['cuenta'])) {
            $cueM = new CuentaM();
            $saldo = $cueM->consultarSaldo($_SESSION['cuenta']);
            $_SESSION['resultado'] = "Saldo actual: $" . $saldo;
        } else {
            $_SESSION['resultado'] = "Debe iniciar sesión.";
        }
        header('Location: index.php?controller=funciones&action=mostrarResultadoSaldo');
    }

}
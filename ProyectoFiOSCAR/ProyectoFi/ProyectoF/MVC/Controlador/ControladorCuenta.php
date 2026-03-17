<?php
session_start();
include_once(__DIR__ . '/../Modelo/Conexion.php');
include_once(__DIR__ . '/../Modelo/Entidades/Cuenta.php');
include_once(__DIR__ . '/../Modelo/Metodos/CuentaM.php');

class ControladorCuenta
{
    public function mostrarLogin()
    {
        require_once __DIR__ . '/../Vista/LoginATM.php';
    }

    private function CuentaJSON(Cuenta $Cue)//Ver como hacer el JSON
    {
        $CuentaArray= [
            "id" => $Cue->getId(),
            "cedula" => $Cue->getCedula(),
            "PIN" => $Cue->getPin(),
            "Estado" => $Cue->getEstado(),

        ];
        return json_encode($CuentaArray);
    }
    public function VerCuenta()//Ya lo teniamos programdo en la capa modelo
    {
        $Cue=new Cuenta();
        $CueM = new CuentaM();
        $Cue=$CueM->BuscarId(2);
        var_dump($Cue);//Var dump una impresion para los objetos
        //VISTA
        require_once __DIR__ . '/../Vista/VerCuenta.php';

    }
    ///////////////////////
    public function validarLogin()
    {
        if (isset($_POST['numeroTarjeta']) && isset($_POST['pin'])) {
            $numeroTarjeta = $_POST['numeroTarjeta'];
            $pin = $_POST['pin'];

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

    public function verSaldo()
    {
        // Verificar si hay una sesión activa
        if (!isset($_SESSION['cuenta'])) {
            header('Location: index.php?controller=Cuenta&action=mostrarLogin');
            exit;
        }

        $numeroTarjeta = $_SESSION['cuenta'];
        $cuentaM = new CuentaM();
        $cuenta = $cuentaM->BuscarPorTarjeta($numeroTarjeta);

        if ($cuenta) {
            $saldo = $cuenta->getSaldo();
            echo "<script>alert('Su saldo es: ₡" . number_format($saldo, 2) . "'); window.location.href='index.php?controller=Cuenta&action=mostrarMenu';</script>";
        } else {
            echo "<script>alert('No se pudo recuperar el saldo.'); window.location.href='index.php?controller=Cuenta&action=mostrarMenu';</script>";
        }
    }

    public function mostrarRetiro()
    {
        // Verificar si hay una sesión activa
        if (!isset($_SESSION['cuenta'])) {
            header('Location: index.php?controller=Cuenta&action=mostrarLogin');
            exit;
        }
        require_once __DIR__ . '/../Vista/RetiroATM.php'; // Nuevo archivo de vista para el retiro
    }

    public function procesarRetiro()
    {
        // Verificar si hay una sesión activa
        if (!isset($_SESSION['cuenta'])) {
            header('Location: index.php?controller=Cuenta&action=mostrarLogin');
            exit;
        }

        if (isset($_POST['monto'])) {
            $numeroTarjeta = $_SESSION['cuenta'];
            $monto = floatval($_POST['monto']); // Convertir a número flotante

            $cuentaM = new CuentaM();
            $cuenta = $cuentaM->BuscarPorTarjeta($numeroTarjeta);

            if ($cuenta) {
                $saldoActual = $cuenta->getSaldo();
                if ($monto > 0 && $monto <= $saldoActual) {
                    $nuevoSaldo = $saldoActual - $monto;
                    $cuenta->setSaldo($nuevoSaldo);
                    if ($cuentaM->Actualizar($cuenta)) {
                        echo "<script>alert('Retiro exitoso. Nuevo saldo: ₡" . number_format($nuevoSaldo, 2) . "'); window.location.href='index.php?controller=Cuenta&action=mostrarMenu';</script>";
                    } else {
                        echo "<script>alert('Error al actualizar el saldo.'); window.location.href='index.php?controller=Cuenta&action=mostrarMenu';</script>";
                    }
                } else {
                    echo "<script>alert('Monto inválido o insuficiente.'); window.location.href='index.php?controller=Cuenta&action=mostrarRetiro';</script>";
                }
            } else {
                echo "<script>alert('Cuenta no encontrada.'); window.location.href='index.php?controller=Cuenta&action=mostrarMenu';</script>";
            }
        } else {
            echo "<script>alert('Monto no especificado.'); window.location.href='index.php?controller=Cuenta&action=mostrarRetiro';</script>";
        }
    }



    public function cerrarSesion()
    {
        session_destroy();
        header('Location: index.php');//Y te manda al INDEX
    }
}
?>

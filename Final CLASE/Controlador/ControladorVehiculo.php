<?php
session_start();
include_once "./Modelo/Conexion.php";
include_once "./Modelo/Entidades/Vehiculo.php";
include_once "./Modelo/Metodos/VehiculoM.php";

class ControladorVehiculo
{
    private function VehiculoJSON(Vehiculo $vehiculo) {
        $vehiculoArray = [
            'id' => $vehiculo->getId(),
            'placa' => $vehiculo->getPlaca(),
            'marca' => $vehiculo->getMarca(),
            'tipo' => $vehiculo->getTipo(),
            'estado' => $vehiculo->getEstado(),
            'idPersona' => $vehiculo->getIdPersona()
        ];
        return json_encode($vehiculoArray);
    }

    public function VerVehiculo()
    {
        $veh=new Vehiculo();
        $vehM=new VehiculoM();
        $veh=$vehM->BuscarId(3);
        $JSONveh=$this->VehiculoJSON($veh);
        //cargar la vista
        require_once "./Vista/Vista.php";

    }

    public function Nuevo()
    {
        $veh=new Vehiculo();
        $vehM=new VehiculoM();
        $veh->setPlaca($_POST['placa']);
        $veh->setMarca($_POST['marca']);
        if($vehM->Nuevo($veh))
            echo "Aqui session para enviar al front y cargar el alert que se ingreso bien";
        else
            echo "aqui mensaje en session que todo mal";
        //carga la vista
    }

}
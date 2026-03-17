<?php
session_start();
include_once "./Modelo/Conexion.php";
include_once "./Modelo/Entidades/Persona.php";
include_once "./Modelo/Metodos/PersonaM.php";

class ControladorPersona
{
    private function PersonaJSON(Persona $persona) {
        $personaArray = [
            'id' => $persona->getId(),
            'nombre' => $persona->getNombre()
        ];
        return json_encode($personaArray);
    }

    public function VerPersona()
    {
        $per=new Persona();
        $perM= new PersonaM();
        $per=$perM->BuscarId(2);
        $JSONPersona=$this->PersonaJSON($per);
        //cargar vista
        //
        require_once "./Vista/Vista2.php";
    }
}
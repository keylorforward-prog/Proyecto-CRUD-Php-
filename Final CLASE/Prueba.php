<?php
echo "Solo de prueba este archivo no se hace en MVC<br><br>";

require_once "./Modelo/Conexion.php";
require_once "./Modelo/Entidades/Vehiculo.php";
require_once "./Modelo/Metodos/VehiculoM.php";
require_once "./Modelo/Entidades/Persona.php";
require_once "./Modelo/Metodos/PersonaM.php";

//////////////////////////////////////////////////
/// Semana 11
$vehM= new VehiculoM();
$perM=new PersonaM();
$todos=$vehM->BuscarTodos();
foreach ($todos as $veh)
{
    $per=new Persona();
    $per=$perM->BuscarId($veh->getIdPersona());
    echo "El vehiculo con la placa ".$veh->getPlaca()." el dueño es ".$per->getNombre()."<br>";
}




//////////////////////////////////////////////////
/// Semana 10
////nuevo
//function Nuevo(Vehiculo $veh)
//{
//    $vehM=new VehiculoM();
//    if($vehM->Nuevo($veh))
//        echo "Ingreso exitoso a la base<br>";
//    else
//        echo "F";
//}
//
////crear objetos
//$v1=new Vehiculo();
//$v1->setPlaca("111");
//$v1->setMarca("Toyota");
//$v1->setTipo("Sedan");
//
//$v2=new Vehiculo();
//$v2->setPlaca("222");
//$v2->setMarca("Nissan");
//$v2->setTipo("SUV");
//
//$v3=new Vehiculo();
//$v3->setPlaca("333");
//$v3->setMarca("Ferrari");
//$v3->setTipo("F1");
//
//Nuevo($v1);
//Nuevo($v2);
//Nuevo($v3);

//BuscarID
//$veh=new Vehiculo();
//$vehM=new VehiculoM();
//$veh=$vehM->BuscarId(2);
//var_dump($veh);

////buscartodos
//echo"<br><br>";
//$todos=$vehM->BuscarTodos();
//var_dump($todos);
//
////actualizar
//echo"<br><br>";
//$veh->setMarca("Kia");
//if($vehM->Actualizar($veh))
//    echo "Actualizacion exitosa";
//else
//    echo "F";
//
////borrados logico
//echo"<br><br>";
//if($vehM->BorradoLogico(3))
//    echo "Borrado logico exitoso";
//else
//    echo "f";

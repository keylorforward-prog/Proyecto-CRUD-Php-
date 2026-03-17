<?php
//trabajar la URL y sacar los nombres del controlador y del metodo
//http://127.0.0.1/JuevesP3/Final/index.php?controller=vehiculo&action=ver

//sacar los datos del URL
//index
$controladorIndex="ControladorIndex";
$metodoIndex="Index";
$rutaIndex=__DIR__."/Controlador/{$controladorIndex}.php";
require_once $rutaIndex;
$indexCont=new $controladorIndex();
//rutas reales y validas
$controller=isset($_GET['controller']) ? "Controlador".ucfirst($_GET['controller']) : 'ControladorIndex';
$action=isset($_GET['action']) ? ucfirst($_GET['action']) : 'Index';

//ruta del server
$controllerFile=__DIR__."/Controlador/{$controller}.php";

//verificar si el archivo existe
if(file_exists($controllerFile))
    require_once $controllerFile;
else
    $indexCont->$metodoIndex();

//verificar el nombre de la clase del archivo
if(class_exists($controller))
{
    $controlador = new $controller();
    if(method_exists($controlador,$action))
        $controlador->$action();
    else
        $indexCont->$metodoIndex();
}
else
    $indexCont->$metodoIndex();




////nombre del controlador
//$controller=isset($_GET['controller']) ? "Controlador".ucfirst($_GET['controller']) : "Index";
////nombre del metodo
//$action=isset($_GET['action']) ? ucfirst($_GET['action']) : "Index";
//
////ruta del archivo del controlador
//$ruta=__DIR__."/Controlador/{$controller}.php";
//
////validar si el archivo existe
//if(file_exists($ruta))
//    require_once $ruta;
//else
//    die("Archivo no existe");
//
////validar si la clase existe
//if(class_exists($controller))
//    $objContr=new $controller();
//else
//    die("Clase no existe");
//
////validar si el metodo existe
//if(method_exists($objContr,$action))
//    $objContr->$action();
//else
//    die("Metodo no existe");


var texto=document.getElementById("texto");

function CargarDatos(JSON)
{
    console.log(JSON);
    texto.innerText=JSON.placa;
}
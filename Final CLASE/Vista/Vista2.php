<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.4/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-DQvkBjpPgn7RC31MCQoOeC9TI2kdqa4+BSgNMNj8v77fdC77Kj5zpWFTJaaAoMbC" crossorigin="anonymous">
</head>
<body>
    <h1>OTRA VISTA</h1>
    <h2><span id="nombre"></span></h2>
    <br><br>
    <a type="button" class="btn btn-primary" href="./index.php?controller=vehiculo&action=verVehiculo">Atras</a>
    <br>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.4/dist/js/bootstrap.bundle.min.js" integrity="sha384-YUe2LzesAfftltw+PEaao2tjU/QATaW/rOitAq67e0CT0Zi2VVRL0oC4+gAaeBKu" crossorigin="anonymous"></script>
    <script>
        var JSONPersona='<?php echo $JSONPersona;?>';
        persona=JSON.parse(JSONPersona);
        document.getElementById("nombre").innerText=persona.nombre;
    </script>
</body>
</html>

<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.4/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-DQvkBjpPgn7RC31MCQoOeC9TI2kdqa4+BSgNMNj8v77fdC77Kj5zpWFTJaaAoMbC" crossorigin="anonymous">
</head>
<body>
    <h1>Estoy en la vista</h1>
    <h2><span id="texto"></span></h2>
    <br><br>
    <a type="button" class="btn btn-primary" href="./index.php?controller=persona&action=verpersona">Ir a otra vista</a>
    <br>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.4/dist/js/bootstrap.bundle.min.js" integrity="sha384-YUe2LzesAfftltw+PEaao2tjU/QATaW/rOitAq67e0CT0Zi2VVRL0oC4+gAaeBKu" crossorigin="anonymous"></script>
    <script src="./Vista/assets/VehiculoJS.js"></script>
    <script>
        var JSONVehiculo='<?php echo $JSONveh;?>';
        CargarDatos(JSON.parse(JSONVehiculo));
    </script>
</body>
</html>

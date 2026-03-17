<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Menú ATM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-white d-flex flex-column align-items-center justify-content-center vh-100">

<div class="text-center">
    <h1 class="mb-5">Bienvenido al Cajero</h1>

    <div class="d-grid gap-3 col-6 mx-auto">
        <a href="index.php?controller=Cuenta&action=VerCuenta" class="btn btn-primary btn-lg">
            Consultar Saldo
        </a>

        <a href="index.php?controller=Cuenta&action=mostrarRetiro" class="btn btn-info btn-lg">
            Retirar Dinero
        </a>

        <a href="index.php?controller=Cuenta&action=mostrarTransferencia" class="btn btn-warning btn-lg">
            Realizar Transferencia
        </a>

        <a href="index.php?controller=Cuenta&action=cerrarSesion" class="btn btn-danger btn-lg">
            Cerrar Sesión
        </a>
    </div>
</div>

</body>
</html>




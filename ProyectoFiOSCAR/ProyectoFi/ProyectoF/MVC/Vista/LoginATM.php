<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login ATM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #212529;
        }
    </style>
</head>
<body class="d-flex flex-column justify-content-center align-items-center vh-100">

<header class="bg-success w-100 text-center py-3">
    <h1 class="mb-0">Bienvenido al Cajero</h1>
</header>

<main class="d-flex flex-grow-1 justify-content-center align-items-center">
    <div class="card p-4 shadow-lg" style="width: 22rem;">
        <h3 class="text-center mb-4">Inicio de Sesión</h3>
        <form action="index.php?controller=Cuenta&action=validarLogin" method="POST">
            <div class="mb-3">
                <label for="numeroTarjeta" class="form-label">Número de Tarjeta</label>
                <input type="text" class="form-control" id="numeroTarjeta" name="numeroTarjeta" required>
            </div>
            <div class="mb-3">
                <label for="pin" class="form-label">PIN</label>
                <input type="password" class="form-control" id="pin" name="pin" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Iniciar Sesión</button>
        </form>
    </div>
</main>

<footer class="bg-secondary w-100 text-center py-2 mt-auto">
    <small>Gracias por utilizar nuestro ATM</small>
</footer>

</body>
</html>

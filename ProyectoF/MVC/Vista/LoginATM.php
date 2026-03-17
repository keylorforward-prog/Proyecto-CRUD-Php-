<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login ATM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: url('https://d3rr2gvhjw0wwy.cloudfront.net/uploads/activity_galleries/100639/2000x2000-0-70-0176bfc2d652fc60157e566692258ae3.jpg') no-repeat center center fixed;
            background-size: cover;
            color: #fff;
        }
        .overlay {
            position: absolute;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background-color: rgba(0, 0, 0, 0.6);
            z-index: -1;
        }
        .card {
            background-color: rgba(45, 47, 49, 0.9);
            border: none;
            border-radius: 1rem;
        }
        .form-control {
            background-color: #3b3f42;
            border: none;
            color: #fff;
        }
        .form-control:focus {
            background-color: #444;
            color: #fff;
            box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
        }
        .form-label {
            color: #ccc;
        }
        header, footer {
            color: white;
        }
    </style>
</head>
<body class="d-flex flex-column justify-content-center align-items-center vh-100 position-relative">

<div class="overlay"></div>

<header class="bg-success w-100 text-center py-3 shadow">
    <h1 class="mb-0">Banca TicoBank</h1>
    <small>Tu banco de confianza</small>
</header>

<main class="d-flex flex-grow-1 justify-content-center align-items-center w-100">
    <div class="card p-4 shadow-lg" style="width: 22rem;">
        <h3 class="text-center text-white mb-4">Inicio de Sesión</h3>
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

<footer class="bg-secondary w-100 text-center py-2 mt-auto shadow">
    <small>Derechos Reservados 2024.
        <br>Contáctenos: CentroAsistenciaTBK@gmail.com</small>
</footer>

</body>
</html>
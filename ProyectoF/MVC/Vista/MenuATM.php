<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Menú ATM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: url('https://viajesikea.com/wp-content/uploads/2022/09/Copia-de-Diseno-sin-nombre-70-870x480.png') no-repeat center center fixed;
            background-size: cover;
            min-height: 100vh;
            color: white;
            position: relative;
        }
        }
        .overlay {
            position: absolute;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background-color: rgba(0, 0, 0, 0.6);
            z-index: -1;
        }
        .container {
            padding-top: 60px;
        }
        * .contacto {
            position: fixed;
            bottom: 55px;
            right: 20px; /* ubicación en la esquina derecha */
            font-size: 0.85rem;
            background-color: rgba(25, 135, 84, 0.85); /* verde con opacidad */
            padding: 10px 15px;
            border-radius: 10px;
            color: #ffffff;
            font-weight: 500;
            box-shadow: 0 0 10px rgba(0,0,0,0.4);
        }
        .card {
            background-color: rgba(45, 47, 49, 0.9);
            border-radius: 1rem;
            border: none;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.5);
        }
        .card-title {
            font-size: 1.5rem;
            font-weight: bold;
            color: #fff;
        }
        .btn {
            border-radius: 2rem;
            padding: 10px 30px;
            font-size: 1rem;
        }
        h2 {
            color: #fff;
            text-shadow: 0 1px 2px rgba(0,0,0,0.7);
        }
        html, body {
            height: 100%;
            display: flex;
            flex-direction: column;
            margin: 0;
        }

        body > .container {
            flex: 1;
        }
    </style>
    <header class="bg-success w-100 text-center py-3 shadow">
        <h1 class="mb-0">Bienvenido a tu cuenta</h1>
        <small>TicoBank</small>
    </header>
</head>



<body>
<div class="overlay"></div>

<div class="container text-center">
    <h2 class="mb-5 fw-bold">Bienvenido al Cajero Automático</h2>
    <div class="row row-cols-1 row-cols-md-2 g-4 justify-content-center">
        <!-- Consultar Saldo -->
        <div class="col">
            <div class="card mb-3">
                <div class="card-body">
                    <h5 class="card-title">Consultar Saldo</h5>
                    <a href="/ProyectosXammp/ProyectoF/MVC/Vista/ConsultarSaldo.php" class="btn btn-primary mt-3">Consultar</a>
                </div>
            </div>
        </div>

        <!-- Retirar Dinero -->
        <div class="col">
            <div class="card mb-3">
                <div class="card-body">
                    <h5 class="card-title">Retirar Dinero</h5>
                    <a href="/ProyectosXammp/ProyectoF/MVC/Vista/RetirarDin.php" class="btn btn-primary mt-3">Retirar</a>
                </div>
            </div>
        </div>

        <!-- Transferencia -->
        <div class="col">
            <div class="card mb-3">
                <div class="card-body">
                    <h5 class="card-title">Realizar Transferencia</h5>
                    <a href="/ProyectosXammp/ProyectoF/MVC/Vista/RealizarTransfe.php" class="btn btn-primary mt-3">Transferir</a>
                </div>
            </div>
        </div>

        <!-- Cerrar Sesión -->
        <div class="col">
            <div class="card mb-3">
                <div class="card-body">
                    <h5 class="card-title">Cerrar Sesión</h5>
                    <a href="/ProyectosXammp/ProyectoF/MVC/" class="btn btn-danger mt-3">Salir</a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="contacto">
    <strong>Contactos</strong><br>
    Correo: asistenciagrupo1@gmail.com<br>
    Teléfono: 7104-1281
</div>

</body>
<footer class="bg-secondary w-100 text-center py-2 mt- shadow">
    <small>Derechos Reservados 2024.

</footer>
</html>

<?php session_start(); ?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Retiro Simulado</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .card {
            margin-top: 60px;
            border-radius: 1rem;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        .btn-monto {
            width: 100%;
            margin: 5px 0;
            padding: 15px;
            font-size: 1.25rem;
        }
        .form-manual {
            margin-top: 20px;
        }
        .saldo-box {
            background-color: #e9ecef;
            border-radius: 10px;
            padding: 15px;
            font-size: 1.5rem;
            font-weight: bold;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>

<?php
// Crear saldo simulado si no existe en sesión
if (!isset($_SESSION['saldo'])) {
    $_SESSION['saldo'] = rand(50000, 1000000);
}

// Inicializar historial si no existe
if (!isset($_SESSION['historial_retiros'])) {
    $_SESSION['historial_retiros'] = [];
}

$mensaje = '';
if (isset($_POST['retirar']) || isset($_POST['retirar_manual'])) {
    $montoRetirado = isset($_POST['retirar']) ? intval($_POST['retirar']) : intval($_POST['monto_manual']);

    if ($montoRetirado > 0 && $montoRetirado <= $_SESSION['saldo']) {
        $_SESSION['saldo'] -= $montoRetirado;
        $folio = rand(1, 1000000);

        // Guardar en historial (este historial solo estará en sesión)
        $_SESSION['historial_retiros'][] = [
            'monto' => $montoRetirado,
            'saldo_restante' => $_SESSION['saldo'],
            'folio' => $folio,
            'fecha' => date('Y-m-d H:i:s'),
        ];

        $mensaje = "
            <div class='alert alert-success mt-4'>
                <h4>¡Retiro exitoso!</h4>
                <p>Monto retirado: <strong>₡" . number_format($montoRetirado, 0, '', '.') . "</strong></p>
                <p>Saldo restante: <strong>₡" . number_format($_SESSION['saldo'], 0, '', '.') . "</strong></p>
                <p>Folio de transacción: <strong>$folio</strong></p>
            </div>
        ";
    } else {
        $mensaje = "
            <div class='alert alert-danger mt-4'>
                <strong>Error:</strong> Monto inválido o saldo insuficiente.
            </div>
        ";
    }
}

// Limpiar historial cuando se cierre sesión
if (isset($_GET['logout'])) {
    session_unset();  // Eliminar todas las variables de sesión
    session_destroy();  // Destruir la sesión
    header("Location: /ProyectosXammp/ProyectoF/MVC/"); // Redirigir al inicio o login
    exit();
}
?>

<div class="container text-center">
    <div class="card p-4">

        <!-- Mostrar saldo actual -->
        <div class="saldo-box text-success">
            Saldo disponible: ₡<?php echo number_format($_SESSION['saldo'], 0, '', '.'); ?>
        </div>

        <h2>¿Cuánto desea retirar?</h2>

        <!-- Botones de monto fijo -->
        <form method="post">
            <div class="row mt-4">
                <?php
                $montos = [5000, 10000, 20000, 50000, 100000];
                foreach ($montos as $i => $monto) {
                    echo '
                        <div class="col-md-4 offset-md-2">
                            <button type="submit" name="retirar" value="'.$monto.'" class="btn btn-success btn-monto">
                                ₡'.number_format($monto, 0, '', '.').'
                            </button>
                        </div>';
                    if ($i == 2) echo '<div class="w-100"></div>'; // Salto de línea después de 3 botones
                }//SE hace unos montos predeterminados donde se va guardar
                ?>
            </div>
        </form>

        <!-- Campo manual de monto -->
        <form method="post" class="form-manual">
            <div class="row justify-content-center mt-4">
                <div class="col-md-6">
                    <input type="number" name="monto_manual" class="form-control form-control-lg" min="1" placeholder="Cantidad deseada (₡)" required>
                </div>
                <div class="col-md-3">
                    <button type="submit" name="retirar_manual" class="btn btn-primary btn-lg">Retirar</button>
                </div>
            </div>
        </form>

        <!-- Mostrar mensaje si hay -->
        <?php echo $mensaje; ?>

        <a href="MenuATM.php" class="btn btn-secondary mt-3">Volver al Menú</a>

        <!-- Mostrar historial -->
        <?php if (!empty($_SESSION['historial_retiros'])): ?>
            <h4 class="mt-5">Historial de Retiros</h4>
            <ul class="list-group mt-3 text-start">
                <?php foreach (array_reverse($_SESSION['historial_retiros']) as $retiro): ?>
                    <li class="list-group-item">
                        <strong>Monto:</strong> ₡<?php echo number_format($retiro['monto'], 0, '', '.'); ?> |
                        <strong>Saldo restante:</strong> ₡<?php echo number_format($retiro['saldo_restante'], 0, '', '.'); ?> |
                        <strong>Folio:</strong> <?php echo $retiro['folio']; ?> |
                        <strong>Fecha:</strong> <?php echo $retiro['fecha']; ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <!-- Cerrar Sesión -->
        <div class="col mt-4">
            <div class="card mb-3">
                <div class="card-body">
                    <h5 class="card-title">Cerrar Sesión</h5>
                    <a href="?logout=true" class="btn btn-danger mt-3">Salir</a>
                </div>
            </div>
        </div>

    </div>
</div>

</body>
</html>

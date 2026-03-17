<?php session_start(); ?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Transferencia - SINPE</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #e9ecef;
            font-family: 'Segoe UI', sans-serif;
        }
        .container {
            max-width: 480px;
            margin-top: 60px;
            background-color: #ffffff;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        }
        .title {
            text-align: center;
            margin-bottom: 20px;
            color: #343a40;
        }
        .saldo {
            font-size: 1.1rem;
            text-align: center;
            margin-bottom: 20px;
            color: #495057;
            font-weight: 500;
        }
        .form-label {
            color: #495057;
        }
        .btn-primary {
            background-color: #6c757d;
            border-color: #6c757d;
        }
        .btn-primary:hover {
            background-color: #5a6268;
            border-color: #545b62;
        }
    </style>
</head>
<body>

<?php
// Si no existe saldo en sesión, se crea uno aleatorio
if (!isset($_SESSION['saldo'])) {
    $_SESSION['saldo'] = rand(50000, 1000000);
}

$mensaje = '';
if (isset($_POST['destino']) && isset($_POST['monto'])) {
    $destino = $_POST['destino'];
    $monto = intval($_POST['monto']);

    if ($monto > 0 && $monto <= $_SESSION['saldo']) {
        $_SESSION['saldo'] -= $monto;
        $folio = rand(1, 1000000);

        // Guardar la transferencia en el historial
        $_SESSION['historial_transferencias'][] = [
            'destino' => $destino,
            'monto' => $monto,
            'saldo_restante' => $_SESSION['saldo'],
            'folio' => $folio,
            'fecha' => date('Y-m-d H:i:s'),
        ];

        $mensaje = "
              <div class='alert alert-success mt-4'>
                  <h4>¡Transferencia exitosa!</h4>
                  <p>Monto transferido: <strong>₡" . number_format($monto, 0, '', '.') . "</strong></p>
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
// Limpiar sesión cuando el usuario cierra sesión
if (isset($_GET['logout'])) {
    session_unset();
    session_destroy();//Y se borra tod0 los datos
    header("Location: /ProyectosXammp/ProyectoF/MVC/"); // Redirigir al inicio
    exit();
}
?>

<div class="container">
    <h2 class="title">Transferencia SINPE</h2>

    <!-- Mostrar saldo disponible -->
    <div class="saldo" id="saldoActual">
        Saldo disponible: ₡<?php echo number_format($_SESSION['saldo'], 0, '', '.'); ?>
    </div>

    <!-- Formulario de transferencia -->
    <form action="" method="POST">
        <div class="mb-3">
            <label for="destino" class="form-label">Número de cuenta destino</label>
            <input type="text" class="form-control" id="destino" name="destino" placeholder="Ej. 12345678" required>
        </div>

        <div class="mb-3">
            <label for="monto" class="form-label">Monto a transferir</label>
            <input type="number" class="form-control" id="monto" name="monto" placeholder="Ej. 5000" required>
        </div>

        <button type="submit" class="btn btn-primary w-100">Realizar Transferencia</button>
    </form>

    <!-- Mostrar mensaje si hay -->
    <?php echo $mensaje; ?>

    <a href="MenuATM.php" class="btn btn-secondary mt-3">Volver al Menú</a>

    <!-- Mostrar historial de transferencias -->
    <?php if (!empty($_SESSION['historial_transferencias'])): ?>
        <h4 class="mt-5">Historial de Transferencias</h4>
        <ul class="list-group mt-3 text-start">
            <?php foreach (array_reverse($_SESSION['historial_transferencias']) as $transferencia): ?>
                <li class="list-group-item">
                    <strong>Destino:</strong> <?php echo $transferencia['destino']; ?> |
                    <strong>Monto:</strong> ₡<?php echo number_format($transferencia['monto'], 0, '', '.'); ?> |
                    <strong>Saldo restante:</strong> ₡<?php echo number_format($transferencia['saldo_restante'], 0, '', '.'); ?> |
                    <strong>Folio:</strong> <?php echo $transferencia['folio']; ?> |
                    <strong>Fecha:</strong> <?php echo $transferencia['fecha']; ?>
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

<script>
    // Opcional: Generar saldo aleatorio solo para mostrar el saldo
    function generarSaldo() {
        const saldo = Math.floor(Math.random() * (1000000 - 100000 + 1)) + 100000;
        const saldoFormateado = saldo.toLocaleString('es-CR');
        document.getElementById('saldoActual').textContent = `Saldo disponible: ₡${saldoFormateado}`;
    }

    // Se puede activar esta función para mostrar un saldo aleatorio al cargar la página (para demostración)
    // generarSaldo();
</script>

</body>
</html>

<?php session_start(); ?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Consultar Saldo</title>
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
// Verificar si el saldo está disponible en la sesión
if (!isset($_SESSION['saldo'])) {
    $_SESSION['saldo'] = 0; // Si no existe el saldo, lo inicializa a 0
}
?>

<div class="container text-center">
    <div class="card p-4">

        <!-- Mostrar saldo actual -->
        <div class="saldo-box text-success">
            Saldo disponible: ₡<?php echo number_format($_SESSION['saldo'], 0, '', '.'); ?>
        </div>

        <a href="MenuATM.php" class="btn btn-secondary mt-3">Volver al Menú</a>

    </div>
</div>

</body>
</html>

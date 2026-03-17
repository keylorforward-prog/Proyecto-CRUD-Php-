<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Retirar Dinero</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-white d-flex flex-column align-items-center justify-content-center vh-100">

<div class="text-center">
    <h1 class="mb-5">Retirar Dinero</h1>

    <div class="card p-4 shadow-lg" style="width: 22rem;">
        <form action="index.php?controller=Cuenta&action=procesarRetiro" method="POST">
            <div class="mb-3">
                <label for="monto" class="form-label">Monto a Retirar</label>
                <input type="number" class="form-control" id="monto" name="monto" min="0" required>
            </div>
            <button type="submit" class="btn btn-success w-100">Retirar</button>
            <a href="index.php?controller=Cuenta&action=mostrarMenu" class="btn btn-secondary w-100 mt-3">Cancelar</a>
        </form>
    </div>
</div>

</body>
</html>

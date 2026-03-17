<?php
require_once(__DIR__ . '/../Modelo/Conexion.php');
require_once(__DIR__ . '/../Modelo/Entidades/Cuenta.php');
require_once(__DIR__ . '/../Modelo/Metodos/CuentaM.php');

// Generar número de tarjeta de crédito simulado
function generarNumeroTarjeta() {
    $numeroTarjeta = '';
    for ($i = 0; $i < 16; $i++) {
        $numeroTarjeta .= rand(0, 9); // Genera un número aleatorio entre 0 y 9
    }
    return $numeroTarjeta;
}

// Insertar si se envió el formulario
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['crear'])) {
    $pinAleatorio = rand(100, 999);  // Genera un número aleatorio de 3 dígitos

    // Validar que la cédula sea de al menos 9 dígitos
    $cedula = $_POST['cedula'];
    if (strlen($cedula) < 9) {
        echo "<p style='color:red;'>La cédula debe tener al menos 9 números.</p>";
    } else {
        // Generar un número de tarjeta de 16 dígitos
        $numeroTarjeta = generarNumeroTarjeta();

        // Crear una nueva cuenta con el número de tarjeta generado, el PIN generado y saldo
        $c = new Cuenta();
        $c->setCedula($cedula);
        $c->setPIN($pinAleatorio);
        $c->setId($numeroTarjeta);
        $c->setSaldo($_POST['saldo']); // NUEVO: Saldo desde formulario

        // Instanciar la clase CuentaM para insertar la nueva cuenta
        $metodo = new CuentaM();
        if ($metodo->Nuevo($c)) {
            echo "<p style='color:green;'> Cuenta creada correctamente con número de tarjeta: $numeroTarjeta, PIN: $pinAleatorio y saldo: ₡{$_POST['saldo']}</p>";
        } else {
            echo "<p style='color:red;'> Error al crear cuenta</p>";
        }
    }
}

// Borrado lógico
if (isset($_GET['borrar'])) {
    $metodo = new CuentaM();
    $metodo->BorradoLogico($_GET['borrar']);
}

// Reactivar
if (isset($_GET['activar'])) {
    $metodo = new CuentaM();
    $metodo->ActivarBorradoLogico($_GET['activar']);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Crear Tarjeta</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
<div class="container">
    <h2>Crear Nueva Tarjeta</h2>
    <form method="POST" class="mb-4">
        <div class="mb-3">
            <label for="cedula" class="form-label">Cédula:</label>
            <input type="number" name="cedula" class="form-control" placeholder="Mínimo 9 números" required>
        </div>
        <div class="mb-3">
            <label for="pin" class="form-label">PIN:</label>
            <input type="number" name="pin" class="form-control" placeholder="Generado automáticamente"
                   value="<?php echo isset($pinAleatorio) ? $pinAleatorio : ''; ?>" readonly required>
        </div>
        <div class="mb-3">
            <label for="saldo" class="form-label">Saldo Inicial:</label>
            <input type="number" name="saldo" class="form-control" placeholder="Ingrese el saldo inicial" required>
        </div>
        <button type="submit" name="crear" class="btn btn-primary">Crear Tarjeta</button>
    </form>

    <h3>Lista de Tarjetas</h3>
    <table class="table table-bordered">
        <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Cédula</th>
            <th>PIN</th>
            <th>Saldo</th>
            <th>Estado</th>
            <th>Acciones</th>
        </tr>
        </thead>
        <tbody>
        <?php
        // Mostrar las cuentas en la base de datos
        $metodo = new CuentaM();
        $cuentas = $metodo->BuscarTodos();

        if ($cuentas) {
            foreach ($cuentas as $cuenta) {
                echo "<tr>";
                echo "<td>".$cuenta->getId()."</td>";
                echo "<td>".$cuenta->getCedula()."</td>";
                echo "<td>".$cuenta->getPIN()."</td>";
                echo "<td>₡".$cuenta->getSaldo()."</td>"; // NUEVO: mostrar saldo
                echo "<td>".($cuenta->getEstado() == '1' ? "Activa" : "Inactiva")."</td>";
                echo "<td>";
                if ($cuenta->getEstado() == '1') {
                    echo "<a href='?borrar=".$cuenta->getId()."' class='btn btn-danger btn-sm'>Desactivar</a>";
                } else {
                    echo "<a href='?activar=".$cuenta->getId()."' class='btn btn-success btn-sm'>Activar</a>";
                }
                echo "</td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='6'>No hay cuentas registradas.</td></tr>";
        }
        ?>
        </tbody>
    </table>
</div>
</body>
</html>



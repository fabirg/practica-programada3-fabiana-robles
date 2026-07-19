<?php

    session_start();

    if (!isset($_SESSION['transacciones'])) {
        $_SESSION['transacciones'] = [
            ["id" => 1, "descripcion" => "Supermercado Automercado", "monto" => 60],
            ["id" => 2, "descripcion" => "Gasolinera UNO", "monto" => 40],
            ["id" => 3, "descripcion" => "Restaurante Spoon", "monto" => 30],
            ["id" => 4, "descripcion" => "Tienda de skin care", "monto" => 70],
            ["id" => 5, "descripcion" => "Farmacia La Bomba", "monto" => 20]
        ];
    }

    function registrarTransaccion($descripcion, $monto) {
        $siguienteId = count($_SESSION['transacciones']) + 1;
        
        $transaccion = [
            "id" => $siguienteId,
            "descripcion" => $descripcion,
            "monto" => floatval($monto)
        ];
        
        array_push($_SESSION['transacciones'], $transaccion);
    }

    $montoContado = 0;
    $montoConInteres = 0;
    $cashBack = 0;
    $montoFinal = 0;
    $estadoCuentaTexto = "";

    function generarEstadoDeCuenta() {
        global $montoContado, $montoConInteres, $cashBack, $montoFinal, $estadoCuentaTexto;

        $montoContado = 0;
        $detalleTransacciones = "";

        foreach ($_SESSION['transacciones'] as $t) {
            $montoContado = $montoContado + $t['monto'];
            $detalleTransacciones .= "ID: " . $t['id'] . " - " . $t['descripcion'] . " - $" . number_format($t['monto'], 2) . "\n";
        }

        $porcentajeInteres = 2.6;
        $porcentajeCashback = 0.1;

        $montoConInteres = $montoContado + ($montoContado * ($porcentajeInteres / 100));
        $cashBack = $montoContado * ($porcentajeCashback / 100);
        $montoFinal = $montoConInteres - $cashBack;

        $estadoCuentaTexto = "===== ESTADO DE CUENTA - TARJETA DE CREDITO =====\n\n";
        $estadoCuentaTexto .= "Detalle de transacciones:\n";
        $estadoCuentaTexto .= $detalleTransacciones;
        $estadoCuentaTexto .= "\n";
        $estadoCuentaTexto .= "Monto total de contado: $" . number_format($montoContado, 2) . "\n";
        $estadoCuentaTexto .= "Monto total con interes (2.6%): $" . number_format($montoConInteres, 2) . "\n";
        $estadoCuentaTexto .= "Cash back aplicado (0.1%): $" . number_format($cashBack, 2) . "\n";
        $estadoCuentaTexto .= "Monto final a pagar: $" . number_format($montoFinal, 2) . "\n";

        $archivo = fopen("estado_cuenta.txt", "w");
        fwrite($archivo, $estadoCuentaTexto);
        fclose($archivo);
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $descripcion = $_POST['descripcion'] ?? '';
        $monto = $_POST['monto'] ?? 0;

        if (!empty($descripcion) && $monto > 0) {
            registrarTransaccion($descripcion, $monto);
        }
        
        header('Location: estado_cuenta.php');
        exit;
    }

    generarEstadoDeCuenta();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Estado de Cuenta - Tarjeta de Credito</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="./css/style.css">
</head>
<body>

    <div class="container py-5">
        <h1 class="text-center mb-5 fw-bold">Estado de Cuenta - Tarjeta de Credito</h1>

        <div class="card-custom mb-4">
            <h3 class="mb-3 fw-bold">Registrar Nueva Transaccion</h3>
            <form id="frmTransaccion" method="POST" action="estado_cuenta.php" class="row g-3">
                <div class="col-md-6">
                    <label for="descripcion" class="form-label fw-semibold">Descripcion:</label>
                    <input type="text" class="form-control" id="descripcion" name="descripcion" placeholder="Ej. Pago de comida" required>
                </div>
                <div class="col-md-4">
                    <label for="monto" class="form-label fw-semibold">Monto ($):</label>
                    <input type="number" step="0.01" class="form-control" id="monto" name="monto" placeholder="0.00" required>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100 py-2">Agregar</button>
                </div>
            </form>
        </div>

        <div class="card-custom mb-4">
            <h3 class="mb-3 fw-bold">Detalle de transacciones</h3>
            <table class="table table-bordered mb-0">
                <thead>
                    <tr class="table-dark">
                        <th>ID</th>
                        <th>Descripcion</th>
                        <th class="text-end">Monto</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($_SESSION['transacciones'] as $t) { ?>
                        <tr>
                            <td><?= $t['id'] ?></td>
                            <td><?= htmlspecialchars($t['descripcion']) ?></td>
                            <td class="text-end">$<?= number_format($t['monto'], 2) ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>

        <section class="cards row g-4">
            <div class="col-md-3">
                <div class="card-custom text-center">
                    <h3>Monto de contado</h3>
                    <p class="fs-4 fw-bold mb-0 text-secondary">$<?= number_format($montoContado, 2) ?></p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card-custom text-center">
                    <h3>Con interes (2.6%)</h3>
                    <p class="fs-4 fw-bold mb-0 text-danger">$<?= number_format($montoConInteres, 2) ?></p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card-custom text-center">
                    <h3>Cash back (0.1%)</h3>
                    <p class="fs-4 fw-bold mb-0 text-success">$<?= number_format($cashBack, 2) ?></p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card-custom text-center card-final">
                    <h3>Monto final a pagar</h3>
                    <p class="fs-4 fw-bold mb-0">$<?= number_format($montoFinal, 2) ?></p>
                </div>
            </div>
        </section>

        <p id="msgArchivo" class="text-muted text-center mt-4">
            Se genero el achivo <strong>estado_cuenta.txt</strong> con este mismo detalle.
        </p>
    </div>

    <script src="./js/main.js"></script>
</body>
</html>
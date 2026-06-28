<?php
/* ============================================================
   PARQUEADERO - PLAN DE MEJORAMIENTO
   ============================================================ */

// Configurar zona horaria de Colombia
date_default_timezone_set('America/Bogota');

// DECLARAR Variable con la tarifa por hora

$tarifa_hora = 2950;
$hora_actual = date('H:i:s');
// Incluir la conexión a la Base de Datos
require_once __DIR__ . '/conexion/config.php';
$db = new Database();
$pdo = $db->conectar();

// Variables para mostrar mensajes
$mensaje = '';
$tipo_mensaje = ''; // success, danger, warning

// Procesar el formulario cuando se envía
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Obtener la acción y la placa del formulario
    $accion = $_POST['accion'] ?? '';
    $placa = strtoupper(trim($_POST['placa'] ?? ''));
    
    // Validar que la placa no esté vacía
    if ($placa === '') {
        $mensaje = 'La placa no puede estar vacía.';
        $tipo_mensaje = 'danger';
    } else {
        
        // Buscar si la placa tiene un registro activo (sin hora de salida)
        $sql_buscar = "SELECT id, placa, hora_entrada FROM ingreso_garcia WHERE placa = :placa AND hora_salida IS NULL LIMIT 1";
        $stmt_buscar = $pdo->prepare($sql_buscar);
        $stmt_buscar->execute(['placa' => $placa]);
        $registro_activo = $stmt_buscar->fetch(PDO::FETCH_ASSOC);
        
        // Hora actual de Colombia
        $hora_actual = date('Y-m-d H:i:s');
        
        // ===== REGISTRAR ENTRADA =====
        if ($accion === 'entrada') {
            
            // Si ya hay un registro activo para esa placa
            if ($registro_activo) {

                // Calcular horas y valor a pagar
                $hora_entrada = strtotime($registro_activo['hora_entrada']);
                $hora_salida = strtotime($hora_actual);
                $diferencia_segundos = $hora_salida - $hora_entrada;
                $horas = ceil($diferencia_segundos / 3600);
                if ($horas < 1) $horas = 1;
                $valor = $horas * $tarifa_hora;
                
                // Actualizar el registro con la hora de salida y valor
                $sql_update = "UPDATE ingreso_garcia SET hora_salida = :salida, valor = :valor WHERE id = :id";
                $stmt_update = $pdo->prepare($sql_update);
                $stmt_update->execute([
                    'salida' => $hora_actual,
                    'valor' => $valor,
                    'id' => $registro_activo['id']
                ]);
                
                $mensaje = "⚠️ Salida automática aplicada a la placa <b>$placa</b>. "
                         . "Horas: $horas - Valor: <b>\$" . number_format($valor, 0, ',', '.') . "</b>. "
                         . "No puede ingresar de nuevo sin registrar salida.";
                $tipo_mensaje = 'warning';
                
            } else {
                // No hay registro activo, registrar nueva entrada
                $sql_insert = "INSERT INTO ingreso_garcia (placa, hora_entrada) VALUES (:placa, :entrada)";
                $stmt_insert = $pdo->prepare($sql_insert);
                $stmt_insert->execute([
                    'placa' => $placa,
                    'entrada' => $hora_actual
                ]);
                
                $mensaje = "✅ Entrada registrada para la placa <b>$placa</b>.";
                $tipo_mensaje = 'success';
            }
        }
        
        // ===== REGISTRAR SALIDA =====
        if ($accion === 'salida') {
            
            // Si no hay registro activo
            if (!$registro_activo) {
                $mensaje = " No hay registro activo para la placa <b>$placa</b>.";
                $tipo_mensaje = 'danger';
            } else {
                
                // Calcular horas y valor a pagar
                $hora_entrada = strtotime($registro_activo['hora_entrada']);
                $hora_salida = strtotime($hora_actual);
                $diferencia_segundos = $hora_salida - $hora_entrada;
                $horas = ceil($diferencia_segundos / 3600);
                if ($horas < 1) $horas = 1;
                $valor = $horas * $tarifa_hora;
                
                // Actualizar el registro con la hora de salida y valor
                $sql_update = "UPDATE ingreso_garcia SET hora_salida = :salida, valor = :valor WHERE id = :id";
                $stmt_update = $pdo->prepare($sql_update);
                $stmt_update->execute([
                    'salida' => $hora_actual,
                    'valor' => $valor,
                    'id' => $registro_activo['id']
                ]);
                
                $mensaje = "🚗 Salida registrada para <b>$placa</b>. "
                         . "Horas: $horas - Total a pagar: <b>\$" . number_format($valor, 0, ',', '.') . "</b>";
                $tipo_mensaje = 'success';
            }
        }
    }
}

// Consultar los últimos 10 registros para mostrarlos en el index
$sql_registros = "SELECT id, placa, hora_entrada, hora_salida, valor FROM ingreso_garcia ORDER BY id DESC LIMIT 10";
$stmt_registros = $pdo->query($sql_registros);
$registros = $stmt_registros->fetchAll(PDO::FETCH_ASSOC);

// Contar vehículos activos (sin hora de salida) para mostrarlos el index
$sql_activos = "SELECT COUNT(*) as total FROM ingreso_garcia WHERE hora_salida IS NULL";
$stmt_activos = $pdo->query($sql_activos);
$vehiculos_activos = $stmt_activos->fetch(PDO::FETCH_ASSOC)['total'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style/css/bootstrap.min.css">
    <link rel="stylesheet" href="style/styles.css">
    <title>PARQUEADERO ALEJANDRO GARCIA GARCIA</title>
</head>
<body>

<!-- Barra de navegación -->
<nav class="navbar navbar-expand-lg navbar-custom">
    <div class="container">
        <a class="navbar-brand text-white fw-bold" href="#">
            <i class="bi bi-p-circle-fill text-primary"></i>
            Parqueadero <span class="text-primary">PRO</span>
        </a>
        <span class="tarifa-badge d-none d-md-inline">
            <i class="bi bi-cash-coin"></i> Tarifa: $<?= number_format($tarifa_hora, 0, ',', '.') ?>/hora
        </span>
    </div>
</nav>

<!-- Contenido principal -->
<div class="container py-4">

    <!-- Tarjetas de estadísticas -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="stat-card">
                //MUESTA LOS VEHICULOS QUE HAN INGRESADO
                <div class="number"><?= $vehiculos_activos ?></div>
                <div class="label">Vehículos activos</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card">
                // MOSTRAR LA HORA ACTUAL
                <div class="number"><?= $hora_actual ?></div>
                <div class="label">Hora actual (COL)</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card">
                    //MOSTRAR LA TARIFA POR HORA
                <div class="number">$<?= number_format($tarifa_hora, 0, ',', '.') ?></div>
                <div class="label">Tarifa por hora</div>
            </div>
        </div>
    </div>

    <!-- Mostrar mensajes -->
    <?php if ($mensaje): ?>
        <div class="alert alert-<?= $tipo_mensaje ?> alert-dismissible fade show" role="alert">
            <?= $mensaje ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="row g-4">

        <!-- Formulario de entrada -->
        <div class="col-lg-6">
            <div class="card card-custom h-100">
                <div class="card-header text-white">
                    <h5 class="mb-0">
                        <i class="bi bi-box-arrow-in-right"></i> Registrar Entrada
                    </h5>
                </div>
                <div class="card-body">
                    <p class="text-light opacity-75">
                        Ingrese la placa del vehículo. Si ya tiene un registro activo, 
                        se aplicará salida automática.
                    </p>
                    <form method="POST" action="">
                        <input type="hidden" name="accion" value="entrada">
                        <div class="mb-3">
                            <label for="placaEntrada" class="form-label text-light">Placa del vehículo</label>
                            <input type="text"
                                   class="form-control form-control-custom"
                                   id="placaEntrada"
                                   name="placa"
                                   placeholder="ABC-123"
                                   maxlength="10"
                                   required>
                        </div>
                        <button type="submit" class="btn btn-entrada w-100">
                            <i class="bi bi-plus-circle"></i> Registrar Entrada
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Formulario de salida -->
        <div class="col-lg-6">
            <div class="card card-custom h-100">
                <div class="card-header text-white">
                    <h5 class="mb-0">
                        <i class="bi bi-box-arrow-right"></i> Registrar Salida
                    </h5>
                </div>
                <div class="card-body">
                    <p class="text-light opacity-75">
                        Ingrese la placa del vehículo que sale. El sistema calculará 
                        automáticamente el tiempo y el valor a pagar.
                    </p>
                    <form method="POST" action="">
                        <input type="hidden" name="accion" value="salida">
                        <div class="mb-3">
                            <label for="placaSalida" class="form-label text-light">Placa del vehículo</label>
                            <input type="text"
                                   class="form-control form-control-custom"
                                   id="placaSalida"
                                   name="placa"
                                   placeholder="ABC-123"
                                   maxlength="10"
                                   required>
                        </div>
                        <button type="submit" class="btn btn-salida w-100">
                            <i class="bi bi-dash-circle"></i> Registrar Salida
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabla de registros -->
    <div class="card card-custom mt-4">
        <div class="card-header text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                <i class="bi bi-table"></i> Últimos 10 registros
            </h5>
            <span class="badge bg-primary"><?= count($registros) ?> registros</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-custom mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Placa</th>
                            <th>Entrada</th>
                            <th>Salida</th>
                            <th>Estado</th>
                            <th class="text-end">Valor</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($registros)): ?>
                            <tr>
                                <td colspan="6" class="text-center py-4 text-light opacity-75">
                                    No hay registros aún.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($registros as $i => $r): ?>
                                <tr>
                                    <td><?= $i + 1 ?></td>
                                    <td>
                                        <span class="fw-bold text-primary">
                                            <?= htmlspecialchars($r['placa']) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <i class="bi bi-arrow-down-circle text-success"></i>
                                        <?= date('d/m/Y H:i', strtotime($r['hora_entrada'])) ?>
                                    </td>
                                    <td>
                                        <?php if ($r['hora_salida']): ?>
                                            <i class="bi bi-arrow-up-circle text-danger"></i>
                                            <?= date('d/m/Y H:i', strtotime($r['hora_salida'])) ?>
                                        <?php else: ?>
                                            <span class="text-warning">—</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($r['hora_salida']): ?>
                                            <span class="badge badge-salida">SALIDA</span>
                                        <?php else: ?>
                                            <span class="badge badge-activo">ACTIVO</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-end">
                                        <?php if ($r['valor']): ?>
                                            <span class="fw-bold text-success">
                                                $<?= number_format($r['valor'], 0, ',', '.') ?>
                                            </span>
                                        <?php else: ?>
                                            <span class="text-muted">—</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<!-- Footer -->
<footer class="footer-custom text-center">
    <div class="container">
        <i class="bi bi-p-circle-fill text-primary"></i>
        Parqueadero PRO &copy; <?= date('Y') ?> — Sistema de control vehicular
    </div>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Forzar mayúsculas en los campos de placa
    document.querySelectorAll('input[name="placa"]').forEach(input => {
        input.addEventListener('input', e => {
            e.target.value = e.target.value.toUpperCase();
        });
    });
</script>

</body>
</html>
<?php
/* ============================================================
   PARQUEADERO - PLAN DE MEJORAMIENTO
   ============================================================ */

// Configurar zona horaria de Colombia


// DECLARAR Variable con la tarifa por hora


// Incluir la conexión a la Base de Datos de conexión 

// Variables para mostrar mensajes
$mensaje = '';
$tipo_mensaje = ''; // success, danger, warning

// Procesar el formulario cuando se envía
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Obtener la acción y la placa del formulario
    $accion = $_POST['?????'] ?? '';
    $placa = strtoupper(trim($_POST['placa'] ?? ''));
    
    // Validar que la placa no esté vacía
    if ($placa === '') {
        $mensaje = 'La placa no puede estar vacía.';
        $tipo_mensaje = 'danger';
    } else {
        
        // Buscar si la placa tiene un registro activo (sin hora de salida)
        $sql_buscar = "SELECT ???????";
        $stmt_buscar = $pdo->prepare($sql_buscar);
        $stmt_buscar->execute([?????]);
        $registro_activo = $stmt_buscar->fetch(PDO::FETCH_ASSOC);
        
        // Hora actual de Colombia
        $hora_actual = date('???????');
        
        // ===== REGISTRAR ENTRADA =====
        if ($accion === '??????') {
            
            // Si ya hay un registro activo para esa placa
            if ($registro_activo) {
                
                // Calcular horas y valor a pagar
                $hora_entrada = strtotime($registro_activo['????????']);
                $hora_salida = strtotime($hora_actual);
                $diferencia_segundos = $hora_salida - $hora_entrada;
                $horas = ceil($diferencia_segundos / 3600);
                if ($horas < 1) $horas = 1;
                $valor = $horas * $tarifa_hora;
                
                // Actualizar el registro con la hora de salida y valor
                $sql_update = "??????";
                $stmt_update = $pdo->prepare($sql_update);
                $stmt_update->execute([
                    'salida' => ??????,
                    'valor' => ???????,
                    'id' => $registro_activo['?????']
                ]);
                
                $mensaje = "⚠️ Salida automática aplicada a la placa <b>$placa</b>. "
                         . "Horas: $horas - Valor: <b>\$" . number_format($valor, 0, ',', '.') . "</b>. "
                         . "No puede ingresar de nuevo sin registrar salida.";
                $tipo_mensaje = 'warning';
                
            } else {
                // No hay registro activo, registrar nueva entrada
                $sql_insert = "????????";
                $stmt_insert = $pdo->prepare($sql_insert);
                $stmt_insert->execute([
                    'placa' => ?????,
                    'entrada' => ?????????
                ]);
                
                $mensaje = "✅ Entrada registrada para la placa <b>$placa</b>.";
                $tipo_mensaje = 'success';
            }
        }
        
        // ===== REGISTRAR SALIDA =====
        if ($accion === '???????') {
            
            // Si no hay registro activo
            if (!$registro_activo) {
                $mensaje = " No hay registro activo para la placa <b>$placa</b>.";
                $tipo_mensaje = 'danger';
            } else {
                
                // Calcular horas y valor a pagar
                $hora_entrada = strtotime($registro_activo['??????']);
                $hora_salida = strtotime($hora_actual);
                $diferencia_segundos = $hora_salida - $hora_entrada;
                $horas = ceil($diferencia_segundos / 3600);
                if ($horas < 1) $horas = 1;
                $valor = $horas * $tarifa_hora;
                
                // Actualizar el registro con la hora de salida y valor
                $sql_update = "????????";
                $stmt_update = $pdo->prepare($sql_update);
                $stmt_update->execute([
                    'salida' => ???????,
                    'valor' => ??????,
                    'id' => $registro_activo['????']
                ]);
                
                $mensaje = "🚗 Salida registrada para <b>$placa</b>. "
                         . "Horas: $horas - Total a pagar: <b>\$" . number_format($valor, 0, ',', '.') . "</b>";
                $tipo_mensaje = 'success';
            }
        }
    }
}

// Consultar los últimos 10 registros para mostrarlos en el index
$sql_registros = "?????????";
$stmt_registros = $pdo->query($sql_registros);
$registros = $stmt_registros->fetchAll(PDO::FETCH_ASSOC);

// Contar vehículos activos (sin hora de salida) para mostrarlos el index
$sql_activos = "?????????";
$stmt_activos = $pdo->query($sql_activos);
$vehiculos_activos = $stmt_activos->fetch(PDO::FETCH_ASSOC)['total'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    // COLOCAR EN EL TITULO "PARQUEADERO SUS NOMBRES COMPLETOS"
    
    <title></title>
    
    <!-- Bootstrap 5 -->
    // VINCULAR BOOTSTRAP CSS LOCALMENTE
    // VINCULAR BOOTSTRAP ICONS CSS CON LA RUTA EN INTERNET.
    // VINCULAR LOS ESTILOS CSS EN UNA CARPETA INDEPENDIENTE LLAMADA STYLE
    //VINCULAR LA IMAGEN ENTREGADA COMO FONDO
    // APLIQUE AL HOVER DEL BOTON DE REGISTRA SALIDA COLOR BOTON #c4dc26, #0d0f6 Y A LA LETRA #080202
    // APLIQUE AL BOTON DE REGISTRAR ENTRADA COLOR DEL BORON  #f3a847, #4d83e6 Y A LA LETRA #0c0c5c
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, sans-serif;
            min-height: 100vh;
            background: linear-gradient(rgba(15, 23, 42, 0.75), rgba(15, 23, 42, 0.85)),
                        url('??????') center/cover no-repeat fixed;
            color: #fff;
        }
        
        .navbar-custom {
            background: rgba(15, 23, 42, 0.95) !important;
            box-shadow: 0 2px 12px rgba(0,0,0,0.4);
        }
        
        .card-custom {
            background: rgba(30, 41, 59, 0.85);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 14px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.35);
        }
        
        .card-custom .card-header {
            background: rgba(13, 110, 253, 0.25);
            border-bottom: 1px solid rgba(255,255,255,0.1);
            border-radius: 14px 14px 0 0 !important;
        }
        
        .stat-card {
            background: rgba(13, 110, 253, 0.2);
            border: 1px solid rgba(13, 110, 253, 0.4);
            border-radius: 12px;
            padding: 18px;
            text-align: center;
        }
        
        .stat-card .number {
            font-size: 2.2rem;
            font-weight: 700;
            color: #60a5fa;
        }
        
        .stat-card .label {
            font-size: 0.9rem;
            color: #cbd5e1;
            text-transform: uppercase;
        }
        
        .form-control-custom {
            background: rgba(255,255,255,0.08);
            border: 1px solid rgba(255,255,255,0.2);
            color: #fff;
            border-radius: 8px;
            padding: 12px 16px;
            font-size: 1.1rem;
            text-transform: uppercase;
        }
        
        .form-control-custom:focus {
            background: rgba(255,255,255,0.15);
            border-color: #60a5fa;
            color: #fff;
        }
        
        .form-control-custom::placeholder {
            color: #94a3b8;
        }
        
        .btn-entrada {
            background: linear-gradient(135deg, #10b981, #059669);
            border: none;
            color: #fff;
            font-weight: 600;
            padding: 12px 24px;
            border-radius: 8px;
        }
        
        .btn-entrada:hover {
            background: linear-gradient(135deg, #059669, #047857);
            color: #fff;
        }
        
        .btn-salida {
            background: linear-gradient(135deg, #ef4444, #dc2626);
            border: none;
            color: #fff;
            font-weight: 600;
            padding: 12px 24px;
            border-radius: 8px;
        }
        
        .btn-salida:hover {
            background: linear-gradient(135deg, #dc2626, #b91c1c);
            color: #fff;
        }
        
        .table-custom {
            color: #e2e8f0;
        }
        
        .table-custom thead {
            background: rgba(13, 110, 253, 0.3);
        }
        
        .table-custom th {
            border: none;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.85rem;
        }
        
        .table-custom td {
            border-color: rgba(255,255,255,0.08);
        }
        
        .badge-activo {
            background: #f59e0b;
            color: #000;
        }
        
        .badge-salida {
            background: #10b981;
            color: #fff;
        }
        
        .tarifa-badge {
            background: rgba(96,165,250,0.2);
            border: 1px solid rgba(96,165,250,0.5);
            color: #93c5fd;
            padding: 6px 14px;
            border-radius: 20px;
            font-weight: 600;
        }
        
        .footer-custom {
            background: rgba(15, 23, 42, 0.9);
            border-top: 1px solid rgba(255,255,255,0.1);
            padding: 16px 0;
            margin-top: 40px;
            color: #94a3b8;
        }
    </style>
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
                <div class="number"><?= ????????? ?></div>
                <div class="label">Hora actual (COL)</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card">
                    //MOSTRAR LA TARIFA POR HORA
                <div class="number">$<?= number_format(?????, 0, ',', '.') ?></div>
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
                                        <?php if ($r['valor_pagar']): ?>
                                            <span class="fw-bold text-success">
                                                $<?= number_format($r['valor_pagar'], 0, ',', '.') ?>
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
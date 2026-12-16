<?php 
$view = isset($_GET['page']) ? $_GET['page'] : 'dashboard'; 

function tienePermiso($rolRequerido) {
    $rolActual = $_SESSION['CodRol'] ?? 2; 
    return $rolActual <= $rolRequerido; 
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Empresa X</title>

    <!--<link rel="icon" type="image/png" href="public/img/IconoTorre.png">-->
    <link rel="icon" type="image/png" href="">
    <link rel="stylesheet" href="public/css/variables.css">  
    <link rel="stylesheet" href="public/css/layout.css">
    <link rel="stylesheet" href="public/css/main.css"> 
    <link rel="stylesheet" href="public/css/components.css">
    <link rel="stylesheet" href="public/css/hero.css">
    <link rel="stylesheet" href="public/css/search.css">
    <link rel="stylesheet" href="public/css/formulario.css"> 
    <link rel="stylesheet" href="public/css/modals.css"> 
    <link rel="stylesheet" href="public/css/responsive.css">
    <link rel="stylesheet" href="public/css/dashboard.css"> 

    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@24,400,0,0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2.0.0"></script>
</head>

<body class="dashboard-grid">

    <aside class="sidebar">
        <div class="user-profile"></div>
        <div class="sidebar-header">
            <!--<img src="public/img/LogoConSlogan2.webp" alt="Logo" class="sidebar-logo">-->
            <img src="EverTech" alt="Logo" class="sidebar-logo">
            <p>SISTEMA DE ACTIVOS</p>
        </div>
        <nav class="sidebar-menu">
            <a href="index.php?page=dashboard" class="<?= ($view == 'dashboard') ? 'active' : '' ?>"><i class="fa-solid fa-house"></i> Inicio</a>
            <a href="index.php?page=assets" class="<?= ($view == 'assets') ? 'active' : '' ?>"><i class="fa-solid fa-boxes-stacked"></i> Inventario</a>
            <a href="index.php?page=transfers" class="<?= ($view == 'transfers') ? 'active' : '' ?>"><i class="fa-solid fa-exchange-alt"></i> Traspasos</a>
            <a href="index.php?page=maintenance" class="<?= ($view == 'maintenance') ? 'active' : '' ?>"><i class="fa-solid fa-wrench"></i> Mantenimiento</a>
            <a href="index.php?page=users" class="<?= ($view == 'users') ? 'active' : '' ?>"><i class="fa-solid fa-users-gear"></i> Usuarios</a>
            <div class="menu-item">
                <a href="index.php?page=logout" class="btn-logout-icon"><i class="fa-solid fa-power-off"></i> <span>Cerrar Sesión</span></a>
            </div>
        </nav>
        <div class="sidebar-footer"><p>Visita nuestras oficinas de <b>Empresa X</b></p></div>
    </aside>

    <section class="main-content">
        <header class="top-nav">
            <button class="menu-toggle" id="menu-toggle"><span class="material-symbols-rounded">menu</span></button>
        </header>

        <?php if (($_SESSION['modo_demo'] ?? false) === true): ?>
            <div role="status" style="margin:12px 20px; padding:10px 14px; border-radius:8px; background:#fff4d6; color:#664d03;">
                Modo Demo Activo (Solo Lectura) — Los cambios en la base de datos están deshabilitados
                <a href="index.php?page=logout" style="margin-left:10px; color:inherit; font-weight:600;">Salir</a>
            </div>
        <?php endif; ?>
        <?php if (isset($_GET['demo_error'])): ?>
            <div role="alert" style="margin:12px 20px; padding:10px 14px; border-radius:8px; background:#fde2e2; color:#842029;">
                Acción no permitida: estás navegando en Modo Demo de solo lectura
            </div>
        <?php endif; ?>
        
        <div class="content-wrapper">
            <?php 
            // ========================================================
            // ENRUTAMIENTO Y VISTAS
            // ========================================================
            if ($view == 'assets') {
                require_once 'views/inventory/asset-list.php'; 
            } else if ($view == 'locations') {
                require_once 'views/inventory/ubicaciones.php';
            } else if ($view == 'users') {
                require_once 'views/inventory/registro_usuario.php';
            } else if ($view == 'transfers') {
                require_once 'views/inventory/traspasos.php';
            } else if ($view == 'maintenance') {
                require_once 'views/inventory/t_mantenimiento.php';
            } else {

                // ========================================================
                // DASHBOARD ANALÍTICO 
                // ========================================================
                require_once __DIR__ . '/../../src/Inventory/AssetModel.php';
                require_once __DIR__ . '/../../src/Inventory/UsuarioModel.php';
                require_once __DIR__ . '/../../src/Inventory/TraspasoModel.php';
                
                $assetModel = new AssetModel($pdo);
                $usuarioModel = new UsuarioModel($pdo);
                $traspasoModel = new TraspasoModel($pdo);
                
                $listaActivos = $assetModel->obtenerTodos();
                $listaUsuarios = $usuarioModel->listarUsuarios();
                $listaTraspasos = $traspasoModel->obtenerTodos();
                
                // Conteo de KPIs
                $totalActivos = count($listaActivos);
                $totalUsuarios = count($listaUsuarios);
                $totalTraspasos = count($listaTraspasos);
                
                // Calcular el Patrimonio
                $patrimonioTotal = 0;
                foreach($listaActivos as $activo) {
                    $patrimonioTotal += floatval($activo['PrecioCompra'] ?? 0);
                }

                // Procesar datos para Gráfico de Barras
                $categoriasActivos = [];
                foreach($listaActivos as $a) {
                    $nombreArr = explode(' ', trim($a['NombreActivo'] ?? 'Desconocido'));
                    $categoria = strtoupper($nombreArr[0]); 
                    $categoriasActivos[$categoria] = ($categoriasActivos[$categoria] ?? 0) + 1;
                }
                arsort($categoriasActivos); 
                $categoriasActivos = array_slice($categoriasActivos, 0, 6); 

                // Procesar datos para Gráfico de Líneas 
                $traspasosPorMes = [
                    'Ene' => 0, 'Feb' => 0, 'Mar' => 0, 'Abr' => 0, 'May' => 0, 'Jun' => 0,
                    'Jul' => 0, 'Ago' => 0, 'Sep' => 0, 'Oct' => 0, 'Nov' => 0, 'Dic' => 0
                ];
                $mesesNombres = ['01'=>'Ene', '02'=>'Feb', '03'=>'Mar', '04'=>'Abr', '05'=>'May', '06'=>'Jun', '07'=>'Jul', '08'=>'Ago', '09'=>'Sep', '10'=>'Oct', '11'=>'Nov', '12'=>'Dic'];
                foreach($listaTraspasos as $t) {
                    if(!empty($t['FechaTraspaso'])) {
                        $mes = date('m', strtotime($t['FechaTraspaso']));
                        if(isset($mesesNombres[$mes])) {
                            $traspasosPorMes[$mesesNombres[$mes]]++;
                        }
                    }
                }

                // Procesar datos para Gráficos
                $estadosActivos = [];
                foreach($listaActivos as $a) {
                    // Lee el estado real de la BD 
                    $est = ucfirst(strtolower($a['EstadoActivo'] ?? $a['Estado'] ?? 'Sin Estado'));
                    $estadosActivos[$est] = ($estadosActivos[$est] ?? 0) + 1;
                }
                // Procesar datos para Gráfico 
                $sucursalesTraspasos = [];
                foreach($listaTraspasos as $t) {
                    $suc = $t['SucursalActual'] ?? 'No Asignada';
                    $sucursalesTraspasos[$suc] = ($sucursalesTraspasos[$suc] ?? 0) + 1;
                }

                $nombreUsuario = $_SESSION['NombreUsuario'] ?? 'Administrador';
                ?>
                  
                <div class="analytics-container">              
                    <div class="inventory-hero-container">                     
                            
                                <div class="hero-info">
                                    <span class="hero-badge">PANEL DE CONTROL</span>
                                    <h1>
                                        <i class="fa-solid fa-chart-pie icon-pie-chart"></i> 
                                        ¡Bienvenido al sistema, <?= htmlspecialchars($nombreUsuario) ?>!
                                    </h1>
                                    <p>
                                        Este es el Panel de Control Analítico. Desde aquí puedes ver el estado general del activo, revisar valoraciones económicas y monitorear todos los movimientos de Empresa X.
                                    </p>
                                    <div class="hero-guidelines">
                                        <span><i class="fa-solid fa-circle-check icon-sync-check"></i> Sistema Sincronizado</span>
                                        <span><i class="fa-solid fa-calendar-day icon-date"></i> <?= date('d/m/Y') ?></span>
                                    </div>
                                </div>
                    </div>

                    <div class="kpi-row">
                        <div class="kpi-box">
                            <div class="kpi-title">Activos Registrados</div>
                            <div class="kpi-value"><?= $totalActivos ?></div>
                        </div>
                        <div class="kpi-box">
                            <div class="kpi-title">Patrimonio Total (Bs.)</div>
                            <div class="kpi-value"><?= number_format($patrimonioTotal, 0) ?></div>
                        </div>
                        <div class="kpi-box">
                            <div class="kpi-title">Movimientos Históricos</div>
                            <div class="kpi-value"><?= $totalTraspasos ?></div>
                        </div>
                        <div class="kpi-box">
                            <div class="kpi-title">Personal / Usuarios</div>
                            <div class="kpi-value"><?= $totalUsuarios ?></div>
                        </div>
                    </div>

                    <div class="charts-row-full">
                        <div class="chart-card">
                            <div class="chart-card-title">Cantidad de Activos por Categoría</div>
                            <div class="canvas-wrapper">
                                <canvas id="barChart"></canvas>
                            </div>
                        </div>
                    </div>

                    <div class="charts-row-full">
                        <div class="chart-card">
                            <div class="chart-card-title">Flujo de Traspasos en el Año (<?= date('Y') ?>)</div>
                            <div class="canvas-wrapper">
                                <canvas id="lineChart"></canvas>
                            </div>
                        </div>
                    </div>

                    <div class="charts-row">
                        <div class="chart-card">
                            <div class="chart-card-title">Estado Físico del los activos</div>
                            <div class="canvas-wrapper">
                                <canvas id="pieChart1"></canvas>
                            </div>
                        </div>
                        <div class="chart-card">
                            <div class="chart-card-title">Distribución por Sucursal Destino</div>
                            <div class="canvas-wrapper">
                                <canvas id="pieChart2"></canvas>
                            </div>
                        </div>
                    </div>
                </div>

                <script>
                    if (typeof Chart !== 'undefined' && typeof ChartDataLabels !== 'undefined') {
                        Chart.register(ChartDataLabels);
                    }

                    const colorPalette = ['#3498db', '#e74c3c', '#f1c40f', '#2ecc71', '#9b59b6', '#e67e22', '#1abc9c'];
                    
                    function convertirAPlural(palabra) {
                    palabra = String(palabra).trim().toUpperCase(); 
                
                    const excepciones = ['CPU', 'PC', 'UPS', 'DVR', 'USB', 'ROUTER'];
                    if (excepciones.includes(palabra)) { 
                        return palabra + 'S'; 
                    }

                    let ultimaLetra = palabra.charAt(palabra.length - 1);
                    const vocales = ['A', 'E', 'I', 'O', 'U'];

                    if (ultimaLetra === 'S') { 
                        return palabra; 
                    }
                    
                    if (vocales.includes(ultimaLetra)) { 
                        return palabra + 'S';  
                    } else { 
                        return palabra + 'ES'; 
                    }
                }

                    var nombresDesdePHP = <?= json_encode(array_keys($categoriasActivos)) ?>;
                    var etiquetasPlurales = nombresDesdePHP.map(nombre => convertirAPlural(nombre));
          
                    Chart.defaults.devicePixelRatio = Math.max(window.devicePixelRatio || 1, 2); 
                    Chart.defaults.font.family = "'Segoe UI', 'Helvetica Neue', 'Arial', sans-serif";
                    Chart.defaults.font.size = 13;
                    Chart.defaults.font.weight = 'bold';
                    Chart.defaults.color = '#0d315e'; 

                    new Chart(document.getElementById('barChart'), {
                        type: 'bar',
                        data: {
                            labels: etiquetasPlurales, 
                            datasets: [{
                                label: 'Cantidad',
                                data: <?= json_encode(array_values($categoriasActivos)) ?>,
                                backgroundColor: '#3498db',
                                barPercentage: 0.6,
                                borderRadius: 6,
                                borderSkipped: false
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: { display: false },
                                datalabels: {
                                    anchor: 'end',
                                    align: 'bottom', 
                                    color: '#ffffff',
                                    font: { weight: 'bold', size: 25 },
                                    padding: 6
                                }
                            },
                            scales: {
                                y: { 
                                    beginAtZero: true, 
                                    grid: { color: '#e2e8f0' }, 
                                    ticks: { font: { size: 20 } },
                                    grace: '10%'
                                },
                                x: { 
                                    grid: { display: false },
                                    ticks: { font: { size: 20, weight: 'bold' } }
                                }
                            }
                        }
                    });

                    new Chart(document.getElementById('lineChart'), {
                        type: 'line',
                        data: {
                            labels: <?= json_encode(array_keys($traspasosPorMes)) ?>,
                            datasets: [{
                                label: 'Traspasos',
                                data: <?= json_encode(array_values($traspasosPorMes)) ?>,
                                borderColor: '#3974c9',
                                backgroundColor: 'rgba(41, 128, 185, 0.1)', 
                                borderWidth: 5, 
                                pointBackgroundColor: '#e67e22',
                                pointBorderColor: '#ffffff',
                                pointBorderWidth: 2,
                                pointRadius: 6, 
                                pointHoverRadius: 8,
                                tension: 0.4, 
                                fill: true 
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: { display: false },
                                datalabels: { display: false }
                            },
                            scales: {
                                y: { 
                                    beginAtZero: true,
                                    grid: { color: '#e2e8f0' },
                                    ticks: { font: { size: 20 } }
                                },
                                x: { 
                                    grid: { display: false },
                                    ticks: { font: { size: 20, weight: 'bold' } }
                                }
                            }
                        }
                    });

                    let esMovil = window.innerWidth <= 768;
                    const pieOptions = {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { 
                                position: esMovil ?'bottom':'right', 
                                labels: { 
                                    boxWidth: esMovil ? 12:15, 
                                    padding: esMovil ? 15:20, 
                                    font: { size: esMovil ? 12:15, weight: 'bold' },
                                    color: '#334155'
                                } 
                            },
                            datalabels: { display: false },
                            tooltip: {
                                titleFont: { size: 14 },
                                bodyFont: { size: 14, weight: 'bold' },
                                padding: 12,
                                callbacks: {
                                    label: function(context) {
                                        let label = context.label || '';
                                        let value = context.raw || 0;
                                        let total = context.chart._metasets[context.datasetIndex].total;
                                        let percentage = Math.round((value / total) * 100) + '%';
                                        return ` ${label}: ${value} Equipos (${percentage})`;
                                    }
                                }
                            }
                        }
                    };

                    new Chart(document.getElementById('pieChart1'), {
                        type: 'pie',
                        data: {
                            labels: <?= json_encode(array_keys($estadosActivos)) ?>,
                            datasets: [{ 
                                data: <?= json_encode(array_values($estadosActivos)) ?>, 
                                backgroundColor: colorPalette, 
                                borderWidth: 2,
                                borderColor: '#ffffff'
                            }]
                        },
                        options: pieOptions
                    });

                    new Chart(document.getElementById('pieChart2'), {
                        type: 'pie',
                        data: {
                            labels: <?= json_encode(array_keys($sucursalesTraspasos)) ?>,
                            datasets: [{ 
                                data: <?= json_encode(array_values($sucursalesTraspasos)) ?>, 
                                backgroundColor: colorPalette.slice().reverse(), 
                                borderWidth: 2,
                                borderColor: '#ffffff'
                            }]
                        },
                        options: pieOptions
                    });
                </script>
            <?php } ?>
        </div>
    </section>

    <script src="public/js/scripts.js"></script>
</body>
</html>

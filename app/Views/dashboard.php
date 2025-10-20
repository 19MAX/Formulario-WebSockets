<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Encuesta Violencia de Género Ecuador</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <style>
        :root {
            --primary-color: #6f42c1;
            --secondary-color: #20c997;
        }

        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .navbar {
            background: rgba(255, 255, 255, 0.95) !important;
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 20px rgba(0, 0, 0, 0.1);
        }

        .main-container {
            padding: 2rem 0;
        }

        .stats-card {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s, box-shadow 0.3s;
            margin-bottom: 1.5rem;
        }

        .stats-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }

        .stats-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            color: white;
        }

        .chart-container {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            margin-bottom: 1.5rem;
        }

        .filter-card {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            margin-bottom: 2rem;
        }

        .section-title {
            color: #333;
            font-weight: 700;
            margin-bottom: 1rem;
            font-size: 1.3rem;
        }

        .badge-custom {
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.9rem;
        }

        .loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 9999;
        }

        .spinner-border-lg {
            width: 4rem;
            height: 4rem;
        }
    </style>
</head>

<body>
    <!-- Loading Overlay -->
    <div class="loading-overlay" id="loadingOverlay">
        <div class="spinner-border spinner-border-lg text-light" role="status">
            <span class="visually-hidden">Cargando...</span>
        </div>
    </div>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">
                <i class="bi bi-bar-chart-fill text-primary"></i> Dashboard Encuesta
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="<?= base_url('dashboard') ?>">
                            <i class="bi bi-house-door"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= base_url('encuesta') ?>">
                            <i class="bi bi-clipboard-data"></i> Nueva Encuesta
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Container -->
    <div class="container main-container">
        <!-- Filtros -->
        <div class="filter-card">
            <div class="row align-items-center">
                <div class="col-md-4">
                    <h5 class="mb-0"><i class="bi bi-filter-circle"></i> Filtros</h5>
                </div>
                <div class="col-md-5">
                    <label class="form-label mb-1">Provincia:</label>
                    <select class="form-select" id="provinciaSelect" onchange="cargarDatos()">
                        <option value="0">Todas las provincias (Nacional)</option>
                        <?php foreach ($provincias as $prov): ?>
                            <option value="<?= $prov['id'] ?>"><?= $prov['nombre'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3 text-end">
                    <div class="mt-4">
                        <span class="badge bg-success" id="filterStatus">
                            <i class="bi bi-funnel-fill"></i> Nacional
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Estadísticas Generales -->
        <div class="row" id="statsContainer">
            <!-- Se llenarán dinámicamente -->
        </div>

        <!-- Gráficos de Distribución -->
        <div class="row">
            <div class="col-md-4">
                <div class="chart-container">
                    <h6 class="section-title">Distribución por Sexo</h6>
                    <canvas id="chartSexo"></canvas>
                </div>
            </div>
            <div class="col-md-4">
                <div class="chart-container">
                    <h6 class="section-title">Distribución por Edad</h6>
                    <canvas id="chartEdad"></canvas>
                </div>
            </div>
            <div class="col-md-4" id="provinciaChartContainer">
                <div class="chart-container">
                    <h6 class="section-title">Top 10 Provincias</h6>
                    <canvas id="chartProvincia"></canvas>
                </div>
            </div>
        </div>

        <!-- Resultados por Pregunta -->
        <div id="preguntasContainer">
            <!-- Se llenarán dinámicamente -->
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://js.pusher.com/8.2.0/pusher.min.js"></script>
    <script>
        let chartSexo, chartEdad, chartProvincia;
        const chartsPregunta = {};

        function showLoading() {
            document.getElementById('loadingOverlay').style.display = 'flex';
        }

        function hideLoading() {
            document.getElementById('loadingOverlay').style.display = 'none';
        }

        async function cargarEstadisticasGenerales() {
            const provincia = document.getElementById('provinciaSelect').value;
            const response = await fetch(`<?= base_url('dashboard/estadisticasGenerales') ?>?provincia=${provincia}`);
            const data = await response.json();

            // Actualizar tarjetas de estadísticas
            const statsHTML = `
                <div class="col-md-3 col-sm-6">
                    <div class="stats-card">
                        <div class="d-flex align-items-center">
                            <div class="stats-icon" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                                <i class="bi bi-people-fill"></i>
                            </div>
                            <div class="ms-3">
                                <h3 class="mb-0 fw-bold">${data.total_encuestas}</h3>
                                <p class="text-muted mb-0">Total Encuestas</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="stats-card">
                        <div class="d-flex align-items-center">
                            <div class="stats-icon" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                                <i class="bi bi-gender-female"></i>
                            </div>
                            <div class="ms-3">
                                <h3 class="mb-0 fw-bold">${data.distribucion_sexo.find(s => s.sexo === 'F')?.total || 0}</h3>
                                <p class="text-muted mb-0">Mujeres</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="stats-card">
                        <div class="d-flex align-items-center">
                            <div class="stats-icon" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                                <i class="bi bi-gender-male"></i>
                            </div>
                            <div class="ms-3">
                                <h3 class="mb-0 fw-bold">${data.distribucion_sexo.find(s => s.sexo === 'M')?.total || 0}</h3>
                                <p class="text-muted mb-0">Hombres</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="stats-card">
                        <div class="d-flex align-items-center">
                            <div class="stats-icon" style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);">
                                <i class="bi bi-geo-alt-fill"></i>
                            </div>
                            <div class="ms-3">
                                <h3 class="mb-0 fw-bold">${provincia == '0' ? data.distribucion_provincia.length : 1}</h3>
                                <p class="text-muted mb-0">Provincia(s)</p>
                            </div>
                        </div>
                    </div>
                </div>
            `;
            document.getElementById('statsContainer').innerHTML = statsHTML;

            // Actualizar gráficos
            actualizarGraficoSexo(data.distribucion_sexo);
            actualizarGraficoEdad(data.distribucion_edad);

            if (provincia == '0' && data.distribucion_provincia.length > 0) {
                document.getElementById('provinciaChartContainer').style.display = 'block';
                actualizarGraficoProvincia(data.distribucion_provincia);
            } else {
                document.getElementById('provinciaChartContainer').style.display = 'none';
            }
        }

        function actualizarGraficoSexo(data) {
            const ctx = document.getElementById('chartSexo');
            if (chartSexo) chartSexo.destroy();

            const labels = data.map(d => {
                switch (d.sexo) {
                    case 'F': return 'Femenino';
                    case 'M': return 'Masculino';
                    case 'Otro': return 'Otro';
                    default: return 'Prefiero no responder';
                }
            });
            const valores = data.map(d => d.total);

            chartSexo = new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: labels,
                    datasets: [{
                        data: valores,
                        backgroundColor: ['#f093fb', '#4facfe', '#fee140', '#a8edea']
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    }
                }
            });
        }

        function actualizarGraficoEdad(data) {
            const ctx = document.getElementById('chartEdad');
            if (chartEdad) chartEdad.destroy();

            const labels = data.map(d => d.edad);
            const valores = data.map(d => d.total);

            chartEdad = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Cantidad',
                        data: valores,
                        backgroundColor: 'rgba(102, 126, 234, 0.8)',
                        borderColor: 'rgba(102, 126, 234, 1)',
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });
        }

        function actualizarGraficoProvincia(data) {
            const ctx = document.getElementById('chartProvincia');
            if (chartProvincia) chartProvincia.destroy();

            const top10 = data.slice(0, 10);
            const labels = top10.map(d => d.nombre);
            const valores = top10.map(d => d.total);

            chartProvincia = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Encuestas',
                        data: valores,
                        backgroundColor: 'rgba(32, 201, 151, 0.8)',
                        borderColor: 'rgba(32, 201, 151, 1)',
                        borderWidth: 1
                    }]
                },
                options: {
                    indexAxis: 'y',
                    responsive: true,
                    maintainAspectRatio: true,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        x: {
                            beginAtZero: true
                        }
                    }
                }
            });
        }

        async function cargarDatos() {
            showLoading();
            const provinciaSelect = document.getElementById('provinciaSelect');
            const provincia = provinciaSelect.value;
            const filterStatus = document.getElementById('filterStatus');

            // Actualizar badge de filtro
            if (provincia == '0') {
                filterStatus.innerHTML = '<i class="bi bi-funnel-fill"></i> Nacional';
                filterStatus.className = 'badge bg-success';
            } else {
                const nombreProvincia = provinciaSelect.options[provinciaSelect.selectedIndex].text;
                filterStatus.innerHTML = `<i class="bi bi-geo-alt-fill"></i> ${nombreProvincia}`;
                filterStatus.className = 'badge bg-primary';
            }

            try {
                // Cargar estadísticas generales
                await cargarEstadisticasGenerales();

                // Cargar preguntas
                const response = await fetch(`<?= base_url('dashboard/data') ?>?provincia=${provincia}`);
                const preguntas = await response.json();

                let html = '<div class="row">';
                let seccionActual = '';

                preguntas.forEach((pregunta, index) => {
                    // Agregar título de sección si cambia
                    if (pregunta.seccion && pregunta.seccion !== seccionActual) {
                        // Cerrar row anterior si existe
                        if (seccionActual !== '') {
                            html += '</div>';
                        }

                        seccionActual = pregunta.seccion;
                        html += `
                            <div class="row mt-4">
                                <div class="col-12">
                                    <h4 class="text-white mb-3">
                                        <i class="bi bi-clipboard-check"></i> ${seccionActual}
                                    </h4>
                                </div>
                            </div>
                            <div class="row">
                        `;
                    }

                    html += `
                        <div class="col-lg-6 col-md-12 mb-4">
                            <div class="chart-container h-100">
                                <h6 class="section-title">${pregunta.pregunta}</h6>
                                <canvas id="chart_${pregunta.id}"></canvas>
                            </div>
                        </div>
                    `;
                });

                html += '</div>'; // Cerrar último row

                document.getElementById('preguntasContainer').innerHTML = html;

                // Crear gráficos para cada pregunta
                preguntas.forEach(pregunta => {
                    crearGraficoPregunta(pregunta);
                });

            } catch (error) {
                console.error('Error:', error);
                alert('Error al cargar los datos');
            } finally {
                hideLoading();
            }
        }

        function crearGraficoPregunta(pregunta) {
            const ctx = document.getElementById(`chart_${pregunta.id}`);
            if (!ctx) return;

            // Destruir gráfico anterior si existe
            if (chartsPregunta[pregunta.id]) {
                chartsPregunta[pregunta.id].destroy();
            }

            // Preparar datos
            const opciones = pregunta.opciones || [];
            const datos = {};

            opciones.forEach(opcion => {
                datos[opcion] = 0;
            });

            pregunta.respuestas.forEach(resp => {
                if (datos.hasOwnProperty(resp.respuesta)) {
                    datos[resp.respuesta] = parseInt(resp.total);
                }
            });

            const labels = Object.keys(datos);
            const valores = Object.values(datos);

            // Colores dinámicos
            const colores = [
                'rgba(102, 126, 234, 0.8)',
                'rgba(240, 147, 251, 0.8)',
                'rgba(79, 172, 254, 0.8)',
                'rgba(254, 225, 64, 0.8)',
                'rgba(168, 237, 234, 0.8)',
                'rgba(255, 107, 129, 0.8)',
                'rgba(32, 201, 151, 0.8)'
            ];

            chartsPregunta[pregunta.id] = new Chart(ctx, {
                type: opciones.length > 3 ? 'bar' : 'doughnut',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Respuestas',
                        data: valores,
                        backgroundColor: colores.slice(0, labels.length),
                        borderColor: colores.slice(0, labels.length).map(c => c.replace('0.8', '1')),
                        borderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                padding: 15,
                                font: {
                                    size: 11
                                }
                            }
                        },
                        tooltip: {
                            callbacks: {
                                label: function (context) {
                                    const total = valores.reduce((a, b) => a + b, 0);
                                    const porcentaje = total > 0 ? ((context.parsed / total) * 100).toFixed(1) : 0;
                                    return `${context.label}: ${context.parsed} (${porcentaje}%)`;
                                }
                            }
                        }
                    },
                    scales: opciones.length > 3 ? {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                stepSize: 1
                            }
                        }
                    } : {}
                }
            });
        }

        // Cargar datos al iniciar
        document.addEventListener('DOMContentLoaded', function () {
            cargarDatos();
        });

        // Pusher para actualizaciones en tiempo real
        const pusher = new Pusher('899e05c6cd14e0007e1b', {
            cluster: 'us2'
        });

        const channel = pusher.subscribe('graficos');

        channel.bind('nueva_respuesta', function (data) {
            console.log('Nueva encuesta recibida:', data);
            // Recargar datos automáticamente
            cargarDatos();

            // Mostrar notificación
            mostrarNotificacion('¡Nueva encuesta registrada!');
        });

        // Función para mostrar notificación
        function mostrarNotificacion(mensaje) {
            const notification = document.createElement('div');
            notification.style.cssText = `
                position: fixed;
                top: 80px;
                right: 20px;
                background: linear-gradient(135deg, #20c997 0%, #17a2b8 100%);
                color: white;
                padding: 15px 25px;
                border-radius: 10px;
                box-shadow: 0 5px 20px rgba(0,0,0,0.3);
                z-index: 10000;
                animation: slideInRight 0.5s;
            `;
            notification.innerHTML = `
                <i class="bi bi-check-circle-fill me-2"></i>
                ${mensaje}
            `;

            document.body.appendChild(notification);

            setTimeout(() => {
                notification.style.animation = 'slideOutRight 0.5s';
                setTimeout(() => notification.remove(), 500);
            }, 3000);
        }
    </script>
    <style>
        @keyframes slideInRight {
            from {
                transform: translateX(400px);
                opacity: 0;
            }

            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        @keyframes slideOutRight {
            from {
                transform: translateX(0);
                opacity: 1;
            }

            to {
                transform: translateX(400px);
                opacity: 0;
            }
        }
    </style>
</body>

</html>
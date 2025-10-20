<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Encuesta Violencia de Género - Ecuador</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --success-gradient: linear-gradient(135deg, #20c997 0%, #17a2b8 100%);
        }

        body {
            background: var(--primary-gradient);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .navbar {
            background: rgba(255, 255, 255, 0.95) !important;
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 20px rgba(0, 0, 0, 0.1);
        }

        .encuesta-container {
            max-width: 900px;
            margin: 2rem auto;
            padding: 0 15px;
        }

        .card-encuesta {
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
            overflow: hidden;
            margin-bottom: 2rem;
        }

        .card-header-custom {
            background: var(--primary-gradient);
            color: white;
            padding: 2rem;
            text-align: center;
        }

        .card-header-custom h2 {
            margin: 0;
            font-weight: 700;
            font-size: 1.8rem;
        }

        .card-header-custom p {
            margin: 0.5rem 0 0 0;
            opacity: 0.9;
        }

        .card-body-custom {
            padding: 2.5rem;
        }

        .section-divider {
            border-top: 3px solid #667eea;
            margin: 2rem 0 1.5rem 0;
            padding-top: 1rem;
        }

        .section-title {
            color: #667eea;
            font-weight: 700;
            font-size: 1.3rem;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .form-section {
            margin-bottom: 2rem;
        }

        .pregunta-card {
            background: #f8f9fa;
            border-left: 4px solid #667eea;
            padding: 1.5rem;
            border-radius: 10px;
            margin-bottom: 1.5rem;
            transition: all 0.3s;
        }

        .pregunta-card:hover {
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transform: translateX(5px);
        }

        .pregunta-texto {
            font-weight: 600;
            color: #333;
            margin-bottom: 1rem;
            font-size: 1rem;
        }

        .form-check {
            padding-left: 2rem;
            margin-bottom: 0.8rem;
        }

        .form-check-input {
            width: 1.3rem;
            height: 1.3rem;
            margin-top: 0.15rem;
            cursor: pointer;
        }

        .form-check-input:checked {
            background-color: #667eea;
            border-color: #667eea;
        }

        .form-check-label {
            cursor: pointer;
            font-size: 0.95rem;
            margin-left: 0.5rem;
        }

        .btn-submit {
            background: var(--success-gradient);
            border: none;
            padding: 1rem 3rem;
            font-size: 1.1rem;
            font-weight: 600;
            border-radius: 50px;
            color: white;
            box-shadow: 0 5px 20px rgba(32, 201, 151, 0.3);
            transition: all 0.3s;
        }

        .btn-submit:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 30px rgba(32, 201, 151, 0.4);
        }

        .btn-dashboard {
            background: var(--primary-gradient);
            border: none;
            padding: 0.8rem 2rem;
            border-radius: 50px;
            color: white;
            transition: all 0.3s;
        }

        .btn-dashboard:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
            color: white;
        }

        .info-banner {
            background: linear-gradient(135deg, #ffeaa7 0%, #fdcb6e 100%);
            padding: 1.5rem;
            border-radius: 10px;
            margin-bottom: 2rem;
        }

        .info-banner h5 {
            color: #2d3436;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .info-banner p {
            color: #2d3436;
            margin: 0;
            font-size: 0.9rem;
        }

        .success-modal {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.8);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 9999;
        }

        .success-content {
            background: white;
            padding: 3rem;
            border-radius: 20px;
            text-align: center;
            max-width: 500px;
            animation: slideIn 0.5s;
        }

        @keyframes slideIn {
            from {
                transform: translateY(-100px);
                opacity: 0;
            }

            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .success-icon {
            font-size: 4rem;
            color: #20c997;
            margin-bottom: 1rem;
        }

        .required-field::after {
            content: " *";
            color: #dc3545;
        }

        @media (max-width: 768px) {
            .card-body-custom {
                padding: 1.5rem;
            }

            .card-header-custom {
                padding: 1.5rem;
            }

            .card-header-custom h2 {
                font-size: 1.5rem;
            }

            .btn-submit {
                padding: 0.8rem 2rem;
                font-size: 1rem;
            }
        }
    </style>
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">
                <i class="bi bi-clipboard-data text-primary"></i> Encuesta Nacional
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="btn btn-dashboard btn-sm" href="<?= base_url('dashboard') ?>">
                            <i class="bi bi-bar-chart-fill"></i> Ver Dashboard
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Success Modal -->
    <div class="success-modal" id="successModal">
        <div class="success-content">
            <i class="bi bi-check-circle-fill success-icon"></i>
            <h3>¡Gracias por participar!</h3>
            <p class="mt-3 mb-4">Tu encuesta ha sido registrada exitosamente. Tu participación es muy valiosa para
                entender y prevenir la violencia de género en Ecuador.</p>
            <button class="btn btn-submit" onclick="location.reload()">
                Nueva Encuesta
            </button>
            <a href="<?= base_url('dashboard') ?>" class="btn btn-outline-primary mt-2">
                Ver Resultados
            </a>
        </div>
    </div>

    <!-- Formulario -->
    <div class="encuesta-container">
        <div class="card-encuesta">
            <div class="card-header-custom">
                <h2><i class="bi bi-clipboard-heart"></i> Encuesta sobre Violencia de Género</h2>
                <p>Tu opinión es importante para crear una sociedad más justa e igualitaria</p>
            </div>

            <div class="card-body-custom">
                <div class="info-banner">
                    <h5><i class="bi bi-info-circle"></i> Información Importante</h5>
                    <p>Esta encuesta es anónima y confidencial. Los datos recopilados serán utilizados únicamente con
                        fines estadísticos para analizar la percepción y experiencias sobre violencia de género en
                        Ecuador.</p>
                </div>

                <form id="encuestaForm">
                    <!-- Sección 1: Datos Demográficos -->
                    <div class="section-title">
                        <i class="bi bi-person-badge"></i> Datos Demográficos
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-12">
                            <label class="form-label fw-bold required-field">Provincia donde reside actualmente:</label>
                            <select class="form-select form-select-lg" name="provincia" id="provincia" required>
                                <option value="">Seleccione una provincia</option>
                                <?php foreach ($provincias as $prov): ?>
                                    <option value="<?= $prov['id'] ?>"><?= $prov['nombre'] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-bold required-field">Sexo con el que se identifica:</label>
                            <div class="pregunta-card">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="sexo" value="F" id="sexo1"
                                        required>
                                    <label class="form-check-label" for="sexo1">Femenino</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="sexo" value="M" id="sexo2">
                                    <label class="form-check-label" for="sexo2">Masculino</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="sexo" value="Otro" id="sexo3">
                                    <label class="form-check-label" for="sexo3">Otro</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="sexo"
                                        value="Prefiero no responder" id="sexo4">
                                    <label class="form-check-label" for="sexo4">Prefiero no responder</label>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold required-field">Rango de edad:</label>
                            <div class="pregunta-card">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="edad" value="Menos de 18 años"
                                        id="edad1" required>
                                    <label class="form-check-label" for="edad1">Menos de 18 años</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="edad" value="18 a 24 años"
                                        id="edad2">
                                    <label class="form-check-label" for="edad2">18 a 24 años</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="edad" value="25 a 34 años"
                                        id="edad3">
                                    <label class="form-check-label" for="edad3">25 a 34 años</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="edad" value="35 a 44 años"
                                        id="edad4">
                                    <label class="form-check-label" for="edad4">35 a 44 años</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="edad" value="45 a 54 años"
                                        id="edad5">
                                    <label class="form-check-label" for="edad5">45 a 54 años</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="edad" value="55 años o más"
                                        id="edad6">
                                    <label class="form-check-label" for="edad6">55 años o más</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="section-divider"></div>

                    <!-- Preguntas dinámicas -->
                    <?php
                    $seccionActual = '';
                    $preguntaNum = 1;
                    foreach ($preguntas as $pregunta):
                        $opciones = json_decode($pregunta['opciones'], true);

                        // Verificar si cambió la sección
                        if ($pregunta['seccion'] != $seccionActual):
                            $seccionActual = $pregunta['seccion'];
                            ?>
                            <div class="section-title mt-4">
                                <i class="bi bi-clipboard-check"></i> <?= $seccionActual ?>
                            </div>
                        <?php endif; ?>

                        <div class="pregunta-card">
                            <div class="pregunta-texto required-field">
                                <?= $preguntaNum ?>. <?= $pregunta['texto'] ?>
                            </div>
                            <?php foreach ($opciones as $index => $opcion): ?>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="respuestas[<?= $pregunta['id'] ?>]"
                                        value="<?= $opcion ?>" id="p<?= $pregunta['id'] ?>_o<?= $index ?>" required>
                                    <label class="form-check-label" for="p<?= $pregunta['id'] ?>_o<?= $index ?>">
                                        <?= $opcion ?>
                                    </label>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <?php
                        $preguntaNum++;
                    endforeach;
                    ?>

                    <div class="text-center mt-5">
                        <button type="submit" class="btn btn-submit" id="btnSubmit">
                            <i class="bi bi-send-fill"></i> Enviar Encuesta
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('encuestaForm').addEventListener('submit', async function (e) {
            e.preventDefault();

            const btnSubmit = document.getElementById('btnSubmit');
            btnSubmit.disabled = true;
            btnSubmit.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Enviando...';

            const formData = new FormData(this);

            try {
                const response = await fetch('<?= base_url('encuesta/guardar') ?>', {
                    method: 'POST',
                    body: formData
                });

                const result = await response.json();

                if (result.status === 'ok') {
                    document.getElementById('successModal').style.display = 'flex';
                } else {
                    alert('Hubo un error al enviar la encuesta. Por favor intente nuevamente.');
                    btnSubmit.disabled = false;
                    btnSubmit.innerHTML = '<i class="bi bi-send-fill"></i> Enviar Encuesta';
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Error de conexión. Por favor intente nuevamente.');
                btnSubmit.disabled = false;
                btnSubmit.innerHTML = '<i class="bi bi-send-fill"></i> Enviar Encuesta';
            }
        });

        // Validación en tiempo real
        const form = document.getElementById('encuestaForm');
        form.addEventListener('change', function () {
            const provincia = document.getElementById('provincia').value;
            const sexo = document.querySelector('input[name="sexo"]:checked');
            const edad = document.querySelector('input[name="edad"]:checked');

            if (provincia && sexo && edad) {
                document.querySelectorAll('.pregunta-card').forEach(card => {
                    card.style.display = 'block';
                });
            }
        });

        // Scroll suave al cambiar sección
        document.querySelectorAll('.form-check-input').forEach(input => {
            input.addEventListener('change', function () {
                const nextQuestion = this.closest('.pregunta-card').nextElementSibling;
                if (nextQuestion && nextQuestion.classList.contains('pregunta-card')) {
                    setTimeout(() => {
                        nextQuestion.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    }, 300);
                }
            });
        });
    </script>
</body>

</html>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prueba Pusher</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container mt-5">
        <div class="row">
            <div class="col-md-8 mx-auto">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h4>Prueba de Pusher - Tiempo Real</h4>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-info">
                            <strong>Estado de Conexión:</strong> <span id="status">Conectando...</span>
                        </div>

                        <h5>Eventos Recibidos:</h5>
                        <div id="eventos" class="border p-3"
                            style="min-height: 200px; max-height: 400px; overflow-y: auto;">
                            <p class="text-muted">Esperando eventos...</p>
                        </div>

                        <hr>

                        <button class="btn btn-success" onclick="enviarPruebaManual()">
                            Enviar Evento de Prueba Manual
                        </button>

                        <a href="<?= base_url('encuesta') ?>" class="btn btn-primary">
                            Ir a Encuesta
                        </a>

                        <a href="<?= base_url('dashboard') ?>" class="btn btn-info">
                            Ir a Dashboard
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://js.pusher.com/8.2.0/pusher.min.js"></script>
    <script>
        // Habilitar logs de Pusher para debugging
        Pusher.logToConsole = true;

        const pusher = new Pusher('899e05c6cd14e0007e1b', {
            cluster: 'us2'
        });

        // Eventos de conexión
        pusher.connection.bind('connected', function () {
            document.getElementById('status').textContent = 'Conectado ✓';
            document.getElementById('status').parentElement.classList.remove('alert-info');
            document.getElementById('status').parentElement.classList.add('alert-success');
            agregarEvento('Conectado a Pusher exitosamente', 'success');
        });

        pusher.connection.bind('disconnected', function () {
            document.getElementById('status').textContent = 'Desconectado ✗';
            document.getElementById('status').parentElement.classList.remove('alert-success');
            document.getElementById('status').parentElement.classList.add('alert-danger');
        });

        pusher.connection.bind('error', function (err) {
            document.getElementById('status').textContent = 'Error en conexión';
            agregarEvento('Error: ' + JSON.stringify(err), 'danger');
        });

        // Suscribirse al canal
        const channel = pusher.subscribe('graficos');

        channel.bind('pusher:subscription_succeeded', function () {
            agregarEvento('Suscripción exitosa al canal "graficos"', 'info');
        });

        channel.bind('pusher:subscription_error', function (err) {
            agregarEvento('Error en suscripción: ' + JSON.stringify(err), 'danger');
        });

        // Escuchar el evento nueva_respuesta
        channel.bind('nueva_respuesta', function (data) {
            console.log('Evento recibido:', data);
            agregarEvento('Nueva encuesta: ' + JSON.stringify(data, null, 2), 'success');
        });

        function agregarEvento(mensaje, tipo = 'info') {
            const eventosDiv = document.getElementById('eventos');
            const now = new Date().toLocaleTimeString();

            const eventoHTML = `
                <div class="alert alert-${tipo} mb-2">
                    <strong>${now}</strong><br>
                    <pre class="mb-0">${mensaje}</pre>
                </div>
            `;

            if (eventosDiv.querySelector('.text-muted')) {
                eventosDiv.innerHTML = '';
            }

            eventosDiv.insertAdjacentHTML('afterbegin', eventoHTML);
        }

        async function enviarPruebaManual() {
            try {
                const response = await fetch('<?= base_url('pusher/test') ?>', {
                    method: 'POST'
                });
                const result = await response.json();
                alert(result.message || 'Evento enviado');
            } catch (error) {
                alert('Error al enviar evento: ' + error.message);
            }
        }
    </script>
</body>

</html>
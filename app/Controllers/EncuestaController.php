<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\EncuestaModel;
use App\Models\PreguntaModel;
use App\Models\ProvinciaModel;
use App\Models\RespuestaModel;
use CodeIgniter\HTTP\ResponseInterface;
use Pusher\Pusher;

class EncuestaController extends BaseController
{
    public function index()
    {
        $provinciaModel = new ProvinciaModel();
        $preguntaModel = new PreguntaModel();

        $data = [
            'provincias' => $provinciaModel->findAll(),
            'preguntas' => $preguntaModel->getAll()
        ];

        return view('encuesta_form', $data);
    }

    public function guardar()
    {
        $encuestaModel = new EncuestaModel();
        $respuestaModel = new RespuestaModel();

        try {
            // Insertar encuesta principal
            $provinciaId = $this->request->getPost('provincia');

            $encuestaId = $encuestaModel->insert([
                'provincia_id' => $provinciaId,
                'sexo' => $this->request->getPost('sexo'),
                'edad' => $this->request->getPost('edad'),
            ]);

            // Insertar respuestas
            $respuestas = $this->request->getPost('respuestas');
            if ($respuestas) {
                foreach ($respuestas as $preguntaId => $valor) {
                    $respuestaModel->insert([
                        'encuesta_id' => $encuestaId,
                        'pregunta_id' => $preguntaId,
                        'respuesta' => $valor
                    ]);
                }
            }

            // Notificar a Pusher (actualización en tiempo real)
            $this->notificarPusher($provinciaId);

            return $this->response->setJSON([
                'status' => 'ok',
                'message' => 'Encuesta guardada exitosamente',
                'encuesta_id' => $encuestaId
            ]);

        } catch (\Exception $e) {
            log_message('error', 'Error al guardar encuesta: ' . $e->getMessage());

            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Error al guardar la encuesta'
            ])->setStatusCode(500);
        }
    }

    private function notificarPusher($provinciaId)
    {
        try {
            // Verificar que las credenciales de Pusher estén configuradas
            $pusherKey = getenv('pusher.key');
            $pusherSecret = getenv('pusher.secret');
            $pusherAppId = getenv('pusher.app_id');
            $pusherCluster = getenv('pusher.cluster');

            if (!$pusherKey || !$pusherSecret || !$pusherAppId) {
                log_message('warning', 'Credenciales de Pusher no configuradas');
                return;
            }

            // Inicializar Pusher
            $pusher = new Pusher(
                $pusherKey,
                $pusherSecret,
                $pusherAppId,
                [
                    'cluster' => $pusherCluster,
                    'useTLS' => true
                ]
            );

            // Enviar evento
            $data = [
                'provincia_id' => $provinciaId,
                'timestamp' => date('Y-m-d H:i:s'),
                'message' => 'Nueva encuesta registrada'
            ];

            $pusher->trigger('graficos', 'nueva_respuesta', $data);

            log_message('info', 'Notificación Pusher enviada exitosamente');

        } catch (\Exception $e) {
            log_message('error', 'Error al enviar notificación Pusher: ' . $e->getMessage());
        }
    }
}

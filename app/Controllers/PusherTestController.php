<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use Pusher\Pusher;

class PusherTestController extends BaseController
{
    public function index()
    {
        return view('test_pusher');
    }

    public function test()
    {
        try {
            $pusher = new Pusher(
                getenv('pusher.key'),
                getenv('pusher.secret'),
                getenv('pusher.app_id'),
                [
                    'cluster' => getenv('pusher.cluster'),
                    'useTLS' => true
                ]
            );

            $data = [
                'provincia_id' => 0,
                'timestamp' => date('Y-m-d H:i:s'),
                'message' => 'Prueba manual de Pusher',
                'test' => true
            ];

            $result = $pusher->trigger('graficos', 'nueva_respuesta', $data);

            return $this->response->setJSON([
                'status' => 'ok',
                'message' => 'Evento enviado exitosamente',
                'result' => $result
            ]);

        } catch (\Exception $e) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Error: ' . $e->getMessage()
            ])->setStatusCode(500);
        }
    }
}
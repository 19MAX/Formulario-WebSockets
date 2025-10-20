<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\PreguntaModel;
use App\Models\ProvinciaModel;
use CodeIgniter\HTTP\ResponseInterface;

class DashboardController extends BaseController
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    public function index()
    {
        $provinciaModel = new ProvinciaModel();

        $data = [
            'provincias' => $provinciaModel->findAll(),
            'total_encuestas' => $this->getTotalEncuestas()
        ];

        return view('dashboard', $data);
    }

    public function data()
    {
        $provincia = $this->request->getGet('provincia');
        $preguntaModel = new PreguntaModel();
        $preguntas = $preguntaModel->orderBy('id', 'ASC')->findAll();

        $resultados = [];

        foreach ($preguntas as $pregunta) {
            $builder = $this->db->table('respuestas r')
                ->select('r.respuesta, COUNT(*) as total')
                ->join('encuestas e', 'e.id = r.encuesta_id')
                ->where('r.pregunta_id', $pregunta['id']);

            if ($provincia && $provincia != '0') {
                $builder->where('e.provincia_id', $provincia);
            }

            $builder->groupBy('r.respuesta');
            $query = $builder->get()->getResultArray();

            // Decodificar opciones
            $opciones = json_decode($pregunta['opciones'], true);

            $resultados[] = [
                'id' => $pregunta['id'],
                'pregunta' => $pregunta['texto'],
                'seccion' => $pregunta['seccion'] ?? '',
                'opciones' => $opciones,
                'respuestas' => $query
            ];
        }

        return $this->response->setJSON($resultados);
    }

    public function estadisticasGenerales()
    {
        $provincia = $this->request->getGet('provincia');

        // Total de encuestas
        $builderTotal = $this->db->table('encuestas');
        if ($provincia && $provincia != '0') {
            $builderTotal->where('provincia_id', $provincia);
        }
        $totalEncuestas = $builderTotal->countAllResults();

        // Distribución por sexo
        $builderSexo = $this->db->table('encuestas')
            ->select('sexo, COUNT(*) as total')
            ->groupBy('sexo');
        if ($provincia && $provincia != '0') {
            $builderSexo->where('provincia_id', $provincia);
        }
        $distribucionSexo = $builderSexo->get()->getResultArray();

        // Distribución por edad
        $builderEdad = $this->db->table('encuestas')
            ->select('edad, COUNT(*) as total')
            ->groupBy('edad')
            ->orderBy('edad', 'ASC');
        if ($provincia && $provincia != '0') {
            $builderEdad->where('provincia_id', $provincia);
        }
        $distribucionEdad = $builderEdad->get()->getResultArray();

        // Distribución por provincia (solo si no hay filtro)
        $distribucionProvincia = [];
        if (!$provincia || $provincia == '0') {
            $distribucionProvincia = $this->db->table('encuestas e')
                ->select('p.nombre, COUNT(*) as total')
                ->join('provincias p', 'p.id = e.provincia_id')
                ->groupBy('e.provincia_id')
                ->orderBy('total', 'DESC')
                ->get()
                ->getResultArray();
        }

        return $this->response->setJSON([
            'total_encuestas' => $totalEncuestas,
            'distribucion_sexo' => $distribucionSexo,
            'distribucion_edad' => $distribucionEdad,
            'distribucion_provincia' => $distribucionProvincia
        ]);
    }

    private function getTotalEncuestas()
    {
        return $this->db->table('encuestas')->countAllResults();
    }
}
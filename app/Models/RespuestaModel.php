<?php

namespace App\Models;

use CodeIgniter\Model;

class RespuestaModel extends Model
{
    protected $table            = 'respuestas';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['encuesta_id', 'pregunta_id', 'respuesta'];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected array $casts = [];
    protected array $castHandlers = [];

    // Dates
    protected $useTimestamps = false;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    // Validation
    protected $validationRules      = [];
    protected $validationMessages   = [];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert   = [];
    protected $afterInsert    = [];
    protected $beforeUpdate   = [];
    protected $afterUpdate    = [];
    protected $beforeFind     = [];
    protected $afterFind      = [];
    protected $beforeDelete   = [];
    protected $afterDelete    = [];

    public function getRespuestasPorPregunta($preguntaId, $provinciaId = null)
    {
        $builder = $this->builder();
        $builder->select('respuestas.respuesta, COUNT(*) as total')
                ->join('encuestas', 'encuestas.id = respuestas.encuesta_id')
                ->where('respuestas.pregunta_id', $preguntaId)
                ->groupBy('respuestas.respuesta');

        if ($provinciaId) {
            $builder->where('encuestas.provincia_id', $provinciaId);
        }

        return $builder->get()->getResultArray();
    }

    public function getRespuestasPorSexo($preguntaId, $provinciaId = null)
    {
        $builder = $this->builder();
        $builder->select('respuestas.respuesta, encuestas.sexo, COUNT(*) as total')
                ->join('encuestas', 'encuestas.id = respuestas.encuesta_id')
                ->where('respuestas.pregunta_id', $preguntaId)
                ->groupBy(['respuestas.respuesta', 'encuestas.sexo']);

        if ($provinciaId) {
            $builder->where('encuestas.provincia_id', $provinciaId);
        }

        return $builder->get()->getResultArray();
    }
}

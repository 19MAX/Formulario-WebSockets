<?php

namespace App\Models;

use CodeIgniter\Model;

class EncuestaModel extends Model
{
    protected $table            = 'encuestas';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields = ['provincia_id', 'sexo', 'edad'];
    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected array $casts = [];
    protected array $castHandlers = [];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';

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
    public function getEstadisticas($provinciaId = null)
    {
        $builder = $this->builder();
        
        if ($provinciaId) {
            $builder->where('provincia_id', $provinciaId);
        }

        return [
            'total' => $builder->countAllResults(false),
            'por_sexo' => $this->getDistribucionSexo($provinciaId),
            'por_edad' => $this->getDistribucionEdad($provinciaId),
            'por_provincia' => $provinciaId ? [] : $this->getDistribucionProvincia()
        ];
    }

    private function getDistribucionSexo($provinciaId = null)
    {
        $builder = $this->builder();
        $builder->select('sexo, COUNT(*) as total')
                ->groupBy('sexo');
        
        if ($provinciaId) {
            $builder->where('provincia_id', $provinciaId);
        }

        return $builder->get()->getResultArray();
    }

    private function getDistribucionEdad($provinciaId = null)
    {
        $builder = $this->builder();
        $builder->select('edad, COUNT(*) as total')
                ->groupBy('edad')
                ->orderBy('edad', 'ASC');
        
        if ($provinciaId) {
            $builder->where('provincia_id', $provinciaId);
        }

        return $builder->get()->getResultArray();
    }

    private function getDistribucionProvincia()
    {
        return $this->select('provincias.nombre, COUNT(encuestas.id) as total')
                    ->join('provincias', 'provincias.id = encuestas.provincia_id')
                    ->groupBy('encuestas.provincia_id')
                    ->orderBy('total', 'DESC')
                    ->findAll();
    }
}

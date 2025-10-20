<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ProvinciasSeeder extends Seeder
{
    public function run()
    {
        $provincias = [
            ['nombre' => 'Azuay'],
            ['nombre' => 'Bolívar'],
            ['nombre' => 'Cañar'],
            ['nombre' => 'Carchi'],
            ['nombre' => 'Chimborazo'],
            ['nombre' => 'Cotopaxi'],
            ['nombre' => 'El Oro'],
            ['nombre' => 'Esmeraldas'],
            ['nombre' => 'Galápagos'],
            ['nombre' => 'Guayas'],
            ['nombre' => 'Imbabura'],
            ['nombre' => 'Loja'],
            ['nombre' => 'Los Ríos'],
            ['nombre' => 'Manabí'],
            ['nombre' => 'Morona Santiago'],
            ['nombre' => 'Napo'],
            ['nombre' => 'Orellana'],
            ['nombre' => 'Pastaza'],
            ['nombre' => 'Pichincha'],
            ['nombre' => 'Santa Elena'],
            ['nombre' => 'Santo Domingo de los Tsáchilas'],
            ['nombre' => 'Sucumbíos'],
            ['nombre' => 'Tungurahua'],
            ['nombre' => 'Zamora Chinchipe'],
        ];

        $this->db->table('provincias')->insertBatch($provincias);
    }
}
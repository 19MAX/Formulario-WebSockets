<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class PreguntasSeeder extends Seeder
{
    public function run()
    {
        $preguntas = [
            // Sección 2: Percepción sobre la violencia de género
            [
                'texto' => '¿Cree que la violencia de género es un problema grave en el Ecuador?',
                'tipo' => 'cerrada',
                'opciones' => json_encode(['Sí', 'No', 'No estoy seguro/a']),
                'seccion' => 'Percepción sobre la violencia de género'
            ],
            [
                'texto' => '¿Cree que las autoridades hacen lo suficiente para prevenir la violencia de género?',
                'tipo' => 'cerrada',
                'opciones' => json_encode(['Sí', 'No', 'No sabe / No responde']),
                'seccion' => 'Percepción sobre la violencia de género'
            ],
            [
                'texto' => '¿Conoce leyes o programas que protegen a las víctimas de violencia de género?',
                'tipo' => 'cerrada',
                'opciones' => json_encode(['Sí', 'No']),
                'seccion' => 'Percepción sobre la violencia de género'
            ],
            
            // Sección 3: Experiencias personales o cercanas
            [
                'texto' => '¿Ha sido usted víctima de algún tipo de violencia de género (física, psicológica, sexual, económica, etc.)?',
                'tipo' => 'cerrada',
                'opciones' => json_encode(['Sí', 'No', 'Prefiero no responder']),
                'seccion' => 'Experiencias personales o cercanas'
            ],
            [
                'texto' => '¿Conoce a alguien cercano que haya sido víctima de violencia de género?',
                'tipo' => 'cerrada',
                'opciones' => json_encode(['Sí', 'No']),
                'seccion' => 'Experiencias personales o cercanas'
            ],
            [
                'texto' => 'En caso de haber sido víctima, ¿denunció el hecho?',
                'tipo' => 'cerrada',
                'opciones' => json_encode(['Sí', 'No', 'No aplica']),
                'seccion' => 'Experiencias personales o cercanas'
            ],
            [
                'texto' => 'Si no denunció, ¿por qué motivo?',
                'tipo' => 'cerrada',
                'opciones' => json_encode(['Miedo a represalias', 'Desconfianza en las autoridades', 'Vergüenza o estigma', 'No consideró necesario', 'No aplica']),
                'seccion' => 'Experiencias personales o cercanas'
            ],
            
            // Sección 4: Actitudes y prevención
            [
                'texto' => '¿Cree que tanto hombres como mujeres pueden sufrir violencia de género?',
                'tipo' => 'cerrada',
                'opciones' => json_encode(['Sí', 'No', 'No estoy seguro/a']),
                'seccion' => 'Actitudes y prevención'
            ],
            [
                'texto' => '¿Considera que la educación en igualdad de género en escuelas y colegios ayudaría a reducir la violencia?',
                'tipo' => 'cerrada',
                'opciones' => json_encode(['Sí', 'No', 'No sabe / No responde']),
                'seccion' => 'Actitudes y prevención'
            ],
            [
                'texto' => '¿Participaría en campañas o actividades para prevenir la violencia de género?',
                'tipo' => 'cerrada',
                'opciones' => json_encode(['Sí', 'No', 'Tal vez']),
                'seccion' => 'Actitudes y prevención'
            ],
            
            // Sección 5: Opinión general
            [
                'texto' => '¿Cree que la violencia de género se habla abiertamente en su comunidad?',
                'tipo' => 'cerrada',
                'opciones' => json_encode(['Sí', 'No', 'No estoy seguro/a']),
                'seccion' => 'Opinión general'
            ],
            [
                'texto' => '¿Considera que los medios de comunicación tratan adecuadamente los temas de violencia de género?',
                'tipo' => 'cerrada',
                'opciones' => json_encode(['Sí', 'No', 'No sabe / No responde']),
                'seccion' => 'Opinión general'
            ],
        ];

        $this->db->table('preguntas')->insertBatch($preguntas);
    }
}
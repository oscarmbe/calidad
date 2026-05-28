<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Coordinaciones;

class CoordinacionesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Coordinaciones::insert([

            ['area_id'      => 1,
             'coordinacion' => 'COORDINACION DE REGISTRO',
             'estatus_id'   => 1,
             'created_at'   => now(),
             'updated_at'   => now(),
            ],

            ['area_id'      => 1,
             'coordinacion' => 'COORDINACION DE VIGILANCIA Y CONTROL',
             'estatus_id'   => 1,
             'created_at'   => now(),
             'updated_at'   => now(),
            ],

            ['area_id'      => 1,
             'coordinacion' => 'COORDINACION DE EDIFICACIONES, ENVASES Y EMPAQUES',
             'estatus_id'   => 1,
             'created_at'   => now(),
             'updated_at'   => now(),
            ],
            
        ]);
    }
}

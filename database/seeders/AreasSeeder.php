<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Areas;

class AreasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Areas::insert([

            ['area'        => 'DIRECCIÓN DE INOCUIDAD E INSPECCIÓN DE ALIMENTOS Y BEBIDAS',
             'estatus_id'  => 1,
             'created_at'  => now(),
             'updated_at'  => now(),
            ],

            ['area'        => 'DIRECCIÓN DE REGULACIÓN Y CONTROL DE MATERIALES, EQUIPOS, ESTABLECIMIENTOS Y PROFESIONALES DE LA SALUD',
             'estatus_id'  => 1,
             'created_at'  => now(),
             'updated_at'  => now(),
            ],

            ['area'        => 'DIRECCIÓN DE DROGAS, MEDICAMENTOS Y COSMÉTICOS',
             'estatus_id'  => 1,
             'created_at'  => now(),
             'updated_at'  => now(),
            ],
            

        ]);
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Estatus_Procedimientos;

class Estatus_ProcedimientosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Estatus_Procedimientos::insert([

            ['estatus'        => 'REGISTRADO',
             'estatus_id'  => 1,
             'created_at'  => now(),
             'updated_at'  => now(),
            ],

        ]);
    }
}

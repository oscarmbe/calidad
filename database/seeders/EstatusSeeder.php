<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Estatus;

class EstatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Estatus::insert([

            ['estatu' => 'ACTIVO',
             'created_at' => now(),
             'updated_at' => now(),
            ],

            ['estatu' => 'INACTIVO',
             'created_at' => now(),
             'updated_at' => now(),
            ],
            

        ]);
    
    }
}

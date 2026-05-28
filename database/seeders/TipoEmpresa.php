<?php

namespace Database\Seeders;

use App\Models\tipo_empresa;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TipoEmpresa extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        tipo_empresa::factory()
        ->sequence(
            ['tipo_empresa' => 'MATRIZ'],
            ['tipo_empresa' => 'FISCAL'],
            ['tipo_empresa' => 'OPERATIVA'],
            ['tipo_empresa' => 'SUCURSAL'],
        )->count(4)->create();

    }
}

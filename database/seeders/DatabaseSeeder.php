<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Estatu;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'dni'        =>  'V00000000',
            'name'       => 'admin',
            'last_name'  => 'admin',
            'phone'      => '04261234567',
            'email'      => 'admin@admin.com',
            'password'   => '123456789',
            'status_id'  => 1
        ]);

        $this->call([EstatusSeeder::class,
                     AreasSeeder::class,
                     CoordinacionesSeeder::class,
                     Estatus_ProcedimientosSeeder::class,
                    ]);

    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class UnitSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('unit')->insert([
            [

                'nama' => 'Agya',

            ],
            [

                'nama' => 'Avanza',

            ],
            [

                'nama' => 'Calya',

            ],
            [

                'nama' => 'Camry',

            ],

        ]);
    }
}

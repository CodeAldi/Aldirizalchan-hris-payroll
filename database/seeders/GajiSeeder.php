<?php

namespace Database\Seeders;

use App\Enums\RoleWiraniaga;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class GajiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('gaji')->insert([
            [

            'jabatan' => RoleWiraniaga::jse,
            'target_penjualan' => 3,
            'gaji_pokok' => 3000000,
            'tunjangan_transportasi' => 50000,

            ],
            [

                'jabatan' => RoleWiraniaga::se,
                'target_penjualan' => 5,
                'gaji_pokok' => 3000000,
                'tunjangan_transportasi' => 150000,

            ],
            [

                'jabatan' => RoleWiraniaga::sse,
                'target_penjualan' => 7,
                'gaji_pokok' => 3000000,
                'tunjangan_transportasi' => 700000,

            ],
            [

                'jabatan' => RoleWiraniaga::psse,
                'target_penjualan' => 10,
                'gaji_pokok' => 3000000,
                'tunjangan_transportasi' => 2050000,

            ]
    
        ]);
    }
}

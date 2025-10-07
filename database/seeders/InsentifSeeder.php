<?php

namespace Database\Seeders;

use App\Enums\RoleWiraniaga;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class InsentifSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('insentif')->insert([
            [

                'unit_id' => 0,
                'jabatan' => RoleWiraniaga::jse,
                'insentif' => 100000

            ],
            [

                'unit_id' => 1,
                'jabatan' => RoleWiraniaga::jse,
                'insentif' => 150000

            ],
            [

                'unit_id' => 2,
                'jabatan' => RoleWiraniaga::jse,
                'insentif' => 100000

            ],
            [

                'unit_id' => 3,
                'jabatan' => RoleWiraniaga::jse,
                'insentif' => 450000

            ],
            // !ganti jabatan
            [

                'unit_id' => 0,
                'jabatan' => RoleWiraniaga::se,
                'insentif' => 200000

            ],
            [

                'unit_id' => 1,
                'jabatan' => RoleWiraniaga::se,
                'insentif' => 275000

            ],
            [

                'unit_id' => 2,
                'jabatan' => RoleWiraniaga::se,
                'insentif' => 200000

            ],
            [

                'unit_id' => 3,
                'jabatan' => RoleWiraniaga::se,
                'insentif' => 900000

            ],
            // !ganti jabatan
            [

                'unit_id' => 0,
                'jabatan' => RoleWiraniaga::sse,
                'insentif' => 275000

            ],
            [

                'unit_id' => 1,
                'jabatan' => RoleWiraniaga::sse,
                'insentif' => 300000

            ],
            [

                'unit_id' => 2,
                'jabatan' => RoleWiraniaga::sse,
                'insentif' => 275000

            ],
            [

                'unit_id' => 3,
                'jabatan' => RoleWiraniaga::sse,
                'insentif' => 1000000

            ],
            // !ganti jabatan
            [

                'unit_id' => 0,
                'jabatan' => RoleWiraniaga::psse,
                'insentif' => 300000

            ],
            [

                'unit_id' => 1,
                'jabatan' => RoleWiraniaga::psse,
                'insentif' => 400000

            ],
            [

                'unit_id' => 2,
                'jabatan' => RoleWiraniaga::psse,
                'insentif' => 300000

            ],
            [

                'unit_id' => 3,
                'jabatan' => RoleWiraniaga::psse,
                'insentif' => 1250000

            ],
        ]);
    }
}

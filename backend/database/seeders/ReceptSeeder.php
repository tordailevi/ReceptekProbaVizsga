<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Recept;

class ReceptSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Recept::create(['nev' => 'Almaleves', 'kat_id' => 1, 'leiras' => 'Finom almaleves', 'datum' => '2024-06-01']);
        Recept::create(['nev' => 'leves', 'kat_id' => 2, 'leiras' => 'Finom leves', 'datum' => '2024-06-01']);
        Recept::create(['nev' => 'édesség', 'kat_id' => 3, 'leiras' => 'Finom édesség', 'datum' => '2024-06-01']);
        Recept::create(['nev' => 'saláta', 'kat_id' => 4, 'leiras' => 'Finom saláta', 'datum' => '2024-06-01']);
    }
}
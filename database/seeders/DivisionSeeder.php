<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Division;

class DivisionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $divisions = [
            ['name' => 'Divisi A', 'description' => 'Regional Jakarta & Sekitarnya'],
            ['name' => 'Divisi B', 'description' => 'Regional Jawa Barat'],
            ['name' => 'Divisi C', 'description' => 'Regional Jawa Tengah & Timur'],
            ['name' => 'Divisi D', 'description' => 'Regional Sumatera & Kalimantan'],
        ];

        foreach ($divisions as $div) {
            Division::create($div);
        }
    }
}

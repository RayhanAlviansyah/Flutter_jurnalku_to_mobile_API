<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Siswa;
use Illuminate\Support\Facades\Hash;

class SiswaSeeder extends Seeder
{
    public function run(): void
    {
        Siswa::create([
            'name' => 'Adly',
            'password' => Hash::make('12345678'),
            'nis' => '12345678',
            'rombel' => 'PPLG XII-3',
            'rayon' => 'Curug',
        ]);
    }
}

<?php

namespace Database\Seeders;


use App\Models\Departement;
use Illuminate\Database\Seeder;

class DepartementSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Departement::create(['name' => 'Sistem Informasi']);
        Departement::create(['name' => 'Teknik Informatika']);
        Departement::create(['name' => 'Teknologi Informmasi']);
        Departement::create(['name' => 'Pendidikan Teknologi Informmasi']);
        Departement::create(['name' => 'Bisnis Digital']);
    }
}

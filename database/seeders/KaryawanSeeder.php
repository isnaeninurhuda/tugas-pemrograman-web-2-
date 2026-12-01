<?php

namespace Database\Seeders;

use App\Models\Karyawan;
use App\Models\Toko;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class KaryawanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Karyawan::factory(30)->recycle(Toko::all())->create();
    }
}

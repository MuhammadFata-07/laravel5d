<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Data project dosen (dipertahankan)
        $this->call(PeriodeSeeder::class);
        $this->call(ProdiSeeder::class);
        $this->call(PraktikumSeeder::class);

        // Data contoh Ruang Kelas
        $this->call(RuangKelasSeeder::class);
        $this->call(DemoContentSeeder::class);
    }
}

<?php
use App\Models\Mahasiswa;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MahasiswaSeeder extends Seeder
{
    public function run(): void
    {
        Mahasiswa::create([
            'nim' => '20.01.1234',
            'nama' => 'Budi Sanjaya',
            'fakultas' => 'Teknik Informatika'
        ]);
        Mahasiswa::create([
            'nim' => '21.02.5678',
            'nama' => 'Citra Lestari',
            'fakultas' => 'Sistem Informasi'
        ]);
    }
}
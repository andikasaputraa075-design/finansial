<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SiswasTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('siswas')->insert([
            [
                'nama_lengkap' => 'Marsha Bara Suwarna',
                'jenis_kelamin' => 'Laki-laki',
                'tanggal_lahir' => '2009-02-03',
                'kelas' => 'XI RPL 1',
            ],
            [
                'nama_lengkap' => 'Dikri Nur Rahmat',
                'jenis_kelamin' => 'Laki-laki',
                'tanggal_lahir' => '2009-05-01',
                'kelas' => 'XI RPL 1',
            ],
            [
                'nama_lengkap' => 'Teguh Firmansyah',
                'jenis_kelamin' => 'Laki-laki',
                'tanggal_lahir' => '2008-04-24',
                'kelas' => 'XI RPL 1',
            ],
            [
                'nama_lengkap' => 'Reihan Azka Vahlepy',
                'jenis_kelamin' => 'Laki-laki',
                'tanggal_lahir' => '2009-08-22',
                'kelas' => 'XII RPL 1',
            ],
            [
                'nama_lengkap' => 'Amanda Cindi Ardhea Kirana',
                'jenis_kelamin' => 'Perempuan',
                'tanggal_lahir' => '2008-03-31',
                'kelas' => 'XII RPL',
            ],
        ]);
    }
}

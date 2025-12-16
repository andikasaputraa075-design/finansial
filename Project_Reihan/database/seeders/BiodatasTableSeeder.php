<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BiodatasTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('biodatas')->insert([
            [
                'nama_lengkap' => 'Marsha Bara Suwarna',
                'jenis_kelamin' => 'Laki-laki',
                'tanggal_lahir' => '2009-02-03',
                'tempat_lahir' => 'Bandung',
                'agama' => 'Islam',
                'alamat' => 'Banjaran',
                'telepon' => '0811',
                'email' => 'bara@gmail.com',
            ],
            [
                'nama_lengkap' => 'Dikri Nur Rahmat',
                'jenis_kelamin' => 'Laki-laki',
                'tanggal_lahir' => '2009-05-01',
                'tempat_lahir' => 'Bandung',
                'agama' => 'Islam',
                'alamat' => 'Ciodeng',
                'telepon' => '0822',
                'email' => 'rhmtxyz@gmail.com',
            ],
            [
                'nama_lengkap' => 'Reihan Azka Vahlepy',
                'jenis_kelamin' => 'Laki-laki',
                'tanggal_lahir' => '2009-08-22',
                'tempat_lahir' => 'Bandung',
                'agama' => 'Islam',
                'alamat' => 'Jatimekar',
                'telepon' => '0833',
                'email' => 'reihan@gmail.com',
            ],
            [
                'nama_lengkap' => 'Davin Gahisan Mustafidz',
                'jenis_kelamin' => 'Laki-laki',
                'tanggal_lahir' => '2009-06-06',
                'tempat_lahir' => 'Bandung',
                'agama' => 'Islam',
                'alamat' => 'Sayuran',
                'telepon' => '0844',
                'email' => 'dgm@gmail.com',
            ],
            [
                'nama_lengkap' => 'Teguh Firmansyah',
                'jenis_kelamin' => 'Laki-laki',
                'tanggal_lahir' => '2009-04-24',
                'tempat_lahir' => 'Bandung',
                'agama' => 'Islam',
                'alamat' => 'Rancamanyar',
                'telepon' => '0855',
                'email' => 'Teguh@gmail.com',
            ],
            [
                'nama_lengkap' => 'Ilman Abidullah',
                'jenis_kelamin' => 'Laki-laki',
                'tanggal_lahir' => '2008-07-23',
                'tempat_lahir' => 'Bandung',
                'agama' => 'Islam',
                'alamat' => 'BMI',
                'telepon' => '0866',
                'email' => 'Ilman@gmail.com',
            ],
            [
                'nama_lengkap' => 'Muhammad Jihad Putra Drajat',
                'jenis_kelamin' => 'Laki-laki',
                'tanggal_lahir' => '2001-01-01',
                'tempat_lahir' => 'Bandung',
                'agama' => 'Islam',
                'alamat' => 'TKI',
                'telepon' => '0877',
                'email' => 'MJPD@gmail.com',
            ],
            [
                'nama_lengkap' => 'Rehan Ramadhan',
                'jenis_kelamin' => 'Laki-laki',
                'tanggal_lahir' => '2002-02-02',
                'tempat_lahir' => 'Bandung',
                'agama' => 'Islam',
                'alamat' => 'Bahuan',
                'telepon' => '0888',
                'email' => 'RR@gmail.com',
            ],
            [
                'nama_lengkap' => 'Fakhri Ibnu Nabil',
                'jenis_kelamin' => 'Laki-laki',
                'tanggal_lahir' => '2003-03-03',
                'tempat_lahir' => 'Bandung',
                'agama' => 'Islam',
                'alamat' => 'Rancamanyar',
                'telepon' => '0899',
                'email' => 'FIN@gmail.com',
            ],
            [
                'nama_lengkap' => 'Amanda Cindy Ardhea Kirana',
                'jenis_kelamin' => 'Perempuan',
                'tanggal_lahir' => '2008-03-31',
                'tempat_lahir' => 'Kendal',
                'agama' => 'Islam',
                'alamat' => 'Kendal',
                'telepon' => '0821',
                'email' => 'kiacantik@gmail.com',
            ],
        ]);
    }
}

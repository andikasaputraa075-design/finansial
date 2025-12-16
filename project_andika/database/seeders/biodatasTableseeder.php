<?php
namespace Database\Seeders;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\support\Facades\DB;

class biodatasTableseeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         DB::table('biodatas')->insert([
            [
        'nama_lengkap'  => 'andika saputra',
        'jenis_kelamin' => 'laki laki',
        'tempat_lahir'   => 'bandung',
        'tanggal_lahir' => '2008-07-05',
        'agama'   => 'islam',
        'telepon' => '0895334905970',
        ],
    [
       'nama_lengkap'  => 'muhammad',
        'jenis_kelamin' => 'laki laki',
        'tempat_lahir'   => 'jakarta',
        'tanggal_lahir' => '2008-12-05',
        'agama'   => 'islam',
        'telepon' => '0897547905970',
    ],
    [
       'nama_lengkap'  => 'umar',
        'jenis_kelamin' => 'laki laki',
        'tempat_lahir'   => 'semarang',
        'tanggal_lahir' => '2006-02-05',
        'agama'   => 'islam',
        'telepon' => '0895837405970',
    ],
    [
       'nama_lengkap'  => 'azhar',
        'jenis_kelamin' => 'laki laki',
        'tempat_lahir'   => 'ciwidey',
        'tanggal_lahir' => '2008-08-05',
        'agama'   => 'islam',
        'telepon' => '089534905970',
    ],
    [
       'nama_lengkap'  => 'fahriszal',
        'jenis_kelamin' => 'laki laki',
        'tempat_lahir'   => 'sumatra',
        'tanggal_lahir' => '2009-10-05',
        'agama'   => 'islam',
        'telepon' => '08986354953',
    ],
]); 
}    
}


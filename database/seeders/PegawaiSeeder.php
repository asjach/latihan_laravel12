<?php

namespace Database\Seeders;

use App\Models\Pegawai;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
// use Faker\Factory as Faker;




class PegawaiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Pegawai::factory(250)->create();
        // $faker = Faker::crate('id_ID');

        // //menambahkan data secara manual
        // Pegawai::create([
        //     'nama_pegawai'=>'Alif Muhammad',
        //     'nik'=>'1234567890',
        //     'alamat' => 'Curug',
        //     'umur'=>38,
        //     'tanggal_lahir'=>'1987-08-22',
        //     'tempat_lahir'=>'Bandung',
        //     'jenis_kelamin'=>'laki-laki'
        // ]);
    }
}

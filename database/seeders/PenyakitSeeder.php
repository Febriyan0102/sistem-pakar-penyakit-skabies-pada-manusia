<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Penyakit;

class PenyakitSeeder extends Seeder
{
    public function run()
    {
        Penyakit::create([
            'kode_penyakit' => 'P01',
            'nama_penyakit' => 'Skabies',
            'deskripsi' => 'Penyakit kulit akibat tungau Sarcoptes scabiei.'
        ]);

        Penyakit::create([
            'kode_penyakit' => 'P02',
            'nama_penyakit' => 'Dermatitis',
            'deskripsi' => 'Peradangan kulit menyebabkan gatal dan kemerahan.'
        ]);

        Penyakit::create([
            'kode_penyakit' => 'P03',
            'nama_penyakit' => 'Alergi Kulit',
            'deskripsi' => 'Reaksi kulit terhadap alergen tertentu.'
        ]);

        Penyakit::create([
            'kode_penyakit' => 'P04',
            'nama_penyakit' => 'Infeksi Jamur',
            'deskripsi' => 'Kulit bersisik dan gatal akibat jamur dermatofit.'
        ]);

        Penyakit::create([
            'kode_penyakit' => 'P05',
            'nama_penyakit' => 'Infeksi Bakteri Kulit',
            'deskripsi' => 'Luka bernanah karena infeksi bakteri.'
        ]);
    }
}

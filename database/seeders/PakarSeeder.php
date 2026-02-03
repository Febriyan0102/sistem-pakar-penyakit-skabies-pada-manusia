<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ExpertSeeder extends Seeder
{
    public function run(): void
    {
        // Insert Penyakit
        DB::table('penyakits')->insert([
            ['kode_penyakit' => 'A1', 'nama_penyakit' => 'Skabies', 'deskripsi' => 'Infeksi kulit akibat tungau Sarcoptes scabiei'],
            ['kode_penyakit' => 'A2', 'nama_penyakit' => 'Dermatitis Kontak', 'deskripsi' => 'Reaksi iritasi pada kulit karena kontak zat tertentu'],
            ['kode_penyakit' => 'A3', 'nama_penyakit' => 'Eksim', 'deskripsi' => 'Peradangan kulit kronis yang menyebabkan gatal dan kulit menebal'],
            ['kode_penyakit' => 'A4', 'nama_penyakit' => 'Infeksi Jamur Kulit', 'deskripsi' => 'Infeksi dermatofit dengan bercak putih/kecoklatan'],
            ['kode_penyakit' => 'A5', 'nama_penyakit' => 'Alergi Kulit', 'deskripsi' => 'Reaksi alergi pada kulit secara tiba-tiba'],
        ]);

        // Insert Gejala
        DB::table('gejalas')->insert([
            ['kode_gejala' => 'B1', 'nama_gejala' => 'Rasa gatal hebat terutama pada malam hari'],
            ['kode_gejala' => 'B2', 'nama_gejala' => 'Muncul bintik merah kecil pada kulit'],
            ['kode_gejala' => 'B3', 'nama_gejala' => 'Terdapat lepuhan kecil berisi cairan'],
            ['kode_gejala' => 'B4', 'nama_gejala' => 'Gatal lebih parah di area lipatan tubuh'],
            ['kode_gejala' => 'B5', 'nama_gejala' => 'Adanya garis tipis seperti terowongan kecil pada kulit'],
            ['kode_gejala' => 'B6', 'nama_gejala' => 'Gatal menyebar pada anggota keluarga sekitar'],
            ['kode_gejala' => 'B7', 'nama_gejala' => 'Luka atau koreng akibat garukan berlebihan'],
            ['kode_gejala' => 'B8', 'nama_gejala' => 'Kulit menjadi kering dan bersisik'],
            ['kode_gejala' => 'B9', 'nama_gejala' => 'Adanya infeksi sekunder pada kulit'],
            ['kode_gejala' => 'B10', 'nama_gejala' => 'Demam ringan dan tidak nyaman malam hari'],
        ]);

        // Insert Rules
        $rules = [
            // R1
            ['penyakit_id' => 1, 'gejala_id' => 1],
            ['penyakit_id' => 1, 'gejala_id' => 2],
            ['penyakit_id' => 1, 'gejala_id' => 3],
            ['penyakit_id' => 1, 'gejala_id' => 4],
            ['penyakit_id' => 1, 'gejala_id' => 5],
            ['penyakit_id' => 1, 'gejala_id' => 6],

            // R2
            ['penyakit_id' => 2, 'gejala_id' => 2],
            ['penyakit_id' => 2, 'gejala_id' => 4],
            ['penyakit_id' => 2, 'gejala_id' => 7],
            ['penyakit_id' => 2, 'gejala_id' => 8],

            // R3
            ['penyakit_id' => 3, 'gejala_id' => 2],
            ['penyakit_id' => 3, 'gejala_id' => 4],
            ['penyakit_id' => 3, 'gejala_id' => 8],

            // R4
            ['penyakit_id' => 4, 'gejala_id' => 2],
            ['penyakit_id' => 4, 'gejala_id' => 8],
            ['penyakit_id' => 4, 'gejala_id' => 9],

            // R5
            ['penyakit_id' => 5, 'gejala_id' => 2],
            ['penyakit_id' => 5, 'gejala_id' => 10],
        ];

        DB::table('rules')->insert($rules);
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Rule;

class RuleSeeder extends Seeder
{
    public function run()
    {
        // Skabies
        Rule::create(['penyakit_id' => 1, 'gejala_id' => 1]); // G01
        Rule::create(['penyakit_id' => 1, 'gejala_id' => 2]); // G02
        Rule::create(['penyakit_id' => 1, 'gejala_id' => 3]); // G03
        Rule::create(['penyakit_id' => 1, 'gejala_id' => 4]); // G04

        // Dermatitis
        Rule::create(['penyakit_id' => 2, 'gejala_id' => 1]); // G01
        Rule::create(['penyakit_id' => 2, 'gejala_id' => 5]); // G05

        // Alergi Kulit
        Rule::create(['penyakit_id' => 3, 'gejala_id' => 1]); // G01
        Rule::create(['penyakit_id' => 3, 'gejala_id' => 7]); // G07

        // Infeksi Jamur
        Rule::create(['penyakit_id' => 4, 'gejala_id' => 3]); // G03
        Rule::create(['penyakit_id' => 4, 'gejala_id' => 6]); // G06

        // Infeksi Bakteri Kulit
        Rule::create(['penyakit_id' => 5, 'gejala_id' => 4]); // G04
        Rule::create(['penyakit_id' => 5, 'gejala_id' => 8]); // G08
    }
}

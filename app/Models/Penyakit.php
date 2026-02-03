<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penyakit extends Model
{
    protected $fillable = [
        'kode_penyakit',
        'nama_penyakit',
        'deskripsi'
    ];

    public function rules()
    {
        return $this->hasMany(Rule::class);
    }
}

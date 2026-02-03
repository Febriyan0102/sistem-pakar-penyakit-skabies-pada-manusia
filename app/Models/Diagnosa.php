<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Diagnosa extends Model
{
    protected $fillable = [
        'nama_user',
        'umur',
        'alamat',
        'hasil_penyakit_id'
    ];

    public function hasil()
    {
        return $this->belongsTo(Penyakit::class, 'hasil_penyakit_id');
    }

    public function details()
    {
        return $this->hasMany(DiagnosaDetail::class);
    }
}

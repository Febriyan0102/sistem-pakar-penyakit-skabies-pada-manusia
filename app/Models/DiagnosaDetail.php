<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DiagnosaDetail extends Model
{
    protected $fillable = [
        'diagnosa_id',
        'gejala_id'
    ];

    public function diagnosa()
    {
        return $this->belongsTo(Diagnosa::class);
    }

    public function gejala()
    {
        return $this->belongsTo(Gejala::class);
    }
}
